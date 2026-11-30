<?php
namespace Madar\Controllers;

use Madar\Database;
use Madar\View;

class ServiceController {
    protected array $config;

    public function __construct(array $config) {
        $this->config = $config;
    }

    public function index(): void {
        View::render('services', [
            'pageTitle'       => View::lang() === 'en' ? 'Customs Clearance Services & Logistics Solutions | Madar Alard' : 'خدمات التخليص الجمركي والحلول اللوجستية المتكاملة | مدار الأرض',
            'metaDescription' => View::lang() === 'en' ? 'Comprehensive range of customs clearance solutions: sea and air import, export, SABER & SFDA compliance, and transit across Saudi ports.' : 'نطاق شامل من حلول التخليص اللوجستي: تخليص الواردات البحرية والجوية، الصادرات، شهادات سابر وهيئة الغذاء والدواء، والترانزيت عبر الموانئ والمنافذ السعودية.'
        ], 'main');
    }

    public function show(string $slug): void {
        $services = [
            'sea-air-imports' => [
                'title'       => 'تخليص الواردات البحرية والجوية',
                'category'    => 'الواردات العامة',
                'badge'       => 'حاويات كاملة FCL ومشتركة LCL • شحن جوي',
                'description' => 'إدارة شاملة لفسح شحنات الحاويات الكاملة والمجزأة والبضائع الجوية عبر كافة موانئ ومطارات المملكة مع التدقيق المسبق لإذن التسليم الملاحي.',
                'ports'       => 'ميناء الملك عبد العزيز بالدمام، ميناء جدة الإسلامي، مطار الملك خالد بالرياض، مطار الملك فهد بالدمام',
                'lead_time'   => '24 - 48 ساعة من اكتمال المستندات',
                'service_key' => 'sea_import',
                'image'       => 'images/services/sea_air_imports.jpg'
            ],
            'exports' => [
                'title'       => 'تخليص وتجهيز الصادرات الوطنية',
                'category'    => 'الصادرات السعودية',
                'badge'       => 'صناعات وطنية • مواد كيميائية • منتجات استهلاكية',
                'description' => 'تسهيل خروج المنتجات السعودية للأسواق الخليجية والعالمية مع استخراج شهادات المنشأ وإعداد بيانات التصدير الجمركية بدقة.',
                'ports'       => 'جمرك جسر الملك فهد، منفذ البطحاء، ميناء الدمام، ميناء جدة',
                'lead_time'   => '12 - 24 ساعة للفسح النهائي',
                'service_key' => 'export',
                'image'       => 'images/services/exports_cargo.jpg'
            ],
            'saber-sfda' => [
                'title'       => 'شهادات سابر وهيئة الغذاء والدواء (SABER & SFDA)',
                'category'    => 'المطابقة واللوائح',
                'badge'       => 'شهادات PCoC و SCoC • تسجيل المنتجات الغذائية والطبية',
                'description' => 'فريق متخصص في إصدار شهادات المطابقة لتقليل نسب التفتيش وتوجيه المعاملات نحو المسار الأخضر الفوري.',
                'ports'       => 'كافة منافذ المملكة الجمركية',
                'lead_time'   => 'خدمة استشارية وإصدار خلال ساعات',
                'service_key' => 'consultation',
                'image'       => 'images/services/saber_sfda.jpg'
            ],
            'transit-freezones' => [
                'title'       => 'خدمات الترانزيت والمناطق الحرة واللوجستية',
                'category'    => 'العبور الدولي',
                'badge'       => 'ترانزيت مباشر • إيداع مستودعات • مناطق خاصة',
                'description' => 'إجراءات عبور الشحنات (Transit) عبر الأراضي السعودية بين دول الجوار وإيداع البضائع في المناطق اللوجستية الحرة.',
                'ports'       => 'المنافذ البرية والبحرية الحدودية',
                'lead_time'   => 'متابعة ميدانية مستمرة حتى الخروج',
                'service_key' => 'transit',
                'image'       => 'images/services/transit_freezones.jpg'
            ],
            'hs-code-consulting' => [
                'title'       => 'الاستشارات الجمركية وبنود التعريفة (HS Code)',
                'category'    => 'الدراسات والتعريفة',
                'badge'       => 'تصنيف دقيق • تقدير الرسوم • دراسات الالتزام',
                'description' => 'تدقيق الكتالوجات الفنية وتحديد بنود النظام المنسق لحماية المستوردين من غرامات فروقات الرسوم والتعطيل.',
                'ports'       => 'الرياض، الدمام، جدة (خدمة على مستوى المملكة)',
                'lead_time'   => 'استشارة فورية خلال يوم العمل',
                'service_key' => 'consultation',
                'image'       => 'images/services/hs_code_consulting.jpg'
            ]
        ];

        $service = $services[$slug] ?? null;

        if (!$service) {
            // Default to sea-air imports if unknown slug
            $service = $services['sea-air-imports'];
            $slug = 'sea-air-imports';
        }

        View::render('service-detail', [
            'pageTitle'       => $service['title'] . ' | مدار الأرض للتخليص الجمركي',
            'metaDescription' => $service['description'],
            'service'         => $service,
            'slug'            => $slug
        ], 'main');
    }

    public function demurrageGuide(): void {
        View::render('demurrage-guide', [
            'pageTitle'       => View::lang() === 'en' ? 'Comprehensive Guide: Preparing Import Documents Before Vessel Arrival | Madar Alard' : 'دليلك الشامل لتجهيز مستندات الاستيراد قبل وصول الباخرة | مدار الأرض',
            'metaDescription' => View::lang() === 'en' ? 'Practical guidelines and core document checklist for pre-clearance to avoid port demurrage and detention fees across Saudi seaports.' : 'خطوات عملية وقائمة المستندات الأساسية للتدقيق المسبق وتفادي رسوم الأرضيات وغرامات التأخير في موانئ المملكة العربية السعودية.'
        ], 'main');
    }
}
