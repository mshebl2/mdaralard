<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;
use Madar\Auth;
use Madar\SmsService;

class AdminQuoteController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        $status = Security::clean($_GET['status'] ?? 'all');
        $search = Security::clean($_GET['q'] ?? '');

        $sql = "SELECT q.*, s.tracking_no as converted_tracking
                FROM quotes q
                LEFT JOIN shipments s ON s.id = q.converted_shipment_id
                WHERE 1=1";
        $params = [];

        if ($status !== 'all' && !empty($status)) {
            $sql .= " AND q.status = :status";
            $params['status'] = $status;
        }

        if (!empty($search)) {
            $sql .= " AND (q.reference_no LIKE :q OR q.client_name LIKE :q OR q.company_name LIKE :q OR q.phone LIKE :q)";
            $params['q'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY q.created_at DESC";
        $quotes = Database::fetchAll($sql, $params);

        View::render('admin.quotes.index', [
            'pageTitle' => 'إدارة طلبات عروض الأسعار (RFQs) | لوحة الموظفين',
            'quotes'    => $quotes,
            'status'    => $status,
            'search'    => $search
        ], 'admin');
    }

    public function show(string $id): void {
        $quote = Database::fetch(
            "SELECT q.*, s.tracking_no as converted_tracking, s.id as shipment_id
             FROM quotes q
             LEFT JOIN shipments s ON s.id = q.converted_shipment_id
             WHERE q.id = :id LIMIT 1",
            ['id' => (int)$id]
        );

        if (!$quote) {
            http_response_code(404);
            View::render('errors.404', ['pageTitle' => 'طلب عرض السعر غير موجود'], 'admin');
            return;
        }

        View::render('admin.quotes.show', [
            'pageTitle' => "طلب عرض السعر {$quote['reference_no']} | لوحة الموظفين",
            'quote'     => $quote
        ], 'admin');
    }

    /**
     * Convert quote to active shipment (Strict prevention of duplicate conversion)
     */
    public function convertToShipment(string $id): void {
        $user = Auth::user();
        $quote = Database::fetch("SELECT * FROM quotes WHERE id = :id LIMIT 1", ['id' => (int)$id]);

        if (!$quote) {
            View::setFlash('error', 'طلب عرض السعر غير موجود.');
            header('Location: ' . View::url('admin/quotes'));
            exit;
        }

        // PREVENT DUPLICATE CONVERSION
        if ($quote['status'] === 'converted' || !empty($quote['converted_shipment_id'])) {
            $existing = Database::fetch("SELECT id, tracking_no FROM shipments WHERE id = :sid LIMIT 1", [
                'sid' => $quote['converted_shipment_id']
            ]);
            $tracking = $existing['tracking_no'] ?? 'المعاملة المسجلة';
            View::setFlash('warning', "تم تحويل هذا الطلب مسبقاً إلى الشحنة ({$tracking}). تم منع تكرار التحويل.");
            header('Location: ' . View::url("admin/shipment/" . ($quote['converted_shipment_id'])));
            exit;
        }

        // 1. Find or create client
        $normalizedPhone = SmsService::normalizeSaudiPhone($quote['phone']) ?: $quote['phone'];
        $client = Database::fetch("SELECT id FROM clients WHERE phone = :p LIMIT 1", ['p' => $normalizedPhone]);

        if ($client) {
            $clientId = $client['id'];
        } else {
            $clientId = Database::insert('clients', [
                'name'         => $quote['client_name'],
                'company_name' => $quote['company_name'] ?: null,
                'phone'        => $normalizedPhone,
                'email'        => $quote['email'] ?: null,
                'created_at'   => date('Y-m-d H:i:s')
            ]);
        }

        // 2. Generate unique tracking
        $rnd = mt_rand(98400, 99999);
        $trackingNo = 'MAD-' . $rnd;
        while (Database::fetch("SELECT id FROM shipments WHERE tracking_no = :t", ['t' => $trackingNo])) {
            $rnd = mt_rand(98400, 99999);
            $trackingNo = 'MAD-' . $rnd;
        }

        $serviceLabels = [
            'sea_import'   => 'وارد بحري (FCL)',
            'air_cargo'    => 'شحن جوي سريع',
            'export'       => 'صادر سعودي',
            'transit'      => 'عبور ترانزيت',
            'consultation' => 'استشارة جمركية ومطابقة'
        ];
        $serviceLabel = $serviceLabels[$quote['service_type']] ?? 'تخليص جمركي';

        // 3. Create shipment
        $shipmentId = Database::insert('shipments', [
            'tracking_no'            => $trackingNo,
            'client_id'              => $clientId,
            'quote_id'               => $quote['id'],
            'service_type'           => $quote['service_type'],
            'service_label'          => $serviceLabel,
            'port_id'                => 'dammam_sea',
            'port_name'              => $quote['port_name'] ?: 'ميناء الملك عبد العزيز - الدمام',
            'customs_track'          => 'green',
            'status'                 => 'registered',
            'status_label'           => 'تسجيل الشحنة',
            'current_stage_label'    => 'تم اعتماد عرض السعر وقيد المعاملة',
            'current_stage_note'     => 'تم إنشاء الشحنة بنجاح من طلب عرض السعر ' . $quote['reference_no'],
            'action_required_for_client' => 1,
            'action_required_title'  => 'يرجى تزويدنا بالمستندات الملاحية والفاتورة',
            'action_required_desc'   => 'يسعدنا بدء إجراءات شحنتك، يرجى رفع الفاتورة التجارية وبوليصة الشحن لبدء الفحص المسبق.',
            'assigned_staff_id'      => $user['id'],
            'assigned_agent_name'    => 'عثمان الشهري',
            'assigned_agent_location'=> 'ميداني • رصيف 14',
            'created_at'             => date('Y-m-d H:i:s')
        ]);

        // 4. Update quote
        Database::update('quotes', [
            'status'                => 'converted',
            'converted_shipment_id' => $shipmentId,
            'admin_notes'           => "تم التحويل بنجاح للشحنة {$trackingNo} بواسطة {$user['name']} في " . date('Y-m-d H:i:s'),
            'updated_at'            => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $quote['id']]);

        // 5. Default docs
        $defaultDocs = [
            ['name' => 'الفاتورة التجارية (Commercial Invoice)', 'type' => 'invoice'],
            ['name' => 'بوليصة الشحن (Bill of Lading)', 'type' => 'bl'],
            ['name' => 'شهادة المنشأ (Certificate of Origin)', 'type' => 'coo']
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

        // 5.1 If client attached a document with their quote, import it directly into shipment documents!
        if (!empty($quote['attachment_path'])) {
            Database::insert('shipment_documents', [
                'shipment_id'      => $shipmentId,
                'document_name'    => 'بوليصة / فاتورة العميل المرفقة بطلب السعر',
                'document_type'    => 'client_attached_doc',
                'is_required'      => 1,
                'status'           => 'submitted',
                'file_path'        => $quote['attachment_path'],
                'file_name'        => $quote['attachment_name'] ?: 'quote_document.pdf',
                'mime_type'        => 'application/pdf',
                'uploaded_at'      => date('Y-m-d H:i:s'),
                'uploaded_by_type' => 'client',
                'version'          => 1,
                'created_at'       => date('Y-m-d H:i:s')
            ]);
        }

        // 6. Timeline entry
        Database::insert('shipment_timeline', [
            'shipment_id'        => $shipmentId,
            'title'              => "قيد الشحنة من طلب عرض السعر ({$quote['reference_no']})",
            'description'        => "تم اعتماد الطلب وتعيين المخلص الجمركي المسؤول وقيد المعاملة رسمياً.",
            'status_code'        => 'registered',
            'is_client_visible'  => 1,
            'is_internal_note'   => 0,
            'created_by_user_id' => $user['id'],
            'created_at'         => date('Y-m-d H:i:s')
        ]);

        Security::auditLog('quote_converted', 'quote', $quote['id'], "تحويل طلب عرض السعر {$quote['reference_no']} للشحنة {$trackingNo}");
        View::setFlash('success', "تم تحويل طلب عرض السعر بنجاح وقيد الشحنة الجديدة برقم مرجعي: ({$trackingNo})!");
        header('Location: ' . View::url("admin/shipment/{$shipmentId}"));
        exit;
    }

    public function updateStatus(string $id): void {
        $status = Security::clean($_POST['status'] ?? 'new');
        $notes = Security::clean($_POST['admin_notes'] ?? '');
        $reply = Security::clean($_POST['admin_reply'] ?? '');

        $updateData = [
            'status'      => $status,
            'admin_notes' => $notes,
            'updated_at'  => date('Y-m-d H:i:s')
        ];

        if (isset($_POST['admin_reply'])) {
            $updateData['admin_reply'] = $reply;
            if (!empty($reply)) {
                $updateData['reply_date'] = date('Y-m-d H:i:s');
                $updateData['is_client_read'] = 0;
            }
        }

        Database::update('quotes', $updateData, 'id = :id', ['id' => (int)$id]);

        $quote = Database::fetch("SELECT * FROM quotes WHERE id = :id LIMIT 1", ['id' => (int)$id]);

        // Dispatch client notification if reply is provided
        if (!empty($reply) && $quote) {
            \Madar\NotificationService::notifyQuoteReply([
                'quote_id'     => $quote['id'],
                'reference_no' => $quote['reference_no'],
                'client_id'    => $quote['client_id'] ?? null,
                'phone'        => $quote['phone'],
                'title'        => "رد جديد من إدارة مدار الأرض على طلبك رقم {$quote['reference_no']}",
                'message'      => $reply
            ]);
        }

        // If converted to shipment, also sync stage note & timeline
        if (!empty($quote['converted_shipment_id']) && !empty($reply)) {
            Database::update('shipments', [
                'current_stage_note' => $reply,
                'updated_at'         => date('Y-m-d H:i:s')
            ], 'id = :sid', ['sid' => $quote['converted_shipment_id']]);

            Database::insert('shipment_timeline', [
                'shipment_id'        => $quote['converted_shipment_id'],
                'title'              => 'تحديث ورد من إدارة مدار الأرض',
                'description'        => $reply,
                'status_code'        => $status,
                'is_client_visible'  => 1,
                'is_internal_note'   => 0,
                'created_by_user_id' => Auth::id() ?: 1,
                'created_at'         => date('Y-m-d H:i:s')
            ]);
        }

        Security::auditLog('quote_status_updated', 'quote', (int)$id, "تحديث حالة ورد طلب السعر إلى {$status}");
        View::setFlash('success', 'تم حفظ الرد وتحديث حالة المعاملة بنجاح، وظهرت التحديثات في لوحة العميل.');
        header('Location: ' . View::url("admin/quote/{$id}"));
        exit;
    }

    public function downloadAttachment(string $id): void {
        $quote = Database::fetch("SELECT * FROM quotes WHERE id = :id LIMIT 1", ['id' => (int)$id]);
        if (!$quote || empty($quote['attachment_path'])) {
            http_response_code(404);
            die('المستند المرفق غير موجود.');
        }

        $docDir = $this->config['storage']['documents_path'] ?? (APP_PATH . '/storage/documents');
        $cleanName = basename($quote['attachment_path']);
        $candidates = [
            $docDir . '/' . $cleanName,
            APP_PATH . '/storage/documents/' . $cleanName,
            APP_PATH . '/storage/uploads/quotes/' . $cleanName,
            APP_PATH . '/storage/' . $quote['attachment_path']
        ];
        $fullPath = null;
        foreach ($candidates as $cand) {
            if (!empty($cand) && file_exists($cand)) {
                $fullPath = $cand;
                break;
            }
        }

        if (!$fullPath) {
            http_response_code(404);
            die('الملف غير موجود على السيرفر.');
        }

        $mime = mime_content_type($fullPath) ?: 'application/pdf';
        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . ($quote['attachment_name'] ?: 'quote_document.pdf') . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }
}
