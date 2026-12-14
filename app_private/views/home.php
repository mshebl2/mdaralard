<?php 
  $isEn = (\Madar\View::lang() === 'en');
  $rawHeroImages = \Madar\View::setting('hero_images', '');
  $heroSlides = !empty($rawHeroImages) 
    ? array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $rawHeroImages)))))
    : [
        'images/hero_ship.jpg',
        'images/reach_stacker.jpg',
        'images/panoramic_containers.jpg',
        'images/services/sea_air_imports.jpg'
      ];
  $heroInterval = (int)\Madar\View::setting('hero_interval', '5000');
  if ($heroInterval < 2000) $heroInterval = 5000;
?>
<!-- BEGIN: Hero Section -->
<section class="relative min-h-[92vh] flex items-center justify-center pt-36 sm:pt-40 pb-16 px-4 overflow-hidden bg-[#071224]" data-purpose="hero-section" id="home">
  <!-- Hero Background Multi-Image Slider -->
  <div class="absolute inset-0 z-0 overflow-hidden bg-[#071224]" id="hero-slider" data-interval="<?= $heroInterval ?>">
    <?php foreach ($heroSlides as $idx => $slideImg): ?>
      <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out <?= $idx === 0 ? 'opacity-100 z-0' : 'opacity-0 z-0 pointer-events-none' ?>" data-index="<?= $idx ?>">
        <img alt="<?= $isEn ? 'Madar Alard logistics operations' : 'مدار الأرض للتخليص الجمركي والخدمات اللوجستية' ?>" class="w-full h-full object-cover object-center transform scale-105 transition-transform duration-7000" src="<?= \Madar\View::asset($slideImg) ?>"/>
      </div>
    <?php endforeach; ?>

    <!-- Vivid & Professional Contrast Overlays (Image stays 100% visible, bright, and vibrant) -->
    <div class="absolute inset-0 bg-gradient-to-t from-[#071224]/90 via-[#071224]/30 to-[#071224]/45 z-10 pointer-events-none"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#071224]/55 via-transparent to-black/20 z-10 pointer-events-none"></div>
  </div>

  <!-- Hero Content Container -->
  <div class="relative z-20 max-w-6xl mx-auto w-full pt-8 text-white">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
      
      <!-- Main Text Column -->
      <div class="lg:col-span-8 text-center lg:text-start space-y-6">
        <!-- Subtle Top Tag -->
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-950/60 backdrop-blur-md border border-white/25 text-xs md:text-sm font-bold text-white shadow-lg">
          <span class="w-2.5 h-2.5 rounded-full bg-sky-400 animate-ping"></span>
          <span><?= htmlspecialchars(\Madar\View::setting('hero_badge', \Madar\View::t('hero.badge'))) ?></span>
        </div>

        <!-- Main Headline with Elite Arabic Typography (High Contrast, Drop Shadows, No Collision) -->
        <?php $cmsHeroTitle = \Madar\View::setting('hero_title'); ?>
        <?php if (!empty($cmsHeroTitle)): ?>
          <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[54px] font-extrabold text-white leading-[1.38] sm:leading-[1.32] tracking-normal mb-2 drop-shadow-[0_2px_12px_rgba(0,0,0,0.85)]">
            <?= nl2br(htmlspecialchars($cmsHeroTitle)) ?>
          </h1>
        <?php else: ?>
          <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[54px] font-extrabold text-white leading-[1.38] sm:leading-[1.32] tracking-normal mb-2 drop-shadow-[0_2px_12px_rgba(0,0,0,0.85)]">
            <span class="block text-white drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)] pb-1 sm:pb-2">
              <?= \Madar\View::t('hero.title') ?>
            </span>
            <span class="block text-sky-400 font-black drop-shadow-[0_2px_10px_rgba(0,0,0,0.95)]">
              <?= \Madar\View::t('hero.title_highlight') ?>
            </span>
          </h1>
        <?php endif; ?>

        <!-- Description with High-Contrast White Text and Generous Rhythm -->
        <p class="text-base sm:text-lg md:text-xl text-white max-w-2xl font-medium leading-[1.9] sm:leading-[1.95] pt-1 pb-1 mx-auto lg:mx-0 drop-shadow-[0_1px_6px_rgba(0,0,0,0.9)]">
          <?= htmlspecialchars(\Madar\View::setting('hero_subtitle', \Madar\View::t('hero.desc'))) ?>
        </p>

        <!-- Buttons Group -->
        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 sm:gap-4 pt-2 w-full">
          <a class="w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white px-7 py-3.5 rounded-full font-bold text-base shadow-xl shadow-sky-500/25 transition-all transform hover:-translate-y-0.5" href="<?= \Madar\View::url('quote') ?>">
            <span><?= \Madar\View::t('hero.quote_btn') ?></span>
            <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center">
              <svg class="w-3.5 h-3.5 transform <?= \Madar\View::isRtl() ? '-rotate-45' : 'rotate-45' ?>" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
              </svg>
            </span>
          </a>
          <a class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white border border-white/30 px-6 py-3.5 rounded-full font-bold text-base transition-all" href="<?= \Madar\View::url('portal') ?>">
            <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewbox="0 0 24 24">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
            </svg>
            <span><?= \Madar\View::t('hero.track_btn') ?></span>
          </a>
        </div>

        <!-- Social Proof / Stats in Hero -->
        <div class="pt-6 border-t border-white/15 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs sm:text-sm text-slate-300">
          <div class="flex items-center gap-2">
            <div class="flex -space-x-2 space-x-reverse overflow-hidden">
              <span class="inline-block h-8 w-8 rounded-full ring-2 ring-white/60 bg-blue-600 flex items-center justify-center text-xs font-black text-white">SA</span>
              <span class="inline-block h-8 w-8 rounded-full ring-2 ring-white/60 bg-[#1467B3] flex items-center justify-center text-xs font-black text-white">GCC</span>
              <span class="inline-block h-8 w-8 rounded-full ring-2 ring-white/60 bg-[#1467B3] flex items-center justify-center text-xs font-black text-white">ISO</span>
            </div>
            <span class="font-bold text-white px-2"><?= \Madar\View::t('hero.stat_shipments') ?></span>
          </div>
          <div class="h-4 w-px bg-white/20 hidden sm:block"></div>
          <div class="flex items-center gap-1.5 text-sky-300">
            <span class="text-white font-bold" dir="ltr"><?= \Madar\View::t('hero.stat_rating') ?></span>
            <span><?= \Madar\View::t('hero.stat_rating_sub') ?></span>
          </div>
        </div>
      </div>

      <!-- Quick Tracking Card -->
      <div class="lg:col-span-4 w-full">
        <div class="bg-white/95 backdrop-blur-xl p-6 rounded-3xl shadow-2xl border border-white/60 text-brand-navy">
          <div class="flex items-center justify-between pb-4 border-b border-gray-100">
            <div class="flex items-center gap-2">
              <span class="w-3 h-3 rounded-full bg-sky-500 animate-pulse"></span>
              <h3 class="font-extrabold text-base text-brand-navy"><?= \Madar\View::t('track.title') ?></h3>
            </div>
            <span class="text-xs bg-sky-100 text-sky-800 font-bold px-2.5 py-1 rounded-full"><?= \Madar\View::t('track.status') ?></span>
          </div>

          <form action="<?= \Madar\View::url('track') ?>" method="GET" class="mt-4 space-y-3">
            <div>
              <label class="block text-xs font-bold text-gray-600 mb-1" for="quick-ref"><?= \Madar\View::t('track.ref_label') ?></label>
              <div class="relative">
                <input class="w-full text-sm bg-slate-50 border border-gray-300 rounded-xl px-3.5 py-2.5 font-sans focus:outline-none focus:ring-2 focus:ring-brand-blue text-left font-code-tracking" dir="ltr" id="quick-ref" name="ref" placeholder="<?= \Madar\View::t('track.ref_placeholder') ?>" type="text" required/>
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-gray-600 mb-1" for="quick-port"><?= \Madar\View::t('track.port_label') ?></label>
              <select class="w-full text-sm bg-slate-50 border border-gray-300 rounded-xl px-3 py-2.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-blue" id="quick-port" name="port">
                <option value="dammam"><?= \Madar\View::t('track.port_opt1') ?></option>
                <option value="jeddah"><?= \Madar\View::t('track.port_opt2') ?></option>
                <option value="riyadh-air"><?= \Madar\View::t('track.port_opt3') ?></option>
                <option value="bridge"><?= \Madar\View::t('track.port_opt4') ?></option>
                <option value="bathaa"><?= \Madar\View::t('track.port_opt5') ?></option>
              </select>
            </div>

            <button class="w-full mt-2 bg-brand-navy hover:bg-brand-blue text-white py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-all shadow-md" type="submit">
              <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
              </svg>
              <span><?= \Madar\View::t('track.btn') ?></span>
            </button>
          </form>

          <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
            <span><?= \Madar\View::t('track.footer_note') ?></span>
            <span class="text-sky-600 font-bold"><?= \Madar\View::t('track.footer_active') ?></span>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Hero Background Slider Controls & Indicators -->
  <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2 bg-slate-950/75 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/20 shadow-2xl">
    <button type="button" id="hero-prev-btn" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center transition-all text-xs" title="<?= $isEn ? 'Previous slide' : 'السابق' ?>" aria-label="<?= $isEn ? 'Previous slide' : 'الصورة السابقة' ?>">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
    </button>
    <div class="flex items-center gap-1.5 px-2" id="hero-dots">
      <?php foreach ($heroSlides as $idx => $slide): ?>
        <button type="button" class="hero-dot <?= $idx === 0 ? 'w-6 bg-gradient-to-r from-sky-500 to-[#1467B3]' : 'w-2 bg-white/40 hover:bg-white/70' ?> h-2 rounded-full transition-all duration-300" data-slide="<?= $idx ?>" aria-label="<?= $isEn ? 'Slide ' . ($idx+1) : 'الشريحة ' . ($idx+1) ?>"></button>
      <?php endforeach; ?>
    </div>
    <button type="button" id="hero-next-btn" class="w-7 h-7 rounded-full bg-white/10 hover:bg-white/25 text-white flex items-center justify-center transition-all text-xs" title="<?= $isEn ? 'Next slide' : 'التالي' ?>" aria-label="<?= $isEn ? 'Next slide' : 'الصورة التالية' ?>">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
    </button>
    <span class="text-xs text-white/85 font-bold border-r border-white/20 pr-2 mr-1 hidden sm:inline" id="hero-slide-title"><?= \Madar\View::lang() === 'en' ? 'Maritime Container Terminals' : 'موانئ الحاويات البحرية' ?></span>
  </div>
</section>
<!-- END: Hero Section -->

<!-- BEGIN: Accreditations Bar -->
<section class="bg-white border-b border-brand-border py-4 sm:py-6" data-purpose="accreditations">
  <div class="max-w-6xl mx-auto px-4">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-6 text-gray-500">
      <div class="text-xs font-bold text-brand-navy shrink-0">
        <?= \Madar\View::t('accred.title') ?>
      </div>
      <div class="flex items-center gap-6 sm:gap-8 md:gap-12 overflow-x-auto no-scrollbar w-full sm:w-auto py-1">
        <div class="flex items-center gap-2 shrink-0">
          <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
          <span class="text-xs sm:text-sm font-bold text-gray-700"><?= \Madar\View::lang() === 'en' ? 'Licensed Customs Broker' : 'مخلص جمركي معتمد' ?></span>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <span class="w-2.5 h-2.5 rounded-full bg-brand-blue"></span>
          <span class="text-xs sm:text-sm font-bold text-gray-700"><?= \Madar\View::t('accred.zatca') ?></span>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
          <span class="text-xs sm:text-sm font-bold text-gray-700"><?= \Madar\View::t('accred.ports') ?></span>
        </div>
        <div class="flex items-center gap-2 shrink-0">
          <span class="w-2.5 h-2.5 rounded-full bg-brand-navy"></span>
          <span class="text-xs sm:text-sm font-bold text-gray-700"><?= \Madar\View::t('accred.saber') ?></span>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END: Accreditations Bar -->

<!-- BEGIN: About Us Section -->
<section class="py-20 bg-white" data-purpose="about-section" id="about">
  <div class="max-w-6xl mx-auto px-4">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      
      <!-- Right in RTL: Text and Statistics -->
      <div class="lg:col-span-7 space-y-6">
        <div class="badge-pill bg-brand-lightBlue text-brand-blue">
          <span class="w-2 h-2 rounded-full bg-sky-500"></span>
          <span><?= \Madar\View::lang() === 'en' ? 'About Madar Alard' : 'عن مؤسسة مدار الأرض' ?></span>
        </div>
        
        <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy leading-snug">
          <?= htmlspecialchars(\Madar\View::setting('about_title', \Madar\View::lang() === 'en' ? 'Comprehensive Logistics Support & Customs Clearance Expertise for Over 15 Years' : 'خبرة متكاملة في الدعم اللوجستي والتخليص الجمركي منذ أكثر من 15 عاماً')) ?>
        </h2>
        
        <p class="text-base text-gray-600 leading-relaxed">
          <?= htmlspecialchars(\Madar\View::setting('about_desc', \Madar\View::lang() === 'en' ? 'Madar Alard Customs Clearance Establishment was launched to be the trusted logistics cornerstone for business and trade in Saudi Arabia. We ensure smooth supply chains and prevent port storage and demurrage fees across sea, air, and land ports.' : 'انطلقت مؤسسة مدار الأرض للتخليص الجمركي لتكون الركيزة الموثوقة لقطاع الأعمال والتجارة في المملكة العربية السعودية. نحن لسنا مجرد وكيل تخليص، بل شريك استراتيجي يضمن انسيابية سلاسل الإمداد وتفادي غرامات الأرضيات والتأخير عبر المنافذ البحرية والجوية والبرية.')) ?>
        </p>

        <!-- Stats Grid with Professional Live Animated Counters -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 pt-4 reveal-on-scroll" id="stats-counter-section">
          <div class="border-s-2 border-sky-500 ps-4">
            <span class="block text-3xl sm:text-4xl font-black text-brand-navy tracking-tight" dir="ltr" data-counter="<?= preg_replace('/[^0-9\-]/', '', \Madar\View::setting('stat_years', '15')) ?>" data-suffix="+" data-duration="1500"><?= htmlspecialchars(\Madar\View::setting('stat_years', '15+')) ?></span>
            <span class="text-xs text-gray-500 font-bold mt-1 block"><?= htmlspecialchars(\Madar\View::setting('stat_years_label', \Madar\View::lang() === 'en' ? 'Years of Leadership' : 'عاماً من الريادة الميدانية')) ?></span>
          </div>
          <div class="border-s-2 border-brand-blue ps-4">
            <span class="block text-3xl sm:text-4xl font-black text-brand-navy tracking-tight" dir="ltr" data-counter="<?= preg_replace('/[^0-9\-]/', '', \Madar\View::setting('stat_declarations', '35000')) ?>" data-suffix="+" data-duration="2200"><?= htmlspecialchars(\Madar\View::setting('stat_declarations', '35,000+')) ?></span>
            <span class="text-xs text-gray-500 font-bold mt-1 block"><?= htmlspecialchars(\Madar\View::setting('stat_declarations_label', \Madar\View::lang() === 'en' ? 'Customs Declarations Cleared' : 'بيان جمركي مفسوح بنجاح')) ?></span>
          </div>
          <div class="border-s-2 border-brand-navy ps-4 col-span-2 sm:col-span-1">
            <span class="block text-3xl sm:text-4xl font-black text-brand-navy tracking-tight" dir="ltr" data-counter="<?= preg_replace('/[^0-9\-]/', '', \Madar\View::setting('stat_clearance_hours', '24-48')) ?>" data-duration="1800"><?= htmlspecialchars(\Madar\View::setting('stat_clearance_hours', '24-48')) ?></span>
            <span class="text-xs text-gray-500 font-bold mt-1 block"><?= htmlspecialchars(\Madar\View::setting('stat_clearance_hours_label', \Madar\View::lang() === 'en' ? 'Hours Clearance Avg' : 'ساعة معدل الفسح القياسي')) ?></span>
          </div>
        </div>

        <div class="pt-4 flex items-center gap-4">
          <a class="inline-flex items-center gap-2 text-brand-blue font-bold text-sm hover:text-sky-600 transition-colors" href="<?= \Madar\View::url('about') ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Discover our story and values' : 'تعرّف على قصة نجاحنا وقيمنا' ?></span>
            <span class="<?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>">&larr;</span>
          </a>
        </div>
      </div>

      <!-- Left in RTL: Visual Presentation Card -->
      <div class="lg:col-span-5 relative">
        <div class="relative mx-auto max-w-md rounded-3xl overflow-hidden shadow-2xl border border-gray-100">
          <img alt="<?= \Madar\View::lang() === 'en' ? 'Customs operations and port cranes' : 'عمليات التخليص الجمركي والرافعات في الموانئ السعودية' ?>" class="w-full h-80 object-cover" src="<?= \Madar\View::asset('images/reach_stacker.jpg') ?>"/>
          <div class="p-6 bg-brand-navy text-white space-y-2">
            <div class="flex items-center justify-between">
              <span class="text-xs text-sky-400 font-bold"><?= \Madar\View::lang() === 'en' ? 'Licensing & Accreditation' : 'الترخيص والاعتماد' ?></span>
              <span class="text-xs bg-white/20 px-2.5 py-0.5 rounded-full"><?= \Madar\View::lang() === 'en' ? 'Active & Valid' : 'ساري المفعول' ?></span>
            </div>
            <h4 class="text-lg font-bold"><?= \Madar\View::lang() === 'en' ? ('Certified Customs Broker License No. ' . htmlspecialchars(\Madar\View::setting('license_number', '4082'))) : ('رخصة جمركية معتمدة برقم ' . htmlspecialchars(\Madar\View::setting('license_number', '4082'))) ?></h4>
            <p class="text-xs text-gray-300">
              <?= \Madar\View::lang() === 'en' ? 'Issued by the Zakat, Tax and Customs Authority (ZATCA) to practice general customs clearance across all ports in Saudi Arabia.' : 'صادرة عن هيئة الزكاة والضريبة والجمارك لممارسة مهنة التخليص الجمركي العام بكافة موانئ ومنافذ المملكة.' ?>
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- END: About Us Section -->

<!-- BEGIN: Services Section -->
<?php
  try {
    $activeServices = \Madar\Database::fetchAll("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
  } catch (\Throwable $e) {
    $activeServices = [];
  }
?>
<section class="py-20 bg-brand-softGray relative overflow-hidden" data-purpose="services-section" id="services">
  <div class="max-w-6xl mx-auto px-4">
    
    <!-- Section Header with Left / Right Slider Controls -->
    <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 mb-12">
      <div class="max-w-2xl">
        <div class="badge-pill bg-white text-brand-blue shadow-sm mb-3">
          <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span>
          <span><?= \Madar\View::t('services.badge') ?></span>
        </div>
        <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy">
          <?= \Madar\View::t('services.title') ?>
        </h2>
        <p class="text-sm md:text-base text-gray-600 mt-2 font-normal">
          <?= \Madar\View::t('services.desc') ?>
        </p>
      </div>

      <!-- Left / Right Motion Controls -->
      <div class="flex items-center gap-2 self-end sm:self-auto shrink-0 pb-1">
        <span class="text-xs text-slate-400 font-bold ml-1 hidden sm:inline">تصفح الخدمات:</span>
        <button type="button" onclick="scrollTrack('services-slider', -1)" aria-label="السابق" class="w-10 h-10 rounded-full bg-white hover:bg-slate-100 text-brand-navy border border-slate-200/90 shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 group focus:outline-none">
          <svg class="w-4 h-4 text-slate-700 group-hover:text-sky-600 transition-colors <?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </button>
        <button type="button" onclick="scrollTrack('services-slider', 1)" aria-label="التالي" class="w-10 h-10 rounded-full bg-white hover:bg-slate-100 text-brand-navy border border-slate-200/90 shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 group focus:outline-none">
          <svg class="w-4 h-4 text-slate-700 group-hover:text-sky-600 transition-colors <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>
    </div>

    <!-- Services Dynamic Slider / Grid with Smooth Left & Right Swipe and Motion -->
    <div id="services-slider" class="flex overflow-x-auto snap-x snap-mandatory gap-6 pb-6 pt-2 scroll-smooth no-scrollbar">
      <?php if (!empty($activeServices)): ?>
        <?php foreach ($activeServices as $idx => $srv): ?>
          <?php 
            $glideClass = ($idx % 2 === 0) ? 'glide-from-right' : 'glide-from-left';
            $srvTitle = ($isEn && !empty($srv['title_en'])) ? $srv['title_en'] : $srv['title_ar'];
            $srvTag = ($isEn && !empty($srv['tag_en'])) ? $srv['tag_en'] : ($srv['tag_ar'] ?: 'خدمة جمركية');
            $srvDesc = ($isEn && !empty($srv['short_desc_en'])) ? $srv['short_desc_en'] : $srv['short_desc_ar'];
          ?>
          <article class="shrink-0 w-[290px] sm:w-[340px] md:w-[350px] snap-start interactive-card bg-white rounded-3xl overflow-hidden border border-brand-border/80 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between group reveal-on-scroll <?= $glideClass ?>" style="transition-delay: <?= ($idx * 80) ?>ms;">
            <div class="h-48 overflow-hidden relative bg-slate-100">
              <img alt="<?= htmlspecialchars($srvTitle) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset($srv['image_url'] ?: 'images/services/sea_air_imports.jpg') ?>"/>
              <span class="absolute top-4 right-4 bg-brand-navy/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full border border-white/10"><?= htmlspecialchars($srvTag) ?></span>
              <?php if (!empty($srv['badge_text'])): ?>
                <span class="absolute bottom-3 left-3 bg-sky-500/90 backdrop-blur-md text-white text-[10px] font-extrabold px-2.5 py-0.5 rounded-full shadow-sm"><?= htmlspecialchars($srv['badge_text']) ?></span>
              <?php endif; ?>
            </div>
            <div class="p-6 flex-grow space-y-3">
              <h3 class="text-xl font-bold text-brand-navy group-hover:text-brand-blue transition-colors leading-snug">
                <?= htmlspecialchars($srvTitle) ?>
              </h3>
              <p class="text-sm text-gray-600 leading-relaxed font-normal line-clamp-3">
                <?= htmlspecialchars($srvDesc) ?>
              </p>
            </div>
            <div class="p-6 pt-0 border-t border-gray-100 flex items-center justify-between">
              <a class="inline-flex items-center gap-2 text-xs font-bold text-brand-navy group-hover:text-sky-600 transition-colors" href="<?= \Madar\View::url('services/' . htmlspecialchars($srv['slug'])) ?>">
                <span><?= \Madar\View::t('services.view_details') ?></span>
                <span class="w-6 h-6 rounded-full bg-brand-lightBlue flex items-center justify-center text-brand-blue group-hover:bg-gradient-to-r from-sky-500 to-[#1467B3] group-hover:text-white transition-all <?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>">&larr;</span>
              </a>
              <a class="text-xs font-bold text-brand-blue hover:underline" href="<?= \Madar\View::url('quote?service=' . urlencode($srv['slug'])) ?>"><?= \Madar\View::t('services.request_quote') ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- Fallback if no services in DB -->
        <article class="shrink-0 w-[320px] snap-start interactive-card bg-white rounded-3xl p-6">
          <p class="text-sm text-slate-500">جاري تحميل الخدمات...</p>
        </article>
      <?php endif; ?>
    </div>

  </div>
</section>
<!-- END: Services Section -->

<!-- BEGIN: Process / Workflow Section (EXACT APPROVED STITCH DESIGN) -->
<section class="py-20 bg-white border-y border-brand-border/60 relative overflow-hidden" data-purpose="workflow-section" id="workflow">
  <div class="max-w-6xl mx-auto px-4 relative z-10">
    
    <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4 mb-14 reveal-on-scroll">
      <div>
        <div class="badge-pill bg-brand-lightBlue text-brand-blue mb-3">
          <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span>
          <span><?= \Madar\View::lang() === 'en' ? 'Seamless 3-Step Journey' : 'خطوات الفسح السلس' ?></span>
        </div>
        <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy">
          <?= \Madar\View::t('workflow.title') ?>
        </h2>
        <p class="text-sm md:text-base text-gray-500 mt-2 font-normal">
          <?= \Madar\View::t('workflow.desc') ?>
        </p>
      </div>

      <!-- Left / Right Motion Controls for Process Steps -->
      <div class="flex items-center gap-2 self-end sm:self-auto shrink-0 pb-1">
        <button type="button" onclick="scrollTrack('workflow-slider', -1)" aria-label="السابق" class="w-10 h-10 rounded-full bg-white hover:bg-slate-100 text-brand-navy border border-slate-200 shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 group focus:outline-none">
          <svg class="w-4 h-4 text-slate-700 group-hover:text-sky-600 transition-colors <?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </button>
        <button type="button" onclick="scrollTrack('workflow-slider', 1)" aria-label="التالي" class="w-10 h-10 rounded-full bg-white hover:bg-slate-100 text-brand-navy border border-slate-200 shadow-sm flex items-center justify-center transition-all hover:scale-105 active:scale-95 group focus:outline-none">
          <svg class="w-4 h-4 text-slate-700 group-hover:text-sky-600 transition-colors <?= \Madar\View::isRtl() ? 'rotate-180' : '' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>
    </div>

    <!-- 3 Steps Cards: Ultra-Modern Icon Pods (Horizontal Swipe & Directional Motion) -->
    <div id="workflow-slider" class="flex md:grid md:grid-cols-3 gap-6 md:gap-8 relative overflow-x-auto md:overflow-visible snap-x snap-mandatory no-scrollbar pb-6 pt-1">
      
      <!-- Connecting Track on Desktop -->
      <div class="hidden md:block absolute top-[4.75rem] left-20 right-20 h-0.5 border-t-2 border-dashed border-slate-200/80 -z-0 pointer-events-none"></div>

      <!-- Step 1 (Glide From Right in RTL) -->
      <div class="shrink-0 w-[285px] sm:w-[320px] md:w-auto snap-start relative bg-white p-7 sm:p-9 rounded-3xl border border-slate-200/80 hover:border-brand-blue/50 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center flex flex-col items-center overflow-hidden group reveal-on-scroll glide-from-right delay-100">
        <!-- Top Glow Accent -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-brand-blue to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        <!-- Modern Icon Pod -->
        <div class="relative mb-6">
          <div class="absolute -inset-2 rounded-3xl bg-gradient-to-r from-sky-400/20 via-blue-500/20 to-sky-400/20 blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-white via-sky-50/70 to-blue-50/40 border border-sky-100/90 shadow-sm shadow-sky-900/5 flex items-center justify-center text-[#1467B3] group-hover:scale-105 group-hover:border-sky-300 group-hover:shadow-md transition-all duration-300">
            <svg class="w-8 h-8 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
            </svg>
          </div>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-[#1467B3] border border-sky-100/80 mb-3">
          <span class="w-1.5 h-1.5 rounded-full bg-[#1467B3]"></span>
          <span><?= \Madar\View::lang() === 'en' ? 'Instant E-Auth' : 'تفويض فوري ومباشر' ?></span>
        </span>

        <h3 class="text-xl font-extrabold text-brand-navy mb-3 group-hover:text-brand-blue transition-colors leading-snug">
          <?= \Madar\View::t('workflow.step1_title') ?>
        </h3>
        <p class="text-sm text-slate-500 leading-relaxed font-normal">
          <?= \Madar\View::t('workflow.step1_desc') ?>
        </p>
      </div>

      <!-- Step 2 (Glide From Center) -->
      <div class="shrink-0 w-[285px] sm:w-[320px] md:w-auto snap-start relative bg-white p-7 sm:p-9 rounded-3xl border border-slate-200/80 hover:border-sky-500/50 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center flex flex-col items-center overflow-hidden group reveal-on-scroll glide-from-center delay-200">
        <!-- Top Glow Accent -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-sky-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        <!-- Modern Icon Pod -->
        <div class="relative mb-6">
          <div class="absolute -inset-2 rounded-3xl bg-gradient-to-r from-sky-400/20 via-cyan-500/20 to-sky-400/20 blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-white via-sky-50/70 to-cyan-50/40 border border-sky-100/90 shadow-sm shadow-sky-900/5 flex items-center justify-center text-[#0284C7] group-hover:scale-105 group-hover:border-sky-300 group-hover:shadow-md transition-all duration-300">
            <svg class="w-8 h-8 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9zm3.75 11.625a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
            </svg>
          </div>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-[#0284C7] border border-sky-100/80 mb-3">
          <span class="w-1.5 h-1.5 rounded-full bg-[#0284C7]"></span>
          <span><?= \Madar\View::lang() === 'en' ? 'Green Lane Audit' : 'المسار الأخضر الجمركي' ?></span>
        </span>

        <h3 class="text-xl font-extrabold text-brand-navy mb-3 group-hover:text-sky-600 transition-colors leading-snug">
          <?= \Madar\View::t('workflow.step2_title') ?>
        </h3>
        <p class="text-sm text-slate-500 leading-relaxed font-normal">
          <?= \Madar\View::t('workflow.step2_desc') ?>
        </p>
      </div>

      <!-- Step 3 (Glide From Left in RTL) -->
      <div class="shrink-0 w-[285px] sm:w-[320px] md:w-auto snap-start relative bg-white p-7 sm:p-9 rounded-3xl border border-slate-200/80 hover:border-brand-navy/50 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-center flex flex-col items-center overflow-hidden group reveal-on-scroll glide-from-left delay-300">
        <!-- Top Glow Accent -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-brand-navy to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        <!-- Modern Icon Pod -->
        <div class="relative mb-6">
          <div class="absolute -inset-2 rounded-3xl bg-gradient-to-r from-blue-600/20 to-slate-900/20 blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-white via-slate-50 to-blue-50/40 border border-slate-200/90 shadow-sm shadow-slate-900/5 flex items-center justify-center text-[#0A192F] group-hover:scale-105 group-hover:border-slate-400 group-hover:shadow-md transition-all duration-300">
            <svg class="w-8 h-8 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.375c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v10.875M14.25 7.5H2.25m12 0v11.25m0-11.25h4.875c.621 0 1.125.504 1.125 1.125v2.25M14.25 12h6.75"/>
            </svg>
          </div>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-800 border border-slate-200 mb-3">
          <span class="w-1.5 h-1.5 rounded-full bg-[#0A192F]"></span>
          <span><?= \Madar\View::lang() === 'en' ? 'Direct Fleet Dispatch' : 'نقل مباشر وتسليم آمن' ?></span>
        </span>

        <h3 class="text-xl font-extrabold text-brand-navy mb-3 group-hover:text-brand-navy transition-colors leading-snug">
          <?= \Madar\View::t('workflow.step3_title') ?>
        </h3>
        <p class="text-sm text-slate-500 leading-relaxed font-normal">
          <?= \Madar\View::t('workflow.step3_desc') ?>
        </p>
      </div>

    </div>

    </div>

  </div>
</section>
<!-- END: Process / Workflow Section -->

<!-- BEGIN: Why Choose Us Section -->
<section class="py-20 bg-brand-softGray" data-purpose="features-section" id="features">
  <div class="max-w-6xl mx-auto px-4">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
      
      <!-- Values and Advantages Column -->
      <div class="lg:col-span-6 space-y-6">
        <div class="badge-pill bg-sky-50 text-sky-700 border border-sky-200/70">
          <span class="w-2 h-2 rounded-full bg-sky-500"></span>
          <span><?= \Madar\View::t('why.badge') ?></span>
        </div>
        
        <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy leading-snug">
          <?= \Madar\View::t('why.title') ?>
        </h2>
        
        <p class="text-base text-gray-600 leading-relaxed">
          <?= \Madar\View::t('why.desc') ?>
        </p>

        <!-- Key Advantages List: Unified Clean Blue/Navy/Sky Palette (Zero Orange/Green) -->
        <div class="space-y-4 pt-2">
          
          <div class="interactive-card p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/80 flex items-start gap-4 shadow-sm hover:border-[#0284C7]/50 hover:shadow-md transition-all reveal-on-scroll delay-100 group">
            <span class="w-12 h-12 rounded-2xl bg-sky-50 text-[#0284C7] border border-sky-200/80 flex items-center justify-center shrink-0 font-black text-base shadow-sm group-hover:scale-105 group-hover:bg-[#0284C7] group-hover:text-white transition-all duration-200" dir="ltr">
              01
            </span>
            <div>
              <h4 class="font-bold text-base text-[#0A192F] group-hover:text-[#0284C7] transition-colors"><?= htmlspecialchars(\Madar\View::setting('feat1_title', \Madar\View::t('why.feat1_title'))) ?></h4>
              <p class="text-sm text-gray-600 mt-1 leading-relaxed"><?= htmlspecialchars(\Madar\View::setting('feat1_desc', \Madar\View::t('why.feat1_desc'))) ?></p>
            </div>
          </div>

          <div class="interactive-card p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/80 flex items-start gap-4 shadow-sm hover:border-[#1467B3]/50 hover:shadow-md transition-all reveal-on-scroll delay-200 group">
            <span class="w-12 h-12 rounded-2xl bg-[#E0F2FE] text-[#1467B3] border border-sky-200 flex items-center justify-center shrink-0 font-black text-base shadow-sm group-hover:scale-105 group-hover:bg-[#1467B3] group-hover:text-white transition-all duration-200" dir="ltr">
              02
            </span>
            <div>
              <h4 class="font-bold text-base text-[#0A192F] group-hover:text-[#1467B3] transition-colors"><?= htmlspecialchars(\Madar\View::setting('feat2_title', \Madar\View::t('why.feat2_title'))) ?></h4>
              <p class="text-sm text-gray-600 mt-1 leading-relaxed"><?= htmlspecialchars(\Madar\View::setting('feat2_desc', \Madar\View::t('why.feat2_desc'))) ?></p>
            </div>
          </div>

          <div class="interactive-card p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/80 flex items-start gap-4 shadow-sm hover:border-[#0A192F]/50 hover:shadow-md transition-all reveal-on-scroll delay-300 group">
            <span class="w-12 h-12 rounded-2xl bg-slate-100 text-[#0A192F] border border-slate-200 flex items-center justify-center shrink-0 font-black text-base shadow-sm group-hover:scale-105 group-hover:bg-[#0A192F] group-hover:text-white transition-all duration-200" dir="ltr">
              03
            </span>
            <div>
              <h4 class="font-bold text-base text-[#0A192F] group-hover:text-[#1467B3] transition-colors"><?= htmlspecialchars(\Madar\View::setting('feat3_title', \Madar\View::t('why.feat3_title'))) ?></h4>
              <p class="text-sm text-gray-600 mt-1 leading-relaxed"><?= htmlspecialchars(\Madar\View::setting('feat3_desc', \Madar\View::t('why.feat3_desc'))) ?></p>
            </div>
          </div>

        </div>
      </div>

      <!-- Visual 4-image grid -->
      <div class="lg:col-span-6 grid grid-cols-2 gap-4 reveal-on-scroll delay-200">
        <div class="space-y-4">
          <img alt="Cargo air freight" class="rounded-3xl w-full h-48 object-cover shadow-sm" src="<?= \Madar\View::asset('images/services/sea_air_imports.jpg') ?>"/>
          <img alt="Logistics container trailer" class="rounded-3xl w-full h-64 object-cover shadow-sm" src="<?= \Madar\View::asset('images/services/land_transport.jpg') ?>"/>
        </div>
        <div class="space-y-4 pt-6">
          <img alt="Railway freight hub" class="rounded-3xl w-full h-64 object-cover shadow-sm" src="<?= \Madar\View::asset('images/services/transit_freezones.jpg') ?>"/>
          <img alt="Harbor container crane" class="rounded-3xl w-full h-48 object-cover shadow-sm" src="<?= \Madar\View::asset('images/reach_stacker.jpg') ?>"/>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- END: Why Choose Us Section -->

<!-- BEGIN: Live Tracking Section -->
<section class="py-20 bg-white" data-purpose="tracking-widget" id="tracking">
  <div class="max-w-4xl mx-auto px-4 text-center">
    
    <div class="badge-pill bg-brand-lightBlue text-brand-blue mb-4">
      <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span>
      <span><?= \Madar\View::t('track_section.badge') ?></span>
    </div>
    
    <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy">
      <?= \Madar\View::t('track_section.title') ?>
    </h2>
    
    <p class="text-gray-600 mt-3 text-sm md:text-base max-w-xl mx-auto">
      <?= \Madar\View::t('track_section.desc') ?>
    </p>

    <div class="mt-8 bg-brand-softGray p-6 sm:p-8 rounded-3xl border border-brand-border">
      <form action="<?= \Madar\View::url('track') ?>" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
        <div class="relative w-full">
          <input class="w-full bg-white border border-gray-300 rounded-full px-6 py-4 text-sm font-sans focus:outline-none focus:ring-2 focus:ring-brand-blue font-code-tracking text-left" dir="ltr" name="ref" placeholder="<?= \Madar\View::t('track_section.placeholder') ?>" type="text" required/>
        </div>
        <button class="w-full sm:w-auto shrink-0 bg-brand-navy hover:bg-brand-blue text-white px-8 py-4 rounded-full font-bold text-sm shadow-md transition-all flex items-center justify-center gap-2" type="submit">
          <span><?= \Madar\View::t('track_section.btn') ?></span>
          <span class="material-symbols-outlined text-sm <?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>">arrow_back</span>
        </button>
      </form>

      <div class="mt-4 flex flex-wrap items-center justify-center gap-4 text-xs text-gray-500">
        <span><?= \Madar\View::t('track_section.samples') ?></span>
        <a href="<?= \Madar\View::url('track?ref=MAD-98421') ?>" class="text-brand-blue font-bold hover:underline" dir="ltr">MAD-98421</a>
        <span>•</span>
        <a href="<?= \Madar\View::url('track?ref=MAD-98422') ?>" class="text-brand-blue font-bold hover:underline" dir="ltr">MAD-98422</a>
        <span>•</span>
        <a href="<?= \Madar\View::url('track?ref=MAD-98423') ?>" class="text-brand-blue font-bold hover:underline" dir="ltr">MAD-98423</a>
      </div>
    </div>

  </div>
</section>
<!-- END: Live Tracking Section -->

<!-- BEGIN: Latest Articles Section -->
<section class="py-20 bg-slate-50 border-t border-brand-border/60" data-purpose="blog-preview-section" id="blog-preview">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
      <div>
        <div class="badge-pill bg-brand-lightBlue text-brand-blue mb-3">
          <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span>
          <span><?= \Madar\View::lang() === 'en' ? 'Customs Knowledge Hub' : 'مركز المعرفة الجمركي' ?></span>
        </div>
        <h2 class="text-3xl md:text-4xl font-extrabold text-brand-navy">
          <?= \Madar\View::lang() === 'en' ? 'Latest Customs Regulations & Practical Guides' : 'أحدث المقالات والإرشادات الجمركية' ?>
        </h2>
        <p class="text-gray-600 mt-2 text-sm md:text-base">
          <?= \Madar\View::lang() === 'en' ? 'Practical guidelines to prepare your documents, avoid port demurrage, and manage SABER and SFDA compliance.' : 'إرشادات عملية لتجهيز مستنداتك وتفادي غرامات الموانئ والتعامل مع منصات سابر وهيئة الغذاء والدواء.' ?>
        </p>
      </div>
      <a class="inline-flex items-center gap-2 text-sm font-bold text-brand-blue hover:text-sky-600 transition-colors" href="<?= \Madar\View::url('blog') ?>">
        <span><?= \Madar\View::lang() === 'en' ? 'View All Articles & Guides' : 'عرض كافة المقالات والدليل' ?></span>
        <span class="<?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>">&larr;</span>
      </a>
    </div>

    <!-- 3 Dynamic Cards with Distinct Images Matching Exact Approved Stitch Design -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php
      $isEn = (\Madar\View::lang() === 'en');
      $enArticlesFallback = [
          [
              'slug' => 'import-documents-guide-before-vessel-arrival',
              'title' => 'Complete Guide to Preparing Import Documents Before Vessel Arrival',
              'category' => 'Customs Guide',
              'excerpt' => 'Learn the mandatory field procedures to prepare bills of lading, invoices, and SABER certificates before vessel berthing to eliminate port demurrage.',
              'image_url' => 'images/services/sea_air_imports.jpg',
              'read_time_minutes' => 6,
              'published_at' => '2026-11-28'
          ],
          [
              'slug' => 'how-to-determine-hs-code-accurately',
              'title' => 'How to Accurately Determine the HS Code to Prevent Fines',
              'category' => 'Customs Tariff',
              'excerpt' => 'Incorrect customs classification is one of the top causes of container detention and heavy penalties. Here is how to classify tariff codes accurately.',
              'image_url' => 'images/services/hs_code_consulting.jpg',
              'read_time_minutes' => 8,
              'published_at' => '2026-11-28'
          ],
          [
              'slug' => 'saber-compliance-certificates-requirements',
              'title' => 'SABER Conformity Certificate Requirements for Imported Products',
              'category' => 'Standards & SASO',
              'excerpt' => 'A detailed walkthrough of the electronic SABER system and how to issue Product (PCoC) and Shipment (SCoC) conformity certificates smoothly.',
              'image_url' => 'images/services/saber_sfda.jpg',
              'read_time_minutes' => 5,
              'published_at' => '2026-11-28'
          ]
      ];

      $arArticlesFallback = [
          [
              'slug' => 'import-documents-guide-before-vessel-arrival',
              'title' => 'دليلك الشامل لتجهيز مستندات الاستيراد قبل وصول الباخرة',
              'category' => 'إرشادات جمركية',
              'excerpt' => 'تعرف على الخطوات الميدانية الإلزامية لتجهيز بوالص الشحن والفواتير وشهادات سابر قبل رسو السفينة لتجنب رسوم الأرضيات وغرامات التأخير بالموانئ السعودية.',
              'image_url' => 'images/services/sea_air_imports.jpg',
              'read_time_minutes' => 6,
              'published_at' => '2026-11-28'
          ],
          [
              'slug' => 'how-to-determine-hs-code-accurately',
              'title' => 'كيف تحدد رمز النظام المنسق (HS Code) بدقة لتفادي الغرامات الجمركية',
              'category' => 'التعريفة الجمركية',
              'excerpt' => 'يعد التصنيف الجمركي الخاطئ من أكثر الأسباب التي تؤدي إلى احتجاز الحاويات وفرض غرامات باهظة؛ إليك كيفية تحديد رمز التعريفة الجمركية وفق جداول الجمارك السعودية.',
              'image_url' => 'images/services/hs_code_consulting.jpg',
              'read_time_minutes' => 8,
              'published_at' => '2026-11-28'
          ],
          [
              'slug' => 'saber-compliance-certificates-requirements',
              'title' => 'متطلبات شهادات المطابقة (سابر SABER) للمنتجات المستوردة',
              'category' => 'المواصفات والمقاييس',
              'excerpt' => 'شرح تفصيلي لمنظومة سابر الإلكترونية وكيفية إصدار شهادة المطابقة للمنتج (PCoC) وشهادة مطابقة الإرسالية (SCoC) لضمان انسيابية دخول بضائعك.',
              'image_url' => 'images/services/saber_sfda.jpg',
              'read_time_minutes' => 5,
              'published_at' => '2026-11-28'
          ]
      ];

      $homeArticles = $isEn ? $enArticlesFallback : (!empty($articles) ? array_slice($articles, 0, 3) : $arArticlesFallback);

      foreach ($homeArticles as $art):
          $artImg = !empty($art['image_url']) ? \Madar\View::asset($art['image_url']) : \Madar\View::asset('images/services/sea_air_imports.jpg');
          $readMins = (int)($art['read_time_minutes'] ?? 5);
          $pubDate = !empty($art['published_at']) ? date('M Y d', strtotime($art['published_at'])) : 'Nov 2026 28';
      ?>
      <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col border border-slate-200/80 group">
        <div class="p-3 pb-0">
          <div class="relative h-52 rounded-xl overflow-hidden bg-slate-100">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= htmlspecialchars($art['title']) ?>" src="<?= $artImg ?>">
            <div class="absolute top-3.5 right-3.5 bg-slate-900/85 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
              <?= htmlspecialchars($art['category']) ?>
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
            <h4 class="font-headline-md text-headline-md text-brand-navy mb-3 leading-snug line-clamp-2 hover:text-sky-600 transition-colors">
              <a href="<?= \Madar\View::url('blog/' . $art['slug']) ?>">
                <?= htmlspecialchars($art['title']) ?>
              </a>
            </h4>
            <p class="font-body-md text-body-md text-slate-600 mb-5 line-clamp-3 leading-relaxed text-sm">
              <?= htmlspecialchars($art['excerpt']) ?>
            </p>
          </div>
          <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <a class="inline-flex items-center gap-2 text-sm font-bold text-brand-navy hover:text-sky-600 transition-colors group" href="<?= \Madar\View::url('blog/' . $art['slug']) ?>">
              <span><?= $isEn ? 'Read Full Article' : 'قراءة المقال بالكامل' ?></span>
              <span class="text-sky-600 text-sm font-bold group-hover:translate-x-1 transition-transform">↗</span>
            </a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- END: Latest Articles Section -->

<!-- BEGIN: Call To Action Banner (Matching Approved Stitch Screen with Subtle Maritime Background) -->
<section class="py-24 md:py-28 relative overflow-hidden bg-[#07172b] text-white" data-purpose="cta-section" id="contact">
  <!-- Subtle Atmospheric Maritime Background Image -->
  <div class="absolute inset-0 pointer-events-none select-none z-0">
    <img src="<?= \Madar\View::asset('images/panoramic_containers.png') ?>" alt="Port Panorama" class="w-full h-full object-cover object-bottom filter brightness-110 contrast-115">
    <!-- Sophisticated Brand Tint Overlay (70% opacity so harbor details & night lights are clearly visible while text is crisp) -->
    <div class="absolute inset-0 bg-[#07172b]/75"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#07172b]/90 via-transparent to-[#07172b]/90"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-[#07172b]/80 via-transparent to-[#07172b]"></div>
  </div>

  <div class="max-w-4xl mx-auto px-4 text-center space-y-7 relative z-10">
    
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold text-white/90 border border-white/15 shadow-sm">
      <span class="w-2 h-2 rounded-full bg-sky-400"></span>
      <span><?= \Madar\View::t('cta.badge') ?></span>
    </div>

    <h2 class="text-3xl md:text-5xl font-black text-white leading-[1.38]">
      <?= \Madar\View::t('cta.title') ?>
    </h2>

    <p class="text-slate-100 text-sm md:text-base max-w-2xl mx-auto leading-[1.9] font-normal">
      <?= \Madar\View::t('cta.desc') ?>
    </p>

    <div class="pt-2 flex flex-wrap items-center justify-center gap-4">
      <a class="inline-flex items-center gap-2.5 bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white px-8 py-3.5 rounded-full font-bold text-sm shadow-xl shadow-sky-500/25 transition-all transform hover:-translate-y-0.5" href="<?= \Madar\View::url('quote') ?>">
        <span><?= \Madar\View::t('cta.btn_quote') ?></span>
        <span class="w-5 h-5 rounded-full bg-white/20 flex items-center justify-center text-xs">↗</span>
      </a>

      <a class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/30 text-white px-7 py-3.5 rounded-full font-bold text-sm transition-all" href="tel:<?= \Madar\View::cleanPhone() ?>" dir="ltr">
        <svg class="w-4 h-4 text-sky-400 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
        </svg>
        <span><?= htmlspecialchars(\Madar\View::setting('contact_phone', '+966 13 833 0000')) ?></span>
      </a>
    </div>

  </div>
</section>
<!-- END: Call To Action Banner -->

<script>
document.addEventListener('DOMContentLoaded', function() {
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-dot');
  const prevBtn = document.getElementById('hero-prev-btn');
  const nextBtn = document.getElementById('hero-next-btn');
  const titleSpan = document.getElementById('hero-slide-title');

  if (!slides || slides.length <= 1) return;

  const titlesAr = [
    'موانئ الحاويات البحرية',
    'شحن الحاويات البحري (MSC)',
    'ساحات الكشف والتفتيش الميداني',
    'أرصفة التخليص والشحن والتفريغ'
  ];
  const titlesEn = [
    'Maritime Container Terminals',
    'Ocean Container Shipping (MSC)',
    'Field Customs Inspection Yards',
    'Loading & Berth Operations'
  ];
  const titles = <?= \Madar\View::lang() === 'en' ? 'titlesEn' : 'titlesAr' ?>;

  let current = 0;
  let timer = null;

  function showSlide(index) {
    if (index < 0) index = slides.length - 1;
    if (index >= slides.length) index = 0;
    current = index;

    slides.forEach((s, i) => {
      if (i === current) {
        s.classList.remove('opacity-0', 'pointer-events-none');
        s.classList.add('opacity-100');
      } else {
        s.classList.remove('opacity-100');
        s.classList.add('opacity-0', 'pointer-events-none');
      }
    });

    dots.forEach((d, i) => {
      if (i === current) {
        d.classList.remove('w-2', 'bg-white/40');
        d.classList.add('w-6', 'bg-gradient-to-r from-sky-500 to-[#1467B3]');
      } else {
        d.classList.remove('w-6', 'bg-gradient-to-r from-sky-500 to-[#1467B3]');
        d.classList.add('w-2', 'bg-white/40');
      }
    });

    if (titleSpan && titles[current]) {
      titleSpan.textContent = titles[current];
    }
  }

  function nextSlide() {
    showSlide(current + 1);
  }

  function prevSlide() {
    showSlide(current - 1);
  }

  function resetTimer() {
    if (timer) clearInterval(timer);
    const sliderBox = document.getElementById('hero-slider');
    const intervalMs = parseInt(sliderBox ? sliderBox.getAttribute('data-interval') : 5000, 10) || 5000;
    timer = setInterval(nextSlide, intervalMs);
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', function(e) {
      e.preventDefault();
      prevSlide();
      resetTimer();
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', function(e) {
      e.preventDefault();
      nextSlide();
      resetTimer();
    });
  }

  dots.forEach(dot => {
    dot.addEventListener('click', function(e) {
      e.preventDefault();
      const idx = parseInt(this.getAttribute('data-slide'), 10);
      showSlide(idx);
      resetTimer();
    });
  });

  resetTimer();
});

// Left / Right Motion & Interactive Slider Track Controller
function scrollTrack(trackId, dir) {
  const el = document.getElementById(trackId);
  if (!el) return;
  const isRtl = document.documentElement.dir === 'rtl' || document.body.dir === 'rtl';
  const item = el.querySelector('article, div.shrink-0');
  const step = item ? (item.offsetWidth + 24) : 340;
  const amount = (dir * step) * (isRtl ? -1 : 1);
  el.scrollBy({ left: amount, behavior: 'smooth' });
}
</script>
