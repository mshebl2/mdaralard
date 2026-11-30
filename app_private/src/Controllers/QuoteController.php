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
        $prefillPort     = Security::clean($_GET['port'] ?? '');
        $quoteReference  = Security::clean($_GET['success'] ?? '');
        $quoteSubmitted  = !empty($quoteReference);

        $formData = $_SESSION['quote_form_data'] ?? [];
        unset($_SESSION['quote_form_data']);

        View::render('quote', [
            'pageTitle'       => View::lang() === 'en' ? 'Contact Us & Request a Quote | Madar Alard Customs Clearance' : 'تواصل معنا وطلب عرض سعر | مؤسسة مدار الأرض للتخليص الجمركي',
            'metaDescription' => View::lang() === 'en' ? 'Request an instant quote for your customs clearance across Saudi seaports, airports, and border crossings with free pre-arrival audit.' : 'اطلب عرض سعر فوري لتخليص شحنتك الجمركية عبر موانئ ومطارات ومنافذ المملكة. استجابة سريعة وتدقيق مسبق مجاني.',
            'selectedService' => $selectedService,
            'prefillPort'     => $prefillPort,
            'quoteSubmitted'  => $quoteSubmitted,
            'quoteReference'  => $quoteReference,
            'formData'        => $formData
        ], 'main');
    }

    public function store(): void {
        // Robust parameter retrieval supporting both snake_case and camelCase field names
        $name     = Security::clean($_POST['client_name'] ?? $_POST['fullName'] ?? '');
        $company  = Security::clean($_POST['company_name'] ?? $_POST['companyName'] ?? '');
        $phone    = Security::clean($_POST['phone'] ?? '');
        $email    = Security::clean($_POST['email'] ?? '');
        $service  = Security::clean($_POST['service_type'] ?? $_POST['serviceType'] ?? 'sea_import');
        $port     = Security::clean($_POST['port_name'] ?? $_POST['customsPort'] ?? '');
        $details  = Security::clean($_POST['shipment_details'] ?? $_POST['shipmentDetails'] ?? '');
        $isAjax   = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        $errors = [];
        if (mb_strlen($name) < 2) {
            $errors[] = 'يرجى إدخال اسم العميل أو اسم مسؤول الشحنة بشكل صحيح.';
        }

        // Phone normalization: support Saudi format 05xxxxxxxx, 5xxxxxxxx, 9665xxxxxxxx, or valid 8-15 digit international numbers
        $normalizedPhone = SmsService::normalizeSaudiPhone($phone);
        if (!$normalizedPhone) {
            $cleanDigits = preg_replace('/[^0-9]/', '', $phone);
            if (strlen($cleanDigits) >= 8 && strlen($cleanDigits) <= 15) {
                $normalizedPhone = $cleanDigits;
            } else {
                $errors[] = 'يرجى إدخال رقم جوال صحيح للتواصل يبدأ بـ 05 (مثال: 0501234567).';
            }
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'البريد الإلكتروني المدخل غير صالح.';
        }

        if (mb_strlen($details) < 3) {
            $errors[] = 'يرجى كتابة تفاصيل ونوع البضاعة أو الشحنة بشكل أوضح لمساعدتنا في احتساب التكاليف بدقة.';
        }

        // Handle optional document upload (تفاصيل الشحنة / بوليصة الشحن / الفاتورة)
        $attachmentPath = null;
        $attachmentName = null;
        $uploadFile = null;

        if (isset($_FILES['quote_document']) && $_FILES['quote_document']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadFile = $_FILES['quote_document'];
        } elseif (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadFile = $_FILES['attachment'];
        }

        if ($uploadFile) {
            $ext = strtolower(pathinfo($uploadFile['name'] ?? '', PATHINFO_EXTENSION));
            $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!in_array($ext, $allowedExts)) {
                $errors[] = 'نوع الملف المرفق غير صالح. يُسمح بملفات PDF أو المستندات المصورة (JPG, PNG) فقط.';
            } else {
                try {
                    $uploadResult = Security::validateAndStoreUpload($uploadFile, $this->config);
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
            $_SESSION['quote_form_data'] = [
                'fullName'        => $name,
                'companyName'     => $company,
                'phone'           => $phone,
                'email'           => $email,
                'serviceType'     => $service,
                'customsPort'     => $port,
                'shipmentDetails' => $details
            ];
            View::setFlash('error', implode('<br>', $errors));
            header('Location: ' . View::url('quote#quote-form'));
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

        $successMsg = "تم استلام طلبك بنجاح! رقمك المرجعي للمتابعة: {$refNo}. سيتواصل معك أحد أخصائيي الجمارك لدينا خلال وقت وجيز لدراسة الشحنة.";

        if ($isAjax) {
            View::json([
                'success'      => true,
                'reference_no' => $refNo,
                'message'      => $successMsg
            ]);
        }

        // Store submitted info in session
        $_SESSION['last_quote_submitted'] = [
            'ref'   => $refNo,
            'name'  => $name,
            'phone' => SmsService::formatDisplayPhone($normalizedPhone)
        ];

        View::setFlash('success', $successMsg);
        header('Location: ' . View::url('quote?success=' . urlencode($refNo) . '#quote-form'));
        exit;
    }
}
