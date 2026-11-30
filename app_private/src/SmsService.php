<?php
namespace Madar;

class SmsService {
    /**
     * Standardize any Saudi phone format to 9665xxxxxxxx
     */
    public static function normalizeSaudiPhone(string $input): ?string {
        // Remove spaces, dashes, plus, parentheses
        $clean = preg_replace('/[^0-9]/', '', $input);

        // 009665xxxxxxxx -> 9665xxxxxxxx
        if (str_starts_with($clean, '00966')) {
            $clean = substr($clean, 2);
        }

        // 05xxxxxxxx -> 9665xxxxxxxx
        if (str_starts_with($clean, '05') && strlen($clean) === 10) {
            $clean = '966' . substr($clean, 1);
        }

        // 5xxxxxxxx -> 9665xxxxxxxx
        if (str_starts_with($clean, '5') && strlen($clean) === 9) {
            $clean = '966' . $clean;
        }

        // Must be exactly 12 digits starting with 9665
        if (preg_match('/^9665[0-9]{8}$/', $clean)) {
            return $clean;
        }

        return null;
    }

    /**
     * Format for display e.g. 050 123 4567
     */
    public static function formatDisplayPhone(string $normalized): string {
        if (preg_match('/^966(5[0-9])([0-9]{3})([0-9]{4})$/', $normalized, $m)) {
            return "0{$m[1]} {$m[2]} {$m[3]}";
        }
        return $normalized;
    }

    /**
     * Send OTP Code with throttling
     */
    public static function sendOtp(string $phone, array $config): array {
        $normalized = self::normalizeSaudiPhone($phone);
        if (!$normalized) {
            return [
                'success' => false,
                'message' => 'رقم الجوال غير صحيح. يرجى إدخال رقم جوال سعودي صحيح يبدأ بـ 05.'
            ];
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        // Check rate limiting: max 4 requests per 10 minutes
        $since = date('Y-m-d H:i:s', time() - 600);
        $recentCount = Database::fetch(
            "SELECT COUNT(*) as cnt FROM `otp_codes` WHERE `phone` = :phone AND `created_at` > :since",
            ['phone' => $normalized, 'since' => $since]
        )['cnt'] ?? 0;

        if ($recentCount >= 4) {
            return [
                'success' => false,
                'message' => 'تم تجاوز الحد الأقصى لإرسال الرموز. يرجى الانتظار 10 دقائق قبل إعادة المحاولة.'
            ];
        }

        // Generate 4-digit OTP
        $driver = $config['sms']['driver'] ?? 'mock';
        $code = ($driver === 'mock') ? '1234' : (string)mt_rand(1000, 9999);
        $expiryMinutes = 5;
        $expiresAt = date('Y-m-d H:i:s', time() + ($expiryMinutes * 60));

        Database::insert('otp_codes', [
            'phone'      => $normalized,
            'code'       => $code,
            'expires_at' => $expiresAt,
            'is_used'    => 0,
            'attempts'   => 0,
            'ip_address' => $ip,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Dispatch based on driver
        if ($driver === 'mock') {
            // Log to local storage and session for instant testing
            $_SESSION['last_mock_otp'] = [
                'phone' => $normalized,
                'code'  => $code,
                'time'  => time()
            ];

            $logMsg = date('[Y-m-d H:i:s]') . " [MOCK SMS] To: $normalized | OTP: $code | Expiry: 5m\n";
            @file_put_contents($config['storage']['logs_path'] . '/sms.log', $logMsg, FILE_APPEND);

            return [
                'success'  => true,
                'message'  => "تم إرسال رمز التحقق بنجاح إلى الرقم " . self::formatDisplayPhone($normalized),
                'mock_code'=> $code, // Surfaced in development/test banner
                'phone'    => $normalized
            ];
        } else {
            // Production SMS Gateway (Unifonic, Taqnyat, etc.)
            // Provider call would be executed here
            return [
                'success' => true,
                'message' => "تم إرسال رمز التحقق في رسالة نصية SMS إلى رقمك المسجل.",
                'phone'   => $normalized
            ];
        }
    }

    /**
     * Verify an OTP Code
     */
    public static function verifyOtp(string $phone, string $inputCode): array {
        $normalized = self::normalizeSaudiPhone($phone);
        if (!$normalized) {
            return ['success' => false, 'message' => 'رقم الجوال غير صالح.'];
        }

        $inputCode = trim($inputCode);

        // Fetch latest active code
        $now = date('Y-m-d H:i:s');
        $otp = Database::fetch(
            "SELECT * FROM `otp_codes` 
             WHERE `phone` = :phone AND `is_used` = 0 AND `expires_at` > :now 
             ORDER BY `id` DESC LIMIT 1",
            ['phone' => $normalized, 'now' => $now]
        );

        if (!$otp) {
            return [
                'success' => false,
                'message' => 'انتهت صلاحية رمز التحقق أو لم يتم طلبه بعد. يرجى طلب رمز جديد.'
            ];
        }

        if ($otp['attempts'] >= 3) {
            return [
                'success' => false,
                'message' => 'تم استنفاد عدد المحاولات الخاطئة لهذا الرمز. يرجى طلب رمز جديد.'
            ];
        }

        if ($otp['code'] !== $inputCode) {
            Database::update('otp_codes', ['attempts' => $otp['attempts'] + 1], '`id` = :id', ['id' => $otp['id']]);
            $remaining = 2 - $otp['attempts'];
            return [
                'success' => false,
                'message' => "رمز التحقق غير صحيح. متبقي لديك {$remaining} محاولة."
            ];
        }

        // Mark as used
        Database::update('otp_codes', ['is_used' => 1], '`id` = :id', ['id' => $otp['id']]);

        return [
            'success' => true,
            'message' => 'تم التحقق بنجاح.'
        ];
    }
}
