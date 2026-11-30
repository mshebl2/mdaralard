<?php
namespace Madar\Controllers;

use Madar\View;
use Madar\Security;
use Madar\Auth;

class AuthController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function loginForm(): void {
        if (Auth::isStaff()) {
            header('Location: ' . View::url('admin/dashboard'));
            exit;
        }

        View::render('admin.login', [
            'pageTitle' => 'تسجيل دخول الموظفين | مدار الأرض للتخليص الجمركي'
        ], 'none');
    }

    public function login(): void {
        $email = Security::clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            if (Auth::login($email, $password)) {
                View::setFlash('success', 'مرحباً بك! تم تسجيل الدخول إلى لوحة العمليات بنجاح.');
                header('Location: ' . View::url('admin/dashboard'));
                exit;
            } else {
                View::setFlash('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
            }
        } catch (\Throwable $e) {
            View::setFlash('error', $e->getMessage());
        }

        header('Location: ' . View::url('admin/login'));
        exit;
    }

    public function logout(): void {
        Auth::logout();
        View::setFlash('info', 'تم تسجيل الخروج بنجاح.');
        header('Location: ' . View::url('admin/login'));
        exit;
    }
}
