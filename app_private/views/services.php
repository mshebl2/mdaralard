<?php $isEn = (\Madar\View::lang() === 'en'); ?>
<!-- END: GlassHeader -->
<!-- BEGIN: PageHero -->
<section class="relative bg-brand-navyDeep text-white py-16 md:py-24 overflow-hidden" data-purpose="services-hero">
  <!-- Overlay Graphic Effect -->
  <div class="absolute inset-0 bg-cover bg-center" style="background-image: linear-gradient(rgba(10, 25, 47, 0.82), rgba(10, 25, 47, 0.9)), url('<?= \Madar\View::asset('images/panoramic_containers.png') ?>'); background-size: cover; background-position: center center;"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-brand-navyDeep via-brand-navyDeep/80 to-transparent"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <!-- Badge -->
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-sky-400 text-xs font-bold mb-6">
      <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] animate-pulse"></span>
      <?= \Madar\View::lang() === 'en' ? 'Direct Customs Clearance Gateway Across All Saudi Ports' : 'بوابة الفسح الجمركي الفوري عبر كافة منافذ المملكة' ?>
    </div>
    <!-- Main Heading -->
    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black leading-tight tracking-tight text-white mb-6">
      <?= \Madar\View::lang() === 'en' ? 'Customs Clearance & <br class="hidden sm:inline"> Integrated Logistics Solutions' : 'خدمات التخليص الجمركي <br class="hidden sm:inline"> والحلول اللوجستية المتكاملة' ?>
    </h1>
    <!-- Subtitle -->
    <p class="max-w-3xl mx-auto text-base sm:text-lg md:text-xl text-slate-300 font-normal leading-relaxed text-balance">
      <?= \Madar\View::lang() === 'en'
        ? 'End-to-end import and export solutions across all Saudi sea, air, and land ports, committed to speed, security, and full regulatory compliance.'
        : 'حلول استيراد وتصدير متكاملة تغطي كافة موانئ ومنافذ المملكة البرية والبحرية والجوية، مع التزام تام بالسرعة والأمان والامتثال للأنظمة الحكومية.' ?>
    </p>
    <!-- Port Badges Bar -->
    <div class="mt-10 pt-8 border-t border-white/10 flex flex-wrap justify-center items-center gap-3 sm:gap-6 text-xs text-slate-300">
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= \Madar\View::lang() === 'en' ? 'King Abdulaziz Port (Dammam)' : 'ميناء الملك عبدالعزيز بالدمام' ?></span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= \Madar\View::lang() === 'en' ? 'Jeddah Islamic Port' : 'ميناء جدة الإسلامي' ?></span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= \Madar\View::lang() === 'en' ? 'King Khalid Int’l Airport (Riyadh)' : 'مطار الملك خالد الدولي بالرياض' ?></span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= \Madar\View::lang() === 'en' ? 'King Fahd Causeway (Bahrain Border)' : 'جمرك جسر الملك فهد' ?></span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> <?= \Madar\View::lang() === 'en' ? 'King Abdulaziz Int’l Airport (Jeddah)' : 'مطار الملك عبدالعزيز بجدة' ?></span>
    </div>
  </div>
</section>
<!-- END: PageHero -->
<!-- BEGIN: DetailedServicesGrid -->
<main class="py-16 md:py-24 bg-slate-50 flex-grow" data-purpose="services-listing">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Section Title -->
    <div class="text-center max-w-3xl mx-auto mb-16">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold mb-3">
        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
        <?= \Madar\View::lang() === 'en' ? 'Logistics Operational Framework' : 'منظومة العمل اللوجستي' ?>
      </div>
      <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 leading-snug">
        <?= \Madar\View::lang() === 'en' ? 'Comprehensive Scope of Customs & Freight Solutions' : 'نطاق شامل من حلول التخليص اللوجستي لشحناتك' ?>
      </h2>
      <p class="text-slate-500 text-sm sm:text-base mt-3">
        <?= \Madar\View::lang() === 'en'
          ? 'Integrated solutions covering every stage of the supply chain, from pre-audit & documentation to declaration lodgment and final doorstep delivery.'
          : 'حلول متكاملة تغطي كافة مراحل سلسلة الإمداد، بدءاً من تنظيم المستندات وفتح البيان الجمركي إلى تسليم الحاوية في باب مستودعك.' ?>
      </p>
    </div>
<?php
  try {
    $dbServices = \Madar\Database::fetchAll("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
  } catch (\Throwable $e) {
    $dbServices = [];
  }
?>
<!-- Services Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
  <?php if (!empty($dbServices)): ?>
    <?php foreach ($dbServices as $s): ?>
      <?php
        $title = ($isEn && !empty($s['title_en'])) ? $s['title_en'] : $s['title_ar'];
        $tag = ($isEn && !empty($s['tag_en'])) ? $s['tag_en'] : ($s['tag_ar'] ?: 'خدمة جمركية');
        $desc = ($isEn && !empty($s['short_desc_en'])) ? $s['short_desc_en'] : $s['short_desc_ar'];
        $img = !empty($s['image_url']) ? $s['image_url'] : 'images/services/sea_air_imports.jpg';
        $badge = !empty($s['badge_text']) ? $s['badge_text'] : ($isEn ? 'Direct Clearance' : 'فسح مباشر');
      ?>
      <article class="interactive-card bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group overflow-hidden" data-purpose="service-item">
        <div>
          <div class="relative h-52 sm:h-56 rounded-2xl overflow-hidden mb-6 bg-slate-100 group">
            <img src="<?= \Madar\View::asset($img) ?>" alt="<?= htmlspecialchars($title) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
            <span class="absolute top-3.5 right-3.5 bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
              <?= htmlspecialchars($tag) ?>
            </span>
            <span class="absolute bottom-3 left-3 bg-sky-500/90 backdrop-blur-md text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded-full shadow-sm">
              <?= htmlspecialchars($badge) ?>
            </span>
          </div>
          <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition-colors mb-3 leading-snug">
            <?= htmlspecialchars($title) ?>
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6 font-normal">
            <?= htmlspecialchars($desc) ?>
          </p>
        </div>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
          <a class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-brand-navy transition-colors" href="<?= \Madar\View::url('services/' . htmlspecialchars($s['slug'])) ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Details' : 'التفاصيل' ?></span>
            <span class="<?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>">&larr;</span>
          </a>
          <a class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-[#1467B3] transition-colors" href="<?= \Madar\View::url('quote?service=' . urlencode($s['slug'])) ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Request Service' : 'طلب الخدمة' ?></span>
            <svg class="w-3.5 h-3.5 <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </a>
        </div>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
      <!-- Card 1: Sea & Air Clearance -->
      <article class="interactive-card bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group overflow-hidden" data-purpose="service-item">
        <div>
          <div class="relative h-52 sm:h-56 rounded-2xl overflow-hidden mb-6 bg-slate-100 group">
            <img src="<?= \Madar\View::asset('images/services/sea_air_imports.jpg') ?>" alt="<?= $isEn ? 'Sea & Air Import Clearance' : 'تخليص الواردات البحرية والجوية' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
            <span class="absolute top-3.5 right-3.5 bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
              <?= \Madar\View::lang() === 'en' ? 'Sea & Air Import' : 'استيراد بحري وجوي' ?>
            </span>
          </div>
          <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition-colors mb-3">
            <?= \Madar\View::lang() === 'en' ? 'Sea & Air Import Clearance' : 'تخليص الواردات البحرية والجوية' ?>
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            <?= \Madar\View::lang() === 'en'
              ? 'Full container load (FCL) and less than container load (LCL) customs release procedures across all Saudi ports with accelerated pre-audit to eliminate demurrage fees.'
              : 'إنهاء إجراءات الفسح الجمركي للحاويات الكاملة (FCL) والشحنات الجزئية المشتركة (LCL) عبر كافة موانئ ومطارات المملكة مع التدقيق السريع وتفادي غرامات الأرضيات.' ?>
          </p>
          <ul class="space-y-2.5 mb-6 text-xs text-slate-600 font-medium">
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Fast clearance within 24 - 48 hours' : 'فسح سريع خلال 24 - 48 ساعة' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Direct physical and laboratory inspection attendance' : 'مرافقة وتدقيق الفحص الميداني والمختبري' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Shipping agent delivery order exchange & receipt' : 'استلام وتسليم أذونات التسليم الملاحية' ?></span>
            </li>
          </ul>
        </div>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
          <span class="text-xs font-bold text-slate-400"><?= \Madar\View::lang() === 'en' ? 'All Ports & Airports' : 'كافة الموانئ والمطارات' ?></span>
          <a class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-[#1467B3] transition-colors" href="<?= \Madar\View::url('quote?service=sea-air-imports') ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Request Service' : 'طلب الخدمة' ?></span>
            <svg class="w-3.5 h-3.5 <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </a>
        </div>
      </article>

      <!-- Card 2: Export Preparation -->
      <article class="interactive-card bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group overflow-hidden" data-purpose="service-item">
        <div>
          <div class="relative h-52 sm:h-56 rounded-2xl overflow-hidden mb-6 bg-slate-100 group">
            <img src="<?= \Madar\View::asset('images/services/exports_cargo.jpg') ?>" alt="<?= $isEn ? 'Export Logistics & Clearance' : 'تخليص وتجهيز الصادرات' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
            <span class="absolute top-3.5 right-3.5 bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
              <?= \Madar\View::lang() === 'en' ? 'Saudi Exports' : 'صادرات وطنية' ?>
            </span>
          </div>
          <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition-colors mb-3">
            <?= \Madar\View::lang() === 'en' ? 'Export Preparation & Clearance' : 'تخليص وتجهيز الصادرات' ?>
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            <?= \Madar\View::lang() === 'en'
              ? 'Dedicated professional support for Saudi factories and exporters to expedite overseas shipments, managing official certifications and governmental mandates without delay.'
              : 'خدمات احترافية متخصصة للمصانع والمصدرين لتسريع شحنات التصدير نحو الأسواق الإقليمية والدولية ومتابعة المتطلبات الفنية مع الجهات الحكومية دون تأخير.' ?>
          </p>
          <ul class="space-y-2.5 mb-6 text-xs text-slate-600 font-medium">
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Issuance and authentication of official Certificates of Origin' : 'إصدار وتوثيق شهادات المنشأ الرسمية' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Export invoice & packing list compliance audits' : 'تدقيق الفواتير وقوائم التعبئة التصديرية' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Dedicated export fast-track for national manufacturers' : 'تصدير للمصانع والمنتجات الوطنية' ?></span>
            </li>
          </ul>
        </div>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
          <span class="text-xs font-bold text-slate-400"><?= \Madar\View::lang() === 'en' ? 'National Export Support' : 'دعم الصادرات الوطنية' ?></span>
          <a class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-[#1467B3] transition-colors" href="<?= \Madar\View::url('quote?service=export-clearance') ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Request Service' : 'طلب الخدمة' ?></span>
            <svg class="w-3.5 h-3.5 <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </a>
        </div>
      </article>

      <!-- Card 3: SABER & SFDA Certification -->
      <article class="interactive-card bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group overflow-hidden" data-purpose="service-item">
        <div>
          <div class="relative h-52 sm:h-56 rounded-2xl overflow-hidden mb-6 bg-slate-100 group">
            <img src="<?= \Madar\View::asset('images/services/saber_sfda.jpg') ?>" alt="<?= $isEn ? 'SABER & SFDA Certification' : 'شهادات سابر وهيئة الغذاء والدواء' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
            <span class="absolute top-3.5 right-3.5 bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
              <?= \Madar\View::lang() === 'en' ? 'SABER & SFDA' : 'مطابقة سابر وSFDA' ?>
            </span>
          </div>
          <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition-colors mb-3">
            <?= \Madar\View::lang() === 'en' ? 'SABER & SFDA Conformity Certificates' : 'شهادات سابر وهيئة الغذاء والدواء' ?>
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            <?= \Madar\View::lang() === 'en'
              ? 'Product registration and compliance with SASO standards, SABER digital platform, and the Saudi Food and Drug Authority (SFDA) for frictionless port entry.'
              : 'تسجيل ومطابقة المنتجات لدى الهيئة السعودية للمواصفات والمقاييس (SASO) ومنصة سابر وهيئة الغذاء والدواء (SFDA) لضمان الدخول السلس لكافة البضائع.' ?>
          </p>
          <ul class="space-y-2.5 mb-6 text-xs text-slate-600 font-medium">
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Issuing Certificate of Conformity (COC / PCoC / SCoC)' : 'استخراج شهادات المطابقة (COC / PCoC)' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Medical device, food, and cosmetics product registration' : 'تسجيل الأغذية والأجهزة الطبية ومستحضرات التجميل' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Technical resolution for non-conformity notices' : 'حل إشكاليات عدم المطابقة الفنية' ?></span>
            </li>
          </ul>
        </div>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
          <span class="text-xs font-bold text-slate-400"><?= \Madar\View::lang() === 'en' ? 'Instant Regulatory Compliance' : 'امتثال فوري للأنظمة' ?></span>
          <a class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-[#1467B3] transition-colors" href="<?= \Madar\View::url('quote?service=saber-sfda') ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Request Service' : 'طلب الخدمة' ?></span>
            <svg class="w-3.5 h-3.5 <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </a>
        </div>
      </article>

      <!-- Card 4: Transit & Free Zones -->
      <article class="interactive-card bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group overflow-hidden" data-purpose="service-item">
        <div>
          <div class="relative h-52 sm:h-56 rounded-2xl overflow-hidden mb-6 bg-slate-100 group">
            <img src="<?= \Madar\View::asset('images/services/transit_freezones.jpg') ?>" alt="<?= $isEn ? 'Transit Cargo & Free Zones' : 'خدمات الترانزيت والمناطق الحرة' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
            <span class="absolute top-3.5 right-3.5 bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
              <?= \Madar\View::lang() === 'en' ? 'Transit & Bonded' : 'ترانزيت وإيداع' ?>
            </span>
          </div>
          <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition-colors mb-3">
            <?= \Madar\View::lang() === 'en' ? 'Transit & Free Zones Clearance' : 'خدمات الترانزيت والمناطق الحرة' ?>
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            <?= \Madar\View::lang() === 'en'
              ? 'Accurate management of transit cargo between Saudi ports and regional borders, facilitating duty suspension and re-export without redundant duties.'
              : 'إدارة دقيقة لإرساليات العبور (Transit) بين المنافذ والحدود الإقليمية المجاورة وتسهيل عمليات إعادة التصدير بدون دفع رسوم جمركية إضافية غير مستحقة.' ?>
          </p>
          <ul class="space-y-2.5 mb-6 text-xs text-slate-600 font-medium">
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Transit documentation & electronic security tracking' : 'تنظيم بيانات الترانزيت والتتبع الأمني' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Bonded warehouse storage & duty suspension' : 'تيسير التخزين داخل المناطق اللوجستية الحرة' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'International multi-modal transshipment' : 'إعادة الشحن الدولي للدول المجاورة' ?></span>
            </li>
          </ul>
        </div>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
          <span class="text-xs font-bold text-slate-400"><?= \Madar\View::lang() === 'en' ? 'Cross-Border Transit' : 'عبور حدودي مرن' ?></span>
          <a class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-[#1467B3] transition-colors" href="<?= \Madar\View::url('quote?service=transit-clearance') ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Request Service' : 'طلب الخدمة' ?></span>
            <svg class="w-3.5 h-3.5 <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </a>
        </div>
      </article>

      <!-- Card 5: HS Code & Customs Consultations -->
      <article class="interactive-card bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group overflow-hidden" data-purpose="service-item">
        <div>
          <div class="relative h-52 sm:h-56 rounded-2xl overflow-hidden mb-6 bg-slate-100 group">
            <img src="<?= \Madar\View::asset('images/services/hs_code_consulting.jpg') ?>" alt="<?= $isEn ? 'Customs Tariff & HS Code' : 'الاستشارات والتعريفة الجمركية' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
            <span class="absolute top-3.5 right-3.5 bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
              <?= \Madar\View::lang() === 'en' ? 'HS Code Consulting' : 'استشارات وتصنيف جمركي' ?>
            </span>
          </div>
          <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition-colors mb-3">
            <?= \Madar\View::lang() === 'en' ? 'Customs Tariff & HS Code Consulting' : 'الاستشارات والتعريفة الجمركية (HS Code)' ?>
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            <?= \Madar\View::lang() === 'en'
              ? 'Precise tariff heading determination to prevent duty discrepancies, leveraging free trade agreements and industrial exemptions legally.'
              : 'تحديد الرمز الجمركي الصحيح بدقة متناهية لتفادي فروقات الرسوم والتعطيل الإداري، مع تقديم استشارات حول الاتفاقيات التجارية والإعفاءات الصناعية.' ?>
          </p>
          <ul class="space-y-2.5 mb-6 text-xs text-slate-600 font-medium">
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Accurate unified GCC tariff classification' : 'تصنيف دقيق للسلع وبنود التعريفة الموحدة' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Free Trade Agreements (FTA) & duty exemption guidance' : 'الاستفادة من اتفاقيات التجارة الحرة والإعفاءات' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Pre-arrival document verification to avoid customs penalties' : 'مراجعة وتدقيق مسبق للمستندات والشهادات' ?></span>
            </li>
          </ul>
        </div>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
          <span class="text-xs font-bold text-slate-400"><?= \Madar\View::lang() === 'en' ? 'Penalty Protection' : 'حماية من الغرامات' ?></span>
          <a class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-[#1467B3] transition-colors" href="<?= \Madar\View::url('quote?service=tariff-consulting') ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Request Service' : 'طلب الخدمة' ?></span>
            <svg class="w-3.5 h-3.5 <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </a>
        </div>
      </article>

      <!-- Card 6: Transportation & Warehousing -->
      <article class="interactive-card bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group overflow-hidden" data-purpose="service-item">
        <div>
          <div class="relative h-52 sm:h-56 rounded-2xl overflow-hidden mb-6 bg-slate-100 group">
            <img src="<?= \Madar\View::asset('images/services/land_transport.jpg') ?>" alt="<?= $isEn ? 'Inland Freight & Transport' : 'النقل البري وتوصيل المستودعات' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
            <span class="absolute top-3.5 right-3.5 bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
              <?= \Madar\View::lang() === 'en' ? 'Fleet & Delivery' : 'نقل وتوصيل' ?>
            </span>
          </div>
          <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition-colors mb-3">
            <?= \Madar\View::lang() === 'en' ? 'Inland Freight & Warehouse Delivery' : 'النقل البري وتوصيل المستودعات' ?>
          </h3>
          <p class="text-slate-600 text-sm leading-relaxed mb-6">
            <?= \Madar\View::lang() === 'en'
              ? 'Heavy-duty integrated logistics fleet connecting ports and terminals directly with client warehouses and manufacturing facilities throughout Saudi Arabia.'
              : 'أسطول نقل بري متكامل وحديث يربط الموانئ ومحطات الفحص بمستودعات ومصانع العميل في جميع مناطق المملكة، مع إمكانية التخزين المؤقت والحراسة.' ?>
          </p>
          <ul class="space-y-2.5 mb-6 text-xs text-slate-600 font-medium">
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Reefer, dry container & heavy project cargo flatbeds' : 'نقل حاويات مبردة وجافة وبضائع ثقيلة' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Real-time GPS vehicle tracking & delivery updates' : 'تتبع حركة الشاحنات عبر نظام GPS المباشر' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-sky-500 shrink-0"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Punctual door-to-door warehouse delivery' : 'تسليم دقيق حتى عتبة مستودع العميل' ?></span>
            </li>
          </ul>
        </div>
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
          <span class="text-xs font-bold text-slate-400"><?= \Madar\View::lang() === 'en' ? 'Kingdom-Wide Coverage' : 'تغطية شاملة لكل المدن' ?></span>
          <a class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 hover:text-[#1467B3] transition-colors" href="<?= \Madar\View::url('quote?service=land-transport') ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Request Service' : 'طلب الخدمة' ?></span>
            <svg class="w-3.5 h-3.5 <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path></svg>
          </a>
        </div>
      </article>
    <?php endif; ?>
</div>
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
          <?= \Madar\View::lang() === 'en' ? 'Field Operational Readiness' : 'جاهزية ميدانية عالية' ?>
        </div>
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 leading-snug mb-6">
          <?= \Madar\View::lang() === 'en'
            ? 'A Resilient Logistics Infrastructure Ensuring Uninterrupted Flow'
            : 'منظومة لوجستية واقعية تدعم تدفق بضائعك دون توقف' ?>
        </h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-8">
          <?= \Madar\View::lang() === 'en'
            ? 'We do not just file digital declarations behind desks; our licensed field clearance agents are stationed 24/7 across physical inspection yards and bonded warehouses across all Saudi ports.'
            : 'لا نكتفي بإنهاء الأوراق المكتبية؛ بل يتواجد مندوبونا الميدانيون على مدار الساعة داخل ساحات الكشف والمعاينة ومستودعات التخزين بكافة موانئ ومنافذ المملكة.' ?>
        </p>
        <div class="space-y-4">
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              01
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1">
                <?= \Madar\View::lang() === 'en' ? 'Certified On-Site Task Force' : 'فريق ميداني معتمد ومحترف' ?>
              </h4>
              <p class="text-xs text-slate-500 leading-relaxed">
                <?= \Madar\View::lang() === 'en'
                  ? 'Immediate coordination with ZATCA customs appraisers and SASO testing labs to finalize release without holding penalties.'
                  : 'تنسيق فوري مع مأموري الجمارك وهيئات التقييس لإنهاء الفحص دون تأخير زمني.' ?>
              </p>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              02
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1">
                <?= \Madar\View::lang() === 'en' ? 'Live Photographic Verification' : 'تحديثات لحظية ومصورة' ?>
              </h4>
              <p class="text-xs text-slate-500 leading-relaxed">
                <?= \Madar\View::lang() === 'en'
                  ? 'High-resolution photo documentation of container integrity and customs lead seals transmitted directly to your dashboard.'
                  : 'نوثق حالة الحاويات وسلامة الأختام من خلال تقارير مباشرة تصلك لحظة بلحظة.' ?>
              </p>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              03
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1">
                <?= \Madar\View::lang() === 'en' ? 'Itemized & Transparent Invoicing' : 'تسعير شفاف ودقيق' ?>
              </h4>
              <p class="text-xs text-slate-500 leading-relaxed">
                <?= \Madar\View::lang() === 'en'
                  ? 'Transparent billing statements showing official port terminal handling, duty receipts, and service tariffs with zero hidden charges.'
                  : 'كشف حساب تفصيلي يوضح الرسوم الجمركية ومصاريف المناولة بدقة مطلقة دون رسوم خفية.' ?>
              </p>
            </div>
          </div>
        </div>
      </div>
      <!-- Left: Asymmetric Photo Grid -->
      <div class="lg:col-span-7 order-1 lg:order-2">
        <div class="grid grid-cols-2 gap-4">
          <div class="space-y-4">
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-56 sm:h-64">
              <img alt="<?= $isEn ? 'Cargo container vessel at port' : 'سفينة شحن وحاويات في الميناء' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/hero_ship.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full">
                  <?= \Madar\View::lang() === 'en' ? 'Maritime Container Terminals' : 'محطات الحاويات البحرية' ?>
                </span>
              </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-40 sm:h-48">
              <img alt="<?= $isEn ? 'Inland freight trailers on highway' : 'شاحنات النقل البري على الطرق السريعة' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/services/land_transport.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full">
                  <?= \Madar\View::lang() === 'en' ? 'Transport & Fleet Logistics' : 'أسطول النقل والتوزيع' ?>
                </span>
              </div>
            </div>
          </div>
          <div class="space-y-4 pt-6">
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-40 sm:h-48">
              <img alt="<?= $isEn ? 'Air cargo freighter aircraft' : 'طائرة شحن جوي بضائع' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/services/transit_freezones.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full">
                  <?= \Madar\View::lang() === 'en' ? 'Express Air Cargo' : 'الشحن الجوي السريع' ?>
                </span>
              </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-56 sm:h-64">
              <img alt="<?= $isEn ? 'Logistics handling cranes and warehouses' : 'مستودعات ورافعات تخليص لوجستي' ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/reach_stacker.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full">
                  <?= \Madar\View::lang() === 'en' ? 'Inspection Yards & Warehouses' : 'ساحات الكشف والتخزين' ?>
                </span>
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
      <!-- Background decorative dot pattern -->
      <div class="absolute top-0 right-0 w-32 h-32 bg-sky-100 rounded-full blur-3xl opacity-50 -mr-16 -mt-16 pointer-events-none"></div>
      <div class="absolute bottom-0 left-0 w-32 h-32 bg-blue-100 rounded-full blur-3xl opacity-50 -ml-16 -mb-16 pointer-events-none"></div>
      <span class="inline-block text-xs font-bold text-sky-600 uppercase tracking-wider mb-2">
        <?= \Madar\View::lang() === 'en' ? 'Free Consultation' : 'استشارة مجانية' ?>
      </span>
      <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mb-4">
        <?= \Madar\View::lang() === 'en' ? 'How to Choose the Optimal Service for Your Shipment?' : 'كيف تختار الخدمة المناسبة لشحنتك القادمة؟' ?>
      </h3>
      <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-2xl mx-auto mb-8">
        <?= \Madar\View::lang() === 'en'
          ? 'Uncertain about regulatory mandates (SABER, SFDA) or the precise customs tariff classification? Our certified clearance consultants review your commercial documents free of charge prior to shipping.'
          : 'إذا كنت غير متأكد من متطلبات الهيئات (سابر، الغذاء والدواء) أو الرمز الجمركي الأمثل لبضاعتك، لا تقلق! مستشارونا الجمركيون جاهزون لمراجعة بوليصة الشحن والفاتورة وتقديم المشورة المجانية قبل بدء الشحن.' ?>
      </p>
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold text-sm shadow-lg shadow-sky-500/25 transition-all" href="<?= \Madar\View::url('quote') ?>">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
          </svg>
          <?= \Madar\View::lang() === 'en' ? 'Consult with a Customs Specialist' : 'تحدث فوراً مع مستشار جمركي' ?>
        </a>
        <a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition-all" href="tel:<?= \Madar\View::cleanPhone() ?>" dir="ltr">
          <svg class="w-5 h-5 text-sky-400 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
          </svg>
          <?= htmlspecialchars(\Madar\View::setting('contact_phone', '+966 13 833 0000')) ?>
        </a>
      </div>
    </div>
  </div>
</section>
<!-- END: HowToChooseSection -->
<!-- BEGIN: FastQuoteBanner -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mb-16 relative z-10" id="quote">
  <div class="bg-brand-navy rounded-3xl p-8 md:p-12 text-white shadow-2xl flex flex-col lg:flex-row items-center justify-between gap-8 border border-white/10 relative overflow-hidden">
    <!-- Subtle Atmospheric Maritime Background Image -->
    <div class="absolute inset-0 pointer-events-none select-none z-0">
      <img src="<?= \Madar\View::asset('images/panoramic_containers.png') ?>" alt="<?= $isEn ? 'Madar Alard logistics port background' : 'خلفية ميناء مدار الأرض' ?>" class="w-full h-full object-cover object-center opacity-20 mix-blend-luminosity filter blur-[0.4px]">
      <div class="absolute inset-0 bg-gradient-to-r from-brand-navy/95 via-slate-900/90 to-brand-navy/95"></div>
    </div>
    <div class="<?= \Madar\View::isRtl() ? 'text-right' : 'text-left' ?> relative z-10">
      <span class="text-xs font-bold text-sky-600 bg-sky-500/10 px-3 py-1 rounded-full border border-sky-500/20 inline-block mb-3">
        <?= \Madar\View::lang() === 'en' ? '24/7 Operations Desk Ready' : 'جاهزون لخدمتكم على مدار الساعة' ?>
      </span>
      <h3 class="text-2xl sm:text-3xl md:text-4xl font-black mb-3">
        <?= \Madar\View::lang() === 'en'
          ? 'Expecting an incoming shipment and need rapid, secure clearance?'
          : 'عندك شحنة قادمة وتبحث عن فسح جمركي سريع وآمن؟' ?>
      </h3>
      <p class="text-slate-300 text-sm sm:text-base max-w-xl">
        <?= \Madar\View::lang() === 'en'
          ? 'Reach out to our clearance advisers today for a complimentary, zero-obligation customs duty and timeline assessment.'
          : 'تواصل مع أحد مستشارينا الجمركيين الآن واحصل على دراسة فورية لتكاليف ومتطلبات شحنتك بدون أي التزام.' ?>
      </p>
    </div>
    <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto <?= \Madar\View::isRtl() ? 'justify-end' : 'justify-start' ?> relative z-10">
      <a class="w-full sm:w-auto text-center font-bold text-sm bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white px-8 py-3.5 rounded-full transition-all shadow-lg shadow-sky-500/25" href="<?= \Madar\View::url('quote') ?>">
        <?= \Madar\View::lang() === 'en' ? 'Request Instant Quote' : 'اطلب عرض سعر مخصص الآن' ?>
      </a>
      <a class="w-full sm:w-auto text-center font-bold text-sm bg-white/10 hover:bg-white/20 border border-white/20 text-white px-8 py-3.5 rounded-full transition-all flex items-center justify-center gap-2" href="<?= \Madar\View::whatsappUrl() ?>" target="_blank" rel="noopener noreferrer">
        <svg class="w-4 h-4 fill-current text-[#25D366]" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c4.54 0 8.24 3.7 8.24 8.24 0 2.2-.86 4.27-2.42 5.82a8.188 8.188 0 01-5.82 2.42c-1.46 0-2.89-.39-4.14-1.12l-.3-.18-3.08.81.82-3-.19-.31a8.167 8.167 0 01-1.25-4.44c0-4.54 3.7-8.24 8.24-8.24zm4.51 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.39-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.08 0 1.23.89 2.42 1.02 2.59.13.17 1.76 2.69 4.26 3.77.6.26 1.06.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.18-.47-.3z"/></svg>
        <span><?= \Madar\View::lang() === 'en' ? 'WhatsApp Direct Chat' : 'محادثة واتساب سريعة' ?></span>
      </a>
    </div>
  </div>
</section>
<!-- END: FastQuoteBanner -->
<!-- BEGIN: MainFooter -->