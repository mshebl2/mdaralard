<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;
use Madar\Auth;

class BlogController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        $category = Security::clean($_GET['cat'] ?? '');
        $keyword = Security::clean($_GET['q'] ?? '');

        $sql = "SELECT * FROM `articles` WHERE `is_published` = 1";
        $params = [];

        if (!empty($category)) {
            $sql .= " AND `category` = :cat";
            $params['cat'] = $category;
        }

        if (!empty($keyword)) {
            $sql .= " AND (`title` LIKE :kw OR `excerpt` LIKE :kw OR `content` LIKE :kw)";
            $params['kw'] = '%' . $keyword . '%';
        }

        $sql .= " ORDER BY `published_at` DESC";
        $articles = Database::fetchAll($sql, $params);

        // Fetch categories list
        $categories = Database::fetchAll(
            "SELECT `category`, COUNT(*) as cnt FROM `articles` WHERE `is_published` = 1 GROUP BY `category`"
        );

        View::render('blog', [
            'pageTitle'       => View::lang() === 'en' ? 'Customs Knowledge Hub & Guides | Madar Alard Establishment' : 'المدونة والدليل الجمركي | مؤسسة مدار الأرض للتخليص الجمركي',
            'metaDescription' => View::lang() === 'en' ? 'Your expert guide to Saudi customs regulations, SABER, SFDA platforms, tariff classifications, and demurrage avoidance.' : 'دليلك المعرفي المتخصص في أنظمة الجمارك السعودية، منصات سابر وهيئة الغذاء والدواء، تصنيف بنود التعريفة، وتجنب غرامات التأخير بالموانئ.',
            'articles'        => $articles,
            'categories'      => $categories,
            'activeCategory'  => $category,
            'keyword'         => $keyword
        ], 'main');
    }

    public function show(string $slug): void {
        $article = Database::fetch("SELECT * FROM `articles` WHERE `slug` = :slug LIMIT 1", ['slug' => $slug]);

        if (!$article) {
            http_response_code(404);
            View::render('errors.404', [
                'pageTitle'       => 'المقال غير موجود | 404',
                'metaDescription' => 'عذراً، المقال المطلوب غير موجود أو تم نقله.'
            ], 'main');
            return;
        }

        // Check if unpublished and not staff
        if (!$article['is_published'] && !Auth::isStaff()) {
            http_response_code(404);
            View::render('errors.404', [
                'pageTitle'       => 'المقال غير متاح | 404',
                'metaDescription' => 'المقال قيد المراجعة ولم يتم نشره بعد.'
            ], 'main');
            return;
        }

        // Increment views
        Database::query("UPDATE `articles` SET `views_count` = `views_count` + 1 WHERE `id` = :id", ['id' => $article['id']]);

        // Fetch related articles
        $related = Database::fetchAll(
            "SELECT * FROM `articles` WHERE `id` != :id AND `is_published` = 1 ORDER BY `published_at` DESC LIMIT 3",
            ['id' => $article['id']]
        );

        View::render('blog-detail', [
            'pageTitle'       => ($article['meta_title'] ?: $article['title']) . ' | مدار الأرض',
            'metaDescription' => $article['meta_description'] ?: $article['excerpt'],
            'article'         => $article,
            'related'         => $related
        ], 'main');
    }
}
