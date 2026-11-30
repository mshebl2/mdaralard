<?php
/**
 * مؤسسة مدار الأرض للتخليص الجمركي
 * Secure One-Time Setup & Installation Wizard for Hostinger hPanel
 */

declare(strict_types=1);

$appPath = dirname(__DIR__) . '/app_private';
if (!is_dir($appPath)) {
    $appPath = __DIR__ . '/../app_private';
}
if (!is_dir($appPath)) {
    $appPath = __DIR__ . '/app_private';
}

$lockFile = $appPath . '/storage/installed.lock';

if (file_exists($lockFile)) {
    http_response_code(403);
    die('<!DOCTYPE html><html dir="rtl" lang="ar"><head><meta charset="utf-8"><title>التهيئة مقفلة</title><style>body{font-family:sans-serif;text-align:center;padding:50px;background:#f8fafc;color:#1e293b;}</style></head><body><h1>نظام مدار الأرض مهيأ مسبقاً</h1><p>تم إكمال التثبيت وإنشاء حساب المدير بنجاح سابقاً. لحماية الأمان، تم قفل معالج التثبيت بشكل نهائي.</p><p><a href="index.php" style="color:#1467b3;font-weight:bold;">الذهاب إلى الموقع الرئيسي &larr;</a> | <a href="index.php/admin/login" style="color:#0284c7;font-weight:bold;">لوحة تحكم الموظفين &larr;</a></p></body></html>');
}

$config = require $appPath . '/config/config.php';
$configuredKey = $config['security']['setup_key'] ?? 'MadarSetupKey2026SecureInitialSetup';

$error = null;
$success = null;

// System requirements check
$phpOk = version_compare(PHP_VERSION, '8.2.0', '>=');
$pdoOk = extension_loaded('pdo') && (extension_loaded('pdo_mysql') || extension_loaded('pdo_sqlite'));
$storageOk = is_writable($appPath . '/storage');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputKey = trim($_POST['setup_key'] ?? '');
    $adminName = trim($_POST['admin_name'] ?? 'المدير العام');
    $adminEmail = strtolower(trim($_POST['admin_email'] ?? 'admin@madar-alard.sa'));
    $adminPhone = trim($_POST['admin_phone'] ?? '0500000001');
    $adminPass = $_POST['admin_password'] ?? '';
    $runSeed = !empty($_POST['run_seed']);

    if (!hash_equals($configuredKey, $inputKey)) {
        $error = 'مفتاح الإعداد (Setup Key) غير صحيح. يمكنك مراجعته أو تغييره في ملف app_private/config/config.php.';
    } elseif (strlen($adminPass) < 8) {
        $error = 'يجب ألا تقل كلمة مرور المدير عن 8 خانات.';
    } elseif (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        $error = 'البريد الإلكتروني للمدير غير صالح.';
    } else {
        try {
            // Setup Database connection
            require_once $appPath . '/src/Database.php';
            \Madar\Database::init($config);
            $pdo = \Madar\Database::get();

            // Run Schema
            $schemaFile = dirname($appPath) . '/database/schema.sql';
            if (file_exists($schemaFile)) {
                $sql = file_get_contents($schemaFile);
                $statements = array_filter(array_map('trim', explode(';', $sql)));
                foreach ($statements as $st) {
                    if (!empty($st)) {
                        $pdo->exec($st);
                    }
                }
            }

            // Run Seed if requested
            if ($runSeed) {
                $seedFile = dirname($appPath) . '/database/seed.sql';
                if (file_exists($seedFile)) {
                    $seedSql = file_get_contents($seedFile);
                    $seedStatements = array_filter(array_map('trim', explode(';', $seedSql)));
                    foreach ($seedStatements as $sst) {
                        if (!empty($sst)) {
                            $pdo->exec($sst);
                        }
                    }
                }
            }

            // Create or update primary admin
            $hash = password_hash($adminPass, PASSWORD_BCRYPT);
            $existingAdmin = \Madar\Database::fetch("SELECT id FROM users WHERE email = :email LIMIT 1", ['email' => $adminEmail]);

            if ($existingAdmin) {
                \Madar\Database::update('users', [
                    'name'          => $adminName,
                    'phone'         => $adminPhone,
                    'password_hash' => $hash,
                    'role'          => 'admin',
                    'status'        => 'active'
                ], 'id = :id', ['id' => $existingAdmin['id']]);
            } else {
                \Madar\Database::insert('users', [
                    'name'          => $adminName,
                    'email'         => $adminEmail,
                    'phone'         => $adminPhone,
                    'password_hash' => $hash,
                    'role'          => 'admin',
                    'status'        => 'active',
                    'created_at'    => date('Y-m-d H:i:s')
                ]);
            }

            // Lock installation permanently
            file_put_contents($lockFile, "Installed on " . date('Y-m-d H:i:s') . " by " . $adminEmail);

            $success = "تم تهيئة النظام وقاعدة البيانات وإنشاء حساب المدير العام بنجاح! تم قفل المعالج بشكل دائم.";
        } catch (\Throwable $e) {
            $error = "حدث خطأ أثناء تنفيذ التثبيت: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>معالج تهيئة وتثبيت مدار الأرض | Hostinger Setup</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>body { font-family: 'Cairo', system-ui, sans-serif; line-height: 1.8; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">
  <div class="max-w-xl w-full bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
    <div class="bg-[#101F2E] p-6 text-white text-center">
      <div class="inline-flex items-center justify-center p-2 rounded-2xl bg-white/10 border border-white/20 shadow-md mb-3">
        <img src="assets/images/logo.png" alt="مدار الأرض" class="h-12 w-auto object-contain">
      </div>
      <h1 class="text-2xl font-black">تهيئة نظام مدار الأرض للتخليص الجمركي</h1>
      <p class="text-slate-300 text-sm mt-1">معالج الإعداد الأولي لقاعدة البيانات وحساب المدير العام</p>
    </div>

    <div class="p-6 md:p-8 space-y-6">
      <!-- Status checks -->
      <div class="grid grid-cols-3 gap-3 text-xs text-center font-bold">
        <div class="p-3 rounded-xl border <?= $phpOk ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-800' ?>">
          PHP <?= PHP_VERSION ?><br><span class="font-normal"><?= $phpOk ? 'مكتمل (8.2+)' : 'يتطلب 8.2+' ?></span>
        </div>
        <div class="p-3 rounded-xl border <?= $pdoOk ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-800' ?>">
          PDO & MySQL<br><span class="font-normal"><?= $pdoOk ? 'مفعل وجاهز' : 'غير متوفر' ?></span>
        </div>
        <div class="p-3 rounded-xl border <?= $storageOk ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-amber-50 border-amber-200 text-amber-800' ?>">
          مجلد التخزين<br><span class="font-normal"><?= $storageOk ? 'صلاحيات قابلة للكتابة' : 'تحقق من الصلاحيات' ?></span>
        </div>
      </div>

      <?php if ($error): ?>
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold text-center space-y-3">
          <p><?= htmlspecialchars($success) ?></p>
          <div class="flex items-center justify-center gap-4 pt-2">
            <a href="index.php" class="px-5 py-2.5 rounded-full bg-[#101F2E] text-white text-xs font-bold hover:bg-[#1467B3] transition-all">الذهاب للموقع</a>
            <a href="index.php/admin/login" class="px-5 py-2.5 rounded-full bg-[#1467B3] text-white text-xs font-bold hover:bg-[#0A192F] transition-all">دخول لوحة الإدارة</a>
          </div>
        </div>
      <?php else: ?>
        <form method="POST" class="space-y-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">مفتاح التهيئة لمرة واحدة (Setup Key):</label>
            <input type="password" name="setup_key" required placeholder="المفتاح المحدد في config.php"
                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#1467B3] text-sm">
            <p class="text-[11px] text-slate-500 mt-1">القيمة الافتراضية المحددة في النموذج: <code>MadarSetupKey2026SecureInitialSetup</code></p>
          </div>

          <div class="pt-3 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-900 mb-3">بيانات المدير العام (Super Admin)</h3>
            <div class="space-y-3">
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">الاسم الكامل:</label>
                <input type="text" name="admin_name" value="المدير العام" required
                       class="w-full px-4 py-2 rounded-xl border border-slate-300 text-sm">
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1">البريد الإلكتروني:</label>
                  <input type="email" name="admin_email" value="admin@madar-alard.sa" required
                         class="w-full px-4 py-2 rounded-xl border border-slate-300 text-sm" dir="ltr">
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1">رقم الجوال:</label>
                  <input type="text" name="admin_phone" value="0500000001" required
                         class="w-full px-4 py-2 rounded-xl border border-slate-300 text-sm" dir="ltr">
                </div>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">كلمة المرور الجديدة:</label>
                <input type="password" name="admin_password" value="Admin@123456" required
                       class="w-full px-4 py-2 rounded-xl border border-slate-300 text-sm">
              </div>
            </div>
          </div>

          <div class="pt-2">
            <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-700">
              <input type="checkbox" name="run_seed" value="1" checked class="rounded border-slate-300 text-[#1467B3]">
              <span>استيراد بيانات الشحنات والمقالات وعروض الأسعار التجريبية المعتمدة (موصى به)</span>
            </label>
          </div>

          <button type="submit" class="w-full py-3.5 rounded-2xl bg-[#1467B3] hover:bg-[#101F2E] text-white font-bold text-sm shadow-lg shadow-blue-900/20 transition-all">
            تثبيت قاعدة البيانات وقفل المعالج الآن
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
