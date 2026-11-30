<?php
namespace Madar;

class Auth {
    public static function check(): bool {
        Security::initSession();
        return !empty($_SESSION['user_id']);
    }

    public static function user(): ?array {
        Security::initSession();
        if (!self::check()) {
            return null;
        }

        return [
            'id'    => $_SESSION['user_id'],
            'name'  => $_SESSION['user_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role'  => $_SESSION['user_role'] ?? 'staff',
        ];
    }

    public static function isStaff(): bool {
        $u = self::user();
        return $u && in_array($u['role'], ['admin', 'staff'], true);
    }

    public static function isAdmin(): bool {
        $u = self::user();
        return $u && $u['role'] === 'admin';
    }

    public static function login(string $email, string $password): bool {
        Security::initSession();
        $email = strtolower(trim($email));

        // Rate limit failed logins: max 5 attempts per 15 minutes
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $throttleKey = 'login_fails_' . md5($ip . '_' . $email);
        $fails = $_SESSION[$throttleKey] ?? ['count' => 0, 'time' => time()];
        if ($fails['count'] >= 5 && (time() - $fails['time']) < 900) {
            $remaining = ceil((900 - (time() - $fails['time'])) / 60);
            throw new \RuntimeException("تم تجاوز عدد محاولات الدخول المسموح بها. يرجى الانتظار {$remaining} دقيقة.");
        }

        $user = Database::fetch("SELECT * FROM `users` WHERE `email` = :email AND `status` = 'active' LIMIT 1", [
            'email' => $email
        ]);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $fails['count']++;
            $fails['time'] = time();
            $_SESSION[$throttleKey] = $fails;
            Security::auditLog('failed_login', 'user', $user['id'] ?? null, "محاولة دخول فاشلة للبريد: {$email}");
            return false;
        }

        // Reset throttle on success
        unset($_SESSION[$throttleKey]);

        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];

        Security::auditLog('login', 'user', $user['id'], "تسجيل دخول ناجح");
        return true;
    }

    public static function logout(): void {
        Security::initSession();
        if (!empty($_SESSION['user_id'])) {
            Security::auditLog('logout', 'user', $_SESSION['user_id'], "تسجيل خروج");
        }
        unset(
            $_SESSION['user_id'],
            $_SESSION['user_name'],
            $_SESSION['user_email'],
            $_SESSION['user_role']
        );
    }

    // ------------------------------------------------------------------------
    // Client Portal Authentication (Phone & OTP)
    // ------------------------------------------------------------------------

    public static function isClient(): bool {
        Security::initSession();
        return !empty($_SESSION['client_id']) && !empty($_SESSION['client_phone']);
    }

    public static function client(): ?array {
        Security::initSession();
        if (!self::isClient()) {
            return null;
        }

        return [
            'id'           => $_SESSION['client_id'],
            'name'         => $_SESSION['client_name'] ?? '',
            'company_name' => $_SESSION['client_company'] ?? '',
            'phone'        => $_SESSION['client_phone'],
        ];
    }

    public static function clientLogin(array $client): void {
        Security::initSession();
        session_regenerate_id(true);

        $_SESSION['client_id']      = $client['id'];
        $_SESSION['client_name']    = $client['name'];
        $_SESSION['client_company'] = $client['company_name'] ?? '';
        $_SESSION['client_phone']   = $client['phone'];

        Security::auditLog('client_login', 'client', $client['id'], "دخول العميل عبر بوابة التحقق SMS");
    }

    public static function clientLogout(): void {
        Security::initSession();
        unset(
            $_SESSION['client_id'],
            $_SESSION['client_name'],
            $_SESSION['client_company'],
            $_SESSION['client_phone']
        );
    }

    // ------------------------------------------------------------------------
    // Access Control & Multi-tenant Authorization
    // ------------------------------------------------------------------------

    public static function requireStaff(): void {
        if (!self::isStaff()) {
            View::setFlash('error', 'يجب تسجيل الدخول بحساب موظف للوصول إلى هذه اللوحة.');
            header('Location: ' . View::url('admin/login'));
            exit;
        }
    }

    public static function requireAdmin(): void {
        self::requireStaff();
        if (!self::isAdmin()) {
            View::setFlash('error', 'هذا الإجراء يتطلب صلاحيات المدير العام.');
            header('Location: ' . View::url('admin/dashboard'));
            exit;
        }
    }

    public static function requireClient(): void {
        if (!self::isClient()) {
            View::setFlash('info', 'يرجى إدخال رقم جوالك المسجل لتتبع وإدارة شحناتك.');
            header('Location: ' . View::url('portal'));
            exit;
        }
    }

    /**
     * Strict verification: does the currently logged-in actor have access to this shipment?
     */
    public static function canAccessShipment(array $shipment): bool {
        if (self::isStaff()) {
            return true;
        }
        if (self::isClient()) {
            return (int)$shipment['client_id'] === (int)$_SESSION['client_id'];
        }
        return false;
    }
}
