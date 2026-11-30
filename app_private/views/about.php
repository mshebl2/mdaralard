<?php $isEn = (\Madar\View::lang() === 'en'); ?>
<!-- END: Top Navigation Bar -->
<!-- BEGIN: Hero Section (Subpage Banner) -->
<section class="hero-pattern text-white py-20 lg:py-24 relative overflow-hidden" data-purpose="inner-hero" style="background-image: linear-gradient(rgba(10, 25, 47, 0.82), rgba(10, 25, 47, 0.9)), url('<?= \Madar\View::asset('images/panoramic_containers.png') ?>'); background-size: cover; background-position: center center;">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
<!-- Breadcrumb indicator -->
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-medium text-slate-200 mb-6 border border-white/15">
<a class="hover:text-sky-300 transition-colors" href="<?= \Madar\View::url('') ?>"><?= $isEn ? 'Home' : 'الرئيسية' ?></a>
<svg class="w-3 h-3 text-slate-300 <?= $isEn ? '' : 'rotate-180' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
<span class="text-sky-400 font-bold"><?= $isEn ? 'About Us' : 'من نحن' ?></span>
</div>
<h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold tracking-tight mb-5 leading-tight">
        <?= $isEn ? 'About Madar Al-Ard Customs Clearance' : 'عن مؤسسة مدار الأرض للتخليص الجمركي' ?>
      </h1>
<p class="max-w-2xl mx-auto text-slate-300 text-sm md:text-base leading-relaxed">
        <?= $isEn ? 'Your accredited strategic & logistics partner across all Saudi seaports, airports, and land border crossings for over 15 years.' : 'شريككم الاستراتيجي واللوجستي المعتمد في كافة الموانئ والمنافذ الجوية والبحرية والبرية في المملكة العربية السعودية منذ أكثر من 15 عاماً.' ?>
      </p>
</div>
</section>
<!-- END: Hero Section -->
<!-- BEGIN: About Organization Details -->
<section class="py-16 lg:py-24 bg-white" data-purpose="about-history">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
<!-- Right Column: Content -->
<div class="lg:col-span-7 space-y-6">
<div class="inline-flex items-center gap-2 badge-subtle px-3 py-1 rounded-full text-xs font-bold">
<span class="w-1.5 h-1.5 rounded-full bg-[#0284C7]"></span>
<span><?= $isEn ? 'About Madar Al-Ard' : 'عن مؤسسة مدار الأرض' ?></span>
</div>
<h2 class="text-2xl md:text-4xl font-extrabold text-slate-900 leading-tight">
            <?= $isEn ? 'Over 15 Years of Leadership in Customs Clearance & Logistics' : 'خبرة متراكمة تتجاوز 15 عاماً في قيادة التخليص الجمركي والدعم اللوجستي' ?>
          </h2>
<p class="text-slate-600 text-base leading-relaxed">
            <?= $isEn ? 'Madar Al-Ard was established to be the trusted logistics backbone for leading importers, manufacturers, and enterprises in Saudi Arabia. Backed by a dedicated team of certified customs brokers, we deliver an integrated operational and advisory framework ensuring strict compliance with all regulatory standards.' : 'انطلقت مؤسسة <span class="font-bold text-slate-800">مدار الأرض</span> لتكون الذراع اللوجستي الموثوق لكبار الموردين والمصنعين والشركات الإقليمية والدولية داخل المملكة العربية السعودية. بفضل فريق متخصص من الخبراء الجمركيين المعتمدين، نوفر منظومة استشارية وتنفيذية متكاملة تضمن الامتثال التام لكافة القوانين واللوائح التنظيمية.' ?>
          </p>
<p class="text-slate-600 text-base leading-relaxed">
            <?= $isEn ? 'We manage and streamline the complexities of ZATCA regulations, SFDA guidelines, and SASO specifications, alongside SABER and FASAH digital portals—achieving expedited clearance at optimal cost while preventing port storage and demurrage fees.' : 'نحن نتولى إدارة وإنهاء تعقيدات الأنظمة الجمركية واللوائح الفنية لهيئة الزكاة والضريبة والجمارك (ZATCA)، هيئة الغذاء والدواء (SFDA)، والمواصفات والمقاييس (SASO)، إضافة لمنصة سابر وفسح، لنحقق الفسح الفوري بأعلى كفاءة وأقل تكلفة ممكنة مع تجنب أي غرامات تأخير أو أرضيات.' ?>
          </p>
<!-- Quick Statistics / Badges -->
<div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4">
<div class="p-4 rounded-2xl bg-[#f8fafc] border border-slate-100">
<div class="text-2xl font-black text-[#0284C7]">+15</div>
<div class="text-xs text-slate-500 font-medium mt-1"><?= $isEn ? 'Years of Leadership' : 'سنة من الخبرة والريادة' ?></div>
</div>
<div class="p-4 rounded-2xl bg-[#f8fafc] border border-slate-100">
<div class="text-2xl font-black text-slate-900">+35,000</div>
<div class="text-xs text-slate-500 font-medium mt-1"><?= $isEn ? 'Shipments Cleared' : 'شحنة تم فسحها بنجاح' ?></div>
</div>
<div class="p-4 rounded-2xl bg-[#f8fafc] border border-slate-100 col-span-2 sm:col-span-1">
<div class="text-2xl font-black text-[#0284C7]">24-48</div>
<div class="text-xs text-slate-500 font-medium mt-1"><?= $isEn ? 'Hours Avg Clearance' : 'ساعة متوسط سرعة الفسح' ?></div>
</div>
</div>
</div>
<!-- Left Column: Visual Container -->
<div class="lg:col-span-5 relative">
<div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white aspect-[4/3] sm:aspect-square">
<img alt="<?= $isEn ? 'Container port and customs handling equipment' : 'ميناء حاويات ومعدات الشحن والتخليص الجمركي' ?>" class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/services/sea_air_imports.jpg') ?>">
<div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
<!-- Floating Overlay Card -->
<div class="absolute bottom-5 right-5 left-5 p-4 rounded-2xl bg-white/95 backdrop-blur-md shadow-lg border border-white/60 flex items-center gap-3">
<div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg flex-shrink-0">
  <svg class="w-5 h-5 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
  </svg>
</div>
<div>
<p class="text-xs font-bold text-slate-900 leading-tight"><?= $isEn ? '24/7 Dedicated Field Operations Team' : 'فريق ميداني حاضر على مدار الساعة' ?></p>
<p class="text-[11px] text-slate-500 mt-0.5"><?= $isEn ? 'Licensed customs brokers present at port inspection yards' : 'مخلصون جمركيون مرخصون في ساحات ومستودعات الفحص' ?></p>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- END: About Organization Details -->
<!-- BEGIN: Vision, Mission & Values -->
<section class="py-16 lg:py-20 bg-slate-50 border-y border-slate-200/60" data-purpose="vision-mission-values">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="text-center max-w-3xl mx-auto mb-14">
<div class="inline-flex items-center gap-2 badge-subtle px-3 py-1 rounded-full text-xs font-bold mb-3 bg-sky-50 text-sky-800 border border-sky-200/60">
<span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
<span><?= $isEn ? 'Strategic Pillars' : 'ركائزنا الاستراتيجية' ?></span>
</div>
<h2 class="text-2xl md:text-4xl font-extrabold text-slate-900"><?= $isEn ? 'Vision, Mission & Core Values' : 'الرؤية، الرسالة، والقيم الجوهرية' ?></h2>
<p class="text-slate-600 text-sm md:text-base mt-3"><?= $isEn ? 'We operate upon solid professional standards that propel import and export operations to exceptional levels of speed and precision.' : 'نعمل وفق مبادئ وأسس مهنية صلبة تدفع بأعمال الاستيراد والتصدير إلى آفاق استثنائية من السرعة والدقة.' ?></p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
  <?php /* Card 1: Vision (رؤيتنا) */ ?>
  <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-slate-200/80 relative group flex flex-col items-center text-center justify-between overflow-hidden">
    <!-- Top Glow Accent -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-sky-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

    <div class="flex flex-col items-center w-full">
      <!-- Modern Double-Layer Pod with Ambient Glow -->
      <div class="relative mb-6">
        <div class="absolute -inset-2 rounded-3xl bg-gradient-to-r from-sky-400/30 via-blue-500/25 to-sky-400/30 blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
        <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-white via-sky-50 to-sky-100/70 border border-sky-200/90 shadow-sm shadow-sky-900/5 flex items-center justify-center text-sky-600 group-hover:scale-110 group-hover:border-sky-400 group-hover:shadow-md transition-all duration-300">
          <svg class="w-8 h-8 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
            <circle cx="12" cy="12" r="3.25" class="fill-sky-500/20 stroke-sky-600" />
            <circle cx="12" cy="12" r="1.25" class="fill-sky-600 stroke-none" />
          </svg>
        </div>
      </div>

      <h3 class="text-xl font-black text-slate-900 group-hover:text-sky-600 transition-colors mb-3 leading-snug">
        <?= $isEn ? 'Our Vision' : 'رؤيتنا' ?>
      </h3>
      <p class="text-slate-600 text-sm leading-relaxed font-normal">
        <?= $isEn ? 'To be the premier logistics partner and most trusted choice for corporations, manufacturers, and importers in Saudi Arabia by providing elite customs and digital solutions.' : 'أن نكون الشريك اللوجستي الأول والخيار الموثوق والمفضل للشركات والمصانع والمستوردين في المملكة العربية السعودية، عبر تقديم أرقى الحلول الجمركية والتقنية المتكاملة.' ?>
      </p>
    </div>

    <div class="mt-8 pt-4 border-t border-slate-100 w-full flex items-center justify-center gap-1.5 text-center">
      <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse shrink-0"></span>
      <span class="text-xs font-bold text-sky-600 tracking-tight"><?= $isEn ? 'Sustainable Leadership & Reliability' : 'الريادة والموثوقية المستدامة' ?></span>
    </div>
  </div>

  <?php /* Card 2: Mission (رسالتنا) */ ?>
  <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-slate-200/80 relative group flex flex-col items-center text-center justify-between overflow-hidden">
    <!-- Top Glow Accent -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-[#1467B3] to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

    <div class="flex flex-col items-center w-full">
      <!-- Modern Double-Layer Pod with Ambient Glow -->
      <div class="relative mb-6">
        <div class="absolute -inset-2 rounded-3xl bg-gradient-to-r from-blue-500/30 via-indigo-500/25 to-sky-400/30 blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
        <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-white via-blue-50 to-indigo-50/70 border border-blue-200/90 shadow-sm shadow-blue-900/5 flex items-center justify-center text-[#1467B3] group-hover:scale-110 group-hover:border-blue-400 group-hover:shadow-md transition-all duration-300">
          <svg class="w-8 h-8 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9" class="opacity-70"/>
            <circle cx="12" cy="12" r="5.5" class="fill-blue-500/15 opacity-90"/>
            <circle cx="12" cy="12" r="2" class="fill-[#1467B3] stroke-none"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v3m0 14v3m-10-10h3m14 0h3"/>
          </svg>
        </div>
      </div>

      <h3 class="text-xl font-black text-slate-900 group-hover:text-[#1467B3] transition-colors mb-3 leading-snug">
        <?= $isEn ? 'Our Mission' : 'رسالتنا' ?>
      </h3>
      <p class="text-slate-600 text-sm leading-relaxed font-normal">
        <?= $isEn ? 'Accelerating and simplifying customs clearance and supply chains with highest precision and transparency, protecting clients from redundant charges through intelligent digital tracking.' : 'تسريع وتبسيط عمليات الفسح الجمركي وسلسلة الإمداد وفق أعلى معايير الدقة والشفافية، وحماية عملائنا من أي رسوم أو غرامات إضافية، من خلال حلول ذكية ومتابعة رقمية آنية.' ?>
      </p>
    </div>

    <div class="mt-8 pt-4 border-t border-slate-100 w-full flex items-center justify-center gap-1.5 text-center">
      <span class="w-1.5 h-1.5 rounded-full bg-[#1467B3] animate-pulse shrink-0"></span>
      <span class="text-xs font-bold text-[#1467B3] tracking-tight"><?= $isEn ? 'Streamlining Logistics & Efficiency' : 'تبسيط اللوجستيات وتعظيم الكفاءة' ?></span>
    </div>
  </div>

  <?php /* Card 3: Values (قيمنا الجوهرية) */ ?>
  <div class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-slate-200/80 relative group flex flex-col items-center text-center justify-between overflow-hidden">
    <!-- Top Glow Accent -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-brand-navy to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

    <div class="flex flex-col items-center w-full">
      <!-- Modern Double-Layer Pod with Ambient Glow -->
      <div class="relative mb-6">
        <div class="absolute -inset-2 rounded-3xl bg-gradient-to-r from-slate-900/20 via-blue-900/25 to-sky-600/20 blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
        <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-br from-white via-slate-50 to-blue-50/70 border border-slate-200/90 shadow-sm shadow-slate-900/5 flex items-center justify-center text-brand-navy group-hover:scale-110 group-hover:border-slate-400 group-hover:shadow-md transition-all duration-300">
          <svg class="w-8 h-8 stroke-[1.75]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" class="fill-slate-900/5 stroke-brand-navy"/>
          </svg>
        </div>
      </div>

      <h3 class="text-xl font-black text-slate-900 group-hover:text-brand-navy transition-colors mb-3 leading-snug">
        <?= $isEn ? 'Our Core Values' : 'قيمنا الجوهرية' ?>
      </h3>
      <p class="text-slate-600 text-sm leading-relaxed font-normal">
        <?= $isEn ? 'Uncompromising speed, strict adherence to deadlines, absolute transparency without hidden fees, and rigorous compliance with all ZATCA, SFDA, and SASO regulations.' : 'السرعة والالتزام الصارم بالمواعيد، الشفافية المطلقة بدون رسوم خفية، والتوافق الدقيق والشامل مع كافة اللوائح والأنظمة الصادرة عن هيئة الزكاة والضريبة والجمارك (ZATCA)، هيئة الغذاء والدواء (SFDA)، والمواصفات (SASO).' ?>
      </p>
    </div>

    <div class="mt-8 pt-4 border-t border-slate-100 w-full flex items-center justify-center gap-1.5 text-center">
      <span class="w-1.5 h-1.5 rounded-full bg-brand-navy shrink-0"></span>
      <span class="text-xs font-bold text-brand-navy tracking-tight"><?= $isEn ? 'Integrity, Strict Compliance & Accuracy' : 'نزاهة، امتثال، ودقة متناهية' ?></span>
    </div>
  </div>
</div>
</div>
</section>
<!-- END: Vision, Mission & Values -->
<!-- BEGIN: Accreditation & Operating Ports Section -->
<section class="py-20 bg-slate-50 relative overflow-hidden" data-purpose="ports-and-accreditation">
  <div class="max-w-6xl mx-auto px-4">
    
    <!-- Outer Bento Frame with Ambient Radial Lighting -->
    <div class="relative rounded-3xl bg-[#0B1524] border border-slate-700/60 shadow-2xl overflow-hidden p-8 sm:p-12 text-white">
      
      <!-- Ambient Radial Glow Highlights -->
      <div class="absolute -top-32 -right-32 w-96 h-96 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-brand-blue/20 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-900/10 via-transparent to-transparent pointer-events-none"></div>

      <!-- Top Row: Accreditation Header & Primary Action -->
      <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8 pb-10 border-b border-slate-700/60">
        
        <!-- Right in RTL: License & Sovereign Authorization Details -->
        <div class="space-y-4 text-center lg:text-start max-w-2xl">
          
          <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-500/15 border border-sky-500/30 text-sky-300 text-xs font-bold tracking-wide">
            <span class="w-2 h-2 rounded-full bg-sky-400 animate-ping"></span>
            <span class="material-symbols-outlined text-[16px]">verified</span>
            <span><?= \Madar\View::lang() === 'en' ? 'Accredited & Authorized Customs License' : 'رخصة تخليص جمركي معتمدة وموثقة رسمياً' ?></span>
          </div>

          <h3 class="text-2xl sm:text-3xl md:text-4xl font-black text-white tracking-tight leading-snug">
            <?= \Madar\View::lang() === 'en' ? 'Official Customs Authorization Across All Saudi Ports' : 'ترخيص جمركي رسمي معتمد عبر كافة منافذ المملكة' ?>
          </h3>

          <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
            <?= \Madar\View::lang() === 'en' 
              ? 'Formally licensed and registered under the Zakat, Tax and Customs Authority (ZATCA) under License No.' 
              : 'مرخصون ومسجلون رسمياً من قِبل هيئة الزكاة والضريبة والجمارك (ZATCA) برخصة رقم:' ?>
            <span class="inline-flex items-center gap-1.5 mx-1 font-mono font-black text-white bg-white/10 px-3 py-1 rounded-xl border border-white/20 shadow-sm" dir="ltr">
              <span class="w-2 h-2 rounded-full bg-sky-400"></span>
              <span><?= htmlspecialchars(\Madar\View::setting('license_number', '4082')) ?></span>
            </span>
            <?= \Madar\View::lang() === 'en'
              ? 'with extensive operational field coverage across all Saudi seaports, airports, and border crossings.'
              : 'مع تغطية ميدانية شاملة لكافة الموانئ والمطارات والمنافذ البرية في المملكة.' ?>
          </p>

        </div>

        <!-- Left in RTL: High-Tech CTA Button -->
        <div class="shrink-0">
          <a class="group inline-flex items-center gap-3 bg-gradient-to-r from-sky-500 to-brand-blue hover:from-sky-400 hover:to-blue-700 text-white px-8 py-4 rounded-full font-bold text-sm sm:text-base shadow-xl shadow-sky-500/25 hover:shadow-sky-500/40 transition-all transform hover:-translate-y-1" href="<?= \Madar\View::url('services') ?>">
            <span><?= \Madar\View::lang() === 'en' ? 'Explore Our Logistics Services' : 'تعرّف على خدماتنا اللوجستية' ?></span>
            <span class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center text-xs group-hover:bg-white/30 transition-all">
              <svg class="w-3.5 h-3.5 transform <?= \Madar\View::isRtl() ? '' : 'rotate-180' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
              </svg>
            </span>
          </a>
        </div>

      </div>

      <!-- Bottom Row: 4 High-Tech Port Bento Cards -->
      <div class="relative z-10 pt-8">
        <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-5 flex items-center gap-2">
          <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
          <span><?= \Madar\View::lang() === 'en' ? 'Core Operating Terminals & Border Crossings' : 'المنافذ والموانئ التشغيلية المعتمدة' ?></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
          
          <!-- Port 1: Dammam -->
          <div class="bg-white/[0.04] hover:bg-white/[0.08] backdrop-blur-md p-5 rounded-2xl border border-white/10 hover:border-sky-500/50 transition-all duration-300 group hover:-translate-y-1">
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m-9-9h18M5 12a7 7 0 0014 0"></path>
                </svg>
              </div>
              <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-300 border border-sky-500/30">
                <?= \Madar\View::lang() === 'en' ? 'Active 24/7' : 'نشط 24/7' ?>
              </span>
            </div>
            <h4 class="font-bold text-sm text-white group-hover:text-sky-600 transition-colors">
              <?= \Madar\View::lang() === 'en' ? 'King Abdulaziz Port - Dammam' : 'ميناء الملك عبد العزيز بالدمام' ?>
            </h4>
            <p class="text-[11px] text-slate-400 mt-1">
              <?= \Madar\View::lang() === 'en' ? 'Main Arabian Gulf Maritime Gateway' : 'بوابة الخليج العربي البحرية الرئيسية' ?>
            </p>
          </div>

          <!-- Port 2: Jeddah -->
          <div class="bg-white/[0.04] hover:bg-white/[0.08] backdrop-blur-md p-5 rounded-2xl border border-white/10 hover:border-brand-blue/50 transition-all duration-300 group hover:-translate-y-1">
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-xl bg-blue-500/15 text-blue-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
              </div>
              <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-500/20 text-blue-300 border border-blue-500/30">
                <?= \Madar\View::lang() === 'en' ? 'Red Sea Hub' : 'محور البحر الأحمر' ?>
              </span>
            </div>
            <h4 class="font-bold text-sm text-white group-hover:text-blue-400 transition-colors">
              <?= \Madar\View::lang() === 'en' ? 'Jeddah Islamic Port' : 'ميناء جدة الإسلامي' ?>
            </h4>
            <p class="text-[11px] text-slate-400 mt-1">
              <?= \Madar\View::lang() === 'en' ? 'Major Western Container Terminal' : 'أكبر موانئ الحاويات على الساحل الغربي' ?>
            </p>
          </div>

          <!-- Port 3: Riyadh Airport -->
          <div class="bg-white/[0.04] hover:bg-white/[0.08] backdrop-blur-md p-5 rounded-2xl border border-white/10 hover:border-indigo-500/50 transition-all duration-300 group hover:-translate-y-1">
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-xl bg-indigo-500/15 text-indigo-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                </svg>
              </div>
              <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                <?= \Madar\View::lang() === 'en' ? 'Air Cargo' : 'شحن جوي' ?>
              </span>
            </div>
            <h4 class="font-bold text-sm text-white group-hover:text-indigo-400 transition-colors">
              <?= \Madar\View::lang() === 'en' ? 'King Khalid Int Airport - Riyadh' : 'مطار الملك خالد الدولي بالرياض' ?>
            </h4>
            <p class="text-[11px] text-slate-400 mt-1">
              <?= \Madar\View::lang() === 'en' ? 'Fast Air Clearance Terminals' : 'فسح الإرساليات والطرود الجوية السريعة' ?>
            </p>
          </div>

          <!-- Port 4: King Fahd Causeway / Land Borders -->
          <div class="bg-white/[0.04] hover:bg-white/[0.08] backdrop-blur-md p-5 rounded-2xl border border-white/10 hover:border-sky-500/50 transition-all duration-300 group hover:-translate-y-1">
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                </svg>
              </div>
              <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-500/20 text-sky-300 border border-sky-500/30">
                <?= \Madar\View::lang() === 'en' ? 'Land Crossings' : 'منافذ برية' ?>
              </span>
            </div>
            <h4 class="font-bold text-sm text-white group-hover:text-sky-300 transition-colors">
              <?= \Madar\View::lang() === 'en' ? 'King Fahd Causeway & Land Customs' : 'جمرك جسر الملك فهد والبطحاء' ?>
            </h4>
            <p class="text-[11px] text-slate-400 mt-1">
              <?= \Madar\View::lang() === 'en' ? 'Direct Cross-Border GCC Transit' : 'شحن بري وتبادل تجاري خليجي ودولي' ?>
            </p>
          </div>

        </div>
      </div>

    </div>

  </div>
</section>
<!-- END: Accreditation & Operating Ports Section -->
<!-- END: Accreditation & Operating Ports Section -->
<!-- BEGIN: Main Footer -->