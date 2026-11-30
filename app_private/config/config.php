<?php
/**
 * مؤسسة مدار الأرض للتخليص الجمركي
 * Active Configuration File
 */

$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', 'localhost']) || php_sapi_name() === 'cli';

// Choose database driver: If environment specifies DB_CONNECTION use it;
// Otherwise if MySQL host/name is provided via getenv use mysql, else fallback to sqlite for seamless local testing
$dbDriver = getenv('DB_CONNECTION');
if (!$dbDriver) {
    $dbDriver = getenv('DB_NAME') ? 'mysql' : ($isLocal ? 'sqlite' : 'mysql');
}

$detectedHost = (!empty($_SERVER['HTTP_HOST'])) ? ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : 'http://localhost:8080';

return [
    'app_name' => 'مؤسسة مدار الأرض للتخليص الجمركي',
    'app_env'  => getenv('APP_ENV') ?: ($isLocal ? 'development' : 'production'),
    'app_url'  => getenv('APP_URL') ?: $detectedHost,
    'app_key'  => getenv('APP_KEY') ?: 'MadarAlArd_SecretKey_98421_ProductionReady2026',

    'database' => [
        'driver'    => $dbDriver,
        'host'      => getenv('DB_HOST') ?: 'localhost',
        'port'      => (int)(getenv('DB_PORT') ?: 3306),
        'database'  => getenv('DB_NAME') ?: ($dbDriver === 'sqlite' ? dirname(__DIR__) . '/storage/database.sqlite' : 'u363963266_mdaralard'),
        'username'  => getenv('DB_USER') ?: ($dbDriver === 'sqlite' ? 'root' : 'u363963266_mdaralard'),
        'password'  => getenv('DB_PASSWORD') ?: ($dbDriver === 'sqlite' ? '' : 'Mdaralard21'),
        'charset'   => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],

    'storage' => [
        'base_path'      => dirname(__DIR__) . '/storage',
        'documents_path' => dirname(__DIR__) . '/storage/documents',
        'logs_path'      => dirname(__DIR__) . '/storage/logs',
        'max_file_size'  => 10 * 1024 * 1024, // 10 MB
        'allowed_extensions' => ['pdf', 'jpg', 'jpeg', 'png'],
        'allowed_mimes'  => [
            'application/pdf',
            'image/jpeg',
            'image/png'
        ],
    ],

    'sms' => [
        'driver'      => getenv('SMS_DRIVER') ?: 'mock', // mock mode logs OTP to session/log for easy testing
        'sender_name' => getenv('SMS_SENDER') ?: 'MADAR-ALARD',
        'api_key'     => getenv('SMS_API_KEY') ?: '',
        'otp_expiry'  => 300, // 5 minutes
        'max_attempts'=> 3,
    ],

    'security' => [
        'setup_key'       => getenv('SETUP_KEY') ?: 'MadarSetupKey2026SecureInitialSetup',
        'setup_completed' => file_exists(dirname(__DIR__) . '/storage/installed.lock'),
        'session_lifetime'=> 7200,
    ]
];
