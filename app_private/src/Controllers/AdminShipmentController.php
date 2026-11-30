<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;
use Madar\Auth;
use Madar\SmsService;

class AdminShipmentController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        $search = Security::clean($_GET['q'] ?? '');
        $service = Security::clean($_GET['service'] ?? 'all');
        $port = Security::clean($_GET['port'] ?? 'all');
        $track = Security::clean($_GET['track'] ?? 'all');
        $status = Security::clean($_GET['status'] ?? 'all');

        $sql = "SELECT s.*, c.name as client_name, c.company_name, c.phone as client_phone, c.cr_number,
                (SELECT COUNT(*) FROM shipment_documents WHERE shipment_id = s.id AND is_required = 1) as total_docs,
                (SELECT COUNT(*) FROM shipment_documents WHERE shipment_id = s.id AND is_required = 1 AND status = 'approved') as approved_docs
                FROM shipments s
                JOIN clients c ON c.id = s.client_id
                WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (s.tracking_no LIKE :q OR s.bl_number LIKE :q OR s.customs_declaration_no LIKE :q OR c.name LIKE :q OR c.company_name LIKE :q OR c.phone LIKE :q)";
            $params['q'] = '%' . $search . '%';
        }

        if ($service !== 'all' && !empty($service)) {
            $sql .= " AND s.service_type = :service";
            $params['service'] = $service;
        }

        if ($port !== 'all' && !empty($port)) {
            $sql .= " AND s.port_id = :port";
            $params['port'] = $port;
        }

        if ($track !== 'all' && !empty($track)) {
            $sql .= " AND s.customs_track = :track";
            $params['track'] = $track;
        }

        if ($status !== 'all' && !empty($status)) {
            $sql .= " AND s.status = :status";
            $params['status'] = $status;
        }

        $sql .= " ORDER BY s.updated_at DESC";
        $shipments = Database::fetchAll($sql, $params);

        View::render('admin.shipments.index', [
            'pageTitle'  => 'إدارة وتتبع الشحنات الجمركية | لوحة الموظفين - مدار الأرض',
            'shipments'  => $shipments,
            'search'     => $search,
            'service'    => $service,
            'port'       => $port,
            'track'      => $track,
            'status'     => $status
        ], 'admin');
    }

    public function create(): void {
        $clients = Database::fetchAll("SELECT * FROM clients ORDER BY company_name ASC, name ASC");

        View::render('admin.shipments.create', [
            'pageTitle' => 'إنشاء وقيد معاملة جمركية جديدة | مدار الأرض',
            'clients'   => $clients
        ], 'admin');
    }

    public function store(): void {
        $user = Auth::user();

        $clientId = !empty($_POST['client_id']) ? (int)$_POST['client_id'] : null;
        $clientName = Security::clean($_POST['client_name'] ?? '');
        $companyName = Security::clean($_POST['company_name'] ?? '');
        $clientPhone = Security::clean($_POST['client_phone'] ?? '');

        // If client not selected, create or find by phone
        if (!$clientId) {
            $normalized = SmsService::normalizeSaudiPhone($clientPhone);
            if (!$normalized) {
                View::setFlash('error', 'يرجى إدخال رقم جوال سعودي صالح للعميل (05xxxxxxxx).');
                header('Location: ' . View::url('admin/shipments/create'));
                exit;
            }

            $existing = Database::fetch("SELECT id FROM clients WHERE phone = :phone LIMIT 1", ['phone' => $normalized]);
            if ($existing) {
                $clientId = $existing['id'];
            } else {
                $clientId = Database::insert('clients', [
                    'name'         => $clientName ?: 'عميل جديد',
                    'company_name' => $companyName ?: null,
                    'phone'        => $normalized,
                    'created_at'   => date('Y-m-d H:i:s')
                ]);
            }
        }

        // Generate unique tracking number e.g. MAD-98425
        $rnd = mt_rand(98400, 99999);
        $trackingNo = 'MAD-' . $rnd;
        while (Database::fetch("SELECT id FROM shipments WHERE tracking_no = :t", ['t' => $trackingNo])) {
            $rnd = mt_rand(98400, 99999);
            $trackingNo = 'MAD-' . $rnd;
        }

        $serviceType = Security::clean($_POST['service_type'] ?? 'fcl_sea');
        $serviceLabels = [
            'fcl_sea' => 'وارد بحري (FCL)',
            'lcl_sea' => 'وارد بحري مجزأ (LCL)',
            'air_cargo' => 'شحن جوي سريع',
            'export' => 'صادر سعودي',
            'transit' => 'عبور ترانزيت'
        ];
        $serviceLabel = $serviceLabels[$serviceType] ?? 'تخليص جمركي';

        $portId = Security::clean($_POST['port_id'] ?? 'dammam_sea');
        $portNames = [
            'dammam_sea' => 'ميناء الملك عبد العزيز - الدمام',
            'jeddah_sea'  => 'ميناء جدة الإسلامي',
            'riyadh_air'  => 'مطار الملك خالد الدولي - الرياض',
            'dammam_air'  => 'مطار الملك فهد الدولي - الدمام',
            'riyadh_dry'  => 'الميناء الجاف بالرياض',
            'bridge'      => 'جمرك جسر الملك فهد',
            'bathaa'      => 'جمرك منفذ البطحاء'
        ];
        $portName = $portNames[$portId] ?? 'المنافذ الجمركية المعتمدة';

        $bl = Security::clean($_POST['bl_number'] ?? '');
        $declaration = Security::clean($_POST['customs_declaration_no'] ?? '');
        $track = Security::clean($_POST['customs_track'] ?? 'green');
        $agentName = Security::clean($_POST['assigned_agent_name'] ?? 'عثمان الشهري');
        $agentLoc = Security::clean($_POST['assigned_agent_location'] ?? 'ميداني • رصيف 14');
        $containersCount = (int)($_POST['containers_count'] ?? 1);
        $weight = (float)($_POST['weight_kg'] ?? 0.0);

        $shipmentId = Database::insert('shipments', [
            'tracking_no'            => $trackingNo,
            'client_id'              => $clientId,
            'service_type'           => $serviceType,
            'service_label'          => $serviceLabel,
            'port_id'                => $portId,
            'port_name'              => $portName,
            'bl_number'              => $bl ?: null,
            'customs_declaration_no' => $declaration ?: null,
            'customs_track'          => in_array($track, ['green', 'yellow', 'red'], true) ? $track : 'green',
            'status'                 => 'registered',
            'status_label'           => 'تسجيل الشحنة',
            'current_stage_label'    => 'تسجيل الشحنة واستلام التفويض',
            'current_stage_note'     => 'جاري استلام إذن التسليم وتدقيق الوثائق الأولية',
            'action_required_for_client' => 0,
            'assigned_staff_id'      => $user['id'],
            'assigned_agent_name'    => $agentName,
            'assigned_agent_location'=> $agentLoc,
            'containers_count'       => max(1, $containersCount),
            'weight_kg'              => $weight,
            'created_at'             => date('Y-m-d H:i:s')
        ]);

        // Default mandatory documents
        $defaultDocs = [
            ['name' => 'الفاتورة التجارية (Commercial Invoice)', 'type' => 'invoice'],
            ['name' => 'بوليصة الشحن (Bill of Lading)', 'type' => 'bl'],
            ['name' => 'شهادة المنشأ (Certificate of Origin)', 'type' => 'coo'],
            ['name' => 'بيان التعبئة (Packing List)', 'type' => 'packing_list']
        ];

        foreach ($defaultDocs as $d) {
            Database::insert('shipment_documents', [
                'shipment_id'   => $shipmentId,
                'document_name' => $d['name'],
                'document_type' => $d['type'],
                'is_required'   => 1,
                'status'        => 'missing',
                'version'       => 1,
                'created_at'    => date('Y-m-d H:i:s')
            ]);
        }

        // Timeline entry
        Database::insert('shipment_timeline', [
            'shipment_id'        => $shipmentId,
            'title'              => 'قيد الشحنة وتعيين المخلص الميداني',
            'description'        => "تم قيد المعاملة في النظام وتعيين المخلص الميداني ({$agentName}) للمتابعة.",
            'status_code'        => 'registered',
            'is_client_visible'  => 1,
            'is_internal_note'   => 0,
            'created_by_user_id' => $user['id'],
            'created_at'         => date('Y-m-d H:i:s')
        ]);

        Security::auditLog('shipment_created', 'shipment', $shipmentId, "إنشاء شحنة جديدة {$trackingNo}");
        View::setFlash('success', "تم إنشاء وقيد الشحنة ({$trackingNo}) بنجاح وإشعار المخلص الميداني.");
        header('Location: ' . View::url("admin/shipment/{$shipmentId}"));
        exit;
    }

    public function show(string $id): void {
        $shipment = Database::fetch(
            "SELECT s.*, c.name as client_name, c.company_name, c.phone as client_phone, c.cr_number, c.email as client_email,
             u.name as staff_name
             FROM shipments s
             JOIN clients c ON c.id = s.client_id
             LEFT JOIN users u ON u.id = s.assigned_staff_id
             WHERE s.id = :id LIMIT 1",
            ['id' => (int)$id]
        );

        if (!$shipment) {
            http_response_code(404);
            View::render('errors.404', ['pageTitle' => 'الشحنة غير موجودة'], 'admin');
            return;
        }

        // Fetch ALL timeline entries (internal notes + client visible, clearly labeled!)
        $timeline = Database::fetchAll(
            "SELECT t.*, u.name as author_name 
             FROM shipment_timeline t
             LEFT JOIN users u ON u.id = t.created_by_user_id
             WHERE t.shipment_id = :sid 
             ORDER BY t.created_at DESC",
            ['sid' => $shipment['id']]
        );

        // Fetch documents
        $documents = Database::fetchAll(
            "SELECT d.*, u.name as reviewer_name 
             FROM shipment_documents d
             LEFT JOIN users u ON u.id = d.reviewed_by_user_id
             WHERE d.shipment_id = :sid 
             ORDER BY d.is_required DESC, d.id ASC",
            ['sid' => $shipment['id']]
        );

        View::render('admin.shipments.show', [
            'pageTitle' => "إدارة الشحنة {$shipment['tracking_no']} | لوحة العمليات",
            'shipment'  => $shipment,
            'timeline'  => $timeline,
            'documents' => $documents
        ], 'admin');
    }

    public function updateStatus(string $id): void {
        $user = Auth::user();
        $shipment = Database::fetch("SELECT * FROM shipments WHERE id = :id LIMIT 1", ['id' => (int)$id]);

        if (!$shipment) {
            View::setFlash('error', 'الشحنة غير موجودة.');
            header('Location: ' . View::url('admin/shipments'));
            exit;
        }

        $status = Security::clean($_POST['status'] ?? $shipment['status']);
        $track = Security::clean($_POST['customs_track'] ?? $shipment['customs_track']);
        $stageLabel = Security::clean($_POST['current_stage_label'] ?? $shipment['current_stage_label']);
        $stageNote = Security::clean($_POST['current_stage_note'] ?? $shipment['current_stage_note']);
        $bl = Security::clean($_POST['bl_number'] ?? $shipment['bl_number']);
        $declaration = Security::clean($_POST['customs_declaration_no'] ?? $shipment['customs_declaration_no']);
        $actionReq = !empty($_POST['action_required_for_client']) ? 1 : 0;
        $actionTitle = Security::clean($_POST['action_required_title'] ?? '');
        $actionDesc = Security::clean($_POST['action_required_desc'] ?? '');

        $statusLabels = [
            'registered'         => 'تسجيل الشحنة',
            'docs_review'        => 'مراجعة المستندات',
            'customs_inspection' => 'المعاينة الجمركية',
            'fees_payment'       => 'سداد الرسوم والضريبة',
            'final_clearance'    => 'تم الفسح الجمركي',
            'delivered'          => 'تم التسليم بالكامل',
            'on_hold'            => 'معلقة / بانتظار الإجراء'
        ];

        Database::update('shipments', [
            'status'                     => $status,
            'status_label'               => $statusLabels[$status] ?? 'تحت الإجراء',
            'customs_track'              => in_array($track, ['green', 'yellow', 'red'], true) ? $track : 'green',
            'current_stage_label'        => $stageLabel,
            'current_stage_note'         => $stageNote,
            'bl_number'                  => $bl,
            'customs_declaration_no'     => $declaration,
            'action_required_for_client' => $actionReq,
            'action_required_title'      => $actionReq ? $actionTitle : null,
            'action_required_desc'       => $actionReq ? $actionDesc : null,
            'updated_at'                 => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $shipment['id']]);

        // Automatically add timeline entry for status update
        Database::insert('shipment_timeline', [
            'shipment_id'        => $shipment['id'],
            'title'              => "تحديث المرحلة: {$stageLabel}",
            'description'        => $stageNote ?: "تم تحديث حالة الشحنة إلى {$statusLabels[$status]}.",
            'status_code'        => $status,
            'is_client_visible'  => 1,
            'is_internal_note'   => 0,
            'created_by_user_id' => $user['id'],
            'created_at'         => date('Y-m-d H:i:s')
        ]);

        Security::auditLog('shipment_status_updated', 'shipment', $shipment['id'], "تحديث حالة الشحنة {$shipment['tracking_no']} إلى {$status}");
        View::setFlash('success', 'تم تحديث حالة المعاملة والمرحلة الحالية بنجاح.');
        header('Location: ' . View::url("admin/shipment/{$shipment['id']}"));
        exit;
    }

    public function requestDoc(string $id): void {
        $user = Auth::user();
        $shipment = Database::fetch("SELECT * FROM shipments WHERE id = :id LIMIT 1", ['id' => (int)$id]);

        if (!$shipment) {
            View::setFlash('error', 'الشحنة غير موجودة.');
            header('Location: ' . View::url('admin/shipments'));
            exit;
        }

        $docName = Security::clean($_POST['document_name'] ?? '');
        $docType = Security::clean($_POST['document_type'] ?? 'other');
        $isRequired = !empty($_POST['is_required']) ? 1 : 0;
        $note = Security::clean($_POST['request_note'] ?? '');

        if (empty($docName)) {
            View::setFlash('error', 'يرجى كتابة اسم المستند المطلوب.');
            header('Location: ' . View::url("admin/shipment/{$shipment['id']}"));
            exit;
        }

        // Insert doc request
        Database::insert('shipment_documents', [
            'shipment_id'      => $shipment['id'],
            'document_name'    => $docName,
            'document_type'    => $docType,
            'is_required'      => $isRequired,
            'status'           => 'missing',
            'rejection_reason' => $note ?: null,
            'version'          => 1,
            'created_at'       => date('Y-m-d H:i:s')
        ]);

        // Set action required on shipment so client sees "مطلوب منك" card
        Database::update('shipments', [
            'action_required_for_client' => 1,
            'action_required_title'      => "مطلوب رفع مستند: {$docName}",
            'action_required_desc'       => $note ?: "يرجى تزويدنا بملف {$docName} لاستكمال إجراءات التخليص الجمركي.",
            'updated_at'                 => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $shipment['id']]);

        // Add timeline
        Database::insert('shipment_timeline', [
            'shipment_id'        => $shipment['id'],
            'title'              => "طلب مستند من العميل: {$docName}",
            'description'        => $note ?: "تم إشعار العميل بضرورة رفع المستند عبر البوابة.",
            'status_code'        => 'doc_requested',
            'is_client_visible'  => 1,
            'is_internal_note'   => 0,
            'created_by_user_id' => $user['id'],
            'created_at'         => date('Y-m-d H:i:s')
        ]);

        Security::auditLog('document_requested', 'shipment', $shipment['id'], "طلب مستند {$docName} للشحنة {$shipment['tracking_no']}");
        View::setFlash('success', "تم إضافة طلب المستند ({$docName}) وتفعيل تنبيه «مطلوب منك» للعميل بنجاح.");
        header('Location: ' . View::url("admin/shipment/{$shipment['id']}"));
        exit;
    }

    public function reviewDoc(string $id): void {
        $user = Auth::user();
        $docId = (int)($_POST['document_id'] ?? 0);
        $action = Security::clean($_POST['review_action'] ?? ''); // 'approve' or 'reject'
        $reason = Security::clean($_POST['rejection_reason'] ?? '');

        $doc = Database::fetch("SELECT * FROM shipment_documents WHERE id = :id AND shipment_id = :sid", [
            'id'  => $docId,
            'sid' => (int)$id
        ]);

        if (!$doc) {
            View::setFlash('error', 'المستند غير موجود.');
            header('Location: ' . View::url("admin/shipment/{$id}"));
            exit;
        }

        if ($action === 'approve') {
            Database::update('shipment_documents', [
                'status'               => 'approved',
                'rejection_reason'     => null,
                'reviewed_by_user_id'  => $user['id'],
                'reviewed_at'          => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $doc['id']]);

            Database::insert('shipment_timeline', [
                'shipment_id'        => (int)$id,
                'title'              => "اعتماد مستند: {$doc['document_name']}",
                'description'        => "تمت مراجعة الملف وتدقيقه واعتماده رسمياً بالمعاملة الجمركية.",
                'status_code'        => 'doc_approved',
                'is_client_visible'  => 1,
                'is_internal_note'   => 0,
                'created_by_user_id' => $user['id'],
                'created_at'         => date('Y-m-d H:i:s')
            ]);

            View::setFlash('success', "تم اعتماد وتصديق المستند ({$doc['document_name']}) بنجاح.");
        } elseif ($action === 'reject') {
            Database::update('shipment_documents', [
                'status'               => 'rejected',
                'rejection_reason'     => $reason ?: 'المستند غير واضح أو تنقصه الأختام والتصديقات المطلوبة.',
                'reviewed_by_user_id'  => $user['id'],
                'reviewed_at'          => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => $doc['id']]);

            // Activate Action Required on shipment
            Database::update('shipments', [
                'action_required_for_client' => 1,
                'action_required_title'      => "مطلوب إعادة رفع مستند: {$doc['document_name']}",
                'action_required_desc'       => $reason ?: 'يرجى مراجعة سبب الرفض وإعادة رفع نسخة واضحة ومطابقة.',
                'updated_at'                 => date('Y-m-d H:i:s')
            ], 'id = :id', ['id' => (int)$id]);

            Database::insert('shipment_timeline', [
                'shipment_id'        => (int)$id,
                'title'              => "طلب إعادة رفع: {$doc['document_name']}",
                'description'        => "تم رفض المستند للسبب التالي: " . ($reason ?: 'غير مكتمل'),
                'status_code'        => 'doc_rejected',
                'is_client_visible'  => 1,
                'is_internal_note'   => 0,
                'created_by_user_id' => $user['id'],
                'created_at'         => date('Y-m-d H:i:s')
            ]);

            View::setFlash('warning', "تم طلب إعادة رفع المستند ({$doc['document_name']}) وإشعار العميل بالسبب.");
        }

        header('Location: ' . View::url("admin/shipment/{$id}"));
        exit;
    }

    public function addTimeline(string $id): void {
        $user = Auth::user();
        $title = Security::clean($_POST['title'] ?? '');
        $desc = Security::clean($_POST['description'] ?? '');
        $isInternal = !empty($_POST['is_internal_note']) ? 1 : 0;
        $isVisibleToClient = $isInternal ? 0 : 1;

        if (empty($title)) {
            View::setFlash('error', 'يرجى كتابة عنوان التحديث أو الملاحظة.');
            header('Location: ' . View::url("admin/shipment/{$id}"));
            exit;
        }

        Database::insert('shipment_timeline', [
            'shipment_id'        => (int)$id,
            'title'              => $title,
            'description'        => $desc,
            'status_code'        => $isInternal ? 'internal_note' : 'operational_update',
            'is_client_visible'  => $isVisibleToClient,
            'is_internal_note'   => $isInternal,
            'created_by_user_id' => $user['id'],
            'created_at'         => date('Y-m-d H:i:s')
        ]);

        $typeLabel = $isInternal ? 'ملاحظة داخلية خاصة بالموظفين' : 'تحديث إجرائي يظهر للعميل';
        Security::auditLog('timeline_added', 'shipment', (int)$id, "إضافة {$typeLabel}: {$title}");
        View::setFlash('success', "تم تسجيل الـ ({$typeLabel}) بنجاح.");
        header('Location: ' . View::url("admin/shipment/{$id}"));
        exit;
    }

    public function downloadDocument(string $id): void {
        $doc = Database::fetch("SELECT * FROM shipment_documents WHERE id = :id LIMIT 1", ['id' => (int)$id]);
        if (!$doc || empty($doc['file_path'])) {
            http_response_code(404);
            die("المستند المطلوب غير موجود.");
        }

        $baseStorage = $this->config['storage']['documents_path'];
        $cleanRelPath = str_replace(['..', '/', '\\'], '', basename($doc['file_path']));
        $fullPath = $baseStorage . '/' . $cleanRelPath;

        if (!file_exists($fullPath)) {
            http_response_code(404);
            die("الملف الفعلي غير متوفر على القرص.");
        }

        $mime = $doc['mime_type'] ?: 'application/octet-stream';
        $downloadName = $doc['file_name'] ?: basename($fullPath);

        header('Content-Description: File Transfer');
        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . addslashes($downloadName) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }
}
