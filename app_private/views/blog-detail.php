<!-- END: GlassHeader -->
<!-- BEGIN: PageHero -->
<section class="relative bg-brand-navyDeep text-white py-16 md:py-24 overflow-hidden" data-purpose="services-hero" style="background-image: linear-gradient(rgba(10, 25, 47, 0.85), rgba(10, 25, 47, 0.92)), url('<?= \Madar\View::asset('images/panoramic_containers.png') ?>'); background-size: cover; background-position: center center;">
  <!-- Overlay Graphic Effect -->
  <div class="absolute inset-0 bg-gradient-to-t from-brand-navyDeep via-brand-navyDeep/80 to-transparent"></div>
  <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <!-- Badge -->
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-sky-400 text-xs font-bold mb-6">
      <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] animate-pulse"></span>
      بوابة الفسح الجمركي الفوري عبر كافة منافذ المملكة
    </div>
    <!-- Main Heading -->
    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black leading-tight tracking-tight text-white mb-6">
      خدمات التخليص الجمركي <br class="hidden sm:inline"> والحلول اللوجستية المتكاملة
    </h1>
    <!-- Subtitle -->
    <p class="max-w-3xl mx-auto text-base sm:text-lg md:text-xl text-slate-300 font-normal leading-relaxed text-balance">
      حلول استيراد وتصدير متكاملة تغطي كافة موانئ ومنافذ المملكة البرية والبحرية والجوية، مع التزام تام بالسرعة والأمان والامتثال للأنظمة الحكومية.
    </p>
    <!-- Port Badges Bar -->
    <div class="mt-10 pt-8 border-t border-white/10 flex flex-wrap justify-center items-center gap-3 sm:gap-6 text-xs text-slate-300">
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> ميناء الملك عبدالعزيز بالدمام</span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> ميناء جدة الإسلامي</span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> مطار الملك خالد الدولي بالرياض</span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> جسر الملك فهد</span>
      <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span> مطار الملك عبدالعزيز بجدة</span>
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
          <span>الرئيسية</span>
        </a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_left</span>
        <a class="hover:text-primary transition-colors" href="<?= \Madar\View::url('blog') ?>">المدونة والدليل</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_left</span>
        <a class="hover:text-primary transition-colors" href="<?= \Madar\View::url('blog') ?>"><?= htmlspecialchars($article['category'] ?? 'إرشادات جمركية') ?></a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_left</span>
        <span class="text-on-surface font-bold truncate max-w-xs sm:max-w-md"><?= htmlspecialchars($article['title']) ?></span>
      </nav>

      <!-- Article Header -->
      <header class="max-w-4xl mb-10">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-primary-fixed text-primary font-label-capsule text-label-capsule mb-5 font-bold">
          <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span>
          <span><?= htmlspecialchars($article['category'] ?? 'إرشادات جمركية') ?></span>
        </div>
        <h1 class="font-headline-xl text-headline-xl text-on-surface mb-6 leading-tight font-black">
          <?= htmlspecialchars($article['title']) ?>
        </h1>
        <!-- Meta Info -->
        <div class="flex flex-wrap items-center gap-y-3 gap-x-6 text-body-sm font-body-sm text-on-surface-variant bg-surface-container-lowest px-5 py-3.5 rounded-2xl shadow-sm w-fit border border-slate-100">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-primary">calendar_today</span>
            <span><?= !empty($article['published_at']) ? date('d M Y', strtotime($article['published_at'])) : '28 Nov 2026' ?></span>
          </div>
          <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-tertiary-container">schedule</span>
            <span>وقت القراءة: <?= (int)($article['read_time_minutes'] ?? 6) ?> دقائق</span>
          </div>
          <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-primary">verified_user</span>
            <span class="font-bold text-on-surface">بقلم: <?= htmlspecialchars($article['author_name'] ?? 'فريق الاستشارات الجمركية - مدار الأرض') ?></span>
          </div>
        </div>
      </header>

      <!-- Cover Image (Exact Distinct Photo for This Article) -->
      <?php
      $coverImg = !empty($article['image_url']) ? \Madar\View::asset($article['image_url']) : \Madar\View::asset('images/services/sea_air_imports.jpg');
      ?>
      <div class="w-full mb-12 lg:mb-16 relative group">
        <div class="w-full h-72 sm:h-96 lg:h-[480px] rounded-[24px] overflow-hidden shadow-xl bg-surface-container border border-slate-100">
          <img class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-700" alt="<?= htmlspecialchars($article['title']) ?>" src="<?= $coverImg ?>">
        </div>
        <div class="mt-3 flex items-center justify-between text-body-sm font-body-sm text-on-surface-variant px-2">
          <span class="flex items-center gap-1.5 font-medium">
            <span class="material-symbols-outlined text-[16px] text-primary">photo_camera</span>
            <?= htmlspecialchars($article['title']) ?>
          </span>
          <span class="font-code-tracking text-code-tracking text-outline" dir="ltr">REF: ART-<?= (int)$article['id'] ?>-2026</span>
        </div>
      </div>

      <!-- Content Grid: Article Body + Sidebar -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
        
        <!-- Article Body (8 Columns) -->
        <article class="lg:col-span-8 max-w-3xl">
          <?php if (!empty($article['excerpt'])): ?>
          <p class="font-body-lg text-body-lg text-on-surface leading-relaxed mb-10 bg-slate-50 p-6 rounded-2xl border-r-4 border-sky-500">
            <?= nl2br(htmlspecialchars($article['excerpt'])) ?>
          </p>
          <?php endif; ?>

          <?php 
          // If custom formatted content exists in DB, render parsed sections or markdown
          if (!empty($article['content'])): 
            $paragraphs = explode("\n\n", $article['content']);
            foreach ($paragraphs as $idx => $para):
              $para = trim($para);
              if (empty($para)) continue;

              if (str_starts_with($para, '## ')) {
                echo '<h2 class="font-headline-lg text-headline-lg text-on-surface mt-10 mb-4 font-bold">' . htmlspecialchars(substr($para, 3)) . '</h2>';
              } elseif (str_starts_with($para, '### ')) {
                echo '<h3 class="font-title-sm text-title-sm text-on-surface mt-6 mb-3 font-bold text-primary">' . htmlspecialchars(substr($para, 4)) . '</h3>';
              } elseif (str_starts_with($para, '- ') || str_starts_with($para, '1. ')) {
                $lines = explode("\n", $para);
                echo '<ul class="space-y-3 my-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">';
                foreach ($lines as $line) {
                  $clean = preg_replace('/^[-*\d\.]+\s+/', '', trim($line));
                  echo '<li class="flex items-start gap-2.5 text-on-surface-variant font-body-md"><span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] mt-2 shrink-0"></span><span>' . htmlspecialchars($clean) . '</span></li>';
                }
                echo '</ul>';
              } else {
                echo '<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-6">' . nl2br(htmlspecialchars($para)) . '</p>';
              }
            endforeach;
          else: 
          ?>
          <!-- Default Detailed Stitch Guide Content -->
          <section class="mb-12">
            <div class="flex items-center gap-3 mb-4">
              <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-code-tracking text-code-tracking flex-shrink-0 font-bold">01</span>
              <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">
                أهمية التدقيق المسبق للمستندات
              </h2>
            </div>
            <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-4">
              يتيح لك التدقيق المسبق لمستندات الشحنة قبل إبحار السفينة أو أثناء وجودها في عرض البحر فرصة ذهبية لاكتشاف أي أخطاء إملائية، أو تباين في الأوزان والكميات، أو نقص في التوثيقات الرسمية. وبفضل الربط الإلكتروني مع منصة «فسح»، يمكن لمخلصك الجمركي البدء في تقديم البيان الجمركي المسبق (Pre-Arrival Clearance) قبل رسو الباخرة بـ 48 ساعة على الأقل، مما يضمن خروج البضاعة فور تفريغها.
            </p>
          </section>

          <section class="mb-12">
            <div class="flex items-center gap-3 mb-6">
              <span class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center font-code-tracking text-code-tracking flex-shrink-0 font-bold">02</span>
              <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">
                قائمة المستندات الأساسية المطلوبة للفسح
              </h2>
            </div>
            <p class="font-body-md text-body-md text-on-surface-variant mb-6">
              لضمان قبول البيان الجمركي دون ملاحظات، تأكد من توفر النسخ الأصلية والمصدقة للمستندات التالية:
            </p>
            <!-- 2x2 Documents Grid Matching User Screen with Custom Illustrative Images -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

              <!-- Doc 1: Commercial Invoice -->
              <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/90 flex flex-col justify-between group">
                <div>
                  <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="الفاتورة التجارية" src="<?= \Madar\View::asset('images/documents/commercial_invoice.jpg') ?>">
                    <div class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-sky-600 text-white font-bold flex items-center justify-center shadow-md text-sm">
                      1
                    </div>
                    <div class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full">
                      مستند مالي إلزامي
                    </div>
                  </div>
                  <div class="p-6 pb-4">
                    <h3 class="font-title-sm text-title-sm text-on-surface mb-2.5 font-bold flex items-center justify-between">
                      <span>الفاتورة التجارية</span>
                      <span class="font-code-tracking text-code-tracking text-primary text-xs" dir="ltr">(Commercial Invoice)</span>
                    </h3>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed text-sm">
                      يجب أن تتضمن الأوصاف التفصيلية للبضاعة باللغتين العربية والإنجليزية، شروط الشحن الدولية (Incoterms 2020)، رقم السجل التجاري والاسم المطابق للرخصة، والقيم بالعملة المتفق عليها.
                    </p>
                  </div>
                </div>
                <div class="p-6 pt-0">
                  <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
                    <strong class="text-sky-600">نصيحة:</strong> تجنب كتابة وصف عام مثل "قطع غيار" أو "بضائع عامة".
                  </div>
                </div>
              </div>

              <!-- Doc 2: Bill of Lading -->
              <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/90 flex flex-col justify-between group">
                <div>
                  <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="بوليصة الشحن" src="<?= \Madar\View::asset('images/documents/bill_of_lading.jpg') ?>">
                    <div class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-sky-500 text-white font-bold flex items-center justify-center shadow-md text-sm">
                      2
                    </div>
                    <div class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full">
                      سند ملكية الشحنة
                    </div>
                  </div>
                  <div class="p-6 pb-4">
                    <h3 class="font-title-sm text-title-sm text-on-surface mb-2.5 font-bold flex items-center justify-between">
                      <span>بوليصة الشحن</span>
                      <span class="font-code-tracking text-code-tracking text-primary text-xs" dir="ltr">(B/L أو AWB)</span>
                    </h3>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed text-sm">
                      الوثيقة الملاحية الصادرة من الخط الناقل. يجب أن يكون اسم المستورد مطابقاً تماماً للسجل التجاري أو يتم التنازل الرسمي عنها (Telex Release أو Sea Waybill) لإصدار إذن التسليم فوراً.
                    </p>
                  </div>
                </div>
                <div class="p-6 pt-0">
                  <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
                    <strong class="text-sky-600">نصيحة:</strong> تأكد من سداد رسوم الوكيل الملاحي مسبقاً لاستلام إذن التسليم فور وصول السفينة.
                  </div>
                </div>
              </div>

              <!-- Doc 3: Certificate of Origin -->
              <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/90 flex flex-col justify-between group">
                <div>
                  <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="شهادة المنشأ" src="<?= \Madar\View::asset('images/documents/certificate_of_origin.jpg') ?>">
                    <div class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-[#1467B3] text-white font-bold flex items-center justify-center shadow-md text-sm">
                      3
                    </div>
                    <div class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full">
                      إثبات المنشأ والاتفاقيات
                    </div>
                  </div>
                  <div class="p-6 pb-4">
                    <h3 class="font-title-sm text-title-sm text-on-surface mb-2.5 font-bold flex items-center justify-between">
                      <span>شهادة المنشأ</span>
                      <span class="font-code-tracking text-code-tracking text-primary text-xs" dir="ltr">(Certificate of Origin)</span>
                    </h3>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed text-sm">
                      شهادة معتمدة من الغرفة التجارية ببلد التصدير تحدد دولة المنشأ بدقة. تعتبر شرطاً أساسياً لتطبيق الاتفاقيات التجارية والإعفاءات الجمركية.
                    </p>
                  </div>
                </div>
                <div class="p-6 pt-0">
                  <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
                    <strong class="text-sky-600">نصيحة:</strong> يجب أن يكون بلد المنشأ محفوراً أو مطبوعاً على البضاعة بصورة غير قابلة للإزالة.
                  </div>
                </div>
              </div>

              <!-- Doc 4: Packing List -->
              <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/90 flex flex-col justify-between group">
                <div>
                  <div class="relative h-48 sm:h-52 overflow-hidden bg-slate-100">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="بيان التعبئة" src="<?= \Madar\View::asset('images/documents/packing_list.jpg') ?>">
                    <div class="absolute top-3.5 right-3.5 w-8 h-8 rounded-full bg-brand-navy text-white font-bold flex items-center justify-center shadow-md text-sm">
                      4
                    </div>
                    <div class="absolute bottom-3 right-3 bg-slate-900/80 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full">
                      تفصيل الأوزان والطرود
                    </div>
                  </div>
                  <div class="p-6 pb-4">
                    <h3 class="font-title-sm text-title-sm text-on-surface mb-2.5 font-bold flex items-center justify-between">
                      <span>بيان التعبئة</span>
                      <span class="font-code-tracking text-code-tracking text-primary text-xs" dir="ltr">(Packing List)</span>
                    </h3>
                    <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed text-sm">
                      يوضح تفاصيل التغليف، الأوزان الإجمالية والصافية، عدد الطرود، وأرقام الحاويات والرصاصات الجمركية. يعتمد عليه مفتش الجمارك لمطابقة محتويات الحاوية.
                    </p>
                  </div>
                </div>
                <div class="p-6 pt-0">
                  <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600 leading-relaxed">
                    <strong class="text-sky-600">نصيحة:</strong> تطابق الوزن الإجمالي مع بوليصة الشحن يمنع تعليق البيان في الميزان الجمركي.
                  </div>
                </div>
              </div>

            </div>
          </section>
          <?php endif; ?>

          <!-- Article Share and Actions -->
          <div class="pt-8 mt-12 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <span class="font-bold text-sm text-slate-700">مشاركة المقال:</span>
              <a href="https://wa.me/?text=<?= urlencode($pageTitle . ' ' . $canonicalUrl) ?>" target="_blank" class="w-9 h-9 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center hover:bg-[#1467B3] hover:text-white transition-all shadow-sm">
                <span class="material-symbols-outlined text-sm">chat</span>
              </a>
              <a href="https://twitter.com/intent/tweet?text=<?= urlencode($pageTitle) ?>&url=<?= urlencode($canonicalUrl) ?>" target="_blank" class="w-9 h-9 rounded-full bg-sky-50 text-sky-600 flex items-center justify-center hover:bg-sky-600 hover:text-white transition-all shadow-sm">
                <span class="material-symbols-outlined text-sm">share</span>
              </a>
            </div>
            <a href="<?= \Madar\View::url('blog') ?>" class="text-sm font-bold text-primary hover:text-sky-600 flex items-center gap-1 transition-colors">
              <span>العودة لمركز المعرفة</span>
              <span class="material-symbols-outlined text-base">arrow_forward</span>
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
              <h3 class="font-headline-md text-headline-md mb-3 font-bold">
                تحتاج مساعدة في تخليص شحنتك؟
              </h3>
              <p class="font-body-md text-body-md text-on-primary-container mb-6 leading-relaxed">
                فريقنا الميداني في كافة موانئ المملكة جاهز لمراجعة مستنداتك مجاناً وإصدار الفسح الجمركي بأقصى سرعة.
              </p>
              <a class="w-full inline-flex items-center justify-between px-6 py-3.5 rounded-full bg-tertiary-container hover:bg-tertiary text-on-tertiary font-label-capsule text-label-capsule shadow-lg transition-all group font-bold" href="<?= \Madar\View::url('quote') ?>">
                <span>تواصل معنا الآن</span>
                <span class="w-7 h-7 rounded-full bg-on-tertiary/20 flex items-center justify-center group-hover:-translate-x-1 transition-transform">
                  <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                </span>
              </a>
            </div>
          </div>

          <!-- Related Articles (Dynamic & Distinct Images) -->
          <div class="bg-surface-container-lowest rounded-3xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-5">
              <h3 class="font-headline-md text-headline-md text-on-surface font-bold">مقالات ذات صلة</h3>
              <span class="material-symbols-outlined text-primary text-[20px]">article</span>
            </div>
            <div class="space-y-5">
              <?php if (!empty($related)): ?>
                <?php foreach ($related as $rel): 
                  $relImg = !empty($rel['image_url']) ? \Madar\View::asset($rel['image_url']) : \Madar\View::asset('images/services/hs_code_consulting.jpg');
                  $relMins = (int)($rel['read_time_minutes'] ?? 5);
                ?>
                <a class="group block bg-surface-container-low/60 hover:bg-surface-container-low p-4 rounded-2xl transition-all border border-slate-100" href="<?= \Madar\View::url('blog/' . $rel['slug']) ?>">
                  <div class="flex items-start gap-4">
                    <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-surface-container">
                      <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="<?= htmlspecialchars($rel['title']) ?>" src="<?= $relImg ?>">
                    </div>
                    <div class="min-w-0">
                      <span class="inline-block text-[11px] font-bold text-primary mb-1"><?= htmlspecialchars($rel['category']) ?></span>
                      <h4 class="font-title-sm text-title-sm text-on-surface group-hover:text-sky-600 transition-colors line-clamp-2 leading-snug mb-1.5 font-bold">
                        <?= htmlspecialchars($rel['title']) ?>
                      </h4>
                      <span class="text-body-sm font-body-sm text-on-surface-variant flex items-center gap-1 text-xs text-slate-500">
                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                        <?= $relMins ?> دقائق قراءة
                      </span>
                    </div>
                  </div>
                </a>
                <?php endforeach; ?>
              <?php else: ?>
                <!-- Fallback 1 -->
                <a class="group block bg-surface-container-low/60 hover:bg-surface-container-low p-4 rounded-2xl transition-all border border-slate-100" href="<?= \Madar\View::url('blog/how-to-determine-hs-code-accurately') ?>">
                  <div class="flex items-start gap-4">
                    <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-surface-container">
                      <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="رمز النظام المنسق" src="<?= \Madar\View::asset('images/services/hs_code_consulting.jpg') ?>">
                    </div>
                    <div class="min-w-0">
                      <span class="inline-block text-[11px] font-bold text-primary mb-1">التعريفة الجمركية</span>
                      <h4 class="font-title-sm text-title-sm text-on-surface group-hover:text-sky-600 transition-colors line-clamp-2 leading-snug mb-1.5 font-bold">
                        كيف تحدد رمز النظام المنسق (HS Code) بدقة لتفادي الغرامات
                      </h4>
                      <span class="text-body-sm font-body-sm text-on-surface-variant flex items-center gap-1 text-xs text-slate-500">
                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                        8 دقائق قراءة
                      </span>
                    </div>
                  </div>
                </a>
                <!-- Fallback 2 -->
                <a class="group block bg-surface-container-low/60 hover:bg-surface-container-low p-4 rounded-2xl transition-all border border-slate-100" href="<?= \Madar\View::url('blog/saber-compliance-certificates-requirements') ?>">
                  <div class="flex items-start gap-4">
                    <div class="w-20 h-20 rounded-xl overflow-hidden flex-shrink-0 bg-surface-container">
                      <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="شهادات سابر" src="<?= \Madar\View::asset('images/services/saber_sfda.jpg') ?>">
                    </div>
                    <div class="min-w-0">
                      <span class="inline-block text-[11px] font-bold text-tertiary-container mb-1">المواصفات والمقاييس</span>
                      <h4 class="font-title-sm text-title-sm text-on-surface group-hover:text-sky-600 transition-colors line-clamp-2 leading-snug mb-1.5 font-bold">
                        متطلبات شهادات المطابقة (سابر SABER) للمنتجات المستوردة
                      </h4>
                      <span class="text-body-sm font-body-sm text-on-surface-variant flex items-center gap-1 text-xs text-slate-500">
                        <span class="material-symbols-outlined text-[14px]">schedule</span>
                        5 دقائق قراءة
                      </span>
                    </div>
                  </div>
                </a>
              <?php endif; ?>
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
          جاهزية ميدانية عالية
        </div>
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-slate-900 leading-snug mb-6">
          منظومة لوجستية واقعية تدعم تدفق بضائعك دون توقف
        </h2>
        <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-8">
          لا نكتفي بإنهاء الأوراق المكتبية؛ بل يتواجد مندوبونا الميدانيون على مدار الساعة داخل ساحات الكشف والمعاينة ومستودعات التخزين بكافة موانئ ومنافذ المملكة.
        </p>
        <div class="space-y-4">
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              01
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1">فريق ميداني معتمد ومحترف</h4>
              <p class="text-xs text-slate-500 leading-relaxed">تنسيق فوري مع مأموري الجمارك وهيئات التقييس لإنهاء الفحص دون تأخير زمني.</p>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              02
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1">تحديثات لحظية ومصورة</h4>
              <p class="text-xs text-slate-500 leading-relaxed">نوثق حالة الحاويات وسلامة الأختام من خلال تقارير مباشرة تصلك لحظة بلحظة.</p>
            </div>
          </div>
          <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-50 border border-slate-150">
            <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-600 flex-shrink-0 flex items-center justify-center font-bold text-sm">
              03
            </div>
            <div>
              <h4 class="font-bold text-slate-900 text-sm mb-1">تسعير شفاف ودقيق</h4>
              <p class="text-xs text-slate-500 leading-relaxed">كشف حساب تفصيلي يوضح الرسوم الجمركية ومصاريف المناولة بدقة مطلقة دون رسوم خفية.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Left: Asymmetric Photo Grid -->
      <div class="lg:col-span-7 order-1 lg:order-2">
        <div class="grid grid-cols-2 gap-4">
          <div class="space-y-4">
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-56 sm:h-64">
              <img alt="سفينة شحن وحاويات في الميناء" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/hero_ship.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full">محطات الحاويات البحرية</span>
              </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-40 sm:h-48">
              <img alt="شاحنات النقل البري على الطرق السريعة" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/services/land_transport.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full">أسطول النقل والتوزيع</span>
              </div>
            </div>
          </div>
          <div class="space-y-4 pt-6">
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-40 sm:h-48">
              <img alt="طائرة شحن جوي بضائع" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/services/transit_freezones.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full">الشحن الجوي والمناطق الحرة</span>
              </div>
            </div>
            <div class="relative overflow-hidden rounded-2xl shadow-md group h-56 sm:h-64">
              <img alt="مستودعات ورافعات تخليص لوجستي" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="<?= \Madar\View::asset('images/reach_stacker.jpg') ?>">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-4">
                <span class="text-xs font-bold text-white bg-black/40 backdrop-blur-md px-3 py-1 rounded-full">ساحات الكشف والتخزين</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END: RealisticAsymmetricGallerySection -->
