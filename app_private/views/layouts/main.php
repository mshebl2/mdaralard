<?php
  $isEn = (\Madar\View::lang() === 'en');
  $lic = \Madar\View::setting('license_number', '4082');
  $defaultArTitle = \Madar\View::setting('meta_title', "تخليص جمركي موثوق وسريع بالمملكة | مؤسسة مدار الأرض رخصة {$lic}");
  $defaultEnTitle = "Madar Alard | Saudi Customs Clearance Broker & Logistics License {$lic}";
  $seoTitle = $pageTitle ?? ($isEn ? $defaultEnTitle : $defaultArTitle);

  $defaultArDesc = \Madar\View::setting('meta_description', "مؤسسة مدار الأرض للتخليص الجمركي رخصة {$lic}. خدمات فسح فوري للشحنات البحرية والجوية والبرية بميناء الدمام، جدة، ومطار الرياض مع تجنب غرامات الأرضيات وشهادات سابر.");
  $defaultEnDesc = "Madar Alard Customs Clearance Establishment (License {$lic}). Fast sea, air, and land clearance across King Abdulaziz Port Dammam, Jeddah, and Riyadh with zero demurrage.";
  $seoDesc = $metaDescription ?? ($isEn ? $defaultEnDesc : $defaultArDesc);

  $customKeywords = \Madar\View::setting('meta_keywords', '');
  $seoKeywords = $isEn
    ? "Customs Clearance Saudi Arabia, Saudi Customs Broker, King Abdulaziz Port Dammam Customs Clearance, Jeddah Islamic Port Clearance, Riyadh Airport Cargo Clearance, FASAH Platform Customs Authorization, SABER Conformity Certificates, SFDA Food and Medical Clearance, HS Code Customs Tariff Classification, Port Demurrage Elimination Saudi Ports, Accredited Customs Broker License {$lic}, Inland Freight Saudi Arabia"
    : (!empty($customKeywords) ? $customKeywords : "تخليص جمركي, مخلص جمركي معتمد, تخليص جمركي ميناء الملك عبدالعزيز بالدمام, تخليص جمركي الدمام, تخليص جمركي ميناء جدة الإسلامي, تخليص جمركي مطار الملك خالد الرياض, تخليص جمركي جسر الملك فهد, مكتب تخليص جمركي, شركة تخليص جمركي السعودية, تفويض منصة فسح, شهادات سابر SABER, فسح هيئة الغذاء والدواء SFDA, تصنيف بنود التعريفة HS Code, تفادي غرامات الأرضيات بالموانئ, رخصة تخليص جمركي {$lic}, خدمات لوجستية واستيراد وتصدير");
?>
<!DOCTYPE html>
<html dir="<?= \Madar\View::dir() ?>" lang="<?= \Madar\View::lang() ?>">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title><?= htmlspecialchars($seoTitle) ?></title>
  <meta name="description" content="<?= htmlspecialchars($seoDesc) ?>"/>
  <meta name="keywords" content="<?= htmlspecialchars($seoKeywords) ?>"/>
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1"/>
  <meta name="author" content="<?= htmlspecialchars($isEn ? 'Madar Alard Customs Clearance' : 'مؤسسة مدار الأرض للتخليص الجمركي') ?>"/>
  <meta name="publisher" content="<?= htmlspecialchars($isEn ? 'Madar Alard Customs Clearance Est.' : 'مؤسسة مدار الأرض للتخليص الجمركي') ?>"/>

  <!-- Geographic and Location Signals for Saudi SERP Local Pack -->
  <meta name="geo.region" content="SA-04"/>
  <meta name="geo.placename" content="Dammam, Saudi Arabia"/>
  <meta name="geo.position" content="26.445825;50.100909"/>
  <meta name="ICBM" content="26.445825, 50.100909"/>

  <!-- Google Search Console Verification -->
  <?php $gVerify = \Madar\View::setting('google_site_verification', ''); ?>
  <?php if (!empty($gVerify)): ?>
    <meta name="google-site-verification" content="<?= htmlspecialchars($gVerify) ?>"/>
  <?php endif; ?>

  <!-- Canonical and Multilingual Hreflang Tags -->
  <link rel="canonical" href="<?= htmlspecialchars(\Madar\View::currentUrl()) ?>"/>
  <link rel="alternate" hreflang="ar" href="<?= htmlspecialchars(\Madar\View::alternateUrl('ar')) ?>"/>
  <link rel="alternate" hreflang="en" href="<?= htmlspecialchars(\Madar\View::alternateUrl('en')) ?>"/>
  <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars(\Madar\View::currentUrl()) ?>"/>

  <!-- Open Graph / Facebook / WhatsApp Preview Meta -->
  <meta property="og:site_name" content="<?= htmlspecialchars($isEn ? 'Madar Alard Customs Clearance' : 'مؤسسة مدار الأرض للتخليص الجمركي') ?>"/>
  <meta property="og:type" content="website"/>
  <meta property="og:title" content="<?= htmlspecialchars($seoTitle) ?>"/>
  <meta property="og:description" content="<?= htmlspecialchars($seoDesc) ?>"/>
  <meta property="og:url" content="<?= htmlspecialchars(\Madar\View::currentUrl(true)) ?>"/>
  <meta property="og:image" content="<?= htmlspecialchars(\Madar\View::asset('images/panoramic_containers.png')) ?>"/>
  <meta property="og:image:alt" content="<?= htmlspecialchars($seoTitle) ?>"/>
  <meta property="og:locale" content="<?= $isEn ? 'en_US' : 'ar_SA' ?>"/>
  <meta property="og:locale:alternate" content="<?= $isEn ? 'ar_SA' : 'en_US' ?>"/>

  <!-- Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image"/>
  <meta name="twitter:title" content="<?= htmlspecialchars($seoTitle) ?>"/>
  <meta name="twitter:description" content="<?= htmlspecialchars($seoDesc) ?>"/>
  <meta name="twitter:image" content="<?= htmlspecialchars(\Madar\View::asset('images/panoramic_containers.png')) ?>"/>

  <!-- Schema.org JSON-LD Structured Data for High Google Rankings -->
  <link rel="icon" type="image/png" href="<?= \Madar\View::asset('images/favicon.png') ?>"/>
  <link rel="apple-touch-icon" href="<?= \Madar\View::asset('images/logo.png') ?>"/>
  <script type="application/ld+json">
  <?= json_encode([
    "@context" => "https://schema.org",
    "@graph" => [
      [
        "@type" => ["Organization", "LocalBusiness", "ProfessionalService"],
        "@id" => "https://mdaralard.com/#organization",
        "name" => $isEn ? "Madar Alard Customs Clearance & Logistics" : "مؤسسة مدار الأرض للتخليص الجمركي",
        "alternateName" => $isEn ? "Madar Alard Est." : "مدار الأرض للتخليص الجمركي",
        "url" => "https://mdaralard.com",
        "logo" => \Madar\View::asset('images/logo.png'),
        "image" => \Madar\View::asset('images/logo.png'),
        "description" => $isEn
          ? "Accredited customs brokerage establishment (ZATCA License {$lic}) providing fast sea, air, and land clearance across King Abdulaziz Port Dammam, Jeddah Islamic Port, and Riyadh Airport."
          : "مؤسسة تخليص جمركي معتمدة ومرخصة برقم {$lic} من هيئة الزكاة والضريبة والجمارك (ZATCA)، تغطي ميناء الدمام، ميناء جدة الإسلامي، ومطار الرياض الدولي.",
        "telephone" => \Madar\View::cleanPhone(),
        "email" => \Madar\View::setting('contact_email', 'info@mdaralard.com'),
        "priceRange" => "$$",
        "paymentAccepted" => ["Cash", "Credit Card", "SADAD", "Bank Transfer"],
        "currenciesAccepted" => "SAR",
        "address" => [
          "@type" => "PostalAddress",
          "streetAddress" => \Madar\View::setting('contact_address', $isEn ? "King Abdulaziz Road, Logistics Trade Tower" : "طريق الملك عبد العزيز، برج التجارة اللوجستي"),
          "addressLocality" => $isEn ? "Dammam" : "الدمام",
          "addressRegion" => $isEn ? "Eastern Province" : "المنطقة الشرقية",
          "postalCode" => "32415",
          "addressCountry" => "SA"
        ],
        "hasMap" => "https://www.google.com/maps/place/%D9%85%D9%83%D8%AA%D8%A8+%D9%85%D8%AF%D8%A7%D8%B1+%D8%A7%D9%84%D8%A3%D8%B1%D8%B6+%D9%84%D9%84%D8%AA%D8%AE%D9%84%D9%8A%D8%B5+%D8%A7%D9%84%D8%AC%D9%85%D8%B1%D9%83%D9%8A%E2%80%AD/@26.4458253,50.1009086,17z",
        "geo" => [
          "@type" => "GeoCoordinates",
          "latitude" => 26.4458253,
          "longitude" => 50.1009086
        ],
        "openingHoursSpecification" => [
          [
            "@type" => "OpeningHoursSpecification",
            "dayOfWeek" => ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday"],
            "opens" => "08:00",
            "closes" => "17:00"
          ],
          [
            "@type" => "OpeningHoursSpecification",
            "dayOfWeek" => ["Friday", "Saturday"],
            "opens" => "00:00",
            "closes" => "23:59",
            "description" => $isEn ? "Field customs inspection at ports operates 24/7" : "عمليات الفحص الجمركي الميداني بالموانئ 24/7"
          ]
        ],
        "areaServed" => [
          ["@type" => "Country", "name" => "Saudi Arabia"],
          ["@type" => "City", "name" => "Dammam"],
          ["@type" => "City", "name" => "Jeddah"],
          ["@type" => "City", "name" => "Riyadh"],
          ["@type" => "City", "name" => "Al Khobar"]
        ],
        "hasOfferCatalog" => [
          "@type" => "OfferCatalog",
          "name" => $isEn ? "Customs Clearance & Logistics Services" : "خدمات التخليص الجمركي والحلول اللوجستية",
          "itemListElement" => [
            [
              "@type" => "Offer",
              "itemOffered" => [
                "@type" => "Service",
                "name" => $isEn ? "Sea & Air Import Clearance (FCL / LCL)" : "تخليص الواردات البحرية والجوية (FCL / LCL)",
                "description" => $isEn ? "Expedited import clearance for full containers and consolidated cargo across all Saudi ports within 24-48 hours." : "إنهاء الفسح الجمركي للشحنات البحرية والجوية بكافة موانئ المملكة خلال 24-48 ساعة."
              ]
            ],
            [
              "@type" => "Offer",
              "itemOffered" => [
                "@type" => "Service",
                "name" => $isEn ? "SABER & SFDA Conformity Certification" : "شهادات سابر وهيئة الغذاء والدواء (SABER & SFDA)",
                "description" => $isEn ? "Issuance of Product and Shipment Conformity Certificates (PCoC/SCoC) and food/medical registration." : "إصدار شهادات مطابقة المنتج والإرسالية وتسجيل المنتجات الغذائية والطبية."
              ]
            ],
            [
              "@type" => "Offer",
              "itemOffered" => [
                "@type" => "Service",
                "name" => $isEn ? "Customs Tariff & HS Code Consulting" : "استشارات وتصنيف بنود التعريفة الجمركية (HS Code)",
                "description" => $isEn ? "Rigorous HS Code verification to protect importers from duty discrepancies and delays." : "تدقيق البنود الجمركية بدقة متناهية لحماية المستورد من فروقات الرسوم وغرامات التأخير."
              ]
            ]
          ]
        ]
      ],
      [
        "@type" => "WebSite",
        "@id" => "https://mdaralard.com/#website",
        "url" => "https://mdaralard.com",
        "name" => $isEn ? "Madar Alard Customs Clearance" : "مؤسسة مدار الأرض للتخليص الجمركي",
        "publisher" => ["@id" => "https://mdaralard.com/#organization"],
        "inLanguage" => $isEn ? ["en-US", "ar-SA"] : ["ar-SA", "en-US"],
        "potentialAction" => [
          "@type" => "SearchAction",
          "target" => "https://mdaralard.com/blog?q={search_term_string}",
          "query-input" => "required name=search_term_string"
        ]
      ],
      [
        "@type" => "FAQPage",
        "@id" => "https://mdaralard.com/#faq",
        "mainEntity" => [
          [
            "@type" => "Question",
            "name" => $isEn ? "How long does customs clearance take at King Abdulaziz Port in Dammam?" : "كم يستغرق الفسح الجمركي في ميناء الملك عبد العزيز بالدمام؟",
            "acceptedAnswer" => [
              "@type" => "Answer",
              "text" => $isEn
                ? "Customs clearance with Madar Alard takes between 24 to 48 hours maximum thanks to advance document auditing and pre-arrival FASAH filing."
                : "يستغرق الفسح الجمركي لدى مؤسسة مدار الأرض بين 24 إلى 48 ساعة كحد أقصى بفضل نظام التدقيق المسبق للوثائق وربط منصة فسح قبل رسو الباخرة."
            ]
          ],
          [
            "@type" => "Question",
            "name" => $isEn ? "What documents are required for import customs clearance in Saudi Arabia?" : "ما هي المستندات المطلوبة للتخليص الجمركي للاستيراد في السعودية؟",
            "acceptedAnswer" => [
              "@type" => "Answer",
              "text" => $isEn
                ? "Core documents include: certified Commercial Invoice, Bill of Lading (B/L), authenticated Certificate of Origin, Packing List, and broker authorization via FASAH, plus SABER certificate for regulated products."
                : "المستندات الأساسية هي: الفاتورة التجارية المعتمدة، بوليصة الشحن (B/L)، شهادة المنشأ المصادقة، بيان التعبئة (Packing List)، وتفويض المخلص عبر منصة فسح بالإضافة لشهادة سابر للمنتجات الخاضعة."
            ]
          ],
          [
            "@type" => "Question",
            "name" => $isEn ? "How can port demurrage and detention charges be eliminated in Saudi ports?" : "كيف يتم تفادي غرامات الأرضيات والتأخير (Demurrage) في الموانئ السعودية؟",
            "acceptedAnswer" => [
              "@type" => "Answer",
              "text" => $isEn
                ? "Demurrage charges are eliminated through pre-arrival clearance via FASAH 48 hours prior to berthing, immediate SADAD duty settlement, and advance trucking coordination."
                : "يتم تفادي رسوم الأرضيات من خلال تقديم البيان الجمركي المسبق عبر منصة فسح قبل وصول السفينة بـ 48 ساعة، وسداد الرسوم الجمركية فورياً، وحجز شاحنات النقل مسبقاً لسحب الحاوية فور خروج إذن الفسح."
            ]
          ],
          [
            "@type" => "Question",
            "name" => $isEn ? "Is Madar Alard Customs Clearance officially licensed by ZATCA?" : "هل مؤسسة مدار الأرض مرخصة رسمياً؟",
            "acceptedAnswer" => [
              "@type" => "Answer",
              "text" => $isEn
                ? "Yes, Madar Alard is officially licensed under customs clearance license #{$lic} issued and accredited by the Zakat, Tax and Customs Authority (ZATCA)."
                : "نعم، مؤسسة مدار الأرض مرخصة رسمياً بموجب رخصة تخليص جمركي رقم {$lic} صادرة ومعتمدة من هيئة الزكاة والضريبة والجمارك (ZATCA)."
            ]
          ]
        ]
      ]
    ]
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
  </script>

  <!-- Google Font: Cairo (World-Class Arabic & Latin Typography) -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

  <!-- Tailwind CSS v3 with Stitch Theme -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              navy: '#0A192F',
              dark: '#071224',
              blue: '#1467B3',
              cyan: '#0284C7',
              sky: '#0EA5E9',
              lightBlue: '#E0F2FE',
              softGray: '#F8FAFC',
              border: '#E2E8F0'
            }
          },
          fontFamily: {
            sans: ['Cairo', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
          }
        }
      }
    }
  </script>

  <link rel="stylesheet" href="<?= \Madar\View::asset('css/style.css') ?>"/>
</head>
<body class="antialiased selection:bg-[#0284C7] selection:text-white bg-[#FFFFFF] min-h-screen flex flex-col justify-between">

  <!-- Top Reading Scroll Progress Bar -->
  <div id="scroll-progress-bar"></div>

  <?php 
    $announcementEnabled = (\Madar\View::setting('announcement_enabled', '1') === '1');
    $announceText = \Madar\View::setting('announcement_text', 'نستقبل معاملاتكم عبر كافة الموانئ البحرية والجوية والبرية على مدار الساعة مع خدمة التسعير والرد المباشر.');
  ?>
  <?php if ($announcementEnabled && !empty($announceText)): ?>
    <!-- Dynamic Animated Scrolling Top Announcement Ribbon (Ticker / Marquee) -->
    <div class="bg-gradient-to-r from-brand-navy via-[#0A2540] to-brand-navy text-white py-2 overflow-hidden border-b border-sky-400/20 relative z-50 select-none shadow-sm cursor-default" title="<?= htmlspecialchars($announceText) ?>">
      <div class="ticker-wrap">
        <div class="ticker-move inline-flex items-center gap-12 font-bold text-xs tracking-wide">
          <div class="inline-flex items-center gap-3 shrink-0">
            <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
            <span><?= htmlspecialchars($announceText) ?></span>
          </div>
          <div class="inline-flex items-center gap-3 shrink-0 text-sky-400/80">
            <span>✦</span>
            <span><?= htmlspecialchars($announceText) ?></span>
          </div>
          <div class="inline-flex items-center gap-3 shrink-0">
            <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
            <span><?= htmlspecialchars($announceText) ?></span>
          </div>
          <div class="inline-flex items-center gap-3 shrink-0 text-sky-400/80">
            <span>✦</span>
            <span><?= htmlspecialchars($announceText) ?></span>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- BEGIN: Floating Navigation Bar -->
  <header class="fixed <?= ($announcementEnabled && !empty($announceText)) ? 'top-12' : 'top-2 sm:top-4' ?> left-0 right-0 z-40 px-2 sm:px-4 md:px-8 transition-all">
    <div class="max-w-6xl mx-auto glass-nav bg-white/95 backdrop-blur-xl border border-white/80 shadow-xl shadow-black/10 rounded-full px-3 sm:px-5 py-2 sm:py-2.5 flex items-center justify-between transition-all duration-300">
      
      <!-- Brand Logo (Pure Logo Icon with Dynamic Height Control) -->
      <a aria-label="<?= \Madar\View::t('brand.name') ?>" class="flex items-center shrink-0 group py-1" href="<?= \Madar\View::url() ?>">
        <?php $logoHeight = (int)\Madar\View::setting('logo_height', '52'); ?>
        <img src="<?= \Madar\View::asset(\Madar\View::setting('site_logo', 'images/logo.png')) ?>" 
             alt="<?= \Madar\View::t('brand.name') ?>" 
             class="w-auto object-contain drop-shadow-sm transition-transform duration-300 group-hover:scale-105"
             style="height: <?= max(34, min(90, $logoHeight)) ?>px;">
      </a>

      <!-- Desktop Nav Items: Clean, Elegant, Balanced Spacing -->
      <nav class="hidden lg:flex items-center gap-5 xl:gap-8 text-sm font-bold text-[#0A192F] whitespace-nowrap shrink-0" data-purpose="main-navigation">
        <a class="<?= \Madar\View::isActive('') ? 'text-[#1467B3] font-black border-b-2 border-[#1467B3] pb-1' : 'text-[#0A192F] hover:text-[#1467B3]' ?> whitespace-nowrap transition-all duration-200" href="<?= \Madar\View::url() ?>"><?= \Madar\View::t('nav.home') ?></a>
        <a class="<?= \Madar\View::isActive('about') ? 'text-[#1467B3] font-black border-b-2 border-[#1467B3] pb-1' : 'text-[#0A192F] hover:text-[#1467B3]' ?> whitespace-nowrap transition-all duration-200" href="<?= \Madar\View::url('about') ?>"><?= \Madar\View::t('nav.about') ?></a>
        <a class="<?= \Madar\View::isActive('services') ? 'text-[#1467B3] font-black border-b-2 border-[#1467B3] pb-1' : 'text-[#0A192F] hover:text-[#1467B3]' ?> whitespace-nowrap transition-all duration-200" href="<?= \Madar\View::url('services') ?>"><?= \Madar\View::t('nav.services') ?></a>
        <a class="<?= \Madar\View::isActive('demurrage-guide') ? 'text-[#1467B3] font-black border-b-2 border-[#1467B3] pb-1' : 'text-[#0A192F] hover:text-[#1467B3]' ?> whitespace-nowrap transition-all duration-200" href="<?= \Madar\View::url('demurrage-guide') ?>"><?= $isEn ? 'Demurrage Guide' : 'دليل تفادي الغرامات' ?></a>
        <a class="<?= \Madar\View::isActive('blog') ? 'text-[#1467B3] font-black border-b-2 border-[#1467B3] pb-1' : 'text-[#0A192F] hover:text-[#1467B3]' ?> whitespace-nowrap transition-all duration-200" href="<?= \Madar\View::url('blog') ?>"><?= $isEn ? 'Customs Insights' : 'المدونة والأخبار' ?></a>
        <a class="<?= (\Madar\View::isActive('contact') || \Madar\View::isActive('quote')) ? 'text-[#1467B3] font-black border-b-2 border-[#1467B3] pb-1' : 'text-[#0A192F] hover:text-[#1467B3]' ?> whitespace-nowrap transition-all duration-200" href="<?= \Madar\View::url('contact') ?>"><?= \Madar\View::t('nav.contact') ?></a>
      </nav>

      <!-- Action Buttons -->
      <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0 whitespace-nowrap">
        <!-- Language Switcher Toggle Button -->
        <a class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border border-slate-200 text-[#0A192F] hover:text-[#1467B3] hover:border-[#1467B3] transition-all duration-200 bg-white/80 backdrop-blur-sm shadow-sm whitespace-nowrap shrink-0 group" href="<?= \Madar\I18n::switchUrl(\Madar\View::t('nav.lang_target')) ?>" title="<?= \Madar\View::lang() === 'ar' ? 'Switch to English' : 'Switch to Arabic' ?>">
          <span class="material-symbols-outlined text-[16px] text-[#0284C7] group-hover:text-[#1467B3] transition-colors">language</span>
          <span class="text-xs"><?= \Madar\View::t('nav.lang_toggle') ?></span>
        </a>

        <!-- Notifications Bell for Client (Always visible for real-time alerts and replies) -->
        <?php 
          $mainUnread = \Madar\View::clientUnreadNotificationsCount();
          $mainNotifs = \Madar\View::clientNotifications(5);
        ?>
        <div class="relative" id="main-notif-container">
          <button type="button" onclick="toggleMainNavNotifications()" id="btn-main-notif-bell"
                  class="relative p-1.5 sm:p-2 rounded-full text-slate-700 hover:text-brand-blue hover:bg-slate-100 transition-colors flex items-center justify-center border border-slate-200/80 bg-white/80 shadow-sm"
                  title="<?= $isEn ? 'Notifications & Replies' : 'الإشعارات والردود' ?>">
            <span class="material-symbols-outlined text-lg sm:text-xl">notifications</span>
            <?php if ($mainUnread > 0): ?>
              <span class="absolute -top-1 -right-1 min-w-[18px] h-4 px-1 rounded-full bg-red-600 text-white text-[10px] font-black flex items-center justify-center shadow-md animate-pulse">
                <?= $mainUnread ?>
              </span>
            <?php endif; ?>
          </button>

          <!-- Main Dropdown Panel -->
          <div id="main-notif-dropdown" class="hidden absolute <?= $isEn ? 'right-0' : 'left-0' ?> mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 z-50 overflow-hidden transform transition-all duration-200" dir="<?= \Madar\View::dir() ?>">
            <div class="p-3.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-blue text-base">notifications_active</span>
                <span class="text-xs font-bold text-brand-navy"><?= $isEn ? 'Official Company Replies' : 'الردود والإشعارات الرسمية' ?></span>
                <?php if ($mainUnread > 0): ?>
                  <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold"><?= $mainUnread ?> <?= $isEn ? 'New' : 'جديد' ?></span>
                <?php endif; ?>
              </div>
              <a href="<?= \Madar\View::url('portal') ?>" class="text-[11px] text-brand-blue hover:underline font-bold">
                <?= $isEn ? 'Client Portal &rarr;' : 'بوابة العميل &larr;' ?>
              </a>
            </div>

            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
              <?php if (empty($mainNotifs)): ?>
                <div class="p-5 text-center text-xs text-slate-500 space-y-2">
                  <span class="material-symbols-outlined text-3xl text-slate-300 block">notifications_none</span>
                  <p class="font-medium"><?= $isEn ? 'No new replies or notifications' : 'لا توجد إشعارات أو ردود جديدة حالياً' ?></p>
                  <p class="text-[11px] text-slate-400"><?= $isEn ? 'When staff answers your quote or updates your shipment, you will be notified here.' : 'عند قيام فريق العمل بالرد على طلب التسعير أو تحديث حالة شحنتك، سيصلك إشعار فوري هنا.' ?></p>
                  <div class="pt-2">
                    <a href="<?= \Madar\View::url('portal') ?>" class="inline-flex items-center gap-1 text-[11px] font-bold text-brand-blue hover:underline">
                      <span><?= $isEn ? 'Enter Client Portal (SMS)' : 'الدخول لبوابة العميل (SMS)' ?></span>
                      <span class="material-symbols-outlined text-xs <?= $isEn ? '' : 'rotate-180' ?>">arrow_forward</span>
                    </a>
                  </div>
                </div>
              <?php else: ?>
                <?php foreach ($mainNotifs as $nt): ?>
                  <a href="<?= htmlspecialchars($nt['url']) ?>" class="block p-3.5 hover:bg-slate-50 transition-colors <?= !$nt['is_read'] ? 'bg-sky-50/70 border-r-4 border-sky-500' : '' ?>">
                    <div class="flex items-start gap-2.5">
                      <span class="w-2 h-2 rounded-full mt-1.5 shrink-0 <?= !$nt['is_read'] ? 'bg-red-500 animate-pulse' : 'bg-slate-300' ?>"></span>
                      <div class="flex-1 space-y-1">
                        <div class="flex items-center justify-between">
                          <span class="text-xs font-bold text-brand-navy"><?= htmlspecialchars($nt['title']) ?></span>
                          <span class="text-[10px] text-slate-400 font-mono"><?= date('m/d H:i', strtotime($nt['created_at'])) ?></span>
                        </div>
                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                          <?= htmlspecialchars($nt['message']) ?>
                        </p>
                      </div>
                    </div>
                  </a>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <a class="hidden sm:inline-flex items-center gap-2 text-xs md:text-sm font-bold text-[#0A192F] bg-slate-100/90 hover:bg-slate-200/90 hover:text-[#1467B3] px-3.5 py-2 rounded-full border border-slate-300/70 hover:border-[#1467B3] transition-all whitespace-nowrap shrink-0 group" href="<?= \Madar\View::url('portal') ?>">
          <span><?= \Madar\View::t('nav.track') ?></span>
          <svg class="w-3.5 h-3.5 text-[#0284C7] group-hover:text-[#1467B3] transition-colors <?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>" fill="none" stroke="currentColor" viewbox="0 0 24 24">
            <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
          </svg>
        </a>
        
        <a class="inline-flex items-center gap-1 sm:gap-2 bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white px-3 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-bold shadow-md shadow-sky-500/20 transition-all transform hover:-translate-y-0.5 whitespace-nowrap shrink-0" href="<?= \Madar\View::url('quote') ?>">
          <span><?= \Madar\View::t('nav.quote') ?></span>
          <span class="w-4 h-4 sm:w-5 sm:h-5 rounded-full bg-white/20 flex items-center justify-center">
            <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 text-white transform rotate-45" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path d="M5 10l7-7m0 0l7 7m-7-7v18" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
            </svg>
          </span>
        </a>

        <!-- Mobile hamburger -->
        <button id="mobile-menu-btn" type="button" onclick="openMobileDrawer(event)" class="lg:hidden w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-brand-navy flex items-center justify-center transition-colors focus:outline-none cursor-pointer select-none" aria-label="<?= $isEn ? 'Toggle Menu' : 'القائمة' ?>">
          <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
          </svg>
        </button>
      </div>

    </div>

    <!-- Bilingual Brand Identity Bar Directly Below Navbar -->
    <div class="mt-2 pointer-events-none">
      <div class="max-w-6xl mx-auto rounded-2xl bg-[#0A192F]/85 backdrop-blur-md border border-white/15 shadow-lg px-4 py-2 text-center flex flex-col sm:flex-row items-center justify-center gap-1 sm:gap-4">
        <span class="text-sm sm:text-base md:text-lg font-black text-white leading-snug tracking-normal">
          مؤسسة مدار الأرض للتخليص الجمركي
        </span>
        <span class="hidden sm:inline-block w-1.5 h-1.5 rounded-full bg-sky-400/80 shrink-0"></span>
        <span class="text-[11px] sm:text-xs md:text-sm font-bold text-sky-300 tracking-[0.14em] uppercase leading-tight" dir="ltr">
          MDAR AL-ARD CUSTOM CLEARANCE EST
        </span>
      </div>
    </div>
  </header>
  <!-- END: Floating Navigation Bar -->

  <!-- BEGIN: Mobile Slide-Over Drawer Navigation (World-Class iOS & Android Standard) -->
  <div id="mobile-menu-drawer" class="fixed inset-0 z-50 pointer-events-none transition-all duration-300 opacity-0 lg:hidden" aria-modal="true" role="dialog">
    <!-- Blurred Backdrop -->
    <div id="mobile-menu-backdrop" onclick="closeMobileDrawer(event)" class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity cursor-pointer"></div>
    
    <!-- Drawer Surface -->
    <div id="mobile-menu-content" class="absolute top-0 bottom-0 <?= \Madar\View::isRtl() ? 'right-0' : 'left-0' ?> w-[86%] max-w-sm bg-white shadow-2xl flex flex-col justify-between overflow-y-auto transform <?= \Madar\View::isRtl() ? 'translate-x-full' : '-translate-x-full' ?> transition-transform duration-300 ease-out p-6">
      
      <!-- Drawer Header -->
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <div class="flex items-center gap-2.5">
          <img src="<?= \Madar\View::asset(\Madar\View::setting('site_logo', 'images/logo.png')) ?>" alt="<?= \Madar\View::t('brand.name') ?>" class="h-10 w-auto object-contain">
        </div>
        <button id="mobile-menu-close-btn" type="button" onclick="closeMobileDrawer(event)" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors cursor-pointer" aria-label="<?= $isEn ? 'Close menu' : 'إغلاق القائمة' ?>">
          <span class="material-symbols-outlined text-lg pointer-events-none">close</span>
        </button>
      </div>

      <!-- Navigation Links -->
      <nav class="py-4 space-y-1 text-sm font-bold text-slate-800 flex-grow" data-purpose="mobile-drawer-nav">
        <a class="flex items-center gap-3 p-3 rounded-2xl transition-colors <?= \Madar\View::isActive('') ? 'bg-sky-50 text-sky-700 font-black' : 'hover:bg-slate-50 text-slate-700' ?>" href="<?= \Madar\View::url() ?>">
          <span class="w-8 h-8 rounded-xl bg-slate-100 text-sky-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-base">home</span></span>
          <span><?= \Madar\View::t('nav.home') ?></span>
        </a>
        <a class="flex items-center gap-3 p-3 rounded-2xl transition-colors <?= \Madar\View::isActive('about') ? 'bg-sky-50 text-sky-700 font-black' : 'hover:bg-slate-50 text-slate-700' ?>" href="<?= \Madar\View::url('about') ?>">
          <span class="w-8 h-8 rounded-xl bg-slate-100 text-sky-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-base">corporate_fare</span></span>
          <span><?= \Madar\View::t('nav.about') ?></span>
        </a>
        <a class="flex items-center gap-3 p-3 rounded-2xl transition-colors <?= \Madar\View::isActive('services') ? 'bg-sky-50 text-sky-700 font-black' : 'hover:bg-slate-50 text-slate-700' ?>" href="<?= \Madar\View::url('services') ?>">
          <span class="w-8 h-8 rounded-xl bg-slate-100 text-sky-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-base">sailing</span></span>
          <span><?= \Madar\View::t('nav.services') ?></span>
        </a>
        <a class="flex items-center gap-3 p-3 rounded-2xl transition-colors <?= \Madar\View::isActive('demurrage-guide') ? 'bg-sky-50 text-sky-700 font-black' : 'hover:bg-slate-50 text-slate-700' ?>" href="<?= \Madar\View::url('demurrage-guide') ?>">
          <span class="w-8 h-8 rounded-xl bg-slate-100 text-sky-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-base">timer</span></span>
          <span><?= \Madar\View::t('nav.guide') ?></span>
        </a>
        <a class="flex items-center gap-3 p-3 rounded-2xl transition-colors <?= \Madar\View::isActive('blog') ? 'bg-sky-50 text-sky-700 font-black' : 'hover:bg-slate-50 text-slate-700' ?>" href="<?= \Madar\View::url('blog') ?>">
          <span class="w-8 h-8 rounded-xl bg-slate-100 text-sky-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-base">article</span></span>
          <span><?= $isEn ? 'Customs Blog & News' : 'المدونة الجمركية والدليل' ?></span>
        </a>
        <a class="flex items-center gap-3 p-3 rounded-2xl transition-colors <?= \Madar\View::isActive('portal') ? 'bg-sky-50 text-sky-700 font-black' : 'hover:bg-slate-50 text-slate-700' ?>" href="<?= \Madar\View::url('portal') ?>">
          <span class="w-8 h-8 rounded-xl bg-slate-100 text-sky-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-base">inventory_2</span></span>
          <span><?= \Madar\View::t('nav.track') ?></span>
        </a>
        <a class="flex items-center gap-3 p-3 rounded-2xl transition-colors <?= \Madar\View::isActive('contact') ? 'bg-sky-50 text-sky-700 font-black' : 'hover:bg-slate-50 text-slate-700' ?>" href="<?= \Madar\View::url('contact') ?>">
          <span class="w-8 h-8 rounded-xl bg-slate-100 text-sky-600 flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-base">mail</span></span>
          <span><?= \Madar\View::t('nav.contact') ?></span>
        </a>
      </nav>

      <!-- Bottom Quick Actions inside Drawer -->
      <div class="pt-4 border-t border-slate-100 space-y-2.5">
        <!-- Call & WhatsApp buttons -->
        <div class="grid grid-cols-2 gap-2">
          <a href="tel:<?= \Madar\View::cleanPhone() ?>" class="flex items-center justify-center gap-2 p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-brand-navy text-xs font-bold transition-colors">
            <span class="material-symbols-outlined text-base text-sky-600">call</span>
            <span><?= $isEn ? 'Call Us' : 'اتصال مباشر' ?></span>
          </a>
          <?php 
            $drawerWa = \Madar\View::whatsappUrl();
          ?>
          <a href="<?= htmlspecialchars($drawerWa) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 p-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition-colors">
            <svg class="w-3.5 h-3.5 fill-[#25D366]" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c4.54 0 8.24 3.7 8.24 8.24 0 2.2-.86 4.27-2.42 5.82a8.188 8.188 0 01-5.82 2.42c-1.46 0-2.89-.39-4.14-1.12l-.3-.18-3.08.81.82-3-.19-.31a8.167 8.167 0 01-1.25-4.44c0-4.54 3.7-8.24 8.24-8.24zm4.51 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.39-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.08 0 1.23.89 2.42 1.02 2.59.13.17 1.76 2.69 4.26 3.77.6.26 1.06.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.18-.47-.3z"/></svg>
            <span><?= $isEn ? 'WhatsApp' : 'واتساب' ?></span>
          </a>
        </div>

        <!-- Primary Request Quote CTA -->
        <a href="<?= \Madar\View::url('quote') ?>" class="w-full py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-[#1467B3] text-white font-bold text-sm shadow-md flex items-center justify-center gap-2">
          <span><?= \Madar\View::t('nav.quote') ?></span>
          <span class="material-symbols-outlined text-sm <?= \Madar\View::isRtl() ? '-rotate-45' : 'rotate-45' ?>">arrow_forward</span>
        </a>

        <!-- Language Switcher in Drawer -->
        <a href="<?= \Madar\I18n::switchUrl(\Madar\View::t('nav.lang_target')) ?>" class="w-full p-2.5 rounded-xl bg-slate-50 flex items-center justify-between text-xs font-bold text-slate-700 border border-slate-200/80">
          <span class="flex items-center gap-2">
            <span class="material-symbols-outlined text-sky-600 text-base">language</span>
            <span><?= $isEn ? 'Switch to Arabic' : 'الانتقال إلى الإنجليزية' ?></span>
          </span>
          <span class="px-2.5 py-0.5 rounded-full bg-brand-blue text-white text-[11px]"><?= \Madar\View::t('nav.lang_toggle') ?></span>
        </a>

        <!-- Staff login link -->
        <div class="text-center pt-1">
          <a href="<?= \Madar\View::url('admin/login') ?>" class="text-[11px] text-slate-400 hover:text-slate-600 font-semibold"><?= $isEn ? 'Staff Operations Portal →' : 'بوابة عمليات الموظفين ←' ?></a>
        </div>
      </div>

    </div>
  </div>
  <!-- END: Mobile Slide-Over Drawer Navigation -->

  <!-- Flash Messages Banner -->
  <?php $flashes = \Madar\View::getFlashes(); ?>
  <?php if (!empty($flashes)): ?>
    <div class="fixed top-24 left-4 right-4 z-50 max-w-xl mx-auto space-y-2 pointer-events-none">
      <?php foreach ($flashes as $type => $messages): ?>
        <?php foreach ($messages as $msg): ?>
          <div class="pointer-events-auto p-4 rounded-2xl shadow-xl flex items-center justify-between text-sm font-bold <?= $type === 'success' ? 'bg-[#1467B3] text-white' : ($type === 'error' ? 'bg-red-600 text-white' : 'bg-brand-navy text-white') ?>">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-lg"><?= $type === 'success' ? 'check_circle' : ($type === 'error' ? 'error' : 'info') ?></span>
              <span><?= htmlspecialchars($msg) ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white text-base">&times;</button>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Main Body Content -->
  <main class="flex-grow">
    <?= $content ?? '' ?>
  </main>

  <!-- BEGIN: Site Footer -->
  <footer class="bg-brand-navy text-white pt-16 pb-12 border-t border-brand-border/20" data-purpose="site-footer">
    <div class="max-w-6xl mx-auto px-4">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
        
        <!-- Brand Info Column -->
        <div class="lg:col-span-4 space-y-4">
          <div class="flex items-center gap-3.5">
            <div class="p-2 bg-white/10 backdrop-blur-md rounded-2xl border border-white/15 shadow-md flex items-center justify-center">
              <?php $footerLogoHeight = (int)\Madar\View::setting('logo_footer_height', '54'); ?>
              <img src="<?= \Madar\View::asset(\Madar\View::setting('site_logo', 'images/logo.png')) ?>" 
                   alt="<?= \Madar\View::t('brand.name') ?>" 
                   class="w-auto object-contain"
                   style="height: <?= max(36, min(100, $footerLogoHeight)) ?>px;">
            </div>
            <div>
              <span class="font-extrabold text-lg text-white block"><?= \Madar\View::t('brand.name') ?></span>
              <span class="text-xs text-slate-400"><?= \Madar\View::t('brand.sub') ?></span>
            </div>
          </div>
          <p class="text-sm text-slate-300 leading-relaxed font-normal">
            <?= htmlspecialchars(\Madar\View::setting('site_description', \Madar\View::t('footer.about_desc'))) ?>
          </p>
          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 text-xs font-bold text-sky-400">
            <span class="w-2 h-2 rounded-full bg-sky-400"></span>
            <span><?= $isEn ? ('License #' . htmlspecialchars($lic) . ' • ZATCA Accredited') : ('رخصة رقم ' . htmlspecialchars($lic) . ' • معتمد من ZATCA') ?></span>
          </div>

          <!-- Social Media Channels Bar -->
          <?php $footerSocials = \Madar\View::socialLinks(); ?>
          <?php if (!empty($footerSocials)): ?>
          <div class="pt-3">
            <span class="block text-xs font-bold text-slate-400 mb-2.5"><?= \Madar\View::lang() === 'en' ? 'Official Social Media Channels:' : 'قنوات التواصل والمنصات الرسمية:' ?></span>
            <div class="flex flex-wrap items-center gap-2">
              <?php foreach ($footerSocials as $soc): ?>
                <a href="<?= htmlspecialchars($soc['url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="w-8 h-8 rounded-full bg-white/10 text-slate-300 <?= $soc['brand_bg'] ?> flex items-center justify-center transition-all duration-200 shadow-sm hover:scale-110 focus:outline-none focus:ring-2 focus:ring-sky-500"
                   title="<?= htmlspecialchars($soc['name']) ?>" aria-label="<?= htmlspecialchars($soc['name']) ?>">
                  <?= $soc['svg'] ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <!-- Quick Links Column -->
        <div class="lg:col-span-2 space-y-3">
          <h4 class="font-bold text-base text-white"><?= \Madar\View::t('footer.quick_links') ?></h4>
          <ul class="space-y-2 text-sm text-slate-300">
            <li><a href="<?= \Madar\View::url() ?>" class="hover:text-sky-400 transition-colors"><?= \Madar\View::t('nav.home') ?></a></li>
            <li><a href="<?= \Madar\View::url('about') ?>" class="hover:text-sky-400 transition-colors"><?= \Madar\View::t('nav.about') ?></a></li>
            <li><a href="<?= \Madar\View::url('services') ?>" class="hover:text-sky-400 transition-colors"><?= \Madar\View::t('nav.services') ?></a></li>
            <li><a href="<?= \Madar\View::url('demurrage-guide') ?>" class="hover:text-sky-400 transition-colors"><?= \Madar\View::t('nav.guide') ?></a></li>
            <li><a href="<?= \Madar\View::url('blog') ?>" class="hover:text-sky-400 transition-colors"><?= \Madar\View::lang() === 'en' ? 'Blog & Insights' : 'المدونة والدليل' ?></a></li>
            <li><a href="<?= \Madar\View::url('contact') ?>" class="hover:text-sky-400 transition-colors"><?= \Madar\View::t('nav.contact') ?></a></li>
          </ul>
        </div>

        <!-- Customs Ports Column -->
        <div class="lg:col-span-3 space-y-3">
          <h4 class="font-bold text-base text-white"><?= \Madar\View::t('footer.ports_links') ?></h4>
          <ul class="space-y-2 text-xs text-slate-300">
            <li class="flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'King Abdulaziz Port - Dammam' : 'ميناء الملك عبد العزيز - الدمام' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Jeddah Islamic Port' : 'ميناء جدة الإسلامي' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'King Khalid Int Airport - Riyadh' : 'مطار الملك خالد الدولي - الرياض' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'King Fahd Causeway Customs' : 'جمرك جسر الملك فهد' ?></span>
            </li>
            <li class="flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
              <span><?= \Madar\View::lang() === 'en' ? 'Al Batha & Haditha Land Customs' : 'جمرك منفذ البطحاء والحديثة' ?></span>
            </li>
          </ul>
        </div>

        <!-- Contact Column -->
        <div class="lg:col-span-3 space-y-3">
          <h4 class="font-bold text-base text-white"><?= \Madar\View::t('footer.contact_title') ?></h4>
          <div class="space-y-3 text-sm text-slate-300">
            <div class="flex items-center gap-2.5">
              <span class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 text-sky-600 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                </svg>
              </span>
              <a href="tel:<?= \Madar\View::cleanPhone() ?>" dir="ltr" class="font-bold text-white hover:text-sky-600 transition-colors">
                <?= htmlspecialchars(\Madar\View::setting('contact_phone', '+966 13 833 0000')) ?>
              </a>
            </div>
            <div class="flex items-center gap-2.5">
              <span class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 text-sky-600 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
              </span>
              <a href="mailto:<?= htmlspecialchars(\Madar\View::setting('contact_email', 'info@mdaralard.com')) ?>" dir="ltr" class="hover:text-sky-600 transition-colors">
                <?= htmlspecialchars(\Madar\View::setting('contact_email', 'info@mdaralard.com')) ?>
              </a>
            </div>
            <div class="flex items-center gap-2.5">
              <span class="w-7 h-7 rounded-lg bg-white/5 border border-white/10 text-sky-600 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                </svg>
              </span>
              <span><?= htmlspecialchars(\Madar\View::setting('contact_address', \Madar\View::lang() === 'en' ? 'Dammam / Riyadh / Jeddah - Saudi Arabia' : 'المملكة العربية السعودية، الدمام، طريق الملك عبد العزيز')) ?></span>
            </div>
          </div>
        </div>

      </div>

      <!-- Copyright -->
      <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
        <p>© <?= date('Y') ?> <?= \Madar\View::t('brand.name') ?>. <?= \Madar\View::t('footer.rights') ?></p>
        <p class="flex items-center gap-4">
          <span><?= \Madar\View::t('footer.license_note') ?></span>
        </p>
      </div>
    </div>
  </footer>
  <!-- END: Site Footer -->

  <!-- Floating WhatsApp Quick Action Button (Desktop Only: Mobile uses Thumb Dock) -->
  <?php 
    $floatingWa = \Madar\View::whatsappUrl();
  ?>
  <a href="<?= htmlspecialchars($floatingWa) ?>" target="_blank" rel="noopener noreferrer" 
     class="floating-whatsapp-btn hidden md:flex items-center gap-2.5 bg-[#25D366] hover:bg-[#20ba59] text-white px-3.5 py-2.5 rounded-full shadow-lg shadow-emerald-600/30 hover:shadow-xl hover:shadow-emerald-600/40 hover:-translate-y-1 transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-emerald-400/40 z-40"
     style="position: fixed; bottom: 2rem; inset-inline-start: 2rem;"
     title="<?= \Madar\View::lang() === 'en' ? 'Direct WhatsApp Chat' : 'محادثة مباشرة عبر واتساب' ?>"
     aria-label="<?= \Madar\View::lang() === 'en' ? 'Direct WhatsApp Chat' : 'محادثة مباشرة عبر واتساب' ?>">
    <span class="relative flex h-2.5 w-2.5">
      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
    </span>
    <span class="w-5 h-5 flex items-center justify-center">
      <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c4.54 0 8.24 3.7 8.24 8.24 0 2.2-.86 4.27-2.42 5.82a8.188 8.188 0 01-5.82 2.42c-1.46 0-2.89-.39-4.14-1.12l-.3-.18-3.08.81.82-3-.19-.31a8.167 8.167 0 01-1.25-4.44c0-4.54 3.7-8.24 8.24-8.24zm4.51 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.39-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.08 0 1.23.89 2.42 1.02 2.59.13.17 1.76 2.69 4.26 3.77.6.26 1.06.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.18-.47-.3z"/></svg>
    </span>
    <span class="text-xs font-bold whitespace-nowrap hidden sm:inline"><?= \Madar\View::lang() === 'en' ? 'Direct WhatsApp Chat' : 'محادثة واتساب سريعة' ?></span>
  </a>

  <!-- Mobile Sticky Bottom Navigation Dock (Visible on Mobile only < md) -->
  <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-xl border-t border-slate-200/90 shadow-[0_-4px_25px_rgba(0,0,0,0.07)] safe-area-bottom" data-purpose="mobile-dock">
    <div class="max-w-md mx-auto grid grid-cols-4 items-center px-2 py-1.5 text-center">
      
      <!-- Dock Item 1: Home -->
      <a href="<?= \Madar\View::url() ?>" class="flex flex-col items-center justify-center py-1 rounded-xl transition-colors <?= \Madar\View::isActive('') ? 'text-sky-600 font-bold' : 'text-slate-500 hover:text-brand-blue' ?>">
        <span class="material-symbols-outlined text-xl mb-0.5">home</span>
        <span class="text-[10px] tracking-tight leading-none"><?= $isEn ? 'Home' : 'الرئيسية' ?></span>
      </a>

      <!-- Dock Item 2: Track Shipment -->
      <a href="<?= \Madar\View::url('portal') ?>" class="relative flex flex-col items-center justify-center py-1 rounded-xl transition-colors <?= \Madar\View::isActive('portal') ? 'text-sky-600 font-bold' : 'text-slate-500 hover:text-brand-blue' ?>">
        <span class="material-symbols-outlined text-xl mb-0.5">travel_explore</span>
        <?php if (!empty($mainUnread) && $mainUnread > 0): ?>
          <span class="absolute top-0 right-3 w-2.5 h-2.5 rounded-full bg-red-600 ring-2 ring-white animate-pulse"></span>
        <?php endif; ?>
        <span class="text-[10px] tracking-tight leading-none"><?= $isEn ? 'Track' : 'تتبع' ?></span>
      </a>

      <!-- Dock Item 3: Quote (Elevated Primary CTA) -->
      <a href="<?= \Madar\View::url('quote') ?>" class="flex flex-col items-center justify-center py-1 -mt-4 group">
        <span class="w-11 h-11 rounded-2xl bg-gradient-to-r from-sky-500 to-[#1467B3] text-white flex items-center justify-center shadow-lg shadow-sky-500/30 group-hover:scale-105 transition-transform">
          <span class="material-symbols-outlined text-xl">calculate</span>
        </span>
        <span class="text-[10px] font-bold text-sky-700 mt-1 leading-none"><?= $isEn ? 'Quote' : 'تسعير' ?></span>
      </a>

      <!-- Dock Item 4: WhatsApp Chat -->
      <a href="<?= htmlspecialchars($floatingWa) ?>" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center justify-center py-1 rounded-xl text-emerald-600 hover:text-emerald-700 transition-colors">
        <span class="w-5 h-5 flex items-center justify-center mb-0.5">
          <svg class="w-4 h-4 fill-[#25D366]" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c4.54 0 8.24 3.7 8.24 8.24 0 2.2-.86 4.27-2.42 5.82a8.188 8.188 0 01-5.82 2.42c-1.46 0-2.89-.39-4.14-1.12l-.3-.18-3.08.81.82-3-.19-.31a8.167 8.167 0 01-1.25-4.44c0-4.54 3.7-8.24 8.24-8.24zm4.51 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.39-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.08 0 1.23.89 2.42 1.02 2.59.13.17 1.76 2.69 4.26 3.77.6.26 1.06.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.18-.47-.3z"/></svg>
        </span>
        <span class="text-[10px] tracking-tight leading-none font-semibold"><?= $isEn ? 'WhatsApp' : 'واتساب' ?></span>
      </a>

    </div>
  </nav>

  <!-- Floating Back to Top Button -->
  <button id="back-to-top-btn" aria-label="<?= \Madar\View::lang() === 'en' ? 'Back to top' : 'العودة للأعلى' ?>" title="<?= \Madar\View::lang() === 'en' ? 'Back to top' : 'العودة للأعلى' ?>">
    <span class="material-symbols-outlined text-lg">arrow_upward</span>
  </button>

  <script>
    // Notifications Dropdown Controller
    function toggleMainNavNotifications() {
      const dd = document.getElementById('main-notif-dropdown');
      if (dd) dd.classList.toggle('hidden');
    }

    document.addEventListener('click', function(e) {
      const container = document.getElementById('main-notif-container');
      const dd = document.getElementById('main-notif-dropdown');
      if (container && dd && !container.contains(e.target)) {
        dd.classList.add('hidden');
      }
    });

    // 1. Mobile Drawer Navigation Controller (Zero-Lag, Touch-Optimized, Robust)
    function openMobileDrawer(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      const drawer = document.getElementById('mobile-menu-drawer');
      const content = document.getElementById('mobile-menu-content');
      if (!drawer) return;
      
      drawer.classList.add('is-open');
      drawer.style.opacity = '1';
      drawer.style.pointerEvents = 'auto';
      
      if (content) {
        content.style.transform = 'translateX(0)';
      }
      document.body.classList.add('drawer-open');
      document.body.style.overflow = 'hidden';
    }

    function closeMobileDrawer(e) {
      if (e) {
        if (typeof e.preventDefault === 'function') e.preventDefault();
        if (typeof e.stopPropagation === 'function') e.stopPropagation();
      }
      const drawer = document.getElementById('mobile-menu-drawer');
      const content = document.getElementById('mobile-menu-content');
      if (!drawer) return;
      
      drawer.classList.remove('is-open');
      drawer.style.opacity = '0';
      drawer.style.pointerEvents = 'none';
      
      if (content) {
        const isRtl = document.documentElement.dir === 'rtl' || document.body.dir === 'rtl';
        content.style.transform = isRtl ? 'translateX(100%)' : 'translateX(-100%)';
      }
      document.body.classList.remove('drawer-open');
      document.body.style.overflow = '';
    }

    window.openMobileDrawer = openMobileDrawer;
    window.closeMobileDrawer = closeMobileDrawer;

    // Attach listeners as redundant fallbacks
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileCloseBtn = document.getElementById('mobile-menu-close-btn');
    const mobileBackdrop = document.getElementById('mobile-menu-backdrop');

    if (mobileBtn) {
      mobileBtn.addEventListener('click', openMobileDrawer);
      mobileBtn.addEventListener('touchend', openMobileDrawer);
    }
    if (mobileCloseBtn) {
      mobileCloseBtn.addEventListener('click', closeMobileDrawer);
      mobileCloseBtn.addEventListener('touchend', closeMobileDrawer);
    }
    if (mobileBackdrop) {
      mobileBackdrop.addEventListener('click', closeMobileDrawer);
      mobileBackdrop.addEventListener('touchend', closeMobileDrawer);
    }

    // Auto close drawer when any navigation link inside it is tapped
    document.querySelectorAll('#mobile-menu-content a').forEach(a => {
      a.addEventListener('click', () => {
        setTimeout(closeMobileDrawer, 120);
      });
    });

    // Close drawer when pressing Escape
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMobileDrawer();
    });

    // 2. Top Scroll Progress Bar & Floating Back to Top Button
    const progressBar = document.getElementById('scroll-progress-bar');
    const backToTopBtn = document.getElementById('back-to-top-btn');

    window.addEventListener('scroll', () => {
      const winScroll = document.documentElement.scrollTop || document.body.scrollTop;
      const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const scrolled = height > 0 ? (winScroll / height) : 0;
      
      if (progressBar) {
        progressBar.style.transform = `scaleX(${scrolled})`;
      }

      if (backToTopBtn) {
        if (winScroll > 350) {
          backToTopBtn.classList.add('is-visible');
        } else {
          backToTopBtn.classList.remove('is-visible');
        }
      }
    }, { passive: true });

    if (backToTopBtn) {
      backToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }

    // 3. Smooth Scroll Reveal Animations (IntersectionObserver)
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    if ('IntersectionObserver' in window && revealElements.length > 0) {
      const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            observer.unobserve(entry.target);
          }
        });
      }, {
        root: null,
        threshold: 0.1,
        rootMargin: '0px 0px -40px 0px'
      });

      revealElements.forEach(el => revealObserver.observe(el));
    } else {
      revealElements.forEach(el => el.classList.add('is-revealed'));
    }

    // 4. Professional Smooth Animated Number Counters (Cubic Ease Out)
    function animateValue(element, start, end, duration, prefix = '', suffix = '') {
      let startTimestamp = null;
      const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
        const current = Math.floor(ease * (end - start) + start);
        element.textContent = prefix + current.toLocaleString('en-US') + suffix;
        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          element.textContent = prefix + end.toLocaleString('en-US') + suffix;
          element.classList.add('counter-finished');
        }
      };
      window.requestAnimationFrame(step);
    }

    function animateRange(element, start1, end1, start2, end2, duration, suffix = '') {
      let startTimestamp = null;
      const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
        const cur1 = Math.floor(ease * (end1 - start1) + start1);
        const cur2 = Math.floor(ease * (end2 - start2) + start2);
        element.textContent = `${cur1}-${cur2}${suffix}`;
        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          element.textContent = `${end1}-${end2}${suffix}`;
          element.classList.add('counter-finished');
        }
      };
      window.requestAnimationFrame(step);
    }

    const counterElements = document.querySelectorAll('[data-counter]');
    if ('IntersectionObserver' in window && counterElements.length > 0) {
      const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const el = entry.target;
            const targetVal = el.getAttribute('data-counter');
            const suffix = el.getAttribute('data-suffix') || '';
            const prefix = el.getAttribute('data-prefix') || '';
            const duration = parseInt(el.getAttribute('data-duration') || '1800', 10);

            if (targetVal.includes('-')) {
              const parts = targetVal.split('-');
              const end1 = parseInt(parts[0], 10);
              const end2 = parseInt(parts[1], 10);
              animateRange(el, 0, end1, 0, end2, duration, suffix);
            } else {
              const end = parseInt(targetVal, 10);
              animateValue(el, 0, end, duration, prefix, suffix);
            }
            observer.unobserve(el);
          }
        });
      }, {
        threshold: 0.2
      });

      counterElements.forEach(el => counterObserver.observe(el));
    }
  </script>
</body>
</html>

