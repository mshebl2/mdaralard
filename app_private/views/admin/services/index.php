<!-- Top Action Bar -->
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
  <div>
    <h1 class="text-2xl font-black text-brand-navy flex items-center gap-2">
      <span class="material-symbols-outlined text-brand-blue text-3xl">category</span>
      <span>إدارة الخدمات الجمركية واللوجستية</span>
    </h1>
    <p class="text-xs text-slate-500 mt-1">
      التحكم الكامل في بطاقات الخدمات المعروضة بالصفحة الرئيسية وصفحة الخدمات، وتعديل نصوصها وصورها مباشرة من جهازك.
    </p>
  </div>
  <div class="flex items-center gap-2.5">
    <form action="<?= \Madar\View::url('admin/services/seed-defaults') ?>" method="POST" class="inline" onsubmit="return confirm('هل ترغب في مزامنة واستعادة الخدمات اللوجستية الـ 5 الافتراضية؟');">
      <?= \Madar\Security::csrfField() ?>
      <button type="submit" class="px-3.5 py-2.5 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center gap-1.5 border border-slate-300">
        <span class="material-symbols-outlined text-sm text-[#0284C7]">sync</span>
        <span>استعادة الخدمات الـ 5 الافتراضية</span>
      </button>
    </form>
    <button type="button" onclick="openServiceModal()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold text-xs shadow-md shadow-sky-500/20 transition-all transform hover:-translate-y-0.5">
      <span class="material-symbols-outlined text-base">add_circle</span>
      <span>إضافة خدمة جديدة +</span>
    </button>
  </div>
</div>

<?php if (!empty($_SESSION['success'])): ?>
  <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between">
    <div class="flex items-center gap-2">
      <span class="material-symbols-outlined text-emerald-600 text-lg">check_circle</span>
      <span><?= htmlspecialchars($_SESSION['success']) ?></span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
  </div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
  <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center justify-between">
    <div class="flex items-center gap-2">
      <span class="material-symbols-outlined text-rose-600 text-lg">error</span>
      <span><?= htmlspecialchars($_SESSION['error']) ?></span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
  </div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Services Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  <?php if (!empty($services)): ?>
    <?php foreach ($services as $srv): ?>
      <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group">
        <!-- Service Image & Badges -->
        <div class="relative h-44 overflow-hidden bg-slate-100">
          <img src="<?= \Madar\View::asset($srv['image_url'] ?: 'images/services/sea_air_imports.jpg') ?>" 
               alt="<?= htmlspecialchars($srv['title_ar']) ?>" 
               class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
          
          <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-black/20"></div>

          <!-- Top Status and Sort Order -->
          <div class="absolute top-3 right-3 flex items-center gap-1.5">
            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= $srv['is_active'] ? 'bg-emerald-500 text-white shadow-sm' : 'bg-rose-500 text-white' ?>">
              <?= $srv['is_active'] ? 'نشط بالواجهة' : 'معطل' ?>
            </span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/80 backdrop-blur-md text-slate-800 border border-white/60">
              ترتيب: <?= (int)$srv['sort_order'] ?>
            </span>
          </div>

          <!-- Tag on Image Bottom -->
          <div class="absolute bottom-3 right-3 left-3 flex items-center justify-between text-white text-xs">
            <span class="px-2.5 py-1 rounded-full bg-[#1467B3]/90 backdrop-blur-md text-white font-bold text-[10px] border border-white/20">
              <?= htmlspecialchars($srv['tag_ar'] ?: 'خدمة جمركية') ?>
            </span>
            <?php if (!empty($srv['badge_text'])): ?>
              <span class="px-2 py-0.5 rounded-full bg-white/20 backdrop-blur-md text-sky-200 font-bold text-[10px]">
                <?= htmlspecialchars($srv['badge_text']) ?>
              </span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Service Content -->
        <div class="p-5 flex-grow space-y-2.5">
          <h3 class="text-base font-extrabold text-brand-navy group-hover:text-brand-blue transition-colors leading-snug">
            <?= htmlspecialchars($srv['title_ar']) ?>
          </h3>
          <?php if (!empty($srv['title_en'])): ?>
            <div class="text-[11px] text-slate-400 font-semibold" dir="ltr">
              <?= htmlspecialchars($srv['title_en']) ?>
            </div>
          <?php endif; ?>
          <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
            <?= htmlspecialchars($srv['short_desc_ar']) ?>
          </p>
        </div>

        <!-- Action Footer -->
        <div class="p-4 pt-3 border-t border-slate-100 bg-slate-50/60 flex items-center justify-between text-xs">
          <!-- Toggle Visibility -->
          <form method="POST" action="<?= \Madar\View::url('admin/services/' . $srv['id'] . '/toggle') ?>" class="inline">
            <?= \Madar\Security::csrfField() ?>
            <button type="submit" class="inline-flex items-center gap-1 font-bold text-[11px] <?= $srv['is_active'] ? 'text-amber-600 hover:text-amber-700' : 'text-emerald-600 hover:text-emerald-700' ?>">
              <span class="material-symbols-outlined text-sm"><?= $srv['is_active'] ? 'visibility_off' : 'visibility' ?></span>
              <span><?= $srv['is_active'] ? 'تعطيل' : 'تفعيل' ?></span>
            </button>
          </form>

          <div class="flex items-center gap-2">
            <!-- Edit Button -->
            <button type="button" 
                    onclick='editService(<?= json_encode($srv, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                    class="px-3 py-1.5 rounded-full bg-white border border-slate-300 hover:border-brand-blue hover:text-brand-blue text-slate-700 font-bold text-[11px] transition-all flex items-center gap-1 shadow-sm">
              <span class="material-symbols-outlined text-sm">edit</span>
              <span>تعديل</span>
            </button>

            <!-- Delete Button -->
            <form method="POST" action="<?= \Madar\View::url('admin/services/' . $srv['id'] . '/delete') ?>" onsubmit="return confirm('هل أنت متأكد من حذف هذه الخدمة نهائياً؟');" class="inline">
              <?= \Madar\Security::csrfField() ?>
              <button type="submit" class="w-7 h-7 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-colors" title="حذف الخدمة">
                <span class="material-symbols-outlined text-sm">delete</span>
              </button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="col-span-full p-12 text-center bg-white rounded-3xl border border-slate-200 space-y-4">
      <div class="w-16 h-16 rounded-full bg-sky-50 text-[#0284C7] mx-auto flex items-center justify-center">
        <span class="material-symbols-outlined text-3xl">category</span>
      </div>
      <div>
        <h3 class="text-base font-bold text-slate-800">لا توجد خدمات مسجلة حالياً في قاعدة البيانات</h3>
        <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">يمكنك إضافة خدمة جديدة مخصصة أو استعادة الخدمات اللوجستية الخمس المعتمدة بضغطة زر واحدة.</p>
      </div>
      <form action="<?= \Madar\View::url('admin/services/seed-defaults') ?>" method="POST" class="inline-block">
        <?= \Madar\Security::csrfField() ?>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md transition-all flex items-center gap-2">
          <span class="material-symbols-outlined text-sm">download</span>
          <span>استعادة الخدمات الخمس المعتمدة الآن</span>
        </button>
      </form>
    </div>
  <?php endif; ?>
</div>

<!-- Modal: Add / Edit Service -->
<div id="service-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm hidden">
  <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto p-6 sm:p-8 shadow-2xl border border-slate-200 relative">
    
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-brand-blue text-2xl">design_services</span>
        <h3 id="modal-title" class="text-lg font-black text-brand-navy">إضافة خدمة جمركية جديدة</h3>
      </div>
      <button type="button" onclick="closeServiceModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
        <span class="material-symbols-outlined text-lg">close</span>
      </button>
    </div>

    <form id="service-form" method="POST" action="<?= \Madar\View::url('admin/services') ?>" enctype="multipart/form-data" class="space-y-4 text-xs font-bold text-slate-700">
      <?= \Madar\Security::csrfField() ?>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Title AR -->
        <div>
          <label class="block mb-1.5 text-slate-800">مسمى الخدمة (بالعربية) <span class="text-rose-500">*</span></label>
          <input type="text" name="title_ar" id="f-title-ar" required placeholder="مثال: تخليص الواردات البحرية والجوية" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue text-xs">
        </div>

        <!-- Title EN -->
        <div>
          <label class="block mb-1.5 text-slate-800">مسمى الخدمة (بالإنجليزية)</label>
          <input type="text" name="title_en" id="f-title-en" placeholder="Sea & Air Imports Clearance" dir="ltr" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue text-xs">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Tag AR -->
        <div>
          <label class="block mb-1.5 text-slate-800">التصنيف / الشارة</label>
          <input type="text" name="tag_ar" id="f-tag-ar" placeholder="موانئ ومطارات" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue text-xs">
        </div>

        <!-- Badge Text -->
        <div>
          <label class="block mb-1.5 text-slate-800">نص التمييز الإضافي</label>
          <input type="text" name="badge_text" id="f-badge" placeholder="24-48 ساعة" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue text-xs">
        </div>

        <!-- Sort Order -->
        <div>
          <label class="block mb-1.5 text-slate-800">الترتيب الرقمي</label>
          <input type="number" name="sort_order" id="f-sort" value="1" min="0" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue text-xs">
        </div>
      </div>

      <!-- Slug -->
      <div>
        <label class="block mb-1.5 text-slate-800">الرابط الدائم (Slug)</label>
        <input type="text" name="slug" id="f-slug" placeholder="sea-air-imports" dir="ltr" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue text-xs">
        <span class="text-[10px] text-slate-400 mt-0.5 block">اتركه فارغاً ليتم توليده تلقائياً من اسم الخدمة.</span>
      </div>

      <!-- Short Description AR -->
      <div>
        <label class="block mb-1.5 text-slate-800">الوصف المختصر (للبطاقة في الموقع) <span class="text-rose-500">*</span></label>
        <textarea name="short_desc_ar" id="f-desc-ar" rows="3" required placeholder="نبذة توضيحية عن الخدمة وما تقدمه للعميل..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue text-xs leading-relaxed"></textarea>
      </div>

      <!-- Short Description EN -->
      <div>
        <label class="block mb-1.5 text-slate-800">الوصف المختصر (بالإنجليزية)</label>
        <textarea name="short_desc_en" id="f-desc-en" rows="2" dir="ltr" placeholder="Short description in English..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-brand-blue focus:ring-1 focus:ring-brand-blue text-xs leading-relaxed"></textarea>
      </div>

      <!-- Image Upload from Device -->
      <div class="p-4 rounded-2xl bg-sky-50/60 border border-sky-100 space-y-3">
        <label class="block text-xs font-bold text-slate-800">
          <span class="material-symbols-outlined text-sm align-middle text-[#1467B3]">add_photo_alternate</span>
          <span>صورة الخدمة (رفع مباشر من جهازك):</span>
        </label>
        <div class="flex items-center gap-4">
          <div id="image-preview-box" class="w-20 h-20 rounded-xl overflow-hidden bg-slate-200 border border-slate-300 shrink-0">
            <img id="image-preview" src="<?= \Madar\View::asset('images/services/sea_air_imports.jpg') ?>" alt="معاينة" class="w-full h-full object-cover">
          </div>
          <div class="flex-grow space-y-1">
            <input type="file" name="image_file" id="f-image-file" accept=".png,.jpg,.jpeg,.webp" onchange="previewServiceImage(this)" class="w-full text-xs text-slate-500 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#1467B3] file:text-white hover:file:bg-[#0A192F] cursor-pointer">
            <span class="text-[10px] text-slate-500 block">الصيغ المدعومة: JPG, PNG, WEBP (حجم أقصى 5 ميجابايت).</span>
          </div>
        </div>
      </div>

      <!-- Active Status Checkbox -->
      <div class="flex items-center gap-2 pt-2">
        <input type="checkbox" name="is_active" id="f-active" value="1" checked class="w-4 h-4 rounded text-brand-blue focus:ring-brand-blue">
        <label for="f-active" class="cursor-pointer text-slate-800">تفعيل ظهور الخدمة فوراً بالواجهة الرئيسية وصفحة الخدمات</label>
      </div>

      <!-- Modal Action Buttons -->
      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <button type="button" onclick="closeServiceModal()" class="px-5 py-2.5 rounded-full border border-slate-300 text-slate-600 font-bold hover:bg-slate-100 transition-colors">إلغاء</button>
        <button type="submit" id="btn-submit-service" class="px-7 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold shadow-md shadow-sky-500/20 transition-all">حفظ الخدمة</button>
      </div>
    </form>
  </div>
</div>

<script>
function openServiceModal() {
  document.getElementById('modal-title').textContent = 'إضافة خدمة جمركية جديدة';
  document.getElementById('service-form').action = '<?= \Madar\View::url('admin/services') ?>';
  document.getElementById('f-title-ar').value = '';
  document.getElementById('f-title-en').value = '';
  document.getElementById('f-slug').value = '';
  document.getElementById('f-tag-ar').value = 'خدمات جمركية';
  document.getElementById('f-badge').value = '';
  document.getElementById('f-sort').value = '1';
  document.getElementById('f-desc-ar').value = '';
  document.getElementById('f-desc-en').value = '';
  document.getElementById('f-active').checked = true;
  document.getElementById('f-image-file').value = '';
  document.getElementById('image-preview').src = '<?= \Madar\View::asset('images/services/sea_air_imports.jpg') ?>';
  document.getElementById('btn-submit-service').textContent = 'إضافة الخدمة';
  document.getElementById('service-modal').classList.remove('hidden');
}

function editService(srv) {
  document.getElementById('modal-title').textContent = 'تعديل الخدمة: ' + srv.title_ar;
  document.getElementById('service-form').action = '<?= \Madar\View::url('admin/services/') ?>' + srv.id + '/update';
  document.getElementById('f-title-ar').value = srv.title_ar || '';
  document.getElementById('f-title-en').value = srv.title_en || '';
  document.getElementById('f-slug').value = srv.slug || '';
  document.getElementById('f-tag-ar').value = srv.tag_ar || '';
  document.getElementById('f-badge').value = srv.badge_text || '';
  document.getElementById('f-sort').value = srv.sort_order || '0';
  document.getElementById('f-desc-ar').value = srv.short_desc_ar || '';
  document.getElementById('f-desc-en').value = srv.short_desc_en || '';
  document.getElementById('f-active').checked = (parseInt(srv.is_active) === 1);
  document.getElementById('f-image-file').value = '';
  if (srv.image_url) {
    document.getElementById('image-preview').src = '<?= \Madar\View::url('assets/') ?>' + srv.image_url.replace(/^\/?(assets\/)?/, '');
  }
  document.getElementById('btn-submit-service').textContent = 'تحديث وحفظ التعديلات';
  document.getElementById('service-modal').classList.remove('hidden');
}

function closeServiceModal() {
  document.getElementById('service-modal').classList.add('hidden');
}

function previewServiceImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      document.getElementById('image-preview').src = e.target.result;
    }
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
