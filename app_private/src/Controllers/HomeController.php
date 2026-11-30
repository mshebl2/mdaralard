<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;
use Madar\Security;

class HomeController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        // Fetch published articles for homepage section
        $articles = Database::fetchAll(
            "SELECT * FROM `articles` WHERE `is_published` = 1 ORDER BY `published_at` DESC LIMIT 3"
        );

        // Fetch ports and statistics
        $stats = [
            'shipments_count' => '35,000+',
            'experience_years'=> '15+',
            'ports_count'     => '12',
            'rating'          => '4.9'
        ];

        View::render('home', [
            'pageTitle'       => View::lang() === 'en' ? 'Madar Alard | Customs Clearance & Logistics Saudi Arabia' : 'مدار الأرض للتخليص الجمركي والخدمات اللوجستية | المملكة العربية السعودية',
            'metaDescription' => View::lang() === 'en' ? 'Fast, compliant customs clearance and logistics operations across all Saudi seaports, airports, and border crossings.' : 'نساعدك على تجهيز وتدقيق مستندات شحنتك ومتابعة إجراءات التخليص الجمركي باحترافية عبر كافة المنافذ الجوية والبحرية والبرية السعودية حتى الفسح النهائي بأسرع وقت وأقل تكلفة.',
            'articles'        => $articles,
            'stats'           => $stats
        ], 'main');
    }

    public function about(): void {
        View::render('about', [
            'pageTitle'       => View::lang() === 'en' ? 'About Madar Alard | Customs Clearance Establishment' : 'عن مدار الأرض | مؤسسة مدار الأرض للتخليص الجمركي',
            'metaDescription' => View::lang() === 'en' ? 'Learn about Madar Alard Customs Clearance Establishment with over 15 years of leadership in Saudi logistics and customs operations.' : 'تعرف على مؤسسة مدار الأرض للتخليص الجمركي، خبرة تتجاوز 15 عاماً في قيادة التخليص الجمركي والدعم اللوجستي بالمملكة العربية السعودية.'
        ], 'main');
    }

    public function whyUs(): void {
        View::render('why-us', [
            'pageTitle'       => View::lang() === 'en' ? 'Why Madar Alard? | Speed & Compliance in Customs Clearance' : 'لماذا مدار الأرض؟ | موثوقية وسرعة في التخليص الجمركي',
            'metaDescription' => View::lang() === 'en' ? 'Why leading importers and manufacturers choose Madar Alard across Saudi ports and borders.' : 'لماذا يختار كبار المستوردين والمصنعين مؤسسة مدار الأرض للتخليص الجمركي عبر منافذ المملكة.'
        ], 'main');
    }

    public function track(): void {
        $query = Security::clean($_GET['ref'] ?? '');
        $shipment = null;
        $error = null;

        if (!empty($query)) {
            $shipment = Database::fetch(
                "SELECT s.*, c.name as client_name, c.company_name 
                 FROM `shipments` s
                 JOIN `clients` c ON c.id = s.client_id
                 WHERE s.tracking_no = :q OR s.bl_number = :q OR s.customs_declaration_no = :q
                 LIMIT 1",
                ['q' => $query]
            );

            if (!$shipment) {
                $error = View::lang() === 'en' 
                    ? 'No shipment found matching reference, B/L, or declaration number: ' . htmlspecialchars($query)
                    : 'لم يتم العثور على أي شحنة مسجلة برقم المرجع أو البوليصة أو البيان المدخل: ' . htmlspecialchars($query);
            }
        }

        View::render('track', [
            'pageTitle'       => View::lang() === 'en' ? 'Track Shipment Status | Madar Alard Customs' : 'تتبع حالة الشحنة الجمركية | مدار الأرض',
            'metaDescription' => View::lang() === 'en' ? 'Track your customs declaration status and clearance progress live with Madar Alard.' : 'استعلم عن حالة الفسح الجمركي والمسار الجمركي لشحنتك برقم البيان أو البوليصة.',
            'query'           => $query,
            'shipment'        => $shipment,
            'error'           => $error
        ], 'main');
    }

    public function sitemap(): void {
        $articles = Database::fetchAll("SELECT slug, updated_at FROM articles WHERE is_published = 1");
        $baseUrl = rtrim($this->config['app_url'], '/');

        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>';
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        $staticPages = ['', 'about', 'services', 'demurrage-guide', 'quote', 'track', 'blog'];
        foreach ($staticPages as $p) {
            $loc = $p === '' ? $baseUrl : "$baseUrl/$p";
            echo "<url><loc>{$loc}</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>";
        }

        foreach ($articles as $a) {
            $loc = "$baseUrl/blog/" . rawurlencode($a['slug']);
            $lastmod = date('Y-m-d', strtotime($a['updated_at'] ?? 'now'));
            echo "<url><loc>{$loc}</loc><lastmod>{$lastmod}</lastmod><changefreq>monthly</changefreq><priority>0.6</priority></url>";
        }

        echo '</urlset>';
        exit;
    }

    public function robots(): void {
        $baseUrl = rtrim($this->config['app_url'], '/');
        header('Content-Type: text/plain; charset=utf-8');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin/\n";
        echo "Disallow: /portal/\n";
        echo "Sitemap: {$baseUrl}/sitemap.xml\n";
        exit;
    }
}
