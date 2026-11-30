<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;

class AdminServiceController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    /**
     * List all services in Admin Dashboard
     */
    public function index(): void {
        $services = Database::fetchAll("SELECT * FROM services ORDER BY sort_order ASC, id ASC");

        View::render('admin.services.index', [
            'pageTitle' => 'إدارة الخدمات الجمركية واللوجستية | مدار الأرض',
            'services'  => $services
        ], 'admin');
    }

    /**
     * Store new service
     */
    public function store(): void {
        $titleAr = Security::clean($_POST['title_ar'] ?? '');
        $titleEn = Security::clean($_POST['title_en'] ?? '');
        $slug = Security::clean($_POST['slug'] ?? '');
        $tagAr = Security::clean($_POST['tag_ar'] ?? 'خدمات جمركية');
        $tagEn = Security::clean($_POST['tag_en'] ?? 'Customs Service');
        $shortDescAr = Security::clean($_POST['short_desc_ar'] ?? '');
        $shortDescEn = Security::clean($_POST['short_desc_en'] ?? '');
        $badgeText = Security::clean($_POST['badge_text'] ?? '');
        $icon = Security::clean($_POST['icon'] ?? 'local_shipping');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = !empty($_POST['is_active']) ? 1 : 0;

        if (empty($titleAr)) {
            $_SESSION['error'] = 'يرجى إدخال مسمى الخدمة بالعربية على الأقل.';
            header('Location: ' . View::url('admin/services'));
            exit;
        }

        if (empty($slug)) {
            $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($titleAr));
            $slug = trim($slug, '-');
        }

        // Ensure unique slug
        $existing = Database::fetch("SELECT id FROM services WHERE slug = :s LIMIT 1", ['s' => $slug]);
        if ($existing) {
            $slug .= '-' . time();
        }

        // Handle Image Upload from device
        $imageUrl = 'images/services/sea_air_imports.jpg'; // default
        if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $filename = 'srv_' . time() . '_' . substr(md5(uniqid()), 0, 6) . '.' . $ext;
                $relPath = 'images/services/' . $filename;
                if (View::saveUploadedAsset($_FILES['image_file']['tmp_name'], $relPath)) {
                    $imageUrl = $relPath;
                }
            }
        }

        Database::insert('services', [
            'slug'          => $slug,
            'title_ar'      => $titleAr,
            'title_en'      => $titleEn,
            'tag_ar'        => $tagAr,
            'tag_en'        => $tagEn,
            'short_desc_ar' => $shortDescAr,
            'short_desc_en' => $shortDescEn,
            'badge_text'    => $badgeText,
            'icon'          => $icon,
            'image_url'     => $imageUrl,
            'sort_order'    => $sortOrder,
            'is_active'     => $isActive
        ]);

        $_SESSION['success'] = 'تم إضافة الخدمة الجديدة بنجاح.';
        header('Location: ' . View::url('admin/services'));
        exit;
    }

    /**
     * Update existing service
     */
    public function update(int|string $id): void {
        $id = (int)$id;
        $service = Database::fetch("SELECT * FROM services WHERE id = :id LIMIT 1", ['id' => $id]);
        if (!$service) {
            $_SESSION['error'] = 'الخدمة المطلوبة غير موجودة.';
            header('Location: ' . View::url('admin/services'));
            exit;
        }

        $titleAr = Security::clean($_POST['title_ar'] ?? $service['title_ar']);
        $titleEn = Security::clean($_POST['title_en'] ?? $service['title_en']);
        $slug = Security::clean($_POST['slug'] ?? $service['slug']);
        $tagAr = Security::clean($_POST['tag_ar'] ?? $service['tag_ar']);
        $tagEn = Security::clean($_POST['tag_en'] ?? $service['tag_en']);
        $shortDescAr = Security::clean($_POST['short_desc_ar'] ?? $service['short_desc_ar']);
        $shortDescEn = Security::clean($_POST['short_desc_en'] ?? $service['short_desc_en']);
        $badgeText = Security::clean($_POST['badge_text'] ?? $service['badge_text']);
        $icon = Security::clean($_POST['icon'] ?? $service['icon']);
        $sortOrder = (int)($_POST['sort_order'] ?? $service['sort_order']);
        $isActive = isset($_POST['is_active']) ? (int)$_POST['is_active'] : $service['is_active'];

        $imageUrl = $service['image_url'];

        // Handle Image Replacement from device
        if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $filename = 'srv_' . time() . '_' . substr(md5(uniqid()), 0, 6) . '.' . $ext;
                $relPath = 'images/services/' . $filename;
                if (View::saveUploadedAsset($_FILES['image_file']['tmp_name'], $relPath)) {
                    $imageUrl = $relPath;
                }
            }
        }

        Database::update('services', [
            'slug'          => $slug,
            'title_ar'      => $titleAr,
            'title_en'      => $titleEn,
            'tag_ar'        => $tagAr,
            'tag_en'        => $tagEn,
            'short_desc_ar' => $shortDescAr,
            'short_desc_en' => $shortDescEn,
            'badge_text'    => $badgeText,
            'icon'          => $icon,
            'image_url'     => $imageUrl,
            'sort_order'    => $sortOrder,
            'is_active'     => $isActive,
            'updated_at'    => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $id]);

        $_SESSION['success'] = 'تم تحديث بيانات الخدمة والصورة بنجاح.';
        header('Location: ' . View::url('admin/services'));
        exit;
    }

    /**
     * Delete service
     */
    public function delete(int|string $id): void {
        $id = (int)$id;
        Database::query("DELETE FROM services WHERE id = :id", ['id' => $id]);
        $_SESSION['success'] = 'تم حذف الخدمة بنجاح.';
        header('Location: ' . View::url('admin/services'));
        exit;
    }

    /**
     * Toggle active state
     */
    public function toggle(int|string $id): void {
        $id = (int)$id;
        $srv = Database::fetch("SELECT is_active FROM services WHERE id = :id LIMIT 1", ['id' => $id]);
        if ($srv) {
            $newVal = $srv['is_active'] ? 0 : 1;
            Database::query("UPDATE services SET is_active = :val WHERE id = :id", [
                'val' => $newVal,
                'id'  => $id
            ]);
            $_SESSION['success'] = $newVal ? 'تم تفعيل ظهور الخدمة في الموقع.' : 'تم إخفاء الخدمة من الموقع.';
        }
        header('Location: ' . View::url('admin/services'));
        exit;
    }

    public function seedDefaults(): void {
        $count = \Madar\DatabaseSeeder::seedServices(true);
        $_SESSION['success'] = "تمت استعادة وتحديث الخدمات اللوجستية الـ 5 الافتراضية بنجاح ({$count} خدمات).";
        header('Location: ' . View::url('admin/services'));
        exit;
    }
}
