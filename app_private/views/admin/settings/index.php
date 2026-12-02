<!-- BEGIN: Master Site & Pages Control Panel (CMS & Settings) -->
<div class="max-w-6xl mx-auto space-y-6">
  
  <!-- Header Bar -->
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
    <div>
      <div class="flex items-center gap-2">
        <span class="w-8 h-8 rounded-xl bg-brand-blue text-white flex items-center justify-center font-bold text-sm shadow-sm">
          <span class="material-symbols-outlined text-lg">tune</span>
        </span>
        <h1 class="text-2xl font-black text-brand-navy">إعدادات الموقع والتحكم بالصفحات</h1>
      </div>
      <p class="text-xs text-slate-500 mt-1">لوحة تحكم مركزية متكاملة لتعديل محتوى الصفحات، الهوية المؤسسية، بيانات التواصل، ومحركات البحث.</p>
    </div>

    <div class="flex items-center gap-3">
      <a href="<?= \Madar\View::url() ?>" target="_blank" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors flex items-center gap-1.5 shadow-sm">
        <span class="material-symbols-outlined text-sm">open_in_new</span>
        <span>معاينة الموقع الحي</span>
      </a>
      <button type="submit" form="master-settings-form" class="px-5 py-2.5 rounded-xl bg-[#0284C7] hover:bg-[#0369A1] text-white font-bold text-xs shadow-md shadow-sky-900/20 transition-all flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">save</span>
        <span>حفظ كافة التعديلات</span>
      </button>
    </div>
  </div>

  <!-- Tab Navigation Selector (4 Clean Dedicated Hubs) -->
  <div class="bg-white p-2 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-center gap-2">
    <button type="button" onclick="switchSettingsTab('tab-identity')" id="btn-tab-identity"
            class="settings-tab-btn flex-1 min-w-[150px] py-2.5 px-4 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 bg-[#0A192F] text-white shadow-sm">
      <span class="material-symbols-outlined text-base">domain</span>
      <span>1. الهوية والبيانات المؤسسية</span>
    </button>

    <button type="button" onclick="switchSettingsTab('tab-images')" id="btn-tab-images"
            class="settings-tab-btn flex-1 min-w-[150px] py-2.5 px-4 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 text-slate-600 hover:bg-slate-100">
      <span class="material-symbols-outlined text-base">photo_library</span>
      <span>2. إدارة الشعار وصور الموقع</span>
    </button>

    <button type="button" onclick="switchSettingsTab('tab-cms')" id="btn-tab-cms"
            class="settings-tab-btn flex-1 min-w-[150px] py-2.5 px-4 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 text-slate-600 hover:bg-slate-100">
      <span class="material-symbols-outlined text-base">web</span>
      <span>3. محتوى الصفحات والواجهة (CMS)</span>
    </button>

    <button type="button" onclick="switchSettingsTab('tab-contact')" id="btn-tab-contact"
            class="settings-tab-btn flex-1 min-w-[150px] py-2.5 px-4 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 text-slate-600 hover:bg-slate-100">
      <span class="material-symbols-outlined text-base">connect_without_contact</span>
      <span>4. بيانات التواصل والحسابات</span>
    </button>

    <button type="button" onclick="switchSettingsTab('tab-seo')" id="btn-tab-seo"
            class="settings-tab-btn flex-1 min-w-[150px] py-2.5 px-4 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 text-slate-600 hover:bg-slate-100">
      <span class="material-symbols-outlined text-base">search_check</span>
      <span>5. محركات البحث (SEO) والنظام</span>
    </button>
  </div>

  <!-- Settings Main Form -->
  <form id="master-settings-form" action="<?= \Madar\View::url('admin/settings') ?>" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
    <?= \Madar\Security::csrfField() ?>

    <!-- =================================================================== -->
    <!-- TAB 1: الهوية المؤسسية والتراخيص الرسمية -->
    <!-- =================================================================== -->
    <div id="tab-identity" class="settings-tab-content space-y-6">
      <!-- Logo & Sizing Controls Card -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-5">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">الشعار الرسمي والتحكم بالحجم (Logo & Sizing)</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">يمكنك رفع شعار جديد للمؤسسة والتحكم المباشر في ارتفاع الشعار في شريط التنقل العلوي وتذييل الموقع.</p>
          </div>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">تحكم مباشر فوري</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
          <!-- Live Preview Box -->
          <div class="md:col-span-4 flex flex-col items-center justify-center p-5 bg-slate-50 rounded-2xl border border-slate-200 text-center">
            <span class="text-xs font-bold text-slate-600 mb-2.5 block">معاينة حية للشعار:</span>
            <div class="p-3 bg-white rounded-2xl border border-slate-200 shadow-sm flex items-center justify-center w-full min-h-[90px]">
              <img id="logo-preview-img" 
                   src="<?= \Madar\View::asset(\Madar\View::setting('site_logo', 'images/logo.png')) ?>" 
                   alt="معاينة الشعار" 
                   class="w-auto object-contain transition-all duration-200"
                   style="height: <?= (int)($settings['logo_height'] ?? 52) ?>px;">
            </div>
            <div class="mt-2 text-[11px] text-slate-500">
              الارتفاع المطبق: <strong id="logo-preview-px" class="text-brand-blue"><?= (int)($settings['logo_height'] ?? 52) ?>px</strong>
            </div>
          </div>

          <!-- Upload and Size Sliders -->
          <div class="md:col-span-8 space-y-4">
            <div>
              <label class="block font-bold text-slate-700 mb-1">رفع شعار جديد (PNG مفرغ أو SVG أو WebP أو JPG):</label>
              <input type="file" name="logo_file" accept=".png,.jpg,.jpeg,.webp,.svg" onchange="previewLogoFile(this)"
                     class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#1467B3] file:text-white hover:file:bg-[#0A192F] cursor-pointer">
              <p class="text-[10px] text-slate-400 mt-1">عند اختيار ملف، سيتم حفظه تلقائياً وتحديث كافة صفحات الموقع فور الضغط على حفظ التعديلات.</p>
            </div>

            <!-- Header Logo Height Slider -->
            <div class="space-y-1.5 pt-1">
              <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                <span>ارتفاع الشعار في شريط التنقل العلوي (Header Logo Height):</span>
                <span class="px-2 py-0.5 rounded-lg bg-sky-50 text-sky-700 font-mono text-[11px] border border-sky-200" id="header-logo-val"><?= (int)($settings['logo_height'] ?? 52) ?> px</span>
              </div>
              <div class="flex items-center gap-3">
                <span class="text-[11px] text-slate-400">34px</span>
                <input type="range" name="logo_height" id="logo_height_range" min="34" max="90" step="2"
                       value="<?= (int)($settings['logo_height'] ?? 52) ?>"
                       oninput="updateHeaderLogoSize(this.value)"
                       class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#1467B3]">
                <span class="text-[11px] text-slate-400">90px</span>
              </div>
            </div>

            <!-- Footer Logo Height Slider -->
            <div class="space-y-1.5 pt-1">
              <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                <span>ارتفاع الشعار في الفوتر السفلي (Footer Logo Height):</span>
                <span class="px-2 py-0.5 rounded-lg bg-slate-100 text-slate-700 font-mono text-[11px] border border-slate-200" id="footer-logo-val"><?= (int)($settings['logo_footer_height'] ?? 54) ?> px</span>
              </div>
              <div class="flex items-center gap-3">
                <span class="text-[11px] text-slate-400">36px</span>
                <input type="range" name="logo_footer_height" id="logo_footer_height_range" min="36" max="100" step="2"
                       value="<?= (int)($settings['logo_footer_height'] ?? 54) ?>"
                       oninput="document.getElementById('footer-logo-val').innerText = this.value + ' px'"
                       class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0A192F]">
                <span class="text-[11px] text-slate-400">100px</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-5">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">البيانات القانونية والاعتماد الجمركي</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">تظهر هذه المعلومات في ترويسة الموقع، التذييل، والوثائق الرسمية.</p>
          </div>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">ترخيص <?= htmlspecialchars(!empty($settings['license_number']) ? $settings['license_number'] : '4082') ?> ساري</span>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-slate-700 mb-1">اسم المؤسسة التجاري الرسمي:</label>
            <input type="text" name="site_name" value="<?= htmlspecialchars($settings['site_name'] ?? 'مؤسسة مدار الأرض للتخليص الجمركي') ?>"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">رقم رخصة التخليص الجمركي (ZATCA):</label>
            <input type="text" name="license_number" value="<?= htmlspecialchars($settings['license_number'] ?? '4082') ?>"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-brand-blue focus:outline-none focus:ring-2 focus:ring-brand-blue font-code-tracking" dir="ltr">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-slate-700 mb-1">رقم السجل التجاري (CR):</label>
            <input type="text" name="cr_number" value="<?= htmlspecialchars($settings['cr_number'] ?? '2050119842') ?>" dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:outline-none focus:ring-2 focus:ring-brand-blue">
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">الرقم الضريبي الموحد (VAT):</label>
            <input type="text" name="vat_number" value="<?= htmlspecialchars($settings['vat_number'] ?? '300182918200003') ?>" dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:outline-none focus:ring-2 focus:ring-brand-blue">
          </div>
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">شعار وهوية المؤسسة المختصرة (Tagline):</label>
          <input type="text" name="site_tagline" value="<?= htmlspecialchars($settings['site_tagline'] ?? 'تخليص جمركي موثوق وسريع لأعمال الاستيراد والتصدير عبر كافة منافذ المملكة') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-brand-blue">
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">العنوان والمقر الرئيسي:</label>
          <input type="text" name="contact_address" id="contact_address_input_tab1" oninput="if(document.getElementById('contact_address_input_tab4')) document.getElementById('contact_address_input_tab4').value = this.value" value="<?= htmlspecialchars($settings['contact_address'] ?? 'المملكة العربية السعودية، الدمام، طريق الملك عبد العزيز، برج التجارة اللوجستي - الطابق 4') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-brand-blue">
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">ساعات وأيام العمل الرسمية:</label>
          <input type="text" name="working_hours" value="<?= htmlspecialchars($settings['working_hours'] ?? 'الأحد - الخميس: 08:00 ص - 05:00 م | الميدان والموانئ: 24/7') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-brand-blue">
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">نبذة تعريفية شاملة عن المؤسسة:</label>
          <textarea name="site_description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs leading-relaxed focus:outline-none focus:ring-2 focus:ring-brand-blue"><?= htmlspecialchars(!empty($settings['site_description']) ? $settings['site_description'] : 'مؤسسة سعودية معتمدة ومتخصصة في تقديم خدمات التخليص الجمركي الشامل والنقل اللوجستي والاستشارات لكبرى الشركات في كافة موانئ ومنافذ المملكة.') ?></textarea>
        </div>
      </div>
    </div>

    <!-- =================================================================== -->
        <!-- =================================================================== -->
    <!-- TAB 2: إدارة صور الموقع والهيرو المتعدد (Site Images & Hero Slider) -->
    <!-- =================================================================== -->
    <div id="tab-images" class="settings-tab-content hidden space-y-6">
      
      <!-- Multi-Image Hero Slider Card -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-5">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">سلايدر صور الواجهة الرئيسية (Hero Multi-Image Slider)</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">يمكنك إضافة أكثر من صورة خلفية للواجهة الرئيسية، وتحديد سرعة التبديل الآلي بين الشرائح.</p>
          </div>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">سلايدر بانورامي تفاعلي</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-slate-700 mb-1">رفع وإضافة صور هيرو جديدة من جهازك (يمكن اختيار أكثر من صورة):</label>
            <input type="file" name="hero_add_slides[]" multiple accept=".png,.jpg,.jpeg,.webp"
                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#1467B3] file:text-white hover:file:bg-[#0A192F] cursor-pointer">
            <p class="text-[10px] text-slate-400 mt-1">يتم حفظ الصور وربطها بسلايدر الهيرو في الواجهة فورياً.</p>
          </div>

          <div>
            <label class="block font-bold text-slate-700 mb-1">سرعة التبديل بين صور الهيرو (بالمللي ثانية):</label>
            <select name="hero_interval" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold">
              <option value="4000" <?= ($settings['hero_interval'] ?? '') === '4000' ? 'selected' : '' ?>>سريع (كل 4 ثوانٍ)</option>
              <option value="5000" <?= ($settings['hero_interval'] ?? '5000') === '5000' ? 'selected' : '' ?>>متوازن افتراضي (كل 5 ثوانٍ)</option>
              <option value="7000" <?= ($settings['hero_interval'] ?? '') === '7000' ? 'selected' : '' ?>>هادئ سينمائي (كل 7 ثوانٍ)</option>
              <option value="10000" <?= ($settings['hero_interval'] ?? '') === '10000' ? 'selected' : '' ?>>بطيء (كل 10 ثوانٍ)</option>
            </select>
          </div>
        </div>

        <!-- Current Hero Slides Preview & Remove -->
        <?php 
          $rawSlides = $settings['hero_images'] ?? "images/hero_ship.jpg\nimages/reach_stacker.jpg\nimages/panoramic_containers.png\nimages/services/sea_air_imports.jpg";
          $currentSlides = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $rawSlides)))));
        ?>
        <div>
          <label class="block font-bold text-slate-700 mb-2">شرائح الهيرو المعروضة حالياً في الموقع (<?= count($currentSlides) ?> شرائح):</label>
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <?php foreach ($currentSlides as $sIdx => $slidePath): ?>
              <div class="relative rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 group h-28">
                <img src="<?= \Madar\View::asset($slidePath) ?>" alt="شريحة هيرو" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-2">
                  <button type="submit" name="delete_hero_slide" value="<?= htmlspecialchars($slidePath) ?>" onclick="return confirm('هل تريد حذف هذه الصورة من سلايدر الهيرو؟');" class="px-3 py-1.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white font-bold text-[10px] shadow-sm flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">delete</span>
                    <span>حذف</span>
                  </button>
                </div>
                <span class="absolute top-1.5 right-1.5 px-1.5 py-0.5 rounded-md bg-black/60 text-white text-[9px] font-bold">#<?= $sIdx + 1 ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">مسارات وروابط صور الهيرو الحالية (كل صورة في سطر):</label>
          <textarea name="hero_images" rows="3" dir="ltr"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 font-mono text-xs focus:outline-none focus:ring-2 focus:ring-brand-blue"
                    placeholder="images/hero_ship.jpg&#10;images/reach_stacker.jpg"><?= htmlspecialchars($settings['hero_images'] ?? "images/hero_ship.jpg\nimages/reach_stacker.jpg\nimages/panoramic_containers.png\nimages/services/sea_air_imports.jpg") ?></textarea>
        </div>
      </div>

      <!-- All Website Images Replacement Hub -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-5">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">إدارة واستبدال كافة صور الموقع (Website Media Replacements)</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">يمكنك تغيير كل صورة على حدة برفع صورة بديلة من جهازك، وسيتم تحديثها فوراً في موقعك.</p>
          </div>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">9 صور رئيسية</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          
          <!-- Image 1: Hero Panorama -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">1. صورة بانوراما موانئ الحاويات (الهيرو 1)</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/panoramic_containers.png') ?>" alt="بانوراما الموانئ" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_hero_panorama" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 2: Hero Ship -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">2. صورة سفينة الشحن العملاقة (الهيرو 2)</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/hero_ship.jpg') ?>" alt="سفينة الشحن" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_hero_ship" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 3: About Company -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">3. صورة قسم «عن المؤسسة»</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/about_company.jpg') ?>" alt="عن المؤسسة" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_about" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 4: Service Sea & Air -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">4. صورة خدمة التخليص البحري والجوي</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/services/sea_air_imports.jpg') ?>" alt="تخليص بحري وجوي" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_service_1" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 5: Service Land Transport -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">5. صورة خدمة النقل البري والشاحنات</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/services/land_transport.jpg') ?>" alt="نقل بري" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_service_2" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 6: Service Freezones -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">6. صورة خدمة مناطق الإيداع والترانزيت</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/services/transit_freezones.jpg') ?>" alt="مناطق الإيداع" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_service_3" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 7: Service Saber & SFDA -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">7. صورة خدمة شهادات سابر والغذاء والدواء</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/services/saber_sfda.jpg') ?>" alt="سابر والغذاء والدواء" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_service_4" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 8: Service HS Code -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">8. صورة استشارات التعريفة الجمركية (HS Code)</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/services/hs_code_consulting.jpg') ?>" alt="استشارات التعريفة" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_service_5" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 9: Port Reach Stacker -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">9. صورة ساحات الكشف ورافعات الموانئ</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/reach_stacker.jpg') ?>" alt="رافعات الموانئ" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_reach_stacker" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 10: Auth Background -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">10. خلفية بوابات الدخول (اللوجستية)</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/auth_isometric_logistics.jpg') ?>" alt="خلفية الدخول" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_auth_bg" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 11: Favicon -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">11. أيقونة المتصفح (Favicon)</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300 flex items-center justify-center">
              <img src="<?= \Madar\View::asset('images/favicon.png') ?>" alt="أيقونة المتصفح" class="w-16 h-16 object-contain">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع أيقونة بديلة (PNG):</label>
              <input type="file" name="replace_favicon" accept=".png,.ico" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 12: Commercial Invoice -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">12. عينة الفاتورة التجارية المعتمدة</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/documents/commercial_invoice.jpg') ?>" alt="الفاتورة التجارية" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_doc_invoice" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 13: Bill of Lading -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">13. عينة بوليصة الشحن (B/L)</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/documents/bill_of_lading.jpg') ?>" alt="بوليصة الشحن" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_doc_bl" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 14: Certificate of Origin -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">14. عينة شهادة المنشأ المصادقة</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/documents/certificate_of_origin.jpg') ?>" alt="شهادة المنشأ" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_doc_co" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

          <!-- Image 15: Packing List -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <span class="font-bold text-slate-800 text-xs block">15. عينة بيان التعبئة (Packing List)</span>
            <div class="h-32 rounded-xl overflow-hidden bg-slate-200 border border-slate-300">
              <img src="<?= \Madar\View::asset('images/documents/packing_list.jpg') ?>" alt="بيان التعبئة" class="w-full h-full object-cover">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">رفع صورة بديلة:</label>
              <input type="file" name="replace_doc_packing" accept=".png,.jpg,.jpeg,.webp" class="w-full text-[10px] text-slate-500 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-[#1467B3] file:text-white cursor-pointer">
            </div>
          </div>

        </div>
      </div>

    </div>

    <!-- TAB 2: محتوى صفحات الموقع والواجهة (CMS) -->
    <!-- =================================================================== -->
    <div id="tab-cms" class="settings-tab-content hidden space-y-6">
      
      <!-- Announcement Bar Setting -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">شريط الإعلان والتنبيهات العلوي للموقع</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">شريط يظهر في أعلى الموقع لتنبيه العملاء أو الإعلان عن أوقات ومستجدات المنافذ.</p>
          </div>
          <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" name="announcement_enabled" value="1" <?= ($settings['announcement_enabled'] ?? '') === '1' ? 'checked' : '' ?> class="sr-only peer">
            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0284C7]"></div>
            <span class="mr-3 text-xs font-bold text-slate-700">تفعيل الشريط</span>
          </label>
        </div>
        <div>
          <label class="block font-bold text-slate-700 mb-1">نص التنبيه أو الإعلان العلوي:</label>
          <input type="text" name="announcement_text" value="<?= htmlspecialchars($settings['announcement_text'] ?? 'نستقبل معاملاتكم عبر كافة الموانئ البحرية والجوية والبرية على مدار الساعة مع خدمة التسعير والرد المباشر.') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
        </div>
      </div>

      <!-- Hero Section Content -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider pb-3 border-b border-slate-100">واجهة الموقع الرئيسية (Hero Section)</h3>
        
        <div>
          <label class="block font-bold text-slate-700 mb-1">نص الشارة العلوية (Hero Badge):</label>
          <input type="text" name="hero_badge" value="<?= htmlspecialchars($settings['hero_badge'] ?? 'التخليص الجمركي السريع والمتكامل بالمملكة') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">العنوان الرئيسي العريض (Hero Headline):</label>
          <input type="text" name="hero_title" value="<?= htmlspecialchars($settings['hero_title'] ?? 'تخليص جمركي دقيق وسريع يضمن تدفق بضائعك دون تأخير أو غرامات') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-brand-blue">
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">النص الوصفي تحت العنوان (Hero Subtitle):</label>
          <textarea name="hero_subtitle" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs leading-relaxed focus:ring-2 focus:ring-brand-blue"><?= htmlspecialchars($settings['hero_subtitle'] ?? 'شريكك اللوجستي المعتمد عبر كافة الموانئ والمطارات والمنافذ البرية السعودية. خبرة ميدانية تتجاوز 15 عاماً تضمن لك الفسح الفوري وحماية شحناتك.') ?></textarea>
        </div>
      </div>

      <!-- Live Stats Counters -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider pb-3 border-b border-slate-100">إحصائيات الإنجاز والريادة الميدانية</h3>
        <p class="text-[11px] text-slate-500">تظهر في الصفحة الرئيسية مع عدادات متحركة احترافية.</p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <!-- Stat 1 -->
          <div class="p-4 rounded-2xl bg-sky-50/70 border border-sky-100 space-y-2">
            <span class="text-[10px] font-bold text-sky-700 uppercase">الإحصائية الأولى (الريادة):</span>
            <input type="text" name="stat_years" value="<?= htmlspecialchars($settings['stat_years'] ?? '15+') ?>" dir="ltr"
                   class="w-full px-3 py-1.5 rounded-xl bg-white border border-sky-200 text-sm font-black text-brand-navy font-code-tracking">
            <input type="text" name="stat_years_label" value="<?= htmlspecialchars($settings['stat_years_label'] ?? 'عاماً من الريادة الميدانية') ?>"
                   class="w-full px-3 py-1.5 rounded-xl bg-white border border-sky-200 text-xs text-slate-600">
          </div>

          <!-- Stat 2 -->
          <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-100 space-y-2">
            <span class="text-[10px] font-bold text-brand-blue uppercase">الإحصائية الثانية (البيانات الجمركية):</span>
            <input type="text" name="stat_declarations" value="<?= htmlspecialchars($settings['stat_declarations'] ?? '35,000+') ?>" dir="ltr"
                   class="w-full px-3 py-1.5 rounded-xl bg-white border border-blue-200 text-sm font-black text-brand-navy font-code-tracking">
            <input type="text" name="stat_declarations_label" value="<?= htmlspecialchars($settings['stat_declarations_label'] ?? 'بيان جمركي مفسوح بنجاح') ?>"
                   class="w-full px-3 py-1.5 rounded-xl bg-white border border-blue-200 text-xs text-slate-600">
          </div>

          <!-- Stat 3 -->
          <div class="p-4 rounded-2xl bg-slate-100/70 border border-slate-200 space-y-2">
            <span class="text-[10px] font-bold text-brand-navy uppercase">الإحصائية الثالثة (سرعة الفسح):</span>
            <input type="text" name="stat_clearance_hours" value="<?= htmlspecialchars($settings['stat_clearance_hours'] ?? '24-48') ?>" dir="ltr"
                   class="w-full px-3 py-1.5 rounded-xl bg-white border border-slate-300 text-sm font-black text-brand-navy font-code-tracking">
            <input type="text" name="stat_clearance_hours_label" value="<?= htmlspecialchars($settings['stat_clearance_hours_label'] ?? 'ساعة معدل الفسح القياسي') ?>"
                   class="w-full px-3 py-1.5 rounded-xl bg-white border border-slate-300 text-xs text-slate-600">
          </div>
        </div>
      </div>

      <!-- Why Choose Us Features Cards -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider pb-3 border-b border-slate-100">بطاقات المزايا التنافسية الثلاث (لماذا تختارنا)</h3>
        
        <div class="space-y-4">
          <!-- Card 1 -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-[10px] font-bold">البطاقة 01 (السماوي):</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <input type="text" name="feat1_title" value="<?= htmlspecialchars($settings['feat1_title'] ?? 'شفافية تامة بدون رسوم خفية') ?>"
                     class="sm:col-span-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-800">
              <input type="text" name="feat1_desc" value="<?= htmlspecialchars($settings['feat1_desc'] ?? 'توضيح دقيق لكافة الرسوم الجمركية والضرائب ومصاريف المناولة قبل البدء بإصدار البيان الجمركي.') ?>"
                     class="sm:col-span-2 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs text-slate-600">
            </div>
          </div>

          <!-- Card 2 -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-blue-50 text-brand-blue border border-blue-200 text-[10px] font-bold">البطاقة 02 (الأزرق الملكي):</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <input type="text" name="feat2_title" value="<?= htmlspecialchars($settings['feat2_title'] ?? 'تدقيق استباقي لتفادي الغرامات') ?>"
                     class="sm:col-span-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-800">
              <input type="text" name="feat2_desc" value="<?= htmlspecialchars($settings['feat2_desc'] ?? 'مراجعة بوالص الشحن والفواتير وشهادات المطابقة قبل وصول السفينة لتفادي أرضيات الموانئ وغرامات التأخير.') ?>"
                     class="sm:col-span-2 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs text-slate-600">
            </div>
          </div>

          <!-- Card 3 -->
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-800 border border-slate-300 text-[10px] font-bold">البطاقة 03 (الكحلي الغامق):</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <input type="text" name="feat3_title" value="<?= htmlspecialchars($settings['feat3_title'] ?? 'إخطارات ومتابعة لحظية (WhatsApp & SMS)') ?>"
                     class="sm:col-span-1 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-800">
              <input type="text" name="feat3_desc" value="<?= htmlspecialchars($settings['feat3_desc'] ?? 'تنبيهات فورية في كل مرحلة جمركية من لحظة وصول إذن التسليم الملاحي حتى خروج الشاحنة من البوابة.') ?>"
                     class="sm:col-span-2 px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs text-slate-600">
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- =================================================================== -->
    <!-- TAB 3: بيانات التواصل وقنوات التواصل الاجتماعي -->
    <!-- =================================================================== -->
    <div id="tab-contact" class="settings-tab-content hidden space-y-6">
      
      <!-- Direct Contact Numbers -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider pb-3 border-b border-slate-100">أرقام الاتصال المباشرة وخدمة العملاء</h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block font-bold text-slate-700 mb-1">الهاتف الموحد الرسمي:</label>
            <input type="text" name="contact_phone" value="<?= htmlspecialchars($settings['contact_phone'] ?? '+966 13 833 0000') ?>" dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:ring-2 focus:ring-brand-blue">
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">رقم الجوال الميداني:</label>
            <input type="text" name="contact_mobile" value="<?= htmlspecialchars($settings['contact_mobile'] ?? '0555555555') ?>" dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:ring-2 focus:ring-brand-blue">
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">رقم الواتساب الرسمي (بدون + أو فراغات):</label>
            <input type="text" name="contact_whatsapp" value="<?= htmlspecialchars($settings['contact_whatsapp'] ?? '966555555555') ?>" dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking font-bold text-[#0284C7] focus:ring-2 focus:ring-brand-blue">
          </div>
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">البريد الإلكتروني المعتمد للمراسلات:</label>
          <input type="email" name="contact_email" value="<?= htmlspecialchars($settings['contact_email'] ?? 'info@madar-alard.sa') ?>" dir="ltr"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:ring-2 focus:ring-brand-blue">
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">العنوان والمقر المعتمد (يظهر في تذييل الموقع والصفحات):</label>
          <input type="text" id="contact_address_input_tab4" oninput="if(document.getElementById('contact_address_input_tab1')) document.getElementById('contact_address_input_tab1').value = this.value" value="<?= htmlspecialchars($settings['contact_address'] ?? 'المملكة العربية السعودية، الدمام، طريق الملك عبد العزيز، برج التجارة اللوجستي - الطابق 4') ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-brand-blue">
        </div>
      </div>

      <!-- Social Media Channels -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">حسابات التواصل الاجتماعي الرسمية</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">الحسابات التي تترك فارغة يتم إخفاؤها تلقائياً من تذييل الموقع.</p>
          </div>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 border border-sky-200">أيقونات تفاعلية</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- WhatsApp -->
          <div>
            <label class="block font-bold text-slate-700 mb-1">رابط محادثة واتساب:</label>
            <input type="url" name="social_whatsapp" value="<?= htmlspecialchars($settings['social_whatsapp'] ?? '') ?>" placeholder="https://wa.me/9665..." dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
          </div>

          <!-- LinkedIn -->
          <div>
            <label class="block font-bold text-slate-700 mb-1">رابط حساب لينكد إن (LinkedIn):</label>
            <input type="url" name="social_linkedin" value="<?= htmlspecialchars($settings['social_linkedin'] ?? 'https://linkedin.com/company/madar-alard') ?>" placeholder="https://linkedin.com/company/..." dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
          </div>

          <!-- X / Twitter -->
          <div>
            <label class="block font-bold text-slate-700 mb-1">رابط حساب إكس (X / تويتر):</label>
            <input type="url" name="social_x" value="<?= htmlspecialchars($settings['social_x'] ?? 'https://x.com/madar_alard') ?>" placeholder="https://x.com/..." dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
          </div>

          <!-- Instagram -->
          <div>
            <label class="block font-bold text-slate-700 mb-1">رابط حساب إنستغرام (Instagram):</label>
            <input type="url" name="social_instagram" value="<?= htmlspecialchars($settings['social_instagram'] ?? 'https://instagram.com/madar_alard') ?>" placeholder="https://instagram.com/..." dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
          </div>

          <!-- Facebook -->
          <div>
            <label class="block font-bold text-slate-700 mb-1">رابط صفحة فيسبوك (Facebook):</label>
            <input type="url" name="social_facebook" value="<?= htmlspecialchars($settings['social_facebook'] ?? '') ?>" placeholder="https://facebook.com/..." dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
          </div>

          <!-- YouTube -->
          <div>
            <label class="block font-bold text-slate-700 mb-1">رابط قناة يوتيوب (YouTube):</label>
            <input type="url" name="social_youtube" value="<?= htmlspecialchars($settings['social_youtube'] ?? '') ?>" placeholder="https://youtube.com/@..." dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
          </div>

          <!-- TikTok -->
          <div>
            <label class="block font-bold text-slate-700 mb-1">رابط حساب تيك توك (TikTok):</label>
            <input type="url" name="social_tiktok" value="<?= htmlspecialchars($settings['social_tiktok'] ?? '') ?>" placeholder="https://tiktok.com/@..." dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
          </div>

          <!-- Telegram -->
          <div>
            <label class="block font-bold text-slate-700 mb-1">رابط قناة تيليجرام (Telegram):</label>
            <input type="url" name="social_telegram" value="<?= htmlspecialchars($settings['social_telegram'] ?? '') ?>" placeholder="https://t.me/..." dir="ltr"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
          </div>
        </div>
      </div>

      <!-- Google Maps Interactive Control Card -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-5">
        <div class="pb-3 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-sky-100 text-[#0284C7] flex items-center justify-center font-bold shadow-sm">
              <span class="material-symbols-outlined text-lg">map</span>
            </span>
            <div>
              <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">خريطة جوجل ماب التفاعلية (Google Maps Settings)</h3>
              <p class="text-[11px] text-slate-500 mt-0.5">التحكم في خريطة الموقع التفاعلية، وتحديد المقر والمنافذ التشغيلية مع المعاينة الفورية.</p>
            </div>
          </div>
          
          <div class="flex items-center gap-2">
            <label class="text-[11px] font-bold text-slate-600">حالة الخريطة بالموقع:</label>
            <select name="google_map_enabled" class="px-3 py-1.5 rounded-xl border border-slate-300 bg-slate-50 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-brand-blue">
              <option value="1" <?= ($settings['google_map_enabled'] ?? '1') === '1' ? 'selected' : '' ?>>مفعلة وتظهر في الموقع الحي</option>
              <option value="0" <?= ($settings['google_map_enabled'] ?? '1') === '0' ? 'selected' : '' ?>>معطلة ومخفية</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-slate-700 mb-1">عنوان الموقع الظاهر فوق الخريطة (Title):</label>
            <input type="text" name="google_map_title" id="map-input-title"
                   value="<?= htmlspecialchars($settings['google_map_title'] ?? 'المقر الميداني الرئيسي - ميناء الملك عبد العزيز بالدمام') ?>"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          </div>
          <div>
            <label class="block font-bold text-slate-700 mb-1">العنوان التفصيلي للمقر (Address Description):</label>
            <input type="text" name="google_map_address" id="map-input-address"
                   value="<?= htmlspecialchars($settings['google_map_address'] ?? 'بوابة الميناء الرئيسية، طريق الملك فيصل، الدمام، المملكة العربية السعودية') ?>"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between mb-1">
            <label class="block font-bold text-slate-700">رابط تضمين خريطة جوجل أو كود التضمين (Embed URL / Iframe / Location):</label>
            <span class="text-[11px] text-slate-400">يقبل رابط iframe كامل أو رابط embed أو اسم الموقع</span>
          </div>
          <textarea name="google_map_embed" id="map-input-embed" rows="2" dir="ltr"
                    oninput="updateMapPreview(this.value)"
                    placeholder="https://maps.google.com/maps?q=...&output=embed"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-blue leading-relaxed"><?= htmlspecialchars($settings['google_map_embed'] ?? 'https://maps.google.com/maps?q=King+Abdulaziz+Port+Dammam+Saudi+Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed') ?></textarea>
        </div>

        <!-- Quick Presets -->
        <div class="pt-2 border-t border-slate-100">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-sm text-[#0284C7]">near_me</span>
              <span>تحديد سريع للمنافذ والموانئ الرئيسية (بنقرة واحدة):</span>
            </span>
            <span class="text-[11px] text-slate-400">انقر لتعيين الإحداثيات والخريطة آلياً</span>
          </div>
          
          <div class="flex flex-wrap items-center gap-2">
            <!-- Official Verified Office Location -->
            <button type="button" onclick="setMapPreset('مكتب مدار الأرض للتخليص الجمركي (المقر الرئيسي)', 'المقر الرئيسي - مكتب مدار الأرض للتخليص الجمركي', 'الدمام، طريق الملك عبد العزيز، المنطقة الشرقية، المملكة العربية السعودية', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3432.7639380963824!2d50.1009086!3d26.445825299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e49fc77d442e385%3A0xad5aa80bedacf286!2z2YXZg9iq2Kgg2YXYr9in2LEg2KfZhNin2LHYtiDZhNmE2KrYrtmE2YrYtSDYp9mE2KzZhdix2YPZig!5e1!3m2!1sar!2ssa!4v1796047937501!5m2!1sar!2ssa')"
                    class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs border border-emerald-300 transition-colors flex items-center gap-1 shadow-sm">
              <span class="material-symbols-outlined text-sm text-emerald-600">verified</span>
              <span>مقر المكتب الرئيسي (مكتب مدار الأرض)</span>
            </button>

            <button type="button" onclick="setMapPreset('ميناء الملك عبد العزيز بالدمام', 'المقر الميداني - ميناء الملك عبد العزيز بالدمام', 'طريق الملك فيصل، بوابة الميناء، الدمام', 'https://maps.google.com/maps?q=King+Abdulaziz+Port+Dammam+Saudi+Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed')"
                    class="px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-[#0284C7] font-bold text-xs border border-sky-200 transition-colors flex items-center gap-1">
              <span>ميناء الدمام</span>
            </button>

            <button type="button" onclick="setMapPreset('ميناء جدة الإسلامي', 'المكتب الميداني - ميناء جدة الإسلامي', 'طريق الميناء، محطة بوابة البحر الأحمر، جدة', 'https://maps.google.com/maps?q=Jeddah+Islamic+Port+Saudi+Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed')"
                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition-colors flex items-center gap-1">
              <span>ميناء جدة الإسلامي</span>
            </button>

            <button type="button" onclick="setMapPreset('مطار الملك خالد الدولي بالرياض', 'المكتب الميداني - قرية الشحن الجوي بالرياض', 'قرية الشحن الجوي، مطار الملك خالد، الرياض', 'https://maps.google.com/maps?q=King+Khalid+International+Airport+Cargo+Village+Riyadh&t=&z=14&ie=UTF8&iwloc=&output=embed')"
                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition-colors flex items-center gap-1">
              <span>مطار الملك خالد (الرياض)</span>
            </button>

            <button type="button" onclick="setMapPreset('جمرك جسر الملك فهد', 'المكتب الميداني - جمرك جسر الملك فهد', 'منطقة التخليص الجمركي للشاحنات، جسر الملك فهد، الخبر', 'https://maps.google.com/maps?q=King+Fahd+Causeway+Customs+Saudi+Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed')"
                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition-colors flex items-center gap-1">
              <span>جمرك جسر الملك فهد</span>
            </button>

            <button type="button" onclick="setMapPreset('برج التجارة بالدمام (الإدارة العامة)', 'المقر الإداري الرئيسي - الدمام', 'طريق الملك عبد العزيز، حي الشاطئ، الدمام', 'https://maps.google.com/maps?q=King+Abdulaziz+Road+Dammam+Saudi+Arabia&t=&z=14&ie=UTF8&iwloc=&output=embed')"
                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition-colors flex items-center gap-1">
              <span>المقر الإداري (الدمام)</span>
            </button>
          </div>
        </div>

        <!-- Live Map Preview Inside Admin Panel -->
        <div class="pt-2 border-t border-slate-100">
          <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-sm text-emerald-600">visibility</span>
              <span>معاينة خريطة جوجل التفاعلية المباشرة:</span>
            </span>
            <span class="text-[11px] text-slate-400">يمكنك التكبير/التصغير والتحريك داخل الخريطة للتأكد من الدقة</span>
          </div>

          <div class="relative w-full h-64 sm:h-80 rounded-2xl overflow-hidden border border-slate-300 shadow-inner bg-slate-100">
            <iframe id="admin-map-preview-frame"
                    src="<?= htmlspecialchars(\Madar\View::googleMapEmbedUrl()) ?>"
                    class="w-full h-full border-0"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>

      <script>
        function setMapPreset(name, title, addr, embedUrl) {
          const titleEl = document.getElementById('map-input-title');
          const addrEl = document.getElementById('map-input-address');
          const embedEl = document.getElementById('map-input-embed');
          if (titleEl) titleEl.value = title;
          if (addrEl) addrEl.value = addr;
          if (embedEl) embedEl.value = embedUrl;
          updateMapPreview(embedUrl);
        }

        function updateMapPreview(val) {
          const frame = document.getElementById('admin-map-preview-frame');
          if (!frame) return;
          let cleanUrl = (val || '').trim();
          if (cleanUrl.includes('<iframe')) {
            const match = cleanUrl.match(/src=["']([^"']+)["']/i);
            if (match && match[1]) cleanUrl = match[1];
          }
          if (cleanUrl && !cleanUrl.startsWith('http')) {
            cleanUrl = 'https://maps.google.com/maps?q=' + encodeURIComponent(cleanUrl) + '&t=&z=14&ie=UTF8&iwloc=&output=embed';
          }
          if (cleanUrl) {
            frame.src = cleanUrl;
          }
        }
      </script>

    </div>

    <!-- =================================================================== -->
    <!-- TAB 4: محركات البحث (SEO) وخيارات النظام -->
    <!-- =================================================================== -->
    <div id="tab-seo" class="settings-tab-content hidden space-y-6">
      
      <!-- SEO Meta Tags -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
          <div>
            <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">تهيئة محركات البحث (SEO & Meta Tags)</h3>
            <p class="text-[11px] text-slate-500 mt-0.5">تحسين تصدر الموقع في نتائج بحث جوجل للكلمات المفتاحية السعودية الأكثر طلباً.</p>
          </div>
          <div class="flex items-center gap-2">
            <a href="<?= \Madar\View::url('sitemap.xml') ?>" target="_blank" class="px-3 py-1.5 rounded-xl bg-sky-50 text-sky-700 hover:bg-sky-100 text-xs font-bold border border-sky-200 flex items-center gap-1 transition-colors">
              <span class="material-symbols-outlined text-sm">account_tree</span>
              <span>خريطة الموقع XML</span>
            </a>
            <a href="<?= \Madar\View::url('robots.txt') ?>" target="_blank" class="px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold border border-slate-200 flex items-center gap-1 transition-colors">
              <span class="material-symbols-outlined text-sm">smart_toy</span>
              <span>ملف Robots.txt</span>
            </a>
          </div>
        </div>
        
        <?php $licSetting = htmlspecialchars(!empty($settings['license_number']) ? $settings['license_number'] : '4082'); ?>
        <div>
          <label class="block font-bold text-slate-700 mb-1">عنوان الموقع الرئيسي في جوجل (Meta Title):</label>
          <input type="text" name="meta_title" value="<?= htmlspecialchars($settings['meta_title'] ?? "مؤسسة مدار الأرض للتخليص الجمركي | رخصة معتمدة {$licSetting}") ?>"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-brand-blue">
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">وصف الميتا لمحركات البحث (Meta Description):</label>
          <textarea name="meta_description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs leading-relaxed focus:ring-2 focus:ring-brand-blue"><?= htmlspecialchars($settings['meta_description'] ?? "مؤسسة مدار الأرض للتخليص الجمركي رخصة {$licSetting}. خدمات فسح فوري للشحنات البحرية والجوية والبرية بميناء الدمام، جدة، ومطار الرياض مع تجنب غرامات الأرضيات وشهادات سابر.") ?></textarea>
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">الكلمات المفتاحية المستهدفة (Meta Keywords):</label>
          <textarea name="meta_keywords" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs leading-relaxed focus:ring-2 focus:ring-brand-blue"><?= htmlspecialchars($settings['meta_keywords'] ?? "تخليص جمركي, مخلص جمركي معتمد, تخليص جمركي ميناء الملك عبدالعزيز بالدمام, تخليص جمركي الدمام, تخليص جمركي ميناء جدة الإسلامي, تخليص جمركي مطار الملك خالد الرياض, تخليص جمركي جسر الملك فهد, مكتب تخليص جمركي, شركة تخليص جمركي السعودية, تفويض منصة فسح, شهادات سابر SABER, فسح هيئة الغذاء والدواء SFDA, تصنيف بنود التعريفة HS Code, تفادي غرامات الأرضيات بالموانئ, رخصة تخليص جمركي {$licSetting}, خدمات لوجستية واستيراد وتصدير") ?></textarea>
          <p class="text-[11px] text-slate-400 mt-1">افصل بين الكلمات بفاصلة (,). تم تضمين أهم الكلمات اللوجستية السعودية عالية البحث مسبقاً.</p>
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">رمز التحقق من ملكية الموقع في Google Search Console (HTML Tag Content):</label>
          <input type="text" name="google_site_verification" dir="ltr"
                 value="<?= htmlspecialchars($settings['google_site_verification'] ?? '') ?>"
                 placeholder="e.g. 4v1796047937501_aBcDeFgHiJkLmNoPqRsTuVwXyZ"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:ring-2 focus:ring-brand-blue">
          <p class="text-[11px] text-slate-400 mt-1">إذا أردت ربط الموقع مع Google Search Console لتسريع الأرشفة، الصق فقط قيمة content هنا.</p>
        </div>
      </div>

      <!-- System & Storage Settings -->
      <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider pb-3 border-b border-slate-100">إعدادات النظام والأمان</h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-slate-700 mb-1">الحد الأقصى لرفع الملفات (ميجابايت):</label>
            <input type="number" name="max_upload_size_mb" value="<?= htmlspecialchars($settings['max_upload_size_mb'] ?? '10') ?>" min="1" max="50"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs">
          </div>

          <div>
            <label class="block font-bold text-slate-700 mb-1">مزود الرسائل (SMS Driver):</label>
            <select name="sms_driver" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold">
              <option value="mock" <?= ($settings['sms_driver'] ?? 'mock') === 'mock' ? 'selected' : '' ?>>وضع المحاكاة المباشر السلس (بدون تكاليف SMS)</option>
              <option value="unifonic" <?= ($settings['sms_driver'] ?? '') === 'unifonic' ? 'selected' : '' ?>>بوابة Unifonic</option>
              <option value="taqnyat" <?= ($settings['sms_driver'] ?? '') === 'taqnyat' ? 'selected' : '' ?>>بوابة Taqnyat</option>
            </select>
          </div>
        </div>
      </div>

    </div>

    <!-- Bottom Floating Save Bar -->
    <div class="sticky bottom-4 z-20 bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-slate-200 shadow-xl flex items-center justify-between">
      <div class="flex items-center gap-2 text-xs text-slate-500">
        <span class="w-2 h-2 rounded-full bg-sky-500"></span>
        <span>كافة التعديلات تحفظ وتظهر فوراً على الموقع والصفحات بدون الحاجة لإعادة التشغيل.</span>
      </div>
      <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0284C7] hover:bg-[#0369A1] text-white font-bold text-xs shadow-md shadow-sky-900/20 transition-all flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">save</span>
        <span>حفظ التعديلات الآن</span>
      </button>
    </div>

  </form>
<script>
function updateHeaderLogoSize(val) {
  document.getElementById('header-logo-val').innerText = val + ' px';
  document.getElementById('logo-preview-px').innerText = val + 'px';
  document.getElementById('logo-preview-img').style.height = val + 'px';
}

function previewLogoFile(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('logo-preview-img').src = e.target.result;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
</div>

<!-- Tab Switching Script -->
<script>
function switchSettingsTab(tabId) {
  // Hide all tab contents
  document.querySelectorAll('.settings-tab-content').forEach(el => {
    el.classList.add('hidden');
  });

  // Reset all button styles
  document.querySelectorAll('.settings-tab-btn').forEach(btn => {
    btn.classList.remove('bg-[#0A192F]', 'text-white', 'shadow-sm');
    btn.classList.add('text-slate-600', 'hover:bg-slate-100');
  });

  // Show active tab content
  const activeContent = document.getElementById(tabId);
  if (activeContent) {
    activeContent.classList.remove('hidden');
  }

  // Set active button style
  const activeBtn = document.getElementById('btn-' + tabId);
  if (activeBtn) {
    activeBtn.classList.remove('text-slate-600', 'hover:bg-slate-100');
    activeBtn.classList.add('bg-[#0A192F]', 'text-white', 'shadow-sm');
  }
}
</script>
