<?php
/**
 * مؤسسة مدار الأرض للتخليص الجمركي
 * Example Configuration File (بدون أسرار - للاستخدام كنموذج)
 * Copy to config.php and fill in your actual hostinger credentials.
 */

return [
    // ------------------------------------------------------------------------
    // إعدادات التطبيق العامة
    // ------------------------------------------------------------------------
    'app_name' => 'مؤسسة مدار الأرض للتخليص الجمركي',
    'app_env'  => getenv('APP_ENV') ?: 'production', // 'development' or 'production'
    'app_url'  => getenv('APP_URL') ?: 'https://madar-alard.sa',
    'app_key'  => getenv('APP_KEY') ?: 'base64:MadarAlArdSecretKeyChangeMeInProduction2026',

    // ------------------------------------------------------------------------
    // إعدادات قاعدة البيانات (Hostinger MySQL / MariaDB)
    // ------------------------------------------------------------------------
    'database' => [
        'driver'    => getenv('DB_CONNECTION') ?: 'mysql', // 'mysql' أو 'sqlite' للاختبار المحلي
        'host'      => getenv('DB_HOST') ?: 'localhost', // عنوان خادم قاعدة البيانات في hPanel (غالباً localhost)
        'port'      => getenv('DB_PORT') ?: 3306,
        'database'  => getenv('DB_NAME') ?: 'u123456789_madar', // اسم القاعدة المنشأة في hPanel
        'username'  => getenv('DB_USER') ?: 'u123456789_admin', // اسم مستخدم القاعدة
        'password'  => getenv('DB_PASSWORD') ?: 'YourStrongDbPasswordHere', // كلمة مرور القاعدة
        'charset'   => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],

    // ------------------------------------------------------------------------
    // مسار المستندات والملفات الخاصة (خارج public_html لحماية خصوصية العملاء)
    // ------------------------------------------------------------------------
    'storage' => [
        'base_path'      => dirname(__DIR__) . '/storage',
        'documents_path' => dirname(__DIR__) . '/storage/documents',
        'logs_path'      => dirname(__DIR__) . '/storage/logs',
        'max_file_size'  => 10 * 1024 * 1024, // 10 ميجابايت كحد أقصى لكل ملف
        'allowed_extensions' => ['pdf', 'jpg', 'jpeg', 'png'],
        'allowed_mimes'  => [
            'application/pdf',
            'image/jpeg',
            'image/png'
        ],
    ],

    // ------------------------------------------------------------------------
    // إعدادات رسائل التحقق SMS (OTP)
    // ------------------------------------------------------------------------
    'sms' => [
        'driver'      => getenv('SMS_DRIVER') ?: 'mock', // 'mock' للوضع التجريبي أو 'unifonic', 'taqnyat' للإنتاج
        'sender_name' => getenv('SMS_SENDER') ?: 'MADAR-ALARD',
        'api_key'     => getenv('SMS_API_KEY') ?: '',
        'otp_expiry'  => 300, // صلاحية الرمز بالثواني (5 دقائق)
        'max_attempts'=> 3,   // أقصى عدد محاولات إدخال الرمز
    ],

    // ------------------------------------------------------------------------
    // إعداد الأمان والتثبيت الأولي
    // ------------------------------------------------------------------------
    'security' => [
        'setup_key'       => getenv('SETUP_KEY') ?: 'MadarSetupKey2026SecureInitialSetup',
        'setup_completed' => true, // يتم قفله بعد التهيئة الأولى
        'session_lifetime'=> 7200, // ساعتان للجلسة
    ]
];
