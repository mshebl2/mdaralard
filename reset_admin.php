<?php
declare(strict_types=1);
$possiblePaths = [__DIR__ . '/app_private', dirname(__DIR__) . '/app_private'];
$appPath = null;
foreach ($possiblePaths as $p) { if (is_dir($p)) { $appPath = $p; break; } }
if (!$appPath) die("Error finding app_private");

$config = require $appPath . '/config/config.php';
require $appPath . '/src/Database.php';

\Madar\Database::init($config);
$pdo = \Madar\Database::get();
$hash = password_hash('Admin@123456', PASSWORD_BCRYPT);

$pdo->exec("UPDATE `users` SET `password_hash` = '{$hash}', `email` = 'admin@mdaralard.com', `status` = 'active', `role` = 'admin' WHERE `id` = 1 OR `email` LIKE 'admin%'");

$check = $pdo->query("SELECT id FROM `users` WHERE `email` = 'admin@mdaralard.com'")->fetch();
if (!$check) {
    $pdo->exec("INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password_hash`, `role`, `status`) VALUES (1, 'المدير العام', 'admin@mdaralard.com', '966500000001', '{$hash}', 'admin', 'active')");
}

$rows = $pdo->query("SELECT id, name, email, role, status FROM `users`")->fetchAll(\PDO::FETCH_ASSOC);
echo "SUCCESS_RESET\n";
print_r($rows);
