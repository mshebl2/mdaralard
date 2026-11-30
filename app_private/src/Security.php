<?php
namespace Madar;

class Security {
    public static function initSession(): void {
        if (session_status() === PHP_SESSION_NONE) {
            if (!headers_sent()) {
                $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['SERVER_PORT'] ?? '') == 443;
                session_set_cookie_params([
                    'lifetime' => 7200,
                    'path'     => '/',
                    'domain'   => '',
                    'secure'   => $isHttps,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);
            }
            @session_start();
        }
    }

    public static function csrfToken(): string {
        self::initSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function csrfField(): string {
        $token = self::csrfToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verifyCsrf(?string $token = null): bool {
        self::initSession();
        $token = $token ?? $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function clean(mixed $data): mixed {
        if (is_array($data)) {
            return array_map([self::class, 'clean'], $data);
        }
        if (is_string($data)) {
            return trim(strip_tags($data));
        }
        return $data;
    }

    public static function validateAndStoreUpload(array $file, array $config): array {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new \RuntimeException('خطأ في استلام الملف المرفوع.');
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new \RuntimeException('حجم الملف المرفوع يتجاوز الحد الأقصى المسموح به.');
            case UPLOAD_ERR_NO_FILE:
                throw new \RuntimeException('لم يتم تحديد أي ملف للرفع.');
            default:
                throw new \RuntimeException('فشل في رفع الملف، رمز الخطأ: ' . $file['error']);
        }

        $maxSize = $config['storage']['max_file_size'] ?? (10 * 1024 * 1024);
        if ($file['size'] > $maxSize) {
            $maxMb = round($maxSize / (1024 * 1024));
            throw new \RuntimeException("حجم الملف ({$file['size']} بايت) أكبر من الحد الأقصى المسموح به ({$maxMb} ميجابايت).");
        }

        $originalName = basename($file['name']);
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowedExts = $config['storage']['allowed_extensions'] ?? ['pdf', 'jpg', 'jpeg', 'png'];

        if (!in_array($ext, $allowedExts, true)) {
            throw new \RuntimeException("نوع الملف (.{$ext}) غير مسموح به. الأنواع المسموح بها: " . implode(', ', $allowedExts));
        }

        // Real MIME check with finfo
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $realMime = $finfo->file($file['tmp_name']);
        $allowedMimes = $config['storage']['allowed_mimes'] ?? ['application/pdf', 'image/jpeg', 'image/png'];

        if (!in_array($realMime, $allowedMimes, true)) {
            throw new \RuntimeException("محتوى الملف غير صالح ولا يتطابق مع نوعه الحقيقي ({$realMime}).");
        }

        // Generate safe internal filename
        $documentsDir = $config['storage']['documents_path'];
        if (!is_dir($documentsDir)) {
            mkdir($documentsDir, 0770, true);
        }

        $safeName = 'doc_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        $targetPath = $documentsDir . '/' . $safeName;

        $moved = is_uploaded_file($file['tmp_name']) 
            ? move_uploaded_file($file['tmp_name'], $targetPath) 
            : copy($file['tmp_name'], $targetPath);

        if (!$moved) {
            throw new \RuntimeException('فشل حفظ الملف على القرص في المجلد الآمن.');
        }

        // Set safe file permissions
        chmod($targetPath, 0640);

        return [
            'file_path' => 'docs/' . $safeName,
            'file_name' => $originalName,
            'file_size' => $file['size'],
            'mime_type' => $realMime,
            'full_path' => $targetPath
        ];
    }

    public static function auditLog(string $action, string $entityType, ?int $entityId = null, ?string $details = null): void {
        try {
            self::initSession();
            $userId = $_SESSION['user_id'] ?? null;
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

            // Filter out any potential passwords or binary strings
            if ($details && (stripos($details, 'password') !== false || strlen($details) > 1000)) {
                $details = substr($details, 0, 500);
            }

            Database::insert('audit_logs', [
                'user_id'     => $userId,
                'action'      => $action,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'details'     => $details,
                'ip_address'  => $ip,
                'created_at'  => date('Y-m-d H:i:s')
            ]);
        } catch (\Throwable $e) {
            error_log("Audit log failed: " . $e->getMessage());
        }
    }
}
