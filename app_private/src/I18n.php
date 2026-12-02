<?php
namespace Madar;

class I18n {
    private static string $lang = 'ar';
    private static array $messages = [];
    private static bool $initialized = false;

    public static function init(array $config = []): void {
        if (self::$initialized) return;

        Security::initSession();

        // 1. Check explicit URL query parameter ?lang=en or ?lang=ar
        if (isset($_GET['lang'])) {
            $reqLang = strtolower(trim((string)$_GET['lang']));
            if (in_array($reqLang, ['ar', 'en'], true)) {
                self::$lang = $reqLang;
                $_SESSION['madar_lang'] = self::$lang;
                if (!headers_sent()) {
                    setcookie('madar_lang', self::$lang, time() + (86400 * 365), '/');
                }
            }
        } elseif (isset($_SESSION['madar_lang']) && in_array($_SESSION['madar_lang'], ['ar', 'en'], true)) {
            // 2. Check session
            self::$lang = $_SESSION['madar_lang'];
        } elseif (isset($_COOKIE['madar_lang']) && in_array($_COOKIE['madar_lang'], ['ar', 'en'], true)) {
            // 3. Check cookie
            self::$lang = $_COOKIE['madar_lang'];
            $_SESSION['madar_lang'] = self::$lang;
        } else {
            // 4. Default to Arabic
            self::$lang = 'ar';
        }

        // Load language files
        $langDir = dirname(__DIR__) . '/lang';
        $arFile = $langDir . '/ar.php';
        $enFile = $langDir . '/en.php';

        self::$messages['ar'] = file_exists($arFile) ? require $arFile : [];
        self::$messages['en'] = file_exists($enFile) ? require $enFile : [];

        self::$initialized = true;
    }

    public static function lang(): string {
        return self::$lang;
    }

    public static function isRtl(): bool {
        return self::$lang === 'ar';
    }

    public static function dir(): string {
        return self::isRtl() ? 'rtl' : 'ltr';
    }

    public static function t(string $key, array $replace = []): string {
        $cur = self::$lang;
        $text = self::$messages[$cur][$key] ?? self::$messages['ar'][$key] ?? $key;

        if (str_contains($text, '{license}') && !array_key_exists('license', $replace)) {
            try {
                $replace['license'] = View::setting('license_number', '4082');
            } catch (\Throwable $e) {
                $replace['license'] = '4082';
            }
        }

        if (str_contains($text, '{phone}') && !array_key_exists('phone', $replace)) {
            try {
                $replace['phone'] = View::setting('contact_phone', '+966 13 833 0000');
            } catch (\Throwable $e) {
                $replace['phone'] = '+966 13 833 0000';
            }
        }

        if (!empty($replace)) {
            foreach ($replace as $k => $v) {
                $text = str_replace([':' . $k, '{' . $k . '}'], (string)$v, $text);
            }
        }

        return $text;
    }

    public static function switchUrl(string $targetLang): string {
        $targetLang = in_array($targetLang, ['ar', 'en'], true) ? $targetLang : 'ar';
        
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $parsed = parse_url($uri);
        $path = $parsed['path'] ?? '/';
        $query = [];

        if (!empty($parsed['query'])) {
            parse_str($parsed['query'], $query);
        }

        $query['lang'] = $targetLang;
        return $path . '?' . http_build_query($query);
    }
}
