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
        $quote = null;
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
                // Check if reference matches a Quote / RFQ transaction
                $quote = Database::fetch(
                    "SELECT * FROM `quotes` WHERE reference_no = :q OR reference_no LIKE :ql LIMIT 1",
                    ['q' => $query, 'ql' => '%' . $query]
                );

                if ($quote) {
                    if (!empty($quote['phone'])) {
                        $_SESSION['client_phone'] = $quote['phone'];
                    }
                } else {
                    $error = View::lang() === 'en' 
                        ? 'No shipment or quotation request found matching reference: ' . htmlspecialchars($query)
                        : 'لم يتم العثور على أي شحنة أو طلب تسعير مطابق لرقم المرجع: ' . htmlspecialchars($query);
                }
            }
        }

        View::render('track', [
            'pageTitle'       => View::lang() === 'en' ? 'Track Shipment Status | Madar Alard Customs' : 'تتبع حالة الشحنة الجمركية | مدار الأرض',
            'metaDescription' => View::lang() === 'en' ? 'Track your customs declaration status and clearance progress live with Madar Alard.' : 'استعلم عن حالة الفسح الجمركي والمسار الجمركي لشحنتك برقم البيان أو البوليصة.',
            'query'           => $query,
            'shipment'        => $shipment,
            'quote'           => $quote,
            'error'           => $error
        ], 'main');
    }

    public function sitemap(): void {
        $baseUrl = rtrim($this->config['app_url'], '/');
        $today = date('Y-m-d');

        try {
            $articles = Database::fetchAll("SELECT slug, updated_at, created_at FROM articles WHERE is_published = 1 ORDER BY id ASC");
        } catch (\Throwable $e) {
            $articles = [];
        }

        try {
            $services = Database::fetchAll("SELECT slug, updated_at FROM services WHERE is_active = 1 ORDER BY id ASC");
        } catch (\Throwable $e) {
            $services = [];
        }

        header('Content-Type: application/xml; charset=utf-8');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        // 1. Core High-Priority Pages
        $corePages = [
            ''                => ['freq' => 'daily',   'prio' => '1.0'],
            'services'        => ['freq' => 'weekly',  'prio' => '0.9'],
            'quote'           => ['freq' => 'weekly',  'prio' => '0.9'],
            'demurrage-guide' => ['freq' => 'weekly',  'prio' => '0.9'],
            'blog'            => ['freq' => 'daily',   'prio' => '0.9'],
            'about'           => ['freq' => 'monthly', 'prio' => '0.8'],
            'track'           => ['freq' => 'daily',   'prio' => '0.8']
        ];

        foreach ($corePages as $slug => $meta) {
            $loc = $slug === '' ? $baseUrl : "$baseUrl/$slug";
            $arAlt = $slug === '' ? "$baseUrl/?lang=ar" : "$baseUrl/$slug?lang=ar";
            $enAlt = $slug === '' ? "$baseUrl/?lang=en" : "$baseUrl/$slug?lang=en";

            echo "  <url>\n";
            echo "    <loc>{$loc}</loc>\n";
            echo "    <xhtml:link rel=\"alternate\" hreflang=\"ar\" href=\"{$arAlt}\"/>\n";
            echo "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"{$enAlt}\"/>\n";
            echo "    <lastmod>{$today}</lastmod>\n";
            echo "    <changefreq>{$meta['freq']}</changefreq>\n";
            echo "    <priority>{$meta['prio']}</priority>\n";
            echo "  </url>\n";
        }

        // 2. Specialized Customs Services
        foreach ($services as $s) {
            $slug = $s['slug'];
            $loc = "$baseUrl/services/" . rawurlencode($slug);
            $arAlt = "$baseUrl/services/" . rawurlencode($slug) . "?lang=ar";
            $enAlt = "$baseUrl/services/" . rawurlencode($slug) . "?lang=en";
            $lastmod = !empty($s['updated_at']) ? date('Y-m-d', strtotime($s['updated_at'])) : $today;

            echo "  <url>\n";
            echo "    <loc>{$loc}</loc>\n";
            echo "    <xhtml:link rel=\"alternate\" hreflang=\"ar\" href=\"{$arAlt}\"/>\n";
            echo "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"{$enAlt}\"/>\n";
            echo "    <lastmod>{$lastmod}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.85</priority>\n";
            echo "  </url>\n";
        }

        // 3. Knowledge Hub & Customs Blog Articles
        foreach ($articles as $a) {
            $slug = $a['slug'];
            $loc = "$baseUrl/blog/" . rawurlencode($slug);
            $arAlt = "$baseUrl/blog/" . rawurlencode($slug) . "?lang=ar";
            $enAlt = "$baseUrl/blog/" . rawurlencode($slug) . "?lang=en";
            $lastmod = !empty($a['updated_at']) ? date('Y-m-d', strtotime($a['updated_at'])) : (!empty($a['created_at']) ? date('Y-m-d', strtotime($a['created_at'])) : $today);

            echo "  <url>\n";
            echo "    <loc>{$loc}</loc>\n";
            echo "    <xhtml:link rel=\"alternate\" hreflang=\"ar\" href=\"{$arAlt}\"/>\n";
            echo "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"{$enAlt}\"/>\n";
            echo "    <lastmod>{$lastmod}</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.8</priority>\n";
            echo "  </url>\n";
        }

        echo '</urlset>' . "\n";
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
