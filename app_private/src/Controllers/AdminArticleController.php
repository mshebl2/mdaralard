<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;

class AdminArticleController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        $articles = Database::fetchAll("SELECT * FROM articles ORDER BY published_at DESC");

        View::render('admin.articles.index', [
            'pageTitle' => 'إدارة المقالات والأدلة الجمركية | لوحة الموظفين',
            'articles'  => $articles
        ], 'admin');
    }

    public function create(): void {
        View::render('admin.articles.edit', [
            'pageTitle' => 'كتابة مقال أو دليل جمركي جديد | مدار الأرض',
            'article'   => null
        ], 'admin');
    }

    public function store(): void {
        $title = Security::clean($_POST['title'] ?? '');
        $category = Security::clean($_POST['category'] ?? 'إرشادات جمركية');
        $slug = Security::clean($_POST['slug'] ?? '');
        $excerpt = Security::clean($_POST['excerpt'] ?? '');
        $content = $_POST['content'] ?? '';
        $author = Security::clean($_POST['author_name'] ?? 'فريق خبراء مدار الأرض');
        $readTime = (int)($_POST['read_time_minutes'] ?? 5);
        $isPublished = !empty($_POST['is_published']) ? 1 : 0;
        $metaTitle = Security::clean($_POST['meta_title'] ?? '');
        $metaDesc = Security::clean($_POST['meta_description'] ?? '');

        if (empty($slug)) {
            $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($title));
            $slug = trim($slug, '-');
        }

        // Check unique slug
        $cnt = Database::fetch("SELECT id FROM articles WHERE slug = :s LIMIT 1", ['s' => $slug]);
        if ($cnt) {
            $slug .= '-' . time();
        }

        $id = Database::insert('articles', [
            'title'             => $title,
            'slug'              => $slug,
            'category'          => $category,
            'excerpt'           => $excerpt,
            'content'           => $content,
            'image_url'         => 'assets/images/panoramic_containers.png',
            'author_name'       => $author,
            'read_time_minutes' => max(1, $readTime),
            'is_published'      => $isPublished,
            'published_at'      => date('Y-m-d H:i:s'),
            'meta_title'        => $metaTitle,
            'meta_description'  => $metaDesc,
            'created_at'        => date('Y-m-d H:i:s')
        ]);

        Security::auditLog('article_created', 'article', $id, "نشر مقال جديد: {$title}");
        View::setFlash('success', "تم حفظ المقال بنجاح!");
        header('Location: ' . View::url('admin/articles'));
        exit;
    }

    public function edit(string $id): void {
        $article = Database::fetch("SELECT * FROM articles WHERE id = :id LIMIT 1", ['id' => (int)$id]);

        if (!$article) {
            View::setFlash('error', 'المقال غير موجود.');
            header('Location: ' . View::url('admin/articles'));
            exit;
        }

        View::render('admin.articles.edit', [
            'pageTitle' => "تعديل المقال: {$article['title']} | مدار الأرض",
            'article'   => $article
        ], 'admin');
    }

    public function update(string $id): void {
        $article = Database::fetch("SELECT * FROM articles WHERE id = :id LIMIT 1", ['id' => (int)$id]);

        if (!$article) {
            View::setFlash('error', 'المقال غير موجود.');
            header('Location: ' . View::url('admin/articles'));
            exit;
        }

        $title = Security::clean($_POST['title'] ?? $article['title']);
        $category = Security::clean($_POST['category'] ?? $article['category']);
        $slug = Security::clean($_POST['slug'] ?? $article['slug']);
        $excerpt = Security::clean($_POST['excerpt'] ?? $article['excerpt']);
        $content = $_POST['content'] ?? $article['content'];
        $author = Security::clean($_POST['author_name'] ?? $article['author_name']);
        $readTime = (int)($_POST['read_time_minutes'] ?? $article['read_time_minutes']);
        $isPublished = isset($_POST['is_published']) ? 1 : 0;
        $metaTitle = Security::clean($_POST['meta_title'] ?? '');
        $metaDesc = Security::clean($_POST['meta_description'] ?? '');

        Database::update('articles', [
            'title'             => $title,
            'slug'              => $slug,
            'category'          => $category,
            'excerpt'           => $excerpt,
            'content'           => $content,
            'author_name'       => $author,
            'read_time_minutes' => max(1, $readTime),
            'is_published'      => $isPublished,
            'meta_title'        => $metaTitle,
            'meta_description'  => $metaDesc,
            'updated_at'        => date('Y-m-d H:i:s')
        ], 'id = :id', ['id' => $article['id']]);

        Security::auditLog('article_updated', 'article', $article['id'], "تعديل مقال: {$title}");
        View::setFlash('success', "تم تحديث المقال بنجاح!");
        header('Location: ' . View::url('admin/articles'));
        exit;
    }
}
