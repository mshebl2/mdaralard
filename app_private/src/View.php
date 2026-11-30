<?php
namespace Madar;

class View {
    private static array $config = [];
    private static array $settingsCache = [];

    public static function init(array $config): void {
        self::$config = $config;
    }

    public static function setFlash(string $type, string $message): void {
        Security::initSession();
        $_SESSION['flash_messages'][$type][] = $message;
    }

    public static function getFlashes(): array {
        Security::initSession();
        $flashes = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);
        return $flashes;
    }

    public static function url(string $path = ''): string {
        $base = rtrim(self::$config['app_url'] ?? '', '/');
        $path = ltrim($path, '/');
        return $path === '' ? $base : $base . '/' . $path;
    }

    public static function currentUrl(bool $withQuery = false): string {
        $reqUri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($reqUri, PHP_URL_PATH) ?: '/';
        $path = ltrim($path, '/');
        $url = self::url($path);
        if ($withQuery && !empty($_SERVER['QUERY_STRING'])) {
            $url .= '?' . $_SERVER['QUERY_STRING'];
        }
        return $url;
    }

    public static function alternateUrl(string $lang): string {
        $reqUri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($reqUri, PHP_URL_PATH) ?: '/';
        $path = ltrim($path, '/');
        $query = [];
        if (!empty($_SERVER['QUERY_STRING'])) {
            parse_str($_SERVER['QUERY_STRING'], $query);
        }
        $query['lang'] = $lang;
        return self::url($path) . '?' . http_build_query($query);
    }

    public static function asset(string $path): string {
        if (empty(trim($path))) {
            return self::url('assets/images/hero_ship.jpg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
            return $path;
        }

        // Strip leading slashes and any repeated 'assets/' prefixes
        $cleanPath = ltrim($path, '/');
        $cleanPath = preg_replace('#^(assets/)+#i', '', $cleanPath);

        // Check possible full paths on disk for accurate cache busting & existence
        $candidatePaths = [
            (defined('PUBLIC_PATH') ? PUBLIC_PATH . '/assets/' . $cleanPath : ''),
            (defined('PUBLIC_PATH') ? PUBLIC_PATH . '/' . $cleanPath : ''),
            (defined('PUBLIC_PATH') ? PUBLIC_PATH . '/public_html/assets/' . $cleanPath : ''),
            dirname(__DIR__, 2) . '/assets/' . $cleanPath,
            dirname(__DIR__, 2) . '/public_html/assets/' . $cleanPath
        ];

        $ver = 1;
        foreach ($candidatePaths as $cp) {
            if (!empty($cp) && file_exists($cp)) {
                $ver = filemtime($cp);
                break;
            }
        }

        return self::url('assets/' . $cleanPath) . '?v=' . $ver;
    }

    public static function saveUploadedAsset(string $tmpName, string $relPath): bool {
        $cleanRel = ltrim($relPath, '/');
        $cleanRel = preg_replace('#^(assets/)+#i', '', $cleanRel);

        $possibleDirs = array_unique(array_filter([
            defined('PUBLIC_PATH') ? PUBLIC_PATH . '/assets' : null,
            defined('PUBLIC_PATH') ? PUBLIC_PATH . '/public_html/assets' : null,
            dirname(__DIR__, 2) . '/assets',
            dirname(__DIR__, 2) . '/public_html/assets',
        ]));

        $saved = false;
        $firstSaved = null;
        foreach ($possibleDirs as $baseDir) {
            $dest = $baseDir . '/' . $cleanRel;
            $parent = dirname($dest);
            if (!is_dir($parent)) {
                @mkdir($parent, 0777, true);
            }
            if (!$saved) {
                if (@move_uploaded_file($tmpName, $dest) || @copy($tmpName, $dest)) {
                    $saved = true;
                    $firstSaved = $dest;
                    @chmod($dest, 0666);
                }
            } else {
                if ($firstSaved && file_exists($firstSaved) && $firstSaved !== $dest) {
                    @copy($firstSaved, $dest);
                    @chmod($dest, 0666);
                }
            }
        }
        return $saved;
    }

    public static function setting(string $key, string $default = ''): string {
        if (empty(self::$settingsCache)) {
            try {
                $rows = Database::fetchAll("SELECT `setting_key`, `setting_value` FROM `site_settings`");
                foreach ($rows as $r) {
                    self::$settingsCache[$r['setting_key']] = $r['setting_value'];
                }
            } catch (\Throwable $e) {
                // If tables not installed yet
                return $default;
            }
        }
        $val = self::$settingsCache[$key] ?? null;
        if ($val === null || $val === '') {
            return $default;
        }
        return (string)$val;
    }

    public static function clearSettingsCache(): void {
        self::$settingsCache = [];
    }

    public static function cleanPhone(string $phone = ''): string {
        if (empty($phone)) {
            $phone = self::setting('contact_phone', '+966138330000');
        }
        return preg_replace('/[^\+0-9]/', '', $phone);
    }

    public static function whatsappNumber(): string {
        $num = self::setting('contact_whatsapp', self::setting('contact_mobile', '966555555555'));
        $digits = preg_replace('/[^0-9]/', '', $num);
        if (str_starts_with($digits, '00966')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '05')) {
            $digits = '966' . substr($digits, 1);
        } elseif (str_starts_with($digits, '5') && strlen($digits) === 9) {
            $digits = '966' . $digits;
        }
        return !empty($digits) ? $digits : '966555555555';
    }

    public static function whatsappUrl(string $defaultMsg = ''): string {
        $digits = self::whatsappNumber();
        $url = "https://wa.me/{$digits}";
        if (!empty($defaultMsg)) {
            $url .= '?text=' . rawurlencode($defaultMsg);
        }
        return $url;
    }

    public static function isActive(string $uri): bool {
        $current = trim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
        $check = trim($uri, '/');
        if ($check === '' && $current === '') return true;
        if ($check !== '' && str_starts_with($current, $check)) return true;
        return false;
    }

    public static function render(string $viewPath, array $data = [], string $layout = 'main'): void {
        $viewsDir = dirname(__DIR__) . '/views';
        $viewFile = $viewsDir . '/' . str_replace('.', '/', $viewPath) . '.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("قالب العرض غير موجود: {$viewFile}");
        }

        // Extract data into local variables
        extract($data, EXTR_SKIP);

        // Capture view content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // If no layout requested
        if ($layout === 'none' || empty($layout)) {
            echo $content;
            return;
        }

        // Render layout
        $layoutFile = $viewsDir . '/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            throw new \RuntimeException("قالب التخطيط غير موجود: {$layoutFile}");
        }

        require $layoutFile;
    }

    public static function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    public static function t(string $key, array $replace = []): string {
        return I18n::t($key, $replace);
    }

    public static function lang(): string {
        return I18n::lang();
    }

    public static function dir(): string {
        return I18n::dir();
    }

    public static function isRtl(): bool {
        return I18n::isRtl();
    }

    /**
     * Get clean embed URL for interactive Google Map
     */
    public static function googleMapEmbedUrl(): string {
        $raw = trim(self::setting('google_map_embed', ''));
        if (!empty($raw)) {
            if (preg_match('/src=["\']([^"\']+)["\']/i', $raw, $m)) {
                return $m[1];
            }
            if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
                return $raw;
            }
            return 'https://maps.google.com/maps?q=' . urlencode($raw) . '&t=&z=14&ie=UTF8&iwloc=&output=embed';
        }
        // Default official office location for Madar Alard Customs Clearance
        return 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3432.7639380963824!2d50.1009086!3d26.445825299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e49fc77d442e385%3A0xad5aa80bedacf286!2z2YXZg9iq2Kgg2YXYr9in2LEg2KfZhNin2LHYtiDZhNmE2KrYrtmE2YrYtSDYp9mE2KzZhdix2YPZig!5e1!3m2!1sar!2ssa!4v1796047937501!5m2!1sar!2ssa';
    }

    /**
     * Get external Google Maps direct navigation link
     */
    public static function googleMapExternalUrl(): string {
        $raw = trim(self::setting('google_map_embed', ''));
        if (str_contains($raw, '0x3e49fc77d442e385') || str_contains($raw, '26.445825') || empty($raw)) {
            return 'https://www.google.com/maps/place/%D9%85%D9%83%D8%AA%D8%A8+%D9%85%D8%AF%D8%A7%D8%B1+%D8%A7%D9%84%D8%A3%D8%B1%D8%B6+%D9%84%D9%84%D8%AA%D8%AE%D9%84%D9%8A%D8%B5+%D8%A7%D9%84%D8%AC%D9%85%D8%B1%D9%83%D9%8A%E2%80%AD/@26.4458253,50.1009086,17z';
        }
        if (!empty($raw) && !str_contains($raw, '<iframe')) {
            if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
                return $raw;
            }
            return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($raw);
        }
        $addr = self::setting('google_map_address', 'الدمام، طريق الملك عبد العزيز، مكتب مدار الأرض للتخليص الجمركي');
        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($addr);
    }

    /**
     * Check if interactive Google Map is enabled
     */
    public static function isGoogleMapEnabled(): bool {
        return self::setting('google_map_enabled', '1') !== '0';
    }

    /**
     * Get active configured social media links with clean vector SVGs & branding colors
     */
    public static function socialLinks(bool $onlyActive = true): array {
        $whatsappUrl = self::whatsappUrl();

        $all = [
            'whatsapp' => [
                'key'      => 'whatsapp',
                'name'     => self::lang() === 'en' ? 'WhatsApp' : 'واتساب',
                'url'      => $whatsappUrl,
                'color'    => '#25D366',
                'brand_bg' => 'hover:bg-[#25D366] hover:text-white hover:border-[#25D366] hover:shadow-emerald-500/20',
                'svg'      => '<svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c4.54 0 8.24 3.7 8.24 8.24 0 2.2-.86 4.27-2.42 5.82a8.188 8.188 0 01-5.82 2.42c-1.46 0-2.89-.39-4.14-1.12l-.3-.18-3.08.81.82-3-.19-.31a8.167 8.167 0 01-1.25-4.44c0-4.54 3.7-8.24 8.24-8.24zm4.51 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.39-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.08 0 1.23.89 2.42 1.02 2.59.13.17 1.76 2.69 4.26 3.77.6.26 1.06.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.18-.47-.3z"/></svg>'
            ],
            'x' => [
                'key'      => 'x',
                'name'     => 'X',
                'url'      => self::setting('social_x', 'https://x.com/madar_alard'),
                'color'    => '#000000',
                'brand_bg' => 'hover:bg-black hover:text-white hover:border-black hover:shadow-black/20',
                'svg'      => '<svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>'
            ],
            'linkedin' => [
                'key'      => 'linkedin',
                'name'     => 'LinkedIn',
                'url'      => self::setting('social_linkedin', 'https://linkedin.com/company/madar-alard'),
                'color'    => '#0A66C2',
                'brand_bg' => 'hover:bg-[#0A66C2] hover:text-white hover:border-[#0A66C2] hover:shadow-blue-600/20',
                'svg'      => '<svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.46 10.9v8.37H9.25V10.9H6.46M7.86 6.32a1.62 1.62 0 0 0-1.62 1.62c0 .89.73 1.62 1.62 1.62.89 0 1.62-.73 1.62-1.62 0-.9-.73-1.62-1.62-1.62z"/></svg>'
            ],
            'instagram' => [
                'key'      => 'instagram',
                'name'     => 'Instagram',
                'url'      => self::setting('social_instagram', 'https://instagram.com/madar_alard'),
                'color'    => '#E4405F',
                'brand_bg' => 'hover:bg-[#E4405F] hover:text-white hover:border-[#E4405F] hover:shadow-pink-500/20',
                'svg'      => '<svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>'
            ],
            'facebook' => [
                'key'      => 'facebook',
                'name'     => 'Facebook',
                'url'      => self::setting('social_facebook', 'https://facebook.com/madar.alard'),
                'color'    => '#1877F2',
                'brand_bg' => 'hover:bg-[#1877F2] hover:text-white hover:border-[#1877F2] hover:shadow-blue-500/20',
                'svg'      => '<svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>'
            ],
            'youtube' => [
                'key'      => 'youtube',
                'name'     => 'YouTube',
                'url'      => self::setting('social_youtube', ''),
                'color'    => '#FF0000',
                'brand_bg' => 'hover:bg-[#FF0000] hover:text-white hover:border-[#FF0000] hover:shadow-red-500/20',
                'svg'      => '<svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>'
            ],
            'tiktok' => [
                'key'      => 'tiktok',
                'name'     => 'TikTok',
                'url'      => self::setting('social_tiktok', ''),
                'color'    => '#000000',
                'brand_bg' => 'hover:bg-black hover:text-white hover:border-black hover:shadow-black/20',
                'svg'      => '<svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-1.01-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>'
            ],
            'telegram' => [
                'key'      => 'telegram',
                'name'     => 'Telegram',
                'url'      => self::setting('social_telegram', ''),
                'color'    => '#229ED9',
                'brand_bg' => 'hover:bg-[#229ED9] hover:text-white hover:border-[#229ED9] hover:shadow-sky-500/20',
                'svg'      => '<svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>'
            ]
        ];

        if ($onlyActive) {
            return array_filter($all, fn($item) => !empty(trim($item['url'])));
        }

        return $all;
    }

    /**
     * Get active client notifications list
     */
    public static function clientNotifications(int $limit = 8): array {
        return NotificationService::getClientNotifications(null, null, $limit);
    }

    /**
     * Get unread notifications count for client
     */
    public static function clientUnreadNotificationsCount(): int {
        return NotificationService::getUnreadCount();
    }
}
