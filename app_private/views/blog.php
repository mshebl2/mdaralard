<?php $isEn = (\Madar\View::lang() === 'en'); ?>
<!-- END: GlassHeader -->
<!-- BEGIN: PageHero -->
<section class="relative bg-brand-navyDeep text-white py-16 md:py-24 overflow-hidden" data-purpose="blog-hero" style="background-image: linear-gradient(rgba(10, 25, 47, 0.85), rgba(10, 25, 47, 0.92)), url('<?= \Madar\View::asset('images/panoramic_containers.png') ?>'); background-size: cover; background-position: center center;">
  <!-- Overlay Graphic Effect -->
  <div class="absolute inset-0 bg-gradient-to-t from-brand-navyDeep via-brand-navyDeep/80 to-transparent"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <!-- Badge -->
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-sky-400 text-xs font-bold mb-6">
      <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] animate-pulse"></span>
      <?= $isEn ? 'Knowledge Center & Customs Guides' : 'بوابة المعرفة الجمركية والإرشادات اللوجستية' ?>
    </div>
    <!-- Main Heading -->
    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black leading-tight tracking-tight text-white mb-6">
      <?= $isEn ? 'Customs Blog & <br class="hidden sm:inline"> Regulatory Guidelines' : 'المدونة والدليل الجمركي <br class="hidden sm:inline"> واللوائح التنظيمية' ?>
    </h1>
    <!-- Subtitle -->
    <p class="max-w-3xl mx-auto text-base sm:text-lg md:text-xl text-slate-300 font-normal leading-relaxed text-balance">
      <?= $isEn ? 'Practical articles, updates, and expert insights on Saudi customs clearance, SABER, SFDA compliance, and demurrage avoidance.' : 'مقالات وإرشادات عملية وتحديثات تنظيمية متخصصة حول إجراءات الفسح الجمركي ومنصات سابر والغذاء والدواء وتفادي غرامات التأخير.' ?>
    </p>
    <!-- Port Badges Bar -->
    <div class="mt-10 pt-8 border-t border-white/10 flex flex-wrap justify-center items-center gap-3 sm:gap-6 text-xs text-slate-300">
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= $isEn ? 'King Abdulaziz Port - Dammam' : 'ميناء الملك عبدالعزيز بالدمام' ?></span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= $isEn ? 'Jeddah Islamic Port' : 'ميناء جدة الإسلامي' ?></span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= $isEn ? 'King Khalid Int Airport - Riyadh' : 'مطار الملك خالد الدولي بالرياض' ?></span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= $isEn ? 'King Fahd Causeway' : 'جسر الملك فهد' ?></span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= $isEn ? 'King Abdulaziz Airport - Jeddah' : 'مطار الملك عبدالعزيز بجدة' ?></span>
    </div>
  </div>
</section>
<!-- END: PageHero -->

<!-- BEGIN: DetailedServicesGrid -->
<main class="py-16 md:py-24 bg-slate-50 flex-grow" data-purpose="services-listing">
  <div class="flex flex-col w-full">
    
    <!-- Title and Filters Bar -->
    <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-8">
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-capsule text-label-capsule mb-4">
            <span class="w-2 h-2 rounded-full bg-tertiary-container"></span>
            <span><?= $isEn ? 'Customs Knowledge Center' : 'مركز المعرفة الجمركي' ?></span>
          </div>
          <h2 class="font-headline-xl text-headline-xl text-on-surface mb-3">
            <?= $isEn ? 'Customs Blog & Knowledge Base' : 'المدونة والدليل الجمركي' ?>
          </h2>
          <p class="font-body-lg text-body-lg text-on-surface-variant">
            <?= $isEn ? 'Practical articles and guidelines on customs clearance, documentation, and HS Code classification in Saudi Arabia' : 'مقالات وإرشادات عملية حول التخليص الجمركي، تجهيز المستندات، وتصنيف البضائع في المملكة' ?>
          </p>
        </div>
        <div class="flex items-center gap-4 text-on-surface-variant font-body-sm text-body-sm">
          <div class="flex items-center gap-2 bg-surface-container-lowest px-4 py-2.5 rounded-full shadow-sm">
            <span class="material-symbols-outlined text-primary text-lg">article</span>
            <span><?= $isEn ? '+24 Updated Guides' : '+24 دليل عملي محدث' ?></span>
          </div>
          <div class="flex items-center gap-2 bg-surface-container-lowest px-4 py-2.5 rounded-full shadow-sm">
            <span class="material-symbols-outlined text-tertiary-container text-lg">verified</span>
            <span><?= $isEn ? 'Compliant with FASAH' : 'متوافق مع أنظمة فسح' ?></span>
          </div>
        </div>
      </div>

      <div class="mt-8 bg-surface-container-lowest rounded-lg p-3 shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <div class="relative flex-grow max-w-md">
          <span class="material-symbols-outlined absolute <?= $isEn ? 'left-4' : 'right-4' ?> top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
          <input class="w-full bg-surface-container-low text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md rounded-full <?= $isEn ? 'pl-12 pr-4' : 'pr-12 pl-4' ?> py-3 border-none focus:outline-none focus:ring-2 focus:ring-primary" id="blog-search-input" placeholder="<?= $isEn ? 'Search articles, HS Code, or requirements...' : 'ابحث عن مقال، رمز جمركي، أو متطلب...' ?>" type="text">
        </div>
        <div class="flex flex-wrap items-center gap-2" id="category-filters">
          <button class="filter-btn px-4 py-2 rounded-full font-label-capsule text-label-capsule bg-primary text-on-primary transition-all cursor-pointer" data-filter="all">
            <?= $isEn ? 'All' : 'الكل' ?>
          </button>
          <button class="filter-btn px-4 py-2 rounded-full font-label-capsule text-label-capsule bg-surface-container-low text-on-surface-variant hover:bg-primary-fixed hover:text-on-primary-fixed transition-all cursor-pointer" data-filter="import-export">
            <?= $isEn ? 'Import & Export' : 'الاستيراد والتصدير' ?>
          </button>
          <button class="filter-btn px-4 py-2 rounded-full font-label-capsule text-label-capsule bg-surface-container-low text-on-surface-variant hover:bg-primary-fixed hover:text-on-primary-fixed transition-all cursor-pointer" data-filter="documents">
            <?= $isEn ? 'Documentation' : 'تجهيز المستندات' ?>
          </button>
          <button class="filter-btn px-4 py-2 rounded-full font-label-capsule text-label-capsule bg-surface-container-low text-on-surface-variant hover:bg-primary-fixed hover:text-on-primary-fixed transition-all cursor-pointer" data-filter="hs-code">
            <?= $isEn ? 'Regulations & HS Code' : 'الأنظمة والتعريفة HS Code' ?>
          </button>
          <button class="filter-btn px-4 py-2 rounded-full font-label-capsule text-label-capsule bg-surface-container-low text-on-surface-variant hover:bg-primary-fixed hover:text-on-primary-fixed transition-all cursor-pointer" data-filter="saber-sfda">
            <?= $isEn ? 'SABER & SFDA' : 'شهادات سابر والغذاء والدواء' ?>
          </button>
        </div>
      </div>
    </section>

    <!-- Featured Article Section -->
    <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
      <article class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 grid grid-cols-1 lg:grid-cols-12 border border-slate-100">
        <div class="lg:col-span-6 relative min-h-[280px] lg:min-h-[380px] overflow-hidden group">
          <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= $isEn ? 'Comprehensive Guide to Preparing Import Documents Before Vessel Arrival' : 'دليلك الشامل لتجهيز مستندات الاستيراد قبل وصول الباخرة' ?>" src="<?= \Madar\View::asset('images/services/sea_air_imports.jpg') ?>">
          <div class="absolute top-5 <?= $isEn ? 'left-5' : 'right-5' ?> bg-surface-container-lowest/90 backdrop-blur-md text-on-surface px-4 py-1.5 rounded-full font-label-capsule text-label-capsule shadow-sm flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-tertiary-container"></span>
            <span><?= $isEn ? 'Featured Guide' : 'مقال مميز' ?></span>
          </div>
        </div>
        <div class="lg:col-span-6 p-8 lg:p-12 flex flex-col justify-between">
          <div>
            <div class="flex flex-wrap items-center gap-3 mb-4">
              <span class="px-3.5 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-capsule text-label-capsule">
                <?= $isEn ? 'Documentation' : 'تجهيز المستندات' ?>
              </span>
              <span class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-body-sm">
                <span class="material-symbols-outlined text-base">calendar_today</span>
                <span><?= $isEn ? 'May 18, 2026' : '18 مايو 2026' ?></span>
              </span>
              <span class="flex items-center gap-1.5 text-on-surface-variant font-body-sm text-body-sm">
                <span class="material-symbols-outlined text-base">schedule</span>
                <span><?= $isEn ? '6 min read' : '6 دقائق قراءة' ?></span>
              </span>
            </div>
            <h3 class="font-headline-lg text-headline-lg text-on-surface mb-4 leading-snug">
              <?= $isEn ? 'Comprehensive Guide to Preparing Import Documents Before Vessel Arrival' : 'دليلك الشامل لتجهيز مستندات الاستيراد قبل وصول الباخرة' ?>
            </h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-8 leading-relaxed">
              <?= $isEn ? 'Learn the complete list of mandatory documents—from commercial invoices and certificates of origin to bills of lading and FASAH authorization—and how advance audit guarantees demurrage-free release.' : 'تعرف على القائمة الكاملة للوثائق الإلزامية—من الفاتورة التجارية وشهادة المنشأ إلى بوليصة الشحن وتفويض الفسح—وكيف يضمن التجهيز المسبق عبر منصة فسح خروج حاوياتك من الميناء دون غرامات أرضيات.' ?>
            </p>
          </div>
          <div class="flex items-center justify-between pt-4 border-t border-slate-100">
            <a class="inline-flex items-center gap-3 bg-tertiary-container hover:bg-tertiary text-on-tertiary font-label-capsule text-label-capsule px-6 py-3 rounded-full shadow-md transition-all group" href="<?= \Madar\View::url('demurrage-guide') ?>">
              <span><?= $isEn ? 'Read Guide' : 'اقرأ المقال' ?></span>
              <span class="w-7 h-7 rounded-full bg-surface-container-lowest/20 flex items-center justify-center group-hover:<?= $isEn ? 'translate-x-1' : '-translate-x-1' ?> transition-transform">
                <span class="material-symbols-outlined text-sm"><?= $isEn ? 'arrow_forward' : 'arrow_back' ?></span>
              </span>
            </a>
            <span class="font-body-sm text-body-sm text-on-surface-variant hidden sm:inline"><?= $isEn ? 'By: Customs Advisory Team' : 'إعداد: فريق الاستشارات الجمركية' ?></span>
          </div>
        </div>
      </article>
    </section>

    <!-- Articles Grid Section (Matching Exact Approved Stitch Cards) -->
    <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="articles-grid">
        <?php
        $fallbackArticles = [
            [
                'slug' => 'how-to-determine-hs-code-accurately',
                'title' => $isEn ? 'How to Accurately Determine HS Code to Avoid Customs Fines' : 'كيف تحدد رمز النظام المنسق (HS Code) بدقة لتفادي الغرامات الجمركية',
                'category' => $isEn ? 'Tariff & Classification' : 'التعريفة الجمركية',
                'excerpt' => $isEn ? 'Incorrect customs classification is a leading cause of container detention and hefty penalties. Learn how to identify the exact HS Code according to Saudi Customs tariffs.' : 'يعد التصنيف الجمركي الخاطئ من أكثر الأسباب التي تؤدي إلى احتجاز الحاويات وفرض غرامات باهظة؛ إليك كيفية تحديد رمز التعريفة الجمركية وفق جداول الجمارك السعودية.',
                'image_url' => 'images/services/hs_code_consulting.jpg',
                'read_time_minutes' => 8,
                'published_at' => '2026-11-28'
            ],
            [
                'slug' => 'saber-compliance-certificates-requirements',
                'title' => $isEn ? 'SABER Conformity Certification Requirements for Imported Products' : 'متطلبات شهادات المطابقة (سابر SABER) للمنتجات المستوردة',
                'category' => $isEn ? 'Standards & Conformity' : 'المواصفات والمقاييس',
                'excerpt' => $isEn ? 'Detailed guide to the SABER electronic portal and issuing Product Conformity (PCoC) and Shipment Conformity (SCoC) certificates for smooth import clearance.' : 'شرح تفصيلي لمنظومة سابر الإلكترونية وكيفية إصدار شهادة المطابقة للمنتج (PCoC) وشهادة مطابقة الإرسالية (SCoC) لضمان انسيابية دخول بضائعك.',
                'image_url' => 'images/services/saber_sfda.jpg',
                'read_time_minutes' => 5,
                'published_at' => '2026-11-28'
            ],
            [
                'slug' => 'fcl-vs-lcl-customs-clearance-differences',
                'title' => $isEn ? 'FCL vs. LCL: Understanding Key Customs Clearance Differences' : 'الفرق بين الشحن الكامل (FCL) والشحن الجزئي (LCL) في الفسح الجمركي',
                'category' => $isEn ? 'Shipping Solutions' : 'حلول الشحن',
                'excerpt' => $isEn ? 'Comprehensive comparison between full container load and consolidated cargo in terms of speed, handling charges, and inspection procedures in Saudi ports.' : 'مقارنة شاملة بين شحن الحاويات الكاملة والشحنات المجمعة من حيث السرعة والتكلفة وإجراءات الفحص والمعاينة في الموانئ السعودية.',
                'image_url' => 'images/reach_stacker.jpg',
                'read_time_minutes' => 7,
                'published_at' => '2026-11-28'
            ],
            [
                'slug' => 'sfda-food-medical-clearance-procedures',
                'title' => $isEn ? 'SFDA Clearance Procedures for Food, Cosmetics & Medical Supplies' : 'إجراءات فسح المنتجات الغذائية والطبية عبر منصة هيئة الغذاء والدواء (SFDA)',
                'category' => $isEn ? 'Regulatory Compliance' : 'لوائح تنظيمية',
                'excerpt' => $isEn ? 'Importer guide for facility registration, food label compliance, and meeting electronic clearance standards for food, cosmetic, and medical goods.' : 'دليل المستوردين لتسجيل المنشآت، مطابقة البطاقة الغذائية، واستيفاء متطلبات الفسح الإلكتروني السريع للأغذية والمستلزمات الطبية.',
                'image_url' => 'images/services/transit_freezones.jpg',
                'read_time_minutes' => 6,
                'published_at' => '2026-11-28'
            ],
            [
                'slug' => 'common-reasons-for-customs-delays-how-to-avoid',
                'title' => $isEn ? 'Top Causes of Port Delays in Saudi Arabia and How to Prevent Them' : 'أهم أسباب تأخير الشحنات في الموانئ السعودية وكيفية تجنبها',
                'category' => $isEn ? 'Documentation' : 'تجهيز المستندات',
                'excerpt' => $isEn ? 'Analysis of common errors in invoices and bills of lading, and how pre-arrival auditing helps eliminate demurrage fees and container storage costs.' : 'تحليل لأكثر الأخطاء شيوعاً في الفواتير وبوالص الشحن وكيف تساعد المراجعة المسبقة في تفادي التأخير وغرامات الأرضيات بالموانئ.',
                'image_url' => 'images/services/land_transport.jpg',
                'read_time_minutes' => 5,
                'published_at' => '2026-11-28'
            ],
            [
                'slug' => 'import-documents-guide-before-vessel-arrival',
                'title' => $isEn ? 'Comprehensive Guide to Preparing Import Documents Before Vessel Arrival' : 'دليلك الشامل لتجهيز مستندات الاستيراد قبل وصول الباخرة',
                'category' => $isEn ? 'Customs Guides' : 'إرشادات جمركية',
                'excerpt' => $isEn ? 'Mandatory operational steps to prepare bills of lading, invoices, and SABER certificates prior to vessel docking to avoid port storage and demurrage fees.' : 'تعرف على الخطوات الميدانية الإلزامية لتجهيز بوالص الشحن والفواتير وشهادات سابر قبل رسو السفينة لتجنب رسوم الأرضيات وغرامات التأخير بالموانئ السعودية.',
                'image_url' => 'images/services/sea_air_imports.jpg',
                'read_time_minutes' => 6,
                'published_at' => '2026-11-28'
            ]
        ];

        $itemsToRender = !empty($articles) ? $articles : $fallbackArticles;

        $enArticleMap = [
            'import-documents-guide-before-vessel-arrival' => [
                'title' => 'Comprehensive Guide to Preparing Import Documents Before Vessel Arrival',
                'category' => 'Customs Guides',
                'excerpt' => 'Mandatory operational steps to prepare bills of lading, invoices, and SABER certificates prior to vessel docking to avoid port storage and demurrage fees.'
            ],
            'how-to-determine-hs-code-accurately' => [
                'title' => 'How to Accurately Determine HS Code to Avoid Customs Fines',
                'category' => 'Tariff & Classification',
                'excerpt' => 'Incorrect customs classification is a leading cause of container detention and hefty penalties. Learn how to identify the exact HS Code according to Saudi Customs tariffs.'
            ],
            'saber-compliance-certificates-requirements' => [
                'title' => 'SABER Conformity Certification Requirements for Imported Products',
                'category' => 'Standards & Conformity',
                'excerpt' => 'Detailed guide to the SABER electronic portal and issuing Product Conformity (PCoC) and Shipment Conformity (SCoC) certificates for smooth import clearance.'
            ],
            'fcl-vs-lcl-customs-clearance-differences' => [
                'title' => 'FCL vs. LCL: Understanding Key Customs Clearance Differences',
                'category' => 'Shipping Solutions',
                'excerpt' => 'Comprehensive comparison between full container load and consolidated cargo in terms of speed, handling charges, and inspection procedures in Saudi ports.'
            ],
            'sfda-food-medical-clearance-procedures' => [
                'title' => 'SFDA Clearance Procedures for Food, Cosmetics & Medical Supplies',
                'category' => 'Regulatory Compliance',
                'excerpt' => 'Importer guide for facility registration, food label compliance, and meeting electronic clearance standards for food, cosmetic, and medical goods.'
            ],
            'common-reasons-for-customs-delays-how-to-avoid' => [
                'title' => 'Top Causes of Port Delays in Saudi Arabia and How to Prevent Them',
                'category' => 'Documentation',
                'excerpt' => 'Analysis of common errors in invoices and bills of lading, and how pre-arrival auditing helps eliminate demurrage fees and container storage costs.'
            ]
        ];

        foreach ($itemsToRender as $art):
            $artTitle = $art['title'];
            $artCategory = $art['category'];
            $artExcerpt = $art['excerpt'];

            if ($isEn && isset($enArticleMap[$art['slug']])) {
                $artTitle = $enArticleMap[$art['slug']]['title'];
                $artCategory = $enArticleMap[$art['slug']]['category'];
                $artExcerpt = $enArticleMap[$art['slug']]['excerpt'];
            }

            // Map category to CSS filter class
            $cat = $art['category'] ?? '';
            $catFilter = 'documents';
            if (strpos($cat, 'التعريفة') !== false || strpos($cat, 'Tariff') !== false || strpos($cat, 'HS') !== false) {
                $catFilter = 'hs-code';
            } elseif (strpos($cat, 'سابر') !== false || strpos($cat, 'SABER') !== false || strpos($cat, 'المواصفات') !== false || strpos($cat, 'الغذاء') !== false || strpos($cat, 'لوائح') !== false || strpos($cat, 'Compliance') !== false) {
                $catFilter = 'saber-sfda';
            } elseif (strpos($cat, 'شحن') !== false || strpos($cat, 'Shipping') !== false || strpos($cat, 'استيراد') !== false || strpos($cat, 'Import') !== false || strpos($cat, 'ترانزيت') !== false) {
                $catFilter = 'import-export';
            }

            $imgSrc = !empty($art['image_url']) ? \Madar\View::asset($art['image_url']) : \Madar\View::asset('images/services/sea_air_imports.jpg');
            $readMins = (int)($art['read_time_minutes'] ?? 5);
            $pubDate = !empty($art['published_at']) ? date('M d, Y', strtotime($art['published_at'])) : ($isEn ? 'Nov 28, 2026' : '28 نوفمبر 2026');
        ?>
        <article class="article-card bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col border border-slate-100 group" data-category="<?= $catFilter ?>">
          <div class="p-3 pb-0">
            <div class="relative h-52 rounded-xl overflow-hidden bg-surface-container">
              <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= htmlspecialchars($artTitle) ?>" src="<?= $imgSrc ?>">
              <div class="absolute top-3.5 <?= $isEn ? 'left-3.5' : 'right-3.5' ?> bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                <?= htmlspecialchars($artCategory) ?>
              </div>
            </div>
          </div>
          <div class="p-6 flex flex-col flex-grow justify-between">
            <div>
              <div class="flex items-center gap-2 text-xs text-slate-500 mb-2.5 font-medium">
                <span dir="ltr"><?= $pubDate ?></span>
                <span>•</span>
                <span><?= $readMins ?> <?= $isEn ? 'min read' : 'دقائق قراءة' ?></span>
              </div>
              <h4 class="font-headline-md text-headline-md text-slate-900 mb-3 leading-snug line-clamp-2 hover:text-sky-600 transition-colors">
                <a href="<?= \Madar\View::url('blog/' . rawurlencode($art['slug'])) ?>">
                  <?= htmlspecialchars($artTitle) ?>
                </a>
              </h4>
              <p class="font-body-md text-body-md text-slate-600 mb-5 line-clamp-3 leading-relaxed">
                <?= htmlspecialchars($artExcerpt) ?>
              </p>
            </div>
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
              <a class="inline-flex items-center gap-2 text-primary font-label-capsule text-label-capsule hover:text-sky-600 transition-colors group" href="<?= \Madar\View::url('blog/' . rawurlencode($art['slug'])) ?>">
                <span><?= $isEn ? 'Read Full Guide' : 'قراءة المقال بالكامل' ?></span>
                <span class="text-sky-600 text-sm font-bold group-hover:translate-x-1 transition-transform">↗</span>
              </a>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Consultation Banner -->
    <section class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
      <div class="bg-on-secondary-fixed text-on-primary rounded-2xl p-8 md:p-12 shadow-xl relative overflow-hidden flex flex-col lg:flex-row items-center justify-between gap-8">
        <div class="absolute -top-20 -left-20 w-64 h-64 rounded-full bg-primary/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-20 -right-20 w-64 h-64 rounded-full bg-tertiary-container/20 blur-3xl pointer-events-none"></div>
        <div class="relative z-10 <?= $isEn ? 'text-left' : 'text-right' ?> max-w-2xl">
          <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-lowest/10 text-tertiary-fixed font-label-capsule text-label-capsule mb-4">
            <span class="w-2 h-2 rounded-full bg-tertiary-container"></span>
            <?= $isEn ? 'Instant Customs Consultation' : 'استشارة جمركية فورية' ?>
          </span>
          <h3 class="font-headline-lg text-headline-lg text-on-primary mb-3">
            <?= $isEn ? 'Have an Incoming Shipment & Need Expert Advice?' : 'هل لديك شحنة قادمة وتحتاج استشارة جمركية؟' ?>
          </h3>
          <p class="font-body-md text-body-md text-primary-fixed">
            <?= $isEn ? 'Our certified customs consultants are ready to audit your documents and estimate duties prior to shipment arrival.' : 'فريقنا من المستشارين الجمركيين جاهز لمراجعة مستنداتك وتقدير الرسوم المتوقعة قبل وصول الشحنة.' ?>
          </p>
        </div>
        <div class="relative z-10 flex-shrink-0 w-full lg:w-auto flex justify-end">
          <a class="w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-tertiary-container hover:bg-tertiary text-on-tertiary font-label-capsule text-label-capsule px-8 py-4 rounded-full shadow-lg transition-all group" href="<?= \Madar\View::url('quote') ?>">
            <span><?= $isEn ? 'Contact Us Now' : 'تواصل معنا الآن' ?></span>
            <span class="w-7 h-7 rounded-full bg-surface-container-lowest/20 flex items-center justify-center group-hover:<?= $isEn ? 'translate-x-1' : '-translate-x-1' ?> transition-transform">
              <span class="material-symbols-outlined text-sm"><?= $isEn ? 'arrow_forward' : 'arrow_back' ?></span>
            </span>
          </a>
        </div>
      </div>
    </section>

    <!-- Client-side Search and Filter Script -->
    <script>
      (function () {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const articleCards = document.querySelectorAll('.article-card');
        const searchInput = document.getElementById('blog-search-input');

        let activeFilter = 'all';

        function applyFilters() {
          const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
          articleCards.forEach((card) => {
            const category = card.getAttribute('data-category');
            const text = card.textContent.toLowerCase();
            const matchesCategory = activeFilter === 'all' || category === activeFilter;
            const matchesQuery = query === '' || text.includes(query);
            card.style.display = matchesCategory && matchesQuery ? 'flex' : 'none';
          });
        }

        filterButtons.forEach((btn) => {
          btn.addEventListener('click', () => {
            activeFilter = btn.getAttribute('data-filter');
            filterButtons.forEach((b) => {
              b.classList.remove('bg-primary', 'text-on-primary');
              b.classList.add('bg-surface-container-low', 'text-on-surface-variant');
            });
            btn.classList.remove('bg-surface-container-low', 'text-on-surface-variant');
            btn.classList.add('bg-primary', 'text-on-primary');
            applyFilters();
          });
        });

        if (searchInput) {
          searchInput.addEventListener('input', applyFilters);
        }
      })();
    </script>
  </div>
</main>
<!-- END: DetailedServicesGrid -->

<!-- BEGIN: RealisticAsymmetricGallerySection -->
<section class="py-16 md:py-24 bg-white border-t border-slate-100 overflow-hidden" data-purpose="operational-gallery-showcase">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      <!-- Right: Text & Key Strengths -->
      <div class="lg:col-span-5 order-2 lg:order-1">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 text-sky-600 text-xs font-bold mb-4">
          <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span>
          <?= $isEn ? 'High Field Readiness' : 'جاهزية ميدانية عالية' ?>
        </div>
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 leading-snug mb-6">
          <?= $isEn ? 'A Real Logistics Infrastructure Supporting Uninterrupted Cargo Flow' : 'منظومة لوجستية واقعية تدعم تدفق بضائعك دون توقف' ?>
        </h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-8">
          <?= $isEn ? 'We do not stop at paper clearance; our licensed field delegates operate round the clock in inspection yards and storage terminals across all Saudi ports.' : 'لا نكتفي بإنهاء الأوراق المكتبية؛ بل يتواجد مندوبونا الميدانيون على مدار الساعة داخل ساحات الكشف والمعاينة ومستودعات التخزين بكافة موانئ ومنافذ المملكة.' ?>
        </p>
        <div class="space-y-4">
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              01
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1"><?= $isEn ? 'Certified & Professional Field Team' : 'فريق ميداني معتمد ومحترف' ?></h4>
              <p class="text-xs text-slate-500 leading-relaxed"><?= $isEn ? 'Instant coordination with customs officials and SASO inspectors to finalize verification without delay.' : 'تنسيق فوري مع مأموري الجمارك وهيئات التقييس لإنهاء الفحص دون تأخير زمني.' ?></p>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              02
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1"><?= $isEn ? 'Real-Time Photographic Updates' : 'تحديثات لحظية ومصورة' ?></h4>
              <p class="text-xs text-slate-500 leading-relaxed"><?= $isEn ? 'We document container integrity and seal status through live reports delivered directly to your device.' : 'نوثق حالة الحاويات وسلامة الأختام من خلال تقارير مباشرة تصلك لحظة بلحظة.' ?></p>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              03
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1"><?= $isEn ? 'Transparent & Exact Costing' : 'تسعير شفاف ودقيق' ?></h4>
              <p class="text-xs text-slate-500 leading-relaxed"><?= $isEn ? 'Itemized cost statement detailing customs duties and handling fees with total clarity and no hidden fees.' : 'كشف حساب تفصيلي يوضح الرسوم الجمركية ومصاريف المناولة بدقة مطلقة دون رسوم خفية.' ?></p>
            </div>
          </div>
        </div>
      </div>

      <!-- Left: Asymmetric Photo Grid -->
      <div class="lg:col-span-7 order-1 lg:order-2">
        <div class="grid grid-cols-2 gap-4">
          <div class="space-y-4">
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-56 sm:h-64">
              <img alt="<?= $isEn ? 'Cargo ship and containers at seaport' : 'سفينة شحن وحاويات في الميناء' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/hero_ship.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full"><?= $isEn ? 'Maritime Container Terminals' : 'محطات الحاويات البحرية' ?></span>
              </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-40 sm:h-48">
              <img alt="<?= $isEn ? 'Inland logistics transport trucks' : 'شاحنات النقل البري على الطرق السريعة' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/services/land_transport.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full"><?= $isEn ? 'Fleet Transport & Distribution' : 'أسطول النقل والتوزيع' ?></span>
              </div>
            </div>
          </div>
          <div class="space-y-4 pt-6">
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-40 sm:h-48">
              <img alt="<?= $isEn ? 'Air cargo freight aircraft' : 'طائرة شحن جوي بضائع' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/services/transit_freezones.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full"><?= $isEn ? 'Air Cargo & Free Zones' : 'الشحن الجوي والمناطق الحرة' ?></span>
              </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-56 sm:h-64">
              <img alt="<?= $isEn ? 'Warehouses and logistics reach stackers' : 'مستودعات ورافعات تخليص لوجستي' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/reach_stacker.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full"><?= $isEn ? 'Inspection & Storage Yards' : 'ساحات الكشف والتخزين' ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END: RealisticAsymmetricGallerySection -->

<!-- BEGIN: HowToChooseSection -->
<section class="py-16 md:py-20 bg-slate-100" data-purpose="consultation-guidance">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-sm border border-slate-200 relative overflow-hidden">
      <div class="absolute top-0 right-0 w-32 h-32 bg-sky-100 rounded-full blur-3xl opacity-50 -mr-16 -mt-16 pointer-events-none"></div>
      <div class="absolute bottom-0 left-0 w-32 h-32 bg-blue-100 rounded-full blur-3xl opacity-50 -ml-16 -mb-16 pointer-events-none"></div>
      <span class="inline-block text-xs font-bold text-sky-600 uppercase tracking-wider mb-2"><?= $isEn ? 'Free Advisory' : 'استشارة مجانية' ?></span>
      <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mb-4">
        <?= $isEn ? 'How to Choose the Right Service for Your Next Shipment?' : 'كيف تختار الخدمة المناسبة لشحنتك القادمة؟' ?>
      </h3>
      <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto mb-8">
        <?= $isEn ? 'If you are unsure about regulatory requirements (SABER, SFDA) or the optimal HS Code, our certified consultants are ready to review your bill of lading and invoice with zero obligation.' : 'إذا كنت غير متأكد من متطلبات الهيئات (سابر، الغذاء والدواء) أو الرمز الجمركي الأمثل لبضاعتك، لا تقلق! مستشارونا الجمركيون جاهزون لمراجعة بوليصة الشحن والفاتورة وتقديم المشورة المجانية قبل بدء الشحن.' ?>
      </p>
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold text-sm shadow-lg shadow-sky-500/25 transition-all" href="<?= \Madar\View::url('quote') ?>">
          <span class="material-symbols-outlined text-sm">forum</span>
          <span><?= $isEn ? 'Talk to a Customs Broker' : 'تحدث فوراً مع مستشار جمركي' ?></span>
        </a>
        <a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition-all" href="tel:<?= preg_replace('/\s+/', '', \Madar\View::setting('contact_phone', '+966138330000')) ?>" dir="ltr">
          <svg class="w-4 h-4 text-sky-400 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
          </svg>
          <span><?= htmlspecialchars(\Madar\View::setting('contact_phone', '+966 13 833 0000')) ?></span>
        </a>
      </div>
    </div>
  </div>
</section>
<!-- END: HowToChooseSection -->

<!-- BEGIN: FastQuoteBanner -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mb-16 relative z-10" id="quote">
  <div class="bg-brand-navy rounded-3xl p-8 md:p-12 text-white shadow-2xl flex flex-col lg:flex-row items-center justify-between gap-8 border border-white/10">
    <div class="<?= $isEn ? 'text-left' : 'text-right' ?>">
      <span class="text-xs font-bold text-sky-400 bg-sky-500/10 px-3 py-1 rounded-full border border-sky-500/20 inline-block mb-3"><?= $isEn ? 'Available 24/7 At Your Service' : 'جاهزون لخدمتكم على مدار الساعة' ?></span>
      <h3 class="text-2xl sm:text-3xl md:text-4xl font-black mb-3"><?= $isEn ? 'Expecting a Shipment & Seeking Fast, Compliant Clearance?' : 'عندك شحنة قادمة وتبحث عن فسح جمركي سريع وآمن؟' ?></h3>
      <p class="text-slate-300 text-sm sm:text-base max-w-xl">
        <?= $isEn ? 'Connect with our certified customs brokers now for an instant study of your cargo costs with zero obligation.' : 'تواصل مع أحد مستشارينا الجمركيين الآن واحصل على دراسة فورية لتكاليف ومتطلبات شحنتك بدون أي التزام.' ?>
      </p>
    </div>
    <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-end">
      <a class="w-full sm:w-auto text-center font-bold text-sm bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white px-8 py-3.5 rounded-full transition-all shadow-lg shadow-sky-500/25" href="<?= \Madar\View::url('quote') ?>">
        <?= $isEn ? 'Request Instant Quotation' : 'اطلب عرض سعر مخصص الآن' ?>
      </a>
      <a class="w-full sm:w-auto text-center font-bold text-sm bg-white/10 hover:bg-white/20 border border-white/20 text-white px-8 py-3.5 rounded-full transition-all flex items-center justify-center gap-2" href="<?= \Madar\View::whatsappUrl() ?>" target="_blank" rel="noopener noreferrer">
        <span class="material-symbols-outlined text-sm text-sky-400">chat</span>
        <span><?= $isEn ? 'WhatsApp Chat' : 'محادثة واتساب سريعة' ?></span>
      </a>
    </div>
  </div>
</section>
<!-- END: FastQuoteBanner -->