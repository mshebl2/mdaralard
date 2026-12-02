<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;
use Madar\Auth;

class AdminSettingController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        Auth::requireAdmin();

        $rows = Database::fetchAll("SELECT * FROM site_settings ORDER BY setting_group ASC, id ASC");
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r['setting_key']] = $r['setting_value'];
        }

        View::render('admin.settings.index', [
            'pageTitle' => 'إعدادات المؤسسة، الشعار، وإدارة صور الموقع | مدار الأرض',
            'settings'  => $settings
        ], 'admin');
    }

    public function update(): void {
        Auth::requireAdmin();

        $allowedKeys = [
            // 1. Identity & Logo
            'site_name', 'site_tagline', 'site_description',
            'site_logo', 'logo_height', 'logo_footer_height',
            'license_number', 'cr_number', 'vat_number', 'contact_address', 'working_hours',
            
            // 2. Homepage Content & Hero Slider
            'hero_title', 'hero_subtitle', 'hero_badge', 'hero_images', 'hero_interval',
            'stat_years', 'stat_years_label',
            'stat_declarations', 'stat_declarations_label',
            'stat_clearance_hours', 'stat_clearance_hours_label',
            'about_title', 'about_desc',
            'feat1_title', 'feat1_desc',
            'feat2_title', 'feat2_desc',
            'feat3_title', 'feat3_desc',
            'announcement_text', 'announcement_enabled',

            // 3. Contact, Social Channels & Google Maps
            'contact_phone', 'contact_mobile', 'contact_whatsapp', 'contact_email',
            'social_whatsapp', 'social_x', 'social_linkedin', 'social_instagram',
            'social_facebook', 'social_youtube', 'social_tiktok', 'social_telegram',
            'google_map_embed', 'google_map_title', 'google_map_address', 'google_map_enabled',

            // 4. SEO & System
            'meta_title', 'meta_description', 'meta_keywords', 'google_site_verification',
            'ports_covered', 'sms_driver', 'sms_sender_name', 'sms_api_key',
            'max_upload_size_mb'
        ];

        $oldLicense = trim(View::setting('license_number', '4082'));
        $newLicense = isset($_POST['license_number']) ? trim(Security::clean($_POST['license_number'])) : $oldLicense;

        // 1. Handle Text / Option Settings
        foreach ($allowedKeys as $k) {
            if (isset($_POST[$k])) {
                if ($k === 'google_map_embed') {
                    $rawMap = trim($_POST[$k]);
                    if (preg_match('/src=["\']([^"\']+)["\']/i', $rawMap, $m)) {
                        $val = $m[1];
                    } else {
                        $val = $rawMap;
                    }
                } else {
                    $val = Security::clean($_POST[$k]);
                }

                // Automatically sync old license number references in CMS badge and SEO fields when license_number changes
                if ($oldLicense !== '' && $newLicense !== '' && $oldLicense !== $newLicense
                    && in_array($k, ['hero_badge', 'meta_title', 'meta_description', 'meta_keywords'], true)
                    && str_contains($val, $oldLicense)) {
                    $val = str_replace($oldLicense, $newLicense, $val);
                }

                $grp = in_array($k, ['meta_title', 'meta_description', 'meta_keywords', 'google_site_verification']) ? 'seo' : 'general';
                $this->saveSetting($k, $val, $grp);
            }
        }

        // Handle announcement_enabled checkbox (if unchecked, not sent in $_POST)
        $announcementEnabled = !empty($_POST['announcement_enabled']) ? '1' : '0';
        $this->saveSetting('announcement_enabled', $announcementEnabled, 'cms');

        // Synchronize and normalize WhatsApp
        if (isset($_POST['contact_whatsapp'])) {
            $rawWa = Security::clean($_POST['contact_whatsapp']);
            $digits = preg_replace('/[^0-9]/', '', $rawWa);
            if (str_starts_with($digits, '00966')) {
                $digits = substr($digits, 2);
            } elseif (str_starts_with($digits, '05')) {
                $digits = '966' . substr($digits, 1);
            } elseif (str_starts_with($digits, '5') && strlen($digits) === 9) {
                $digits = '966' . $digits;
            }
            if (!empty($digits)) {
                $this->saveSetting('contact_whatsapp', $digits, 'contact');
                $this->saveSetting('social_whatsapp', "https://wa.me/{$digits}", 'social');
            }
        } elseif (isset($_POST['social_whatsapp']) && !empty($_POST['social_whatsapp'])) {
            $digits = preg_replace('/[^0-9]/', '', $_POST['social_whatsapp']);
            if (str_starts_with($digits, '00966')) {
                $digits = substr($digits, 2);
            } elseif (str_starts_with($digits, '05')) {
                $digits = '966' . substr($digits, 1);
            } elseif (str_starts_with($digits, '5') && strlen($digits) === 9) {
                $digits = '966' . $digits;
            }
            if (!empty($digits)) {
                $this->saveSetting('contact_whatsapp', $digits, 'contact');
                $this->saveSetting('social_whatsapp', "https://wa.me/{$digits}", 'social');
            }
        }

        // 2. Handle Custom Logo File Upload
        if (!empty($_FILES['logo_file']['name']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['logo_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
                if (View::saveUploadedAsset($_FILES['logo_file']['tmp_name'], 'images/logo.png')) {
                    $this->saveSetting('site_logo', 'images/logo.png', 'identity');
                }
            }
        }

        // 3. Handle Direct Site Image Replacements
        $imageMap = [
            'replace_hero_ship'      => 'images/hero_ship.jpg',
            'replace_hero_panorama'  => 'images/panoramic_containers.png',
            'replace_reach_stacker'  => 'images/reach_stacker.jpg',
            'replace_about'          => 'images/about_company.jpg',
            'replace_auth_bg'        => 'images/auth_isometric_logistics.jpg',
            'replace_favicon'        => 'images/favicon.png',
            'replace_doc_invoice'    => 'images/documents/commercial_invoice.jpg',
            'replace_doc_bl'         => 'images/documents/bill_of_lading.jpg',
            'replace_doc_co'         => 'images/documents/certificate_of_origin.jpg',
            'replace_doc_packing'    => 'images/documents/packing_list.jpg',
            'replace_service_1'      => 'images/services/sea_air_imports.jpg',
            'replace_service_2'      => 'images/services/exports_cargo.jpg',
            'replace_service_3'      => 'images/services/saber_sfda.jpg',
            'replace_service_4'      => 'images/services/transit_freezones.jpg',
            'replace_service_5'      => 'images/services/hs_code_consulting.jpg'
        ];

        foreach ($imageMap as $inputName => $relPath) {
            if (!empty($_FILES[$inputName]['name']) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                    View::saveUploadedAsset($_FILES[$inputName]['tmp_name'], $relPath);
                }
            }
        }

        // 4. Handle Adding Multiple New Hero Slides from Device
        if (!empty($_FILES['hero_add_slides']['name'][0])) {
            $curr = View::setting('hero_images', '');
            $list = !empty($curr) ? array_filter(array_map('trim', explode("\n", str_replace("\r", "", $curr)))) : [
                'images/hero_ship.jpg',
                'images/reach_stacker.jpg',
                'images/panoramic_containers.png',
                'images/services/sea_air_imports.jpg'
            ];

            foreach ($_FILES['hero_add_slides']['name'] as $k => $name) {
                if ($_FILES['hero_add_slides']['error'][$k] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                        $filename = 'hero_' . time() . '_' . $k . '.' . $ext;
                        if (View::saveUploadedAsset($_FILES['hero_add_slides']['tmp_name'][$k], 'images/hero_slides/' . $filename)) {
                            $list[] = 'images/hero_slides/' . $filename;
                        }
                    }
                }
            }
            $this->saveSetting('hero_images', implode("\n", array_unique($list)), 'cms');
        } elseif (!empty($_FILES['hero_add_slide']['name']) && $_FILES['hero_add_slide']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['hero_add_slide']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $filename = 'slide_' . time() . '.' . $ext;
                if (View::saveUploadedAsset($_FILES['hero_add_slide']['tmp_name'], 'images/hero_slides/' . $filename)) {
                    $curr = View::setting('hero_images', '');
                    $list = !empty($curr) ? array_filter(array_map('trim', explode("\n", str_replace("\r", "", $curr)))) : [
                        'images/hero_ship.jpg',
                        'images/reach_stacker.jpg',
                        'images/panoramic_containers.png',
                        'images/services/sea_air_imports.jpg'
                    ];
                    $list[] = 'images/hero_slides/' . $filename;
                    $this->saveSetting('hero_images', implode("\n", array_unique($list)), 'cms');
                }
            }
        }

        // 5. Handle Deleting a Hero Slide
        if (!empty($_POST['delete_hero_slide'])) {
            $toDelete = trim($_POST['delete_hero_slide']);
            $curr = View::setting('hero_images', '');
            $list = !empty($curr) ? array_filter(array_map('trim', explode("\n", str_replace("\r", "", $curr)))) : [
                'images/hero_ship.jpg',
                'images/reach_stacker.jpg',
                'images/panoramic_containers.png',
                'images/services/sea_air_imports.jpg'
            ];
            $list = array_values(array_filter($list, fn($item) => $item !== $toDelete));
            $this->saveSetting('hero_images', implode("\n", $list), 'cms');
        }

        View::clearSettingsCache();
        Security::auditLog('settings_updated', 'site_settings', null, "تحديث إعدادات الموقع، الشعار، وصور الصفحات");
        View::setFlash('success', 'تم حفظ كافة الإعدادات، الشعار، وتحديث صور الموقع بنجاح.');
        header('Location: ' . View::url('admin/settings'));
        exit;
    }

    private function saveSetting(string $key, string $value, string $group = 'general'): void {
        $exists = Database::fetch("SELECT id FROM site_settings WHERE setting_key = :k LIMIT 1", ['k' => $key]);
        if ($exists) {
            Database::update('site_settings', ['setting_value' => $value], 'setting_key = :k', ['k' => $key]);
        } else {
            Database::insert('site_settings', [
                'setting_key'   => $key,
                'setting_value' => $value,
                'setting_group' => $group
            ]);
        }
    }
}
