<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;
use Madar\Auth;
use Madar\SmsService;

class ClientPortalController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function loginForm(): void {
        if (Auth::isClient()) {
            header('Location: ' . View::url('portal/shipments'));
            exit;
        }

        View::render('portal.login', [
            'pageTitle'       => 'بوابة العميل - متابعة الشحنات الجمركية | مدار الأرض',
            'metaDescription' => 'أدخل رقم الجوال ورقم الشحنة أو البوليصة للاطلاع المباشر على تفاصيل الشحنة والمستندات بدون أي رموز تحقق.'
        ], 'portal');
    }

    /**
     * Direct Client Login using Phone Number & Shipment / B/L Reference (No SMS OTP required)
     */
    public function login(): void {
        $phone = Security::clean($_POST['phone'] ?? '');
        $ref = Security::clean($_POST['shipment_ref'] ?? $_POST['tracking_no'] ?? '');
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if (empty($phone)) {
            $msg = 'يرجى إدخال رقم الجوال المسجل في المعاملة.';
            if ($isAjax) View::json(['success' => false, 'message' => $msg], 422);
            View::setFlash('error', $msg);
            header('Location: ' . View::url('portal'));
            exit;
        }

        $normalized = SmsService::normalizeSaudiPhone($phone) ?: $phone;
        $localPhone = preg_replace('/^966/', '0', $normalized);
        $intlPhone = preg_replace('/^0/', '966', $normalized);

        // 1. If shipment reference is provided, authenticate directly and redirect to that shipment
        if (!empty($ref)) {
            $shipment = Database::fetch(
                "SELECT s.*, c.id as client_id, c.name as client_name, c.phone as client_phone 
                 FROM `shipments` s 
                 JOIN `clients` c ON c.id = s.client_id 
                 WHERE (s.tracking_no = :ref1 OR s.bl_number = :ref2 OR s.customs_declaration_no = :ref3)
                   AND (c.phone = :p1 OR c.phone = :p2 OR c.phone = :p3 OR c.phone LIKE :p4)
                 LIMIT 1",
                [
                    'ref1' => $ref,
                    'ref2' => $ref,
                    'ref3' => $ref,
                    'p1'   => $normalized,
                    'p2'   => $localPhone,
                    'p3'   => $intlPhone,
                    'p4'   => '%' . substr($localPhone, -8)
                ]
            );

            if ($shipment) {
                $client = Database::fetch("SELECT * FROM `clients` WHERE `id` = :id LIMIT 1", ['id' => $shipment['client_id']]);
                Auth::clientLogin($client);
                View::setFlash('success', "مرحباً بك {$client['name']}. تم فتح تفاصيل الشحنة رقم {$shipment['tracking_no']} مباشرة.");
                
                if ($isAjax) {
                    View::json(['success' => true, 'redirect' => View::url('portal/shipment/' . $shipment['tracking_no'])]);
                }
                header('Location: ' . View::url('portal/shipment/' . $shipment['tracking_no']));
                exit;
            }

            // Check if quote/transaction exists for this reference
            $quote = Database::fetch(
                "SELECT * FROM `quotes` 
                 WHERE (reference_no = :ref1 OR reference_no LIKE :ref2)
                   AND (phone = :p1 OR phone = :p2 OR phone = :p3 OR phone LIKE :p4)
                 LIMIT 1",
                [
                    'ref1' => $ref,
                    'ref2' => '%' . $ref,
                    'p1'   => $normalized,
                    'p2'   => $localPhone,
                    'p3'   => $intlPhone,
                    'p4'   => '%' . substr($localPhone, -8)
                ]
            );

            if ($quote) {
                $client = Database::fetch(
                    "SELECT * FROM `clients` WHERE `phone` = :p1 OR `phone` = :p2 OR `phone` = :p3 OR `phone` LIKE :p4 LIMIT 1",
                    ['p1' => $normalized, 'p2' => $localPhone, 'p3' => $intlPhone, 'p4' => '%' . substr($localPhone, -8)]
                );
                if (!$client) {
                    $cid = Database::insert('clients', [
                        'name'         => $quote['client_name'] ?: 'عميل مدار الأرض',
                        'company_name' => $quote['company_name'] ?? null,
                        'phone'        => $quote['phone'],
                        'email'        => $quote['email'] ?? null,
                        'created_at'   => date('Y-m-d H:i:s')
                    ]);
                    $client = Database::fetch("SELECT * FROM `clients` WHERE `id` = :id LIMIT 1", ['id' => $cid]);
                }
                Auth::clientLogin($client);
                View::setFlash('success', "مرحباً بك {$client['name']}. تم فتح تفاصيل معاملتك رقم {$quote['reference_no']}.");
                
                if ($isAjax) {
                    View::json(['success' => true, 'redirect' => View::url('portal/shipments')]);
                }
                header('Location: ' . View::url('portal/shipments'));
                exit;
            }

            // Check if shipment exists but phone mismatch
            $existsShipment = Database::fetch(
                "SELECT s.*, c.phone as client_phone FROM `shipments` s JOIN `clients` c ON c.id = s.client_id 
                 WHERE s.tracking_no = :r OR s.bl_number = :r OR s.customs_declaration_no = :r LIMIT 1",
                ['r' => $ref]
            );

            if ($existsShipment) {
                $msg = 'رقم الشحنة صحيح، ولكن رقم الجوال المدخل لا يطابق الرقم المسجل لهذه الشحنة. يرجى إدخال نفس الجوال المعتمد لدى مدار الأرض.';
            } else {
                $msg = 'لم يتم العثور على معاملة أو شحنة تطابق الرقم المدخل (' . htmlspecialchars($ref) . '). يرجى التحقق من الرقم.';
            }

            if ($isAjax) View::json(['success' => false, 'message' => $msg], 404);
            View::setFlash('error', $msg);
            header('Location: ' . View::url('portal'));
            exit;
        }

        // 2. If no shipment ref was provided, lookup client by phone and redirect to full shipments list
        $client = Database::fetch(
            "SELECT * FROM `clients` WHERE `phone` = :p1 OR `phone` = :p2 OR `phone` = :p3 OR `phone` LIKE :p4 LIMIT 1",
            [
                'p1' => $normalized, 
                'p2' => $localPhone, 
                'p3' => $intlPhone,
                'p4' => '%' . substr($localPhone, -8)
            ]
        );

        if (!$client) {
            $quote = Database::fetch(
                "SELECT * FROM `quotes` WHERE phone = :p1 OR phone = :p2 OR phone = :p3 OR phone LIKE :p4 LIMIT 1",
                ['p1' => $normalized, 'p2' => $localPhone, 'p3' => $intlPhone, 'p4' => '%' . substr($localPhone, -8)]
            );
            if ($quote) {
                $cid = Database::insert('clients', [
                    'name'         => $quote['client_name'] ?: 'عميل مدار الأرض',
                    'company_name' => $quote['company_name'] ?? null,
                    'phone'        => $quote['phone'],
                    'email'        => $quote['email'] ?? null,
                    'created_at'   => date('Y-m-d H:i:s')
                ]);
                $client = Database::fetch("SELECT * FROM `clients` WHERE `id` = :id LIMIT 1", ['id' => $cid]);
            }
        }

        if ($client) {
            Auth::clientLogin($client);
            View::setFlash('success', "مرحباً بك {$client['name']}. تم تسجيل دخولك بنجاح لاستعراض معاملاتك وشحناتك.");
            if ($isAjax) {
                View::json(['success' => true, 'redirect' => View::url('portal/shipments')]);
            }
            header('Location: ' . View::url('portal/shipments'));
            exit;
        }

        $msg = 'رقم الجوال المدخل غير مسجل في أي معاملة أو شحنة حالية. يرجى التأكد من الرقم أو تقديم طلب جديد.';
        if ($isAjax) View::json(['success' => false, 'message' => $msg], 404);
        View::setFlash('error', $msg);
        header('Location: ' . View::url('portal'));
        exit;
    }

    public function sendOtp(): void {
        $phone = Security::clean($_POST['phone'] ?? '');
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        $normalized = SmsService::normalizeSaudiPhone($phone);
        if (!$normalized) {
            $msg = 'يرجى إدخال رقم جوال سعودي صالح يبدأ بـ 05 (مثال: 0501234567).';
            if ($isAjax) View::json(['success' => false, 'message' => $msg], 422);
            View::setFlash('error', $msg);
            header('Location: ' . View::url('portal'));
            exit;
        }

        $result = SmsService::sendOtp($normalized, $this->config);

        if (!$result['success']) {
            if ($isAjax) View::json($result, 429);
            View::setFlash('error', $result['message']);
            header('Location: ' . View::url('portal'));
            exit;
        }

        $_SESSION['pending_otp_phone'] = $normalized;

        $msg = $result['message'];
        if (!empty($result['mock_code'])) {
            $msg .= " [رمز التحقق التجريبي للاختبار السريع: <strong>{$result['mock_code']}</strong>]";
        }

        if ($isAjax) {
            View::json([
                'success'   => true,
                'message'   => $msg,
                'mock_code' => $result['mock_code'] ?? null,
                'phone'     => SmsService::formatDisplayPhone($normalized)
            ]);
        }

        View::setFlash('success', $msg);
        header('Location: ' . View::url('portal'));
        exit;
    }

    public function verifyOtp(): void {
        $phone = $_SESSION['pending_otp_phone'] ?? Security::clean($_POST['phone'] ?? '');
        $code = Security::clean($_POST['code'] ?? '');
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        $result = SmsService::verifyOtp($phone, $code);

        if (!$result['success']) {
            if ($isAjax) View::json($result, 422);
            View::setFlash('error', $result['message']);
            header('Location: ' . View::url('portal'));
            exit;
        }

        // Find or create client record
        $client = Database::fetch("SELECT * FROM `clients` WHERE `phone` = :phone LIMIT 1", ['phone' => $phone]);

        if (!$client) {
            $clientId = Database::insert('clients', [
                'name'         => 'عميل بوابة مدار الأرض',
                'company_name' => null,
                'phone'        => $phone,
                'email'        => null,
                'created_at'   => date('Y-m-d H:i:s')
            ]);
            $client = Database::fetch("SELECT * FROM `clients` WHERE `id` = :id LIMIT 1", ['id' => $clientId]);
        }

        // Set client session
        Auth::clientLogin($client);
        unset($_SESSION['pending_otp_phone'], $_SESSION['last_mock_otp']);

        View::setFlash('success', "مرحباً بك مجدداً {$client['name']}. يمكنك الآن استعراض وتتبع كافة شحناتك.");

        if ($isAjax) {
            View::json(['success' => true, 'redirect' => View::url('portal/shipments')]);
        }

        header('Location: ' . View::url('portal/shipments'));
        exit;
    }

    public function shipments(): void {
        $client = Auth::client();
        $statusFilter = Security::clean($_GET['status'] ?? 'all');
        $search = Security::clean($_GET['q'] ?? '');

        $sql = "SELECT s.*, 
                (SELECT COUNT(*) FROM shipment_documents WHERE shipment_id = s.id AND is_required = 1 AND status = 'missing') as missing_docs,
                (SELECT COUNT(*) FROM shipment_documents WHERE shipment_id = s.id AND is_required = 1) as total_docs,
                (SELECT COUNT(*) FROM shipment_documents WHERE shipment_id = s.id AND is_required = 1 AND status = 'approved') as approved_docs
                FROM `shipments` s
                WHERE s.client_id = :cid";
        $params = ['cid' => $client['id']];

        if ($statusFilter !== 'all' && !empty($statusFilter)) {
            $sql .= " AND s.status = :status";
            $params['status'] = $statusFilter;
        }

        if (!empty($search)) {
            $sql .= " AND (s.tracking_no LIKE :q OR s.bl_number LIKE :q OR s.customs_declaration_no LIKE :q)";
            $params['q'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY s.created_at DESC";
        $shipments = Database::fetchAll($sql, $params);

        // Fetch client quotes/requests including admin replies and attachments
        $clientPhone = $client['phone'] ?? '';
        $normalized = SmsService::normalizeSaudiPhone($clientPhone) ?: $clientPhone;
        $localPhone = preg_replace('/^966/', '0', $normalized);
        $intlPhone = preg_replace('/^0/', '966', $normalized);

        $quotes = Database::fetchAll(
            "SELECT q.* 
             FROM `quotes` q
             WHERE q.phone = :p1 OR q.phone = :p2 OR q.phone = :p3 OR q.phone LIKE :p4 OR (q.email IS NOT NULL AND q.email != '' AND q.email = :email)
             ORDER BY q.created_at DESC",
            [
                'p1'    => $normalized,
                'p2'    => $localPhone,
                'p3'    => $intlPhone,
                'p4'    => '%' . substr($localPhone, -8),
                'email' => $client['email'] ?? '___none___'
            ]
        );

        View::render('portal.shipments', [
            'pageTitle'    => 'معاملاتي وشحناتي المسجلة | بوابة العميل - مدار الأرض',
            'client'       => $client,
            'shipments'    => $shipments,
            'quotes'       => $quotes,
            'statusFilter' => $statusFilter,
            'search'       => $search
        ], 'portal');
    }

    public function showShipment(string $tracking): void {
        $client = Auth::client();

        $shipment = Database::fetch(
            "SELECT s.*, c.name as client_name, c.company_name, c.phone as client_phone
             FROM `shipments` s
             JOIN `clients` c ON c.id = s.client_id
             WHERE s.tracking_no = :tracking LIMIT 1",
            ['tracking' => $tracking]
        );

        if (!$shipment) {
            http_response_code(404);
            View::render('errors.404', ['pageTitle' => 'الشحنة غير موجودة'], 'portal');
            return;
        }

        // Strict Client Authorization Check
        if (!Auth::canAccessShipment($shipment)) {
            http_response_code(403);
            die("<h1>403 غير مصرح</h1><p>ليس لديك صلاحية للاطلاع على تفاصيل هذه الشحنة.</p>");
        }

        // Fetch client-visible timeline ONLY (no internal notes!)
        $timeline = Database::fetchAll(
            "SELECT * FROM `shipment_timeline` 
             WHERE `shipment_id` = :sid AND `is_client_visible` = 1 
             ORDER BY `created_at` DESC",
            ['sid' => $shipment['id']]
        );

        // Fetch documents
        $documents = Database::fetchAll(
            "SELECT * FROM `shipment_documents` 
             WHERE `shipment_id` = :sid 
             ORDER BY `is_required` DESC, `id` ASC",
            ['sid' => $shipment['id']]
        );

        View::render('portal.shipment-detail', [
            'pageTitle'    => "تفاصيل الشحنة {$shipment['tracking_no']} | بوابة العميل",
            'client'       => $client,
            'shipment'     => $shipment,
            'timeline'     => $timeline,
            'documents'    => $documents
        ], 'portal');
    }

    public function uploadDocument(string $tracking): void {
        $client = Auth::client();

        $shipment = Database::fetch(
            "SELECT * FROM `shipments` WHERE `tracking_no` = :tracking LIMIT 1",
            ['tracking' => $tracking]
        );

        if (!$shipment || !Auth::canAccessShipment($shipment)) {
            http_response_code(403);
            die("غير مصرح بالرفع لهذه الشحنة.");
        }

        $docId = !empty($_POST['document_id']) ? (int)$_POST['document_id'] : null;
        $docName = Security::clean($_POST['document_name'] ?? 'مستند إضافي من العميل');
        $docType = Security::clean($_POST['document_type'] ?? 'general');

        if (empty($_FILES['document_file'])) {
            View::setFlash('error', 'يرجى اختيار ملف صالح للرفع.');
            header("Location: " . View::url("portal/shipment/{$tracking}"));
            exit;
        }

        try {
            $stored = Security::validateAndStoreUpload($_FILES['document_file'], $this->config);

            if ($docId) {
                // Update existing required document
                $doc = Database::fetch("SELECT * FROM `shipment_documents` WHERE `id` = :id AND `shipment_id` = :sid", [
                    'id'  => $docId,
                    'sid' => $shipment['id']
                ]);

                if ($doc) {
                    // Record in history
                    Database::insert('document_history', [
                        'shipment_document_id' => $doc['id'],
                        'file_path'            => $stored['file_path'],
                        'file_name'            => $stored['file_name'],
                        'file_size'            => $stored['file_size'],
                        'mime_type'            => $stored['mime_type'],
                        'version'              => (int)$doc['version'] + 1,
                        'uploaded_by_type'     => 'client',
                        'uploaded_by_id'       => $client['id'],
                        'created_at'           => date('Y-m-d H:i:s')
                    ]);

                    // Update document
                    Database::update('shipment_documents', [
                        'file_path'        => $stored['file_path'],
                        'file_name'        => $stored['file_name'],
                        'file_size'        => $stored['file_size'],
                        'mime_type'        => $stored['mime_type'],
                        'status'           => 'submitted',
                        'rejection_reason' => null,
                        'uploaded_at'      => date('Y-m-d H:i:s'),
                        'uploaded_by_type' => 'client',
                        'version'          => (int)$doc['version'] + 1
                    ], 'id = :id', ['id' => $doc['id']]);

                    $docName = $doc['document_name'];
                }
            } else {
                // Insert new document
                $newDocId = Database::insert('shipment_documents', [
                    'shipment_id'      => $shipment['id'],
                    'document_name'    => $docName,
                    'document_type'    => $docType,
                    'is_required'      => 0,
                    'status'           => 'submitted',
                    'rejection_reason' => null,
                    'file_path'        => $stored['file_path'],
                    'file_name'        => $stored['file_name'],
                    'file_size'        => $stored['file_size'],
                    'mime_type'        => $stored['mime_type'],
                    'uploaded_at'      => date('Y-m-d H:i:s'),
                    'uploaded_by_type' => 'client',
                    'version'          => 1,
                    'created_at'       => date('Y-m-d H:i:s')
                ]);

                Database::insert('document_history', [
                    'shipment_document_id' => $newDocId,
                    'file_path'            => $stored['file_path'],
                    'file_name'            => $stored['file_name'],
                    'file_size'            => $stored['file_size'],
                    'mime_type'            => $stored['mime_type'],
                    'version'              => 1,
                    'uploaded_by_type'     => 'client',
                    'uploaded_by_id'       => $client['id'],
                    'created_at'           => date('Y-m-d H:i:s')
                ]);
            }

            // Add client-visible timeline entry
            Database::insert('shipment_timeline', [
                'shipment_id'        => $shipment['id'],
                'title'              => "تم رفع مستند: {$docName}",
                'description'        => "قام العميل برفع الملف ({$stored['file_name']})، المعاملة قيد تدقيق المخلص الجمركي.",
                'status_code'        => 'doc_uploaded',
                'is_client_visible'  => 1,
                'is_internal_note'   => 0,
                'created_by_user_id' => null,
                'created_at'         => date('Y-m-d H:i:s')
            ]);

            Security::auditLog('document_uploaded', 'shipment_document', $docId ?? null, "رفع مستند {$docName} للشحنة {$tracking}");

            View::setFlash('success', "تم رفع الملف ({$stored['file_name']}) بنجاح! سيقوم فريق مدار الأرض بالتدقيق المباشر.");
        } catch (\Throwable $e) {
            View::setFlash('error', "فشل الرفع: " . $e->getMessage());
        }

        header("Location: " . View::url("portal/shipment/{$tracking}"));
        exit;
    }

    public function downloadDocument(string $id): void {
        $doc = Database::fetch("SELECT * FROM `shipment_documents` WHERE `id` = :id LIMIT 1", ['id' => (int)$id]);
        if (!$doc || empty($doc['file_path'])) {
            http_response_code(404);
            die("المستند المطلوب غير موجود.");
        }

        $shipment = Database::fetch("SELECT * FROM `shipments` WHERE `id` = :sid LIMIT 1", ['sid' => $doc['shipment_id']]);
        if (!$shipment || !Auth::canAccessShipment($shipment)) {
            http_response_code(403);
            die("غير مصرح بتنزيل هذا المستند.");
        }

        $baseStorage = $this->config['storage']['documents_path'];
        $cleanRelPath = str_replace(['..', '/', '\\'], '', basename($doc['file_path']));
        $fullPath = $baseStorage . '/' . $cleanRelPath;

        if (!file_exists($fullPath)) {
            http_response_code(404);
            die("الملف الفعلي غير متوفر على وحدة التخزين الآمنة.");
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

    public function downloadQuoteAttachment(string $id): void {
        $client = Auth::client();
        $quote = Database::fetch("SELECT * FROM `quotes` WHERE `id` = :id LIMIT 1", ['id' => (int)$id]);
        if (!$quote || empty($quote['attachment_path'])) {
            http_response_code(404);
            die("المرفق غير موجود.");
        }

        $clientPhone = $client['phone'] ?? '';
        $normalized = SmsService::normalizeSaudiPhone($clientPhone) ?: $clientPhone;
        $localPhone = preg_replace('/^966/', '0', $normalized);
        $qPhone = SmsService::normalizeSaudiPhone($quote['phone']) ?: $quote['phone'];
        $qLocal = preg_replace('/^966/', '0', $qPhone);

        if ($localPhone !== $qLocal && ($quote['email'] ?? '') !== ($client['email'] ?? '___none___')) {
            http_response_code(403);
            die("غير مصرح بالوصول لهذا المرفق.");
        }

        $cleanName = basename($quote['attachment_path']);
        $candidates = [
            APP_PATH . '/storage/documents/' . $cleanName,
            APP_PATH . '/storage/uploads/quotes/' . $cleanName,
            ($this->config['storage']['documents_path'] ?? '') . '/' . $cleanName,
            APP_PATH . '/storage/' . $quote['attachment_path']
        ];
        $filePath = null;
        foreach ($candidates as $cand) {
            if (!empty($cand) && file_exists($cand)) {
                $filePath = $cand;
                break;
            }
        }
        if (!$filePath) {
            http_response_code(404);
            die("الملف الفعلي غير متوفر على السيرفر.");
        }

        $mime = mime_content_type($filePath) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . basename($quote['attachment_path']) . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    public function logout(): void {
        Auth::clientLogout();
        View::setFlash('info', 'تم تسجيل الخروج بنجاح.');
        header('Location: ' . View::url());
        exit;
    }

    /**
     * AJAX endpoint to mark notification as read
     */
    public function markNotificationRead(): void {
        $id = Security::clean($_POST['id'] ?? '');
        $all = !empty($_POST['all']);

        if ($all) {
            \Madar\NotificationService::markAllAsRead();
            View::json(['success' => true, 'message' => 'تم تحديد كافة الإشعارات كمقروءة']);
        }

        if (!empty($id)) {
            \Madar\NotificationService::markAsRead($id);
            View::json(['success' => true]);
        }

        View::json(['success' => false, 'message' => 'معرف الإشعار غير صحيح'], 400);
    }

    /**
     * AJAX endpoint to fetch latest notifications list & count
     */
    public function notificationsJson(): void {
        $list = \Madar\NotificationService::getClientNotifications();
        $unread = \Madar\NotificationService::getUnreadCount();

        View::json([
            'success' => true,
            'unread'  => $unread,
            'items'   => $list
        ]);
    }
}
