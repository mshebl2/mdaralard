<?php $isEn = (\Madar\View::lang() === 'en'); ?>
<!-- END: GlassHeader -->
<!-- BEGIN: PageHero -->
<section class="relative bg-brand-navyDeep text-white py-16 md:py-24 overflow-hidden" data-purpose="guide-hero" style="background-image: linear-gradient(rgba(10, 25, 47, 0.85), rgba(10, 25, 47, 0.92)), url('<?= \Madar\View::asset('images/panoramic_containers.png') ?>'); background-size: cover; background-position: center center;">
  <!-- Overlay Graphic Effect -->
  <div class="absolute inset-0 bg-gradient-to-t from-brand-navyDeep via-brand-navyDeep/80 to-transparent"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <!-- Badge -->
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-sky-400 text-xs font-bold mb-6">
      <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] animate-pulse"></span>
      <?= $isEn ? 'Comprehensive Demurrage & Documentation Guide' : 'الدليل الإرشادي لتفادي غرامات الموانئ وتجهيز المستندات' ?>
    </div>
    <!-- Main Heading -->
    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black leading-tight tracking-tight text-white mb-6">
      <?= $isEn ? 'Import Documents & <br class="hidden sm:inline"> Demurrage Elimination Guide' : 'دليلك الشامل لتجهيز المستندات <br class="hidden sm:inline"> وتفادي غرامات الأرضيات والتأخير' ?>
    </h1>
    <!-- Subtitle -->
    <p class="max-w-3xl mx-auto text-base sm:text-lg md:text-xl text-slate-300 font-normal leading-relaxed text-balance">
      <?= $isEn ? 'Learn how pre-arrival document verification and FASAH electronic integration prevent port demurrage fees and container detention across Saudi seaports.' : 'تعرف على كيفية حماية شحناتك وتفادي غرامات الأرضيات والتأخير من خلال التدقيق المسبق والربط الإلكتروني مع منصة فسح.' ?>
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
<!-- Reading Progress Bar -->
<div class="fixed top-20 left-0 right-0 h-1 bg-surface-container z-40">
<div class="h-full bg-tertiary-container transition-all duration-150 w-0" id="reading-progress"></div>
</div>
<!-- Main Article Container -->
<div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 lg:py-14">
<!-- Breadcrumb -->
<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-body-sm font-body-sm text-on-surface-variant mb-8">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="<?= \Madar\View::url('') ?>">
<span class="material-symbols-outlined text-[16px]">home</span>
<span><?= $isEn ? 'Home' : 'الرئيسية' ?></span>
</a>
<span class="material-symbols-outlined text-[14px] text-outline"><?= $isEn ? 'chevron_right' : 'chevron_left' ?></span>
<a class="hover:text-primary transition-colors" href="<?= \Madar\View::url('blog') ?>"><?= $isEn ? 'Blog' : 'المدونة' ?></a>
<span class="material-symbols-outlined text-[14px] text-outline"><?= $isEn ? 'chevron_right' : 'chevron_left' ?></span>
<a class="hover:text-primary transition-colors" href="<?= \Madar\View::url('demurrage-guide') ?>"><?= $isEn ? 'Document Preparation' : 'تجهيز المستندات' ?></a>
<span class="material-symbols-outlined text-[14px] text-outline"><?= $isEn ? 'chevron_right' : 'chevron_left' ?></span>
<span class="text-on-surface font-bold truncate max-w-xs sm:max-w-md"><?= $isEn ? 'Comprehensive Import Documents Guide' : 'دليلك الشامل لتجهيز مستندات الاستيراد قبل وصول الباخرة' ?></span>
</nav>

<!-- Article Header -->
<header class="max-w-4xl mb-10">
<div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-primary-fixed text-primary font-label-capsule text-label-capsule mb-5">
<span class="w-2 h-2 rounded-full bg-primary"></span>
<span><?= $isEn ? 'Document Preparation' : 'تجهيز المستندات' ?></span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-surface mb-6 leading-tight">
  <?= $isEn ? 'Comprehensive Guide to Preparing Import Documents Before Vessel Arrival' : 'دليلك الشامل لتجهيز مستندات الاستيراد قبل وصول الباخرة' ?>
</h1>
<!-- Meta Info -->
<div class="flex flex-wrap items-center gap-y-3 gap-x-6 text-body-sm font-body-sm text-on-surface-variant bg-surface-container-lowest px-5 py-3.5 rounded-2xl shadow-sm w-fit">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">calendar_today</span>
<span><?= $isEn ? 'May 14, 2026' : '14 مايو 2026' ?></span>
</div>
<span class="w-1 h-1 rounded-full bg-outline-variant"></span>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-tertiary-container">schedule</span>
<span><?= $isEn ? '5 min read' : 'وقت القراءة: 5 دقائق' ?></span>
</div>
<span class="w-1 h-1 rounded-full bg-outline-variant"></span>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-primary">verified_user</span>
<span class="font-bold text-on-surface"><?= $isEn ? 'By: Customs Consulting Team - Madar Al-Ard' : 'بقلم: فريق الاستشارات الجمركية - مدار الأرض' ?></span>
</div>
</div>
</header>

<!-- Cover Image -->
<div class="w-full mb-12 lg:mb-16 relative group">
<div class="w-full h-72 sm:h-96 lg:h-[480px] rounded-[20px] overflow-hidden shadow-xl bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-700" alt="<?= $isEn ? 'Seaport container yard and cargo handling cranes in Saudi Arabia' : 'ساحة الحاويات ومعدات المناولة في الموانئ البحرية السعودية' ?>" src="<?= \Madar\View::asset('images/services/sea_air_imports.jpg') ?>">
</div>
<div class="mt-3 flex items-center justify-between text-body-sm font-body-sm text-on-surface-variant px-2">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-[16px] text-primary">photo_camera</span>
<?= $isEn ? 'Seaport container yard and cargo handling equipment' : 'ساحة الحاويات ومعدات المناولة في الموانئ البحرية السعودية' ?>
</span>
<span class="font-code-tracking text-code-tracking text-outline" dir="ltr">REF: DOC-IMP-2026</span>
</div>
</div>

<!-- Content Grid: Article Body + Sidebar -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
<!-- Article Body (8 Columns) -->
<article class="lg:col-span-8 max-w-3xl">
<!-- Intro Paragraph -->
<p class="font-body-lg text-body-lg text-on-surface leading-relaxed mb-10">
  <?= $isEn ? 'Advance preparation of import documents is the cornerstone of successful maritime logistics. Delaying paperwork review or waiting until vessel berthing to initiate customs clearance often leads to container congestion, exorbitant demurrage fees, and severe disruption to your supply chain.' : 'يُعدّ التجهيز المسبق لمستندات الاستيراد حجر الأساس لنجاح أي عملية شحن بحري. فالمماطلة في مراجعة الأوراق أو انتظار وصول الباخرة إلى الميناء لبدء إجراءات الفسح الجمركي غالباً ما يؤدي إلى تكدس الحاويات، وفرض غرامات تأخير باهظة، وتعطيل سلاسل الإمداد الخاصة بمنشأتك.' ?>
</p>

<!-- Section 1 -->
<section class="mb-12">
<div class="flex items-center gap-3 mb-4">
<span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-code-tracking text-code-tracking flex-shrink-0">01</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
  <?= $isEn ? 'Importance of Advance Document Auditing' : 'أهمية التدقيق المسبق للمستندات' ?>
</h2>
</div>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-4">
  <?= $isEn ? 'Auditing cargo documents before vessel departure or while at sea gives you a prime opportunity to detect typographical errors, discrepancies in weights or quantities, or missing certifications. With electronic integration through the FASAH portal, your customs broker can initiate Pre-Arrival Clearance at least 48 hours before berthing, ensuring immediate release upon unloading.' : 'يتيح لك التدقيق المسبق لمستندات الشحنة قبل إبحار السفينة أو أثناء وجودها في عرض البحر فرصة ذهبية لاكتشاف أي أخطاء إملائية، أو تباين في الأوزان والكميات، أو نقص في التوثيقات الرسمية. وبفضل الربط الإلكتروني مع منصة «فسح»، يمكن لمخلصك الجمركي البدء في تقديم البيان الجمركي المسبق (Pre-Arrival Clearance) قبل رسو الباخرة بـ 48 ساعة على الأقل، مما يضمن خروج البضاعة فور تفريغها.' ?>
</p>
</section>

<!-- Section 2 -->
<section class="mb-12" id="required-documents">
<div class="flex items-center gap-3 mb-6">
<span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-code-tracking text-code-tracking flex-shrink-0 font-bold">02</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">
  <?= $isEn ? 'Core Documents Required for Clearance' : 'قائمة المستندات الأساسية المطلوبة للفسح' ?>
</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant mb-8 leading-relaxed">
  <?= $isEn ? 'To ensure customs declaration acceptance without holds or revisions, ensure the original and authenticated copies of the following documents are ready:' : 'لضمان قبول البيان الجمركي دون ملاحظات، تأكد من توفر النسخ الأصلية والمصدقة للمستندات التالية:' ?>
</p>

<!-- 2x2 Documents Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

  <!-- Doc 1: Commercial Invoice -->
  <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/90 flex flex-col justify-between group">
    <div>
      <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= $isEn ? 'Commercial Invoice' : 'الفاتورة التجارية' ?>" src="<?= \Madar\View::asset('images/documents/commercial_invoice.jpg') ?>">
        <div class="absolute top-3.5 <?= $isEn ? 'left-3.5' : 'right-3.5' ?> w-8 h-8 rounded-full bg-sky-600 text-white font-bold flex items-center justify-center shadow-md text-sm">
          1
        </div>
        <div class="absolute bottom-3 <?= $isEn ? 'left-3' : 'right-3' ?> bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full">
          <?= $isEn ? 'Mandatory Financial Document' : 'مستند مالي إلزامي' ?>
        </div>
      </div>
      <div class="p-6 pb-4">
        <h3 class="font-title-sm text-title-sm text-on-surface mb-2.5 font-bold flex items-center justify-between">
          <span><?= $isEn ? 'Commercial Invoice' : 'الفاتورة التجارية' ?></span>
          <span class="font-code-tracking text-code-tracking text-primary text-xs" dir="ltr">(Commercial Invoice)</span>
        </h3>
        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed text-sm">
          <?= $isEn ? 'Must contain detailed cargo descriptions in both Arabic and English, international shipping terms (Incoterms 2020), commercial registration number and name matching the license, and agreed currency values.' : 'يجب أن تتضمن الأوصاف التفصيلية للبضاعة باللغتين العربية والإنجليزية، شروط الشحن الدولية (Incoterms 2020)، رقم السجل التجاري والاسم المطابق للرخصة، والقيم بالعملة المتفق عليها.' ?>
        </p>
      </div>
    </div>
    <div class="p-6 pt-0">
      <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
        <strong class="text-sky-600"><?= $isEn ? 'Tip:' : 'نصيحة:' ?></strong> <?= $isEn ? 'Avoid generic descriptions like "spare parts" or "general goods".' : 'تجنب كتابة وصف عام مثل "قطع غيار" أو "بضائع عامة".' ?>
      </div>
    </div>
  </div>

  <!-- Doc 2: Bill of Lading -->
  <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/90 flex flex-col justify-between group">
    <div>
      <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= $isEn ? 'Bill of Lading' : 'بوليصة الشحن' ?>" src="<?= \Madar\View::asset('images/documents/bill_of_lading.jpg') ?>">
        <div class="absolute top-3.5 <?= $isEn ? 'left-3.5' : 'right-3.5' ?> w-8 h-8 rounded-full bg-blue-600 text-white font-bold flex items-center justify-center shadow-md text-sm">
          2
        </div>
        <div class="absolute bottom-3 <?= $isEn ? 'left-3' : 'right-3' ?> bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full">
          <?= $isEn ? 'Cargo Title Document' : 'سند ملكية الشحنة' ?>
        </div>
      </div>
      <div class="p-6 pb-4">
        <h3 class="font-title-sm text-title-sm text-on-surface mb-2.5 font-bold flex items-center justify-between">
          <span><?= $isEn ? 'Bill of Lading' : 'بوليصة الشحن' ?></span>
          <span class="font-code-tracking text-code-tracking text-primary text-xs" dir="ltr">(B/L or AWB)</span>
        </h3>
        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed text-sm">
          <?= $isEn ? 'The maritime document issued by the carrier line. Importer name must match the commercial registry precisely, or be officially endorsed (Telex Release or Sea Waybill) to issue the delivery order immediately.' : 'الوثيقة الملاحية الصادرة من الخط الناقل. يجب أن يكون اسم المستورد مطابقاً تماماً للسجل التجاري أو يتم التنازل الرسمي عنها (Telex Release أو Sea Waybill) لإصدار إذن التسليم فوراً.' ?>
        </p>
      </div>
    </div>
    <div class="p-6 pt-0">
      <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
        <strong class="text-sky-600"><?= $isEn ? 'Tip:' : 'نصيحة:' ?></strong> <?= $isEn ? 'Ensure shipping agent dues are settled in advance to collect the delivery order promptly upon vessel arrival.' : 'تأكد من سداد رسوم الوكيل الملاحي مسبقاً لاستلام إذن التسليم فور وصول السفينة.' ?>
      </div>
    </div>
  </div>

  <!-- Doc 3: Certificate of Origin -->
  <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/90 flex flex-col justify-between group">
    <div>
      <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= $isEn ? 'Certificate of Origin' : 'شهادة المنشأ' ?>" src="<?= \Madar\View::asset('images/documents/certificate_of_origin.jpg') ?>">
        <div class="absolute top-3.5 <?= $isEn ? 'left-3.5' : 'right-3.5' ?> w-8 h-8 rounded-full bg-[#1467B3] text-white font-bold flex items-center justify-center shadow-md text-sm">
          3
        </div>
        <div class="absolute bottom-3 <?= $isEn ? 'left-3' : 'right-3' ?> bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full">
          <?= $isEn ? 'Proof of Origin & Agreements' : 'إثبات المنشأ والاتفاقيات' ?>
        </div>
      </div>
      <div class="p-6 pb-4">
        <h3 class="font-title-sm text-title-sm text-on-surface mb-2.5 font-bold flex items-center justify-between">
          <span><?= $isEn ? 'Certificate of Origin' : 'شهادة المنشأ' ?></span>
          <span class="font-code-tracking text-code-tracking text-primary text-xs" dir="ltr">(Certificate of Origin)</span>
        </h3>
        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed text-sm">
          <?= $isEn ? 'Certified by the Chamber of Commerce in the export country specifying the manufacturing nation. Essential for applying bilateral trade agreements and preferential customs exemptions.' : 'شهادة معتمدة من الغرفة التجارية ببلد التصدير تحدد دولة المنشأ بدقة. تعتبر شرطاً أساسياً لتطبيق الاتفاقيات التجارية والإعفاءات الجمركية.' ?>
        </p>
      </div>
    </div>
    <div class="p-6 pt-0">
      <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
        <strong class="text-sky-600"><?= $isEn ? 'Tip:' : 'نصيحة:' ?></strong> <?= $isEn ? 'Country of origin must be permanently engraved or printed on the goods and non-removable.' : 'يجب أن يكون بلد المنشأ محفوراً أو مطبوعاً على البضاعة بصورة غير قابلة للإزالة.' ?>
      </div>
    </div>
  </div>

  <!-- Doc 4: Packing List -->
  <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/90 flex flex-col justify-between group">
    <div>
      <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= $isEn ? 'Packing List' : 'بيان التعبئة' ?>" src="<?= \Madar\View::asset('images/documents/packing_list.jpg') ?>">
        <div class="absolute top-3.5 <?= $isEn ? 'left-3.5' : 'right-3.5' ?> w-8 h-8 rounded-full bg-indigo-600 text-white font-bold flex items-center justify-center shadow-md text-sm">
          4
        </div>
        <div class="absolute bottom-3 <?= $isEn ? 'left-3' : 'right-3' ?> bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full">
          <?= $isEn ? 'Weights & Packages Detail' : 'تفصيل الأوزان والطرود' ?>
        </div>
      </div>
      <div class="p-6 pb-4">
        <h3 class="font-title-sm text-title-sm text-on-surface mb-2.5 font-bold flex items-center justify-between">
          <span><?= $isEn ? 'Packing List' : 'بيان التعبئة' ?></span>
          <span class="font-code-tracking text-code-tracking text-primary text-xs" dir="ltr">(Packing List)</span>
        </h3>
        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed text-sm">
          <?= $isEn ? 'Details packaging breakdown, gross and net weights, package count, and container and seal numbers. Crucial for customs inspectors to verify container contents against declaration.' : 'يوضح تفاصيل التغليف، الأوزان الإجمالية والصافية، عدد الطرود، وأرقام الحاويات والرصاصات الجمركية. يعتمد عليه مفتش الجمارك لمطابقة محتويات الحاوية.' ?>
        </p>
      </div>
    </div>
    <div class="p-6 pt-0">
      <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
        <strong class="text-sky-600"><?= $isEn ? 'Tip:' : 'نصيحة:' ?></strong> <?= $isEn ? 'Matching gross weight between packing list and bill of lading prevents declaration suspension at weighbridges.' : 'تطابق الوزن الإجمالي مع بوليصة الشحن يمنع تعليق البيان في الميزان الجمركي.' ?>
      </div>
    </div>
  </div>

</div>
</section>

<!-- Section 3: Callout / Tip Box -->
<section class="mb-12">
<div class="bg-surface-container-low rounded-2xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
<div class="flex items-start gap-4 relative z-10">
<div class="w-12 h-12 rounded-2xl bg-primary text-on-primary flex items-center justify-center flex-shrink-0 shadow-md">
<span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;">lightbulb</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-primary mb-2">
  <?= $isEn ? 'Madar Al-Ard Advisory Tip' : 'نصيحة مدار الأرض' ?>
</h3>
<p class="font-body-md text-body-md text-on-surface leading-relaxed">
  <?= $isEn ? 'Always verify the Harmonized System code (HS Code) with utmost accuracy prior to shipping. Misclassification can trigger incorrect duty calculations or unexpected compliance certificates, leaving containers stranded in port for days.' : 'احرص دائماً على مطابقة رمز النظام المنسق <span class="font-code-tracking text-code-tracking text-primary bg-surface-container-lowest px-2 py-0.5 rounded-md mx-1" dir="ltr">HS Code</span> بدقة متناهية قبل الشحن. أي خطأ في تصنيف البضاعة قد يؤدي إلى احتساب رسوم جمركية غير صحيحة، أو طلب شهادات مطابقة إضافية لم تكن في الحسبان، مما يسبب توقف الشحنة في الميناء لعدة أيام.' ?>
</p>
</div>
</div>
</div>
</section>

<!-- Section 4: Steps to Avoid Demurrage -->
<section class="mb-12">
<div class="flex items-center gap-3 mb-4">
<span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-code-tracking text-code-tracking flex-shrink-0">03</span>
<h2 class="font-headline-lg text-headline-lg text-on-surface">
  <?= $isEn ? 'Actionable Steps to Avoid Demurrage & Port Fines' : 'خطوات تجنب رسوم الأرضيات والتأخير' ?>
</h2>
</div>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-6">
  <?= $isEn ? 'Free port storage typically spans only 3 to 5 calendar days from container discharge. To eliminate demurrage and detention charges, follow these practical steps:' : 'تبدأ فترة السماح المجانية في الموانئ عادةً من 3 إلى 5 أيام فقط من تاريخ تفريغ الحاوية. لتفادي رسوم الأرضيات (Demurrage &amp; Detention)، اتبع الخطوات العملية التالية:' ?>
</p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm">
<span class="material-symbols-outlined text-tertiary-container mb-2 text-[24px]">bolt</span>
<h4 class="font-title-sm text-title-sm text-on-surface mb-1"><?= $isEn ? 'Early Electronic Authorization' : 'التفويض الإلكتروني المبكر' ?></h4>
<p class="font-body-sm text-body-sm text-on-surface-variant"><?= $isEn ? 'Activate customs broker authorization via FASAH as soon as the bill of lading is issued.' : 'تفعيل التفويض للمخلص الجمركي عبر منصة فسح بمجرد صدور بوليصة الشحن.' ?></p>
</div>
<div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm">
<span class="material-symbols-outlined text-primary mb-2 text-[24px]">account_balance_wallet</span>
<h4 class="font-title-sm text-title-sm text-on-surface mb-1"><?= $isEn ? 'Prompt Duty Payment' : 'سداد الرسوم فورياً' ?></h4>
<p class="font-body-sm text-body-sm text-on-surface-variant"><?= $isEn ? 'Prepare funds for SADAD customs bills and shipping agent delivery fees without delay.' : 'تجهيز السيولة لسداد فواتير سداد والرسوم الجمركية وأذونات التسليم دون تأخير.' ?></p>
</div>
<div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm">
<span class="material-symbols-outlined text-primary mb-2 text-[24px]">local_shipping</span>
<h4 class="font-title-sm text-title-sm text-on-surface mb-1"><?= $isEn ? 'Pre-Arranged Inland Transport' : 'تنسيق النقل المسبق' ?></h4>
<p class="font-body-sm text-body-sm text-on-surface-variant"><?= $isEn ? 'Book haulage trucks before final release issuance to haul containers out on the same day.' : 'حجز الشاحنات قبل صدور الفسح النهائي لضمان سحب الحاوية في نفس اليوم.' ?></p>
</div>
<div class="bg-surface-container-lowest p-5 rounded-2xl shadow-sm">
<span class="material-symbols-outlined text-tertiary-container mb-2 text-[24px]">fact_check</span>
<h4 class="font-title-sm text-title-sm text-on-surface mb-1"><?= $isEn ? 'Regulatory Agency Verification' : 'مراجعة متطلبات الجهات' ?></h4>
<p class="font-body-sm text-body-sm text-on-surface-variant"><?= $isEn ? 'Ensure SFDA, CITC, or SASO permits are active and linked before vessel docking.' : 'التأكد من تصاريح الغذاء والدواء أو الاتصالات مسبقاً قبل وصول الباخرة.' ?></p>
</div>
</div>
</section>

<!-- Back to Blog Button -->
<div class="pt-6 flex items-center justify-between">
<a class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-surface-container-lowest text-on-surface font-label-capsule text-label-capsule shadow-sm hover:bg-primary-fixed hover:text-primary transition-all" href="<?= \Madar\View::url('blog') ?>">
<span class="material-symbols-outlined text-[18px]"><?= $isEn ? 'arrow_back' : 'arrow_forward' ?></span>
<span><?= $isEn ? 'Back to Blog & Guides' : 'العودة إلى المدونة' ?></span>
</a>
</div>
</article>

<!-- Sidebar (4 Columns) -->
<aside class="lg:col-span-4 space-y-8 lg:sticky lg:top-28">
<!-- CTA Card -->
<div class="bg-primary text-on-primary rounded-3xl p-7 shadow-xl relative overflow-hidden">
<div class="absolute -top-10 -left-10 w-32 h-32 rounded-full bg-primary-container opacity-50 blur-2xl pointer-events-none"></div>
<div class="relative z-10">
<div class="w-12 h-12 rounded-2xl bg-surface-container-lowest/15 flex items-center justify-center mb-5">
<span class="material-symbols-outlined text-[28px] text-on-primary">support_agent</span>
</div>
<h3 class="font-headline-md text-headline-md mb-3">
  <?= $isEn ? 'Need Assistance Clearing Your Cargo?' : 'تحتاج مساعدة في تخليص شحنتك؟' ?>
</h3>
<p class="font-body-md text-body-md text-on-primary-container mb-6 leading-relaxed">
  <?= $isEn ? 'Our licensed field teams across all Saudi ports are ready to audit your documents for free and clear your shipments promptly.' : 'فريقنا الميداني في كافة موانئ المملكة جاهز لمراجعة مستنداتك مجاناً وإصدار الفسح الجمركي بأقصى سرعة.' ?>
</p>
<a class="w-full inline-flex items-center justify-between px-6 py-3.5 rounded-full bg-tertiary-container hover:bg-tertiary text-on-tertiary font-label-capsule text-label-capsule shadow-lg transition-all group" href="<?= \Madar\View::url('quote') ?>">
<span><?= $isEn ? 'Request Instant Quotation' : 'اطلب عرض سعر الآن' ?></span>
<span class="w-7 h-7 rounded-full bg-on-tertiary/20 flex items-center justify-center group-hover:<?= $isEn ? 'translate-x-1' : '-translate-x-1' ?> transition-transform">
<span class="material-symbols-outlined text-[16px]"><?= $isEn ? 'arrow_forward' : 'arrow_back' ?></span>
</span>
</a>
</div>
</div>

<!-- Related Articles -->
<div class="bg-surface-container-lowest rounded-3xl p-6 shadow-sm">
<div class="flex items-center justify-between mb-5">
<h3 class="font-headline-md text-headline-md text-on-surface"><?= $isEn ? 'Related Guides' : 'مقالات ذات صلة' ?></h3>
<span class="material-symbols-outlined text-primary text-[20px]">article</span>
</div>
<div class="space-y-5">
<!-- Related Article 1 -->
<a class="group block bg-surface-container-low/60 hover:bg-surface-container-low p-4 rounded-2xl transition-all" href="<?= \Madar\View::url('blog') ?>">
<div class="flex items-start gap-4">
<div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= $isEn ? 'SABER Certification Guide' : 'دليل إصدار شهادات سابر' ?>" src="<?= \Madar\View::asset('images/services/hs_code_consulting.jpg') ?>">
</div>
<div class="min-w-0">
<span class="inline-block text-[11px] font-bold text-primary mb-1"><?= $isEn ? 'Regulations' : 'أنظمة ولوائح' ?></span>
<h4 class="font-title-sm text-title-sm text-on-surface group-hover:text-primary transition-colors line-clamp-2 leading-snug mb-1.5">
  <?= $isEn ? 'Step-by-Step SABER Certification Guide for Importers' : 'دليل إصدار شهادات سابر للمستوردين الجدد خطوة بخطوة' ?>
</h4>
<span class="text-body-sm font-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span>
  <?= $isEn ? '4 min read' : '4 دقائق قراءة' ?>
</span>
</div>
</div>
</a>

<!-- Related Article 2 -->
<a class="group block bg-surface-container-low/60 hover:bg-surface-container-low p-4 rounded-2xl transition-all" href="<?= \Madar\View::url('blog') ?>">
<div class="flex items-start gap-4">
<div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-surface-container">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= $isEn ? 'Sea Freight vs Air Cargo' : 'الفرق بين الشحن البحري والجوي' ?>" src="<?= \Madar\View::asset('images/services/saber_sfda.jpg') ?>">
</div>
<div class="min-w-0">
<span class="inline-block text-[11px] font-bold text-tertiary-container mb-1"><?= $isEn ? 'Shipping Solutions' : 'الشحن واللوجستيات' ?></span>
<h4 class="font-title-sm text-title-sm text-on-surface group-hover:text-primary transition-colors line-clamp-2 leading-snug mb-1.5">
  <?= $isEn ? 'Sea Freight vs. Air Cargo: Choosing the Optimal Fit' : 'الفرق بين الشحن البحري والجوي: كيف تختار الأنسب لتجارتك؟' ?>
</h4>
<span class="text-body-sm font-body-sm text-on-surface-variant flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">schedule</span>
  <?= $isEn ? '6 min read' : '6 دقائق قراءة' ?>
</span>
</div>
</div>
</a>
</div>
</div>
</aside>
</div>
</div>
</div>

<script>
  window.addEventListener('scroll', () => {
    const progressBar = document.getElementById('reading-progress');
    if (!progressBar) return;
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
    progressBar.style.width = Math.min(100, Math.max(0, progress)) + '%';
  });
</script>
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
<div class="bg-brand-navy rounded-3xl p-8 md:p-12 text-white shadow-2xl flex flex-col lg:flex-row items-center justify-between gap-8 border border-white/10 relative overflow-hidden">
  <div class="absolute inset-0 pointer-events-none select-none z-0">
    <img src="<?= \Madar\View::asset('images/panoramic_containers.png') ?>" alt="<?= $isEn ? 'Madar Al-Ard Seaport Background' : 'خلفية ميناء مدار الأرض' ?>" class="w-full h-full object-cover object-center opacity-20 mix-blend-luminosity filter blur-[0.4px]">
    <div class="absolute inset-0 bg-gradient-to-r from-brand-navy/95 via-slate-900/90 to-brand-navy/95"></div>
  </div>
<div class="<?= $isEn ? 'text-left' : 'text-right' ?> relative z-10">
<span class="text-xs font-bold text-sky-400 bg-sky-500/10 px-3 py-1 rounded-full border border-sky-500/20 inline-block mb-3"><?= $isEn ? 'Available 24/7 At Your Service' : 'جاهزون لخدمتكم على مدار الساعة' ?></span>
<h3 class="text-2xl sm:text-3xl md:text-4xl font-black mb-3"><?= $isEn ? 'Expecting a Shipment & Seeking Fast, Compliant Clearance?' : 'عندك شحنة قادمة وتبحث عن فسح جمركي سريع وآمن؟' ?></h3>
<p class="text-slate-300 text-sm sm:text-base max-w-xl">
  <?= $isEn ? 'Connect with our certified customs brokers now for an instant study of your cargo costs with zero obligation.' : 'تواصل مع أحد مستشارينا الجمركيين الآن واحصل على دراسة فورية لتكاليف ومتطلبات شحنتك بدون أي التزام.' ?>
</p>
</div>
<div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-end relative z-10">
<a class="w-full sm:w-auto text-center font-bold text-sm bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white px-8 py-3.5 rounded-full transition-all shadow-lg shadow-sky-500/25" href="<?= \Madar\View::url('quote') ?>">
  <?= $isEn ? 'Request Instant Quotation' : 'اطلب عرض سعر مخصص الآن' ?>
</a>
<a class="w-full sm:w-auto text-center font-bold text-sm bg-white/10 hover:bg-white/20 border border-white/20 text-white px-8 py-3.5 rounded-full transition-all" href="<?= \Madar\View::whatsappUrl() ?>" target="_blank" rel="noopener noreferrer">
  <?= $isEn ? 'Fast WhatsApp Chat' : 'محادثة واتساب سريعة' ?>
</a>
</div>
</div>
</section>
<!-- END: FastQuoteBanner -->