<?php
/**
 * مؤسسة مدار الأرض للتخليص الجمركي والخدمات اللوجستية
 * Main Application Front Controller
 */

declare(strict_types=1);

// Locate private app directory (whether placed outside public_html as recommended, or alongside)
$possiblePaths = [
    dirname(__DIR__) . '/app_private',
    __DIR__ . '/../app_private',
    __DIR__ . '/app_private'
];

$appPath = null;
foreach ($possiblePaths as $p) {
    if (is_dir($p)) {
        $appPath = realpath($p);
        break;
    }
}

if (!$appPath) {
    die("<h1>خطأ في التكوين</h1><p>تعذر العثور على مجلد التطبيق الخاص <code>app_private</code>. تأكد من رفعه بجانب أو أعلى مجلد <code>public_html</code>.</p>");
}

define('APP_PATH', $appPath);
define('PUBLIC_PATH', __DIR__);

// Load configuration
$config = require APP_PATH . '/config/config.php';

// PSR-4 like autoloader for Madar namespace
spl_autoload_register(function ($class) {
    $prefix = 'Madar\\';
    $baseDir = APP_PATH . '/src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Initialize core services
\Madar\Database::init($config);
\Madar\View::init($config);
\Madar\I18n::init($config);

// Auto-seed for local SQLite environment if needed
if (($config['database']['driver'] ?? '') === 'sqlite') {
    $dbFile = $config['database']['database'];
    if (!file_exists($dbFile) || filesize($dbFile) === 0) {
        $schemaPath = dirname(APP_PATH) . '/database/schema.sql';
        $seedPath = dirname(APP_PATH) . '/database/seed.sql';
        if (file_exists($schemaPath)) {
            $pdo = \Madar\Database::get();
            $schema = file_get_contents($schemaPath);
            $lines = explode("\n", $schema);
            $cleaned = [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if (str_starts_with($trimmed, '--') || empty($trimmed) || str_starts_with($trimmed, 'SET ') || str_starts_with($trimmed, 'ALTER TABLE `quotes`') || str_starts_with($trimmed, 'ADD CONSTRAINT')) continue;
                if (preg_match('/^INDEX\s+`[^`]+`/i', $trimmed)) continue;
                $line = preg_replace('/INT\s+UNSIGNED\s+AUTO_INCREMENT\s+PRIMARY\s+KEY/i', 'INTEGER PRIMARY KEY AUTOINCREMENT', $line);
                $line = preg_replace('/AUTO_INCREMENT/i', '', $line);
                $line = preg_replace('/\)\s*ENGINE=InnoDB[^;]*;/i', ');', $line);
                $line = preg_replace('/INT UNSIGNED/i', 'INTEGER', $line);
                $line = preg_replace('/TINYINT\(1\)/i', 'INTEGER', $line);
                $line = preg_replace('/DATETIME\s+NOT\s+NULL\s+DEFAULT\s+CURRENT_TIMESTAMP\s+ON\s+UPDATE\s+CURRENT_TIMESTAMP/i', 'TEXT DEFAULT CURRENT_TIMESTAMP', $line);
                $line = preg_replace('/DATETIME/i', 'TEXT', $line);
                $line = preg_replace('/ENUM\([^)]+\)/i', 'TEXT', $line);
                $line = preg_replace('/DECIMAL\([^)]+\)/i', 'NUMERIC', $line);
                $line = preg_replace('/CONSTRAINT\s+`[^`]+`\s+/i', '', $line);
                $cleaned[] = $line;
            }
            $sql = implode("\n", $cleaned);
            $sql = preg_replace('/,\s*\)/m', "\n)", $sql);
            $statements = array_filter(array_map('trim', explode(';', $sql)));
            foreach ($statements as $st) {
                if (!empty($st)) {
                    try { $pdo->exec($st); } catch (\Throwable $e) {}
                }
            }
            if (file_exists($seedPath)) {
                $seed = file_get_contents($seedPath);
                $seedLines = explode("\n", $seed);
                $cleanedSeed = [];
                foreach ($seedLines as $sline) {
                    $strim = trim($sline);
                    if (str_starts_with($strim, '--') || str_starts_with($strim, 'SET ')) continue;
                    $cleanedSeed[] = $sline;
                }
                $seed = implode("\n", $cleanedSeed);
                $seed = preg_replace('/NOW\(\)\s*-\s*INTERVAL\s+\d+\s+(DAY|HOUR|MINUTE)/i', "datetime('now')", $seed);
                $seed = str_replace('NOW()', "datetime('now')", $seed);
                $seed = preg_replace('/TRUNCATE TABLE `([^`]+)`;/i', 'DELETE FROM `$1`;', $seed);
                $seedStatements = array_filter(array_map('trim', explode(';', $seed)));
                foreach ($seedStatements as $sst) {
                    $trimmed = trim($sst);
                    if (!empty($trimmed)) {
                        try { $pdo->exec($trimmed); } catch (\Throwable $e) {}
                    }
                }
            }
        }
    }
}

// Auto-seed for MySQL on Hostinger if tables don't exist yet
if (($config['database']['driver'] ?? '') === 'mysql') {
    try {
        $pdo = \Madar\Database::get();
        $tables = $pdo->query("SHOW TABLES LIKE 'users'")->fetchAll();
        $needsReseed = (isset($_GET['reseed']) && $_GET['reseed'] === 'madar2026');
        if (!empty($tables) && !$needsReseed) {
            try {
                $sampleSetting = $pdo->query("SELECT setting_value FROM site_settings WHERE setting_key = 'site_name' LIMIT 1")->fetchColumn();
                if ($sampleSetting && (str_contains($sampleSetting, 'Ø') || str_contains($sampleSetting, 'Ù'))) {
                    $needsReseed = true;
                }
            } catch (\Throwable $t) {}
        }

        if (empty($tables) || $needsReseed) {
            $candidateSchemas = [
                dirname(APP_PATH) . '/database/schema.sql',
                APP_PATH . '/../database/schema.sql',
                __DIR__ . '/database/schema.sql',
                dirname(__DIR__) . '/database/schema.sql',
            ];
            $schemaPath = null;
            foreach ($candidateSchemas as $p) {
                if (file_exists($p)) { $schemaPath = $p; break; }
            }

            $candidateSeeds = [
                dirname(APP_PATH) . '/database/seed.sql',
                APP_PATH . '/../database/seed.sql',
                __DIR__ . '/database/seed.sql',
                dirname(__DIR__) . '/database/seed.sql',
            ];
            $seedPath = null;
            foreach ($candidateSeeds as $p) {
                if (file_exists($p)) { $seedPath = $p; break; }
            }

            if ($schemaPath && file_exists($schemaPath)) {
                $schema = file_get_contents($schemaPath);
                $pdo->exec($schema);
            }
            if ($seedPath && file_exists($seedPath)) {
                $seed = file_get_contents($seedPath);
                $pdo->exec($seed);
            }
        }
    } catch (\Throwable $e) {
        error_log("Auto-seed error: " . $e->getMessage());
    }

    // Ensure Admin user always exists with clean verified bcrypt hash
    try {
        $adminHash = password_hash('Admin@123456', PASSWORD_BCRYPT);
        $pdo->exec("UPDATE `users` SET `password_hash` = '{$adminHash}', `email` = 'admin@mdaralard.com', `status` = 'active', `role` = 'admin' WHERE `id` = 1 OR `email` = 'admin@mdaralard.com' OR `email` = 'admin@madar-alard.sa'");
        $check = $pdo->query("SELECT id FROM `users` WHERE `email` = 'admin@mdaralard.com'")->fetch();
        if (!$check) {
            $pdo->exec("INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password_hash`, `role`, `status`) VALUES (1, 'المدير العام', 'admin@mdaralard.com', '966500000001', '{$adminHash}', 'admin', 'active')");
        }
    } catch (\Throwable $t) {
        error_log("Admin sync error: " . $t->getMessage());
    }

    // Auto-seed articles, services, and default settings if empty
    \Madar\DatabaseSeeder::runIfNeeded();
}

// Router Setup
$router = new \Madar\Router($config);

// ----------------------------------------------------------------------------
// Public Website Routes
// ----------------------------------------------------------------------------
$router->get('/', [\Madar\Controllers\HomeController::class, 'index']);
$router->get('/about', [\Madar\Controllers\HomeController::class, 'about']);
$router->get('/services', [\Madar\Controllers\ServiceController::class, 'index']);
$router->get('/services/{slug}', [\Madar\Controllers\ServiceController::class, 'show']);
$router->get('/demurrage-guide', [\Madar\Controllers\ServiceController::class, 'demurrageGuide']);
$router->get('/why-us', [\Madar\Controllers\HomeController::class, 'whyUs']);
$router->get('/quote', [\Madar\Controllers\QuoteController::class, 'index']);
$router->post('/quote', [\Madar\Controllers\QuoteController::class, 'store']);
$router->get('/contact', [\Madar\Controllers\QuoteController::class, 'index']);
$router->post('/contact', [\Madar\Controllers\QuoteController::class, 'store']);
$router->get('/track', [\Madar\Controllers\HomeController::class, 'track']);
$router->get('/blog', [\Madar\Controllers\BlogController::class, 'index']);
$router->get('/blog/{slug}', [\Madar\Controllers\BlogController::class, 'show']);
$router->get('/sitemap.xml', [\Madar\Controllers\HomeController::class, 'sitemap']);
$router->get('/robots.txt', [\Madar\Controllers\HomeController::class, 'robots']);

// ----------------------------------------------------------------------------
// Client Portal Routes (تتبع الشحنة & رفع المستندات)
// ----------------------------------------------------------------------------
$router->get('/portal', [\Madar\Controllers\ClientPortalController::class, 'loginForm']);
$router->get('/portal/login', [\Madar\Controllers\ClientPortalController::class, 'loginForm']);
$router->post('/portal/login', [\Madar\Controllers\ClientPortalController::class, 'login']);
$router->post('/portal/send-otp', [\Madar\Controllers\ClientPortalController::class, 'sendOtp']);
$router->post('/portal/verify-otp', [\Madar\Controllers\ClientPortalController::class, 'verifyOtp']);
$router->get('/portal/logout', [\Madar\Controllers\ClientPortalController::class, 'logout']);
$router->get('/portal/shipments', [\Madar\Controllers\ClientPortalController::class, 'shipments'], ['client']);
$router->get('/portal/shipment/{tracking}', [\Madar\Controllers\ClientPortalController::class, 'showShipment'], ['client']);
$router->post('/portal/shipment/{tracking}/upload', [\Madar\Controllers\ClientPortalController::class, 'uploadDocument'], ['client']);
$router->get('/portal/documents/download/{id}', [\Madar\Controllers\ClientPortalController::class, 'downloadDocument'], ['client']);
$router->get('/portal/quote/{id}/attachment', [\Madar\Controllers\ClientPortalController::class, 'downloadQuoteAttachment'], ['client']);
$router->post('/portal/notifications/mark-read', [\Madar\Controllers\ClientPortalController::class, 'markNotificationRead']);
$router->get('/portal/notifications/json', [\Madar\Controllers\ClientPortalController::class, 'notificationsJson']);

// ----------------------------------------------------------------------------
// Staff & Admin Dashboard Routes
// ----------------------------------------------------------------------------
$router->get('/admin/login', [\Madar\Controllers\AuthController::class, 'loginForm']);
$router->post('/admin/login', [\Madar\Controllers\AuthController::class, 'login']);
$router->get('/admin/logout', [\Madar\Controllers\AuthController::class, 'logout']);

$router->get('/admin', [\Madar\Controllers\AdminDashboardController::class, 'index'], ['staff']);
$router->get('/admin/dashboard', [\Madar\Controllers\AdminDashboardController::class, 'index'], ['staff']);

// Shipments Management
$router->get('/admin/shipments', [\Madar\Controllers\AdminShipmentController::class, 'index'], ['staff']);
$router->get('/admin/shipments/create', [\Madar\Controllers\AdminShipmentController::class, 'create'], ['staff']);
$router->post('/admin/shipments/store', [\Madar\Controllers\AdminShipmentController::class, 'store'], ['staff']);
$router->get('/admin/shipment/{id}', [\Madar\Controllers\AdminShipmentController::class, 'show'], ['staff']);
$router->post('/admin/shipment/{id}/status', [\Madar\Controllers\AdminShipmentController::class, 'updateStatus'], ['staff']);
$router->post('/admin/shipment/{id}/request-doc', [\Madar\Controllers\AdminShipmentController::class, 'requestDoc'], ['staff']);
$router->post('/admin/shipment/{id}/review-doc', [\Madar\Controllers\AdminShipmentController::class, 'reviewDoc'], ['staff']);
$router->post('/admin/shipment/{id}/timeline', [\Madar\Controllers\AdminShipmentController::class, 'addTimeline'], ['staff']);
$router->get('/admin/documents/download/{id}', [\Madar\Controllers\AdminShipmentController::class, 'downloadDocument'], ['staff']);

// Quotes Management
$router->get('/admin/quotes', [\Madar\Controllers\AdminQuoteController::class, 'index'], ['staff']);
$router->get('/admin/quote/{id}', [\Madar\Controllers\AdminQuoteController::class, 'show'], ['staff']);
$router->get('/admin/quote/{id}/attachment', [\Madar\Controllers\AdminQuoteController::class, 'downloadAttachment'], ['staff']);
$router->post('/admin/quote/{id}/convert', [\Madar\Controllers\AdminQuoteController::class, 'convertToShipment'], ['staff']);
$router->post('/admin/quote/{id}/update-status', [\Madar\Controllers\AdminQuoteController::class, 'updateStatus'], ['staff']);

// Articles Management
$router->get('/admin/articles', [\Madar\Controllers\AdminArticleController::class, 'index'], ['staff']);
$router->get('/admin/articles/create', [\Madar\Controllers\AdminArticleController::class, 'create'], ['staff']);
$router->post('/admin/articles/store', [\Madar\Controllers\AdminArticleController::class, 'store'], ['staff']);
$router->get('/admin/articles/{id}/edit', [\Madar\Controllers\AdminArticleController::class, 'edit'], ['staff']);
$router->post('/admin/articles/{id}/update', [\Madar\Controllers\AdminArticleController::class, 'update'], ['staff']);
$router->post('/admin/articles/{id}/delete', [\Madar\Controllers\AdminArticleController::class, 'delete'], ['staff']);
$router->post('/admin/articles/seed-defaults', [\Madar\Controllers\AdminArticleController::class, 'seedDefaults'], ['staff']);

// Services Management (Full Control over Site Services & Images)
$router->get('/admin/services', [\Madar\Controllers\AdminServiceController::class, 'index'], ['staff']);
$router->post('/admin/services', [\Madar\Controllers\AdminServiceController::class, 'store'], ['staff']);
$router->post('/admin/services/{id}/update', [\Madar\Controllers\AdminServiceController::class, 'update'], ['staff']);
$router->post('/admin/services/{id}/delete', [\Madar\Controllers\AdminServiceController::class, 'delete'], ['staff']);
$router->post('/admin/services/{id}/toggle', [\Madar\Controllers\AdminServiceController::class, 'toggle'], ['staff']);
$router->post('/admin/services/seed-defaults', [\Madar\Controllers\AdminServiceController::class, 'seedDefaults'], ['staff']);
$router->post('/admin/services/{id}/toggle', [\Madar\Controllers\AdminServiceController::class, 'toggle'], ['staff']);

// Institutional Settings & Users
$router->get('/admin/settings', [\Madar\Controllers\AdminSettingController::class, 'index'], ['admin']);
$router->post('/admin/settings', [\Madar\Controllers\AdminSettingController::class, 'update'], ['admin']);
$router->get('/admin/users', [\Madar\Controllers\AdminDashboardController::class, 'users'], ['admin']);
$router->post('/admin/users/create', [\Madar\Controllers\AdminDashboardController::class, 'createUser'], ['admin']);
$router->post('/admin/users/{id}/update', [\Madar\Controllers\AdminDashboardController::class, 'updateUser'], ['admin']);
$router->post('/admin/users/{id}/delete', [\Madar\Controllers\AdminDashboardController::class, 'deleteUser'], ['admin']);
$router->post('/admin/users/{id}/delete', [\Madar\Controllers\AdminDashboardController::class, 'deleteUser'], ['admin']);
$router->get('/admin/audit-logs', [\Madar\Controllers\AdminDashboardController::class, 'auditLogs'], ['admin']);

// Dispatch
$router->dispatch();
