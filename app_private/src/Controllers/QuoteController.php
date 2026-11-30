<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;
use Madar\SmsService;

class QuoteController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        $selectedService = Security::clean($_GET['service'] ?? 'sea_import');
        $prefillPort = Security::clean($_GET['port'] ?? '');

        View::render('quote', [
            'pageTitle'       => View::lang() === 'en' ? 'Contact Us & Request a Quote | Madar Alard Customs Clearance' : 'تواصل معنا وطلب عرض سعر | مؤسسة مدار الأرض للتخليص الجمركي',
            'metaDescription' => View::lang() === 'en' ? 'Request an instant quote for your customs clearance across Saudi seaports, airports, and border crossings with free pre-arrival audit.' : 'اطلب عرض سعر فوري لتخليص شحنتك الجمركية عبر موانئ ومطارات ومنافذ المملكة. استجابة سريعة وتدقيق مسبق مجاني.',
            'selectedService' => $selectedService,
            'prefillPort'     => $prefillPort
        ], 'main');
    }

    public function store(): void {
        $name     = Security::clean($_POST['client_name'] ?? '');
        $company  = Security::clean($_POST['company_name'] ?? '');
        $phone    = Security::clean($_POST['phone'] ?? '');
        $email    = Security::clean($_POST['email'] ?? '');
        $service  = Security::clean($_POST['service_type'] ?? 'sea_import');
        $port     = Security::clean($_POST['port_name'] ?? '');
        $details  = Security::clean($_POST['shipment_details'] ?? '');
        $isAjax   = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        $errors = [];
        if (mb_strlen($name) < 3) {
            $errors[] = 'يرجى إدخال اسم العميل بشكل صحيح (3 أحرف على الأقل).';
        }

        $normalizedPhone = SmsService::normalizeSaudiPhone($phone);
        if (!$normalizedPhone) {
            $errors[] = 'يرجى إدخال رقم جوال سعودي صحيح يبدأ بـ 05 (مثال: 0501234567).';
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'البريد الإلكتروني المدخل غير صالح.';
        }

        if (mb_strlen($details) < 5) {
            $errors[] = 'يرجى كتابة تفاصيل ونوع البضاعة أو الشحنة بشكل أوضح.';
        }

        // Handle optional document upload (تفاصيل الشحنة / بوليصة الشحن / الفاتورة)
        $attachmentPath = null;
        $attachmentName = null;
        if (isset($_FILES['quote_document']) && $_FILES['quote_document']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['quote_document'];
            $ext = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
            $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!in_array($ext, $allowedExts)) {
                $errors[] = 'نوع الملف المرفق غير صالح. يُسمح بملفات PDF أو المستندات المصورة (JPG, PNG) فقط.';
            } else {
                try {
                    $uploadResult = Security::validateAndStoreUpload($file, $this->config);
                    $attachmentPath = $uploadResult['file_path'];
                    $attachmentName = $uploadResult['file_name'];
                } catch (\Throwable $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }

        if (!empty($errors)) {
            if ($isAjax) {
                View::json(['success' => false, 'message' => implode('<br>', $errors)], 422);
            }
            View::setFlash('error', implode('<br>', $errors));
            header('Location: ' . View::url('quote'));
            exit;
        }

        // Generate unique reference number e.g. RFQ-2026-0045
        $count = (int)(Database::fetch("SELECT COUNT(*) as cnt FROM `quotes`")['cnt'] ?? 0) + 1;
        $refNo = 'RFQ-' . date('Y') . '-' . str_pad((string)$count, 4, '0', STR_PAD_LEFT);

        // Check uniqueness
        while (Database::fetch("SELECT id FROM `quotes` WHERE `reference_no` = :ref", ['ref' => $refNo])) {
            $count++;
            $refNo = 'RFQ-' . date('Y') . '-' . str_pad((string)$count, 4, '0', STR_PAD_LEFT);
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        // Ensure client profile exists so client can view/track immediately in portal
        $client = Database::fetch("SELECT id FROM `clients` WHERE `phone` = :p LIMIT 1", ['p' => $normalizedPhone]);
        if (!$client) {
            Database::insert('clients', [
                'name'         => $name,
                'company_name' => $company ?: null,
                'phone'        => $normalizedPhone,
                'email'        => $email ?: null,
                'created_at'   => date('Y-m-d H:i:s')
            ]);
        }

        $quoteId = Database::insert('quotes', [
            'reference_no'     => $refNo,
            'client_name'      => $name,
            'company_name'     => $company,
            'phone'            => $normalizedPhone,
            'email'            => $email ?: null,
            'service_type'     => $service,
            'port_name'        => $port ?: 'كافة المنافذ المعتمدة',
            'shipment_details' => $details,
            'attachment_path'  => $attachmentPath,
            'attachment_name'  => $attachmentName,
            'status'           => 'new',
            'ip_address'       => $ip,
            'created_at'       => date('Y-m-d H:i:s')
        ]);

        Security::auditLog('quote_submitted', 'quote', $quoteId, "طلب عرض سعر جديد برقم مرجعي: {$refNo}");

        $successMsg = "تم استلام طلبك بنجاح! رقمك المرجعي للمتابعة: {$refNo}. سيتواصل معك أحد أخصائيي الجمارك لدينا خلال وقت وجيز.";

        if ($isAjax) {
            View::json([
                'success'      => true,
                'reference_no' => $refNo,
                'message'      => $successMsg
            ]);
        }

        // Store submitted info in session to show confirmation modal on page
        $_SESSION['last_quote_submitted'] = [
            'ref'   => $refNo,
            'name'  => $name,
            'phone' => SmsService::formatDisplayPhone($normalizedPhone)
        ];

        View::setFlash('success', $successMsg);
        header('Location: ' . View::url('quote?success=' . urlencode($refNo)));
        exit;
    }
}
