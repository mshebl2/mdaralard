<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;
use Madar\Auth;

class AdminDashboardController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        $user = Auth::user();

        // 1. Overview counts
        $totalShipments = (int)(Database::fetch("SELECT COUNT(*) as c FROM shipments")['c'] ?? 0);
        $activeShipments = (int)(Database::fetch("SELECT COUNT(*) as c FROM shipments WHERE status NOT IN ('delivered')")['c'] ?? 0);
        $clearedShipments = (int)(Database::fetch("SELECT COUNT(*) as c FROM shipments WHERE status = 'final_clearance'")['c'] ?? 0);
        $newQuotes = (int)(Database::fetch("SELECT COUNT(*) as c FROM quotes WHERE status = 'new'")['c'] ?? 0);
        $pendingDocs = (int)(Database::fetch("SELECT COUNT(*) as c FROM shipment_documents WHERE is_required = 1 AND status IN ('missing', 'submitted')")['c'] ?? 0);

        // 2. Urgent operations needing attention (Red track, customs inspection, missing docs)
        $urgentShipments = Database::fetchAll(
            "SELECT s.*, c.name as client_name, c.company_name
             FROM shipments s
             JOIN clients c ON c.id = s.client_id
             WHERE s.customs_track = 'red' OR s.action_required_for_client = 1 OR s.status = 'customs_inspection'
             ORDER BY s.updated_at DESC
             LIMIT 5"
        );

        // 3. Recent quotation requests
        $recentQuotes = Database::fetchAll(
            "SELECT * FROM quotes ORDER BY created_at DESC LIMIT 5"
        );

        // 4. Ports performance summary
        $portsStats = [
            ['name' => 'ميناء الملك عبد العزيز - الدمام', 'active' => 14, 'cleared_today' => 6, 'status' => 'انسيابية طبيعية'],
            ['name' => 'ميناء جدة الإسلامي', 'active' => 9, 'cleared_today' => 3, 'status' => 'ضغط بساحات الكشف'],
            ['name' => 'مطار الملك خالد الدولي بالرياض', 'active' => 7, 'cleared_today' => 5, 'status' => 'فسح فوري أخضر'],
            ['name' => 'جمرك جسر الملك فهد', 'active' => 4, 'cleared_today' => 2, 'status' => 'انسيابية طبيعية']
        ];

        View::render('admin.dashboard', [
            'pageTitle'        => 'لوحة تحكم العمليات والمتابعة الجمركية | مدار الأرض',
            'user'             => $user,
            'totalShipments'   => $totalShipments,
            'activeShipments'  => $activeShipments,
            'clearedShipments' => $clearedShipments,
            'newQuotes'        => $newQuotes,
            'pendingDocs'      => $pendingDocs,
            'urgentShipments'  => $urgentShipments,
            'recentQuotes'     => $recentQuotes,
            'portsStats'       => $portsStats
        ], 'admin');
    }

    public function users(): void {
        Auth::requireAdmin();
        $users = Database::fetchAll("SELECT * FROM users ORDER BY id ASC");

        View::render('admin.users.index', [
            'pageTitle' => 'إدارة المستخدمين والصلاحيات | مدار الأرض',
            'users'     => $users
        ], 'admin');
    }

    public function createUser(): void {
        Auth::requireAdmin();

        $name = Security::clean($_POST['name'] ?? '');
        $email = strtolower(trim(Security::clean($_POST['email'] ?? '')));
        $phone = Security::clean($_POST['phone'] ?? '');
        $role = Security::clean($_POST['role'] ?? 'staff');
        $password = $_POST['password'] ?? '';

        if (mb_strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            View::setFlash('error', 'يرجى التأكد من ملء الحقول بشكل صحيح وكلمة مرور لا تقل عن 8 خانات.');
            header('Location: ' . View::url('admin/users'));
            exit;
        }

        $exists = Database::fetch("SELECT id FROM users WHERE email = :email LIMIT 1", ['email' => $email]);
        if ($exists) {
            View::setFlash('error', 'البريد الإلكتروني مسجل مسبقاً لمستخدم آخر.');
            header('Location: ' . View::url('admin/users'));
            exit;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        Database::insert('users', [
            'name'          => $name,
            'email'         => $email,
            'phone'         => $phone,
            'password_hash' => $hash,
            'role'          => in_array($role, ['admin', 'staff'], true) ? $role : 'staff',
            'status'        => 'active',
            'created_at'    => date('Y-m-d H:i:s')
        ]);

        Security::auditLog('user_created', 'user', null, "إضافة مستخدم جديد: {$email} بصلاحية {$role}");
        View::setFlash('success', "تم إضافة المستخدم ({$name}) بنجاح.");
        header('Location: ' . View::url('admin/users'));
        exit;
    }

    public function updateUser(int|string $id): void {
        Auth::requireAdmin();

        $userId = (int)$id;
        $user = Database::fetch("SELECT * FROM users WHERE id = :id LIMIT 1", ['id' => $userId]);
        if (!$user) {
            View::setFlash('error', 'المستخدم غير موجود.');
            header('Location: ' . View::url('admin/users'));
            exit;
        }

        $name = Security::clean($_POST['name'] ?? '');
        $email = strtolower(trim(Security::clean($_POST['email'] ?? '')));
        $phone = Security::clean($_POST['phone'] ?? '');
        $role = Security::clean($_POST['role'] ?? 'staff');
        $status = in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active';
        $newPassword = $_POST['new_password'] ?? '';

        // Collect custom permissions if provided
        $perms = [];
        $allowedPerms = ['manage_shipments', 'manage_quotes', 'manage_articles', 'manage_settings', 'manage_users', 'view_audit_logs'];
        foreach ($allowedPerms as $p) {
            if (!empty($_POST['perm_' . $p])) {
                $perms[] = $p;
            }
        }
        $permsJson = !empty($perms) ? json_encode($perms, JSON_UNESCAPED_UNICODE) : null;

        $updateData = [
            'name'        => $name,
            'email'       => $email,
            'phone'       => $phone,
            'role'        => $role,
            'status'      => $status,
            'permissions' => $permsJson,
            'updated_at'  => date('Y-m-d H:i:s')
        ];

        if (!empty($newPassword) && strlen($newPassword) >= 8) {
            $updateData['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        Database::update('users', $updateData, 'id = :id', ['id' => $userId]);

        Security::auditLog('user_updated', 'user', $userId, "تحديث صلاحيات وبيانات المستخدم {$name} (رول: {$role})");
        View::setFlash('success', "تم تحديث صلاحيات وبيانات المستخدم ({$name}) بنجاح.");
        header('Location: ' . View::url('admin/users'));
        exit;
    }

    public function deleteUser(int|string $id): void {
        Auth::requireAdmin();

        $userId = (int)$id;
        $currentUser = Auth::user();
        if ($currentUser && (int)$currentUser['id'] === $userId) {
            View::setFlash('error', 'لا يمكن حذف الحساب المسجل به حالياً.');
            header('Location: ' . View::url('admin/users'));
            exit;
        }

        $user = Database::fetch("SELECT * FROM users WHERE id = :id LIMIT 1", ['id' => $userId]);
        if ($user) {
            Database::delete('users', 'id = :id', ['id' => $userId]);
            Security::auditLog('user_deleted', 'user', $userId, "حذف المستخدم {$user['name']} ({$user['email']})");
            View::setFlash('success', "تم حذف المستخدم ({$user['name']}) بنجاح.");
        }

        header('Location: ' . View::url('admin/users'));
        exit;
    }

    public function auditLogs(): void {
        Auth::requireAdmin();
        $logs = Database::fetchAll(
            "SELECT a.*, u.name as user_name, u.email as user_email
             FROM audit_logs a
             LEFT JOIN users u ON u.id = a.user_id
             ORDER BY a.created_at DESC
             LIMIT 100"
        );

        View::render('admin.audit_logs', [
            'pageTitle' => 'سجل العمليات والرقابة الأمنية (Audit Logs) | مدار الأرض',
            'logs'      => $logs
        ], 'admin');
    }
}
