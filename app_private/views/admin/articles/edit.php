<!-- BEGIN: Admin Article Create / Edit Page -->
<div class="max-w-4xl mx-auto space-y-6">
  
  <div class="flex items-center justify-between pb-4 border-b border-slate-200">
    <div class="space-y-1">
      <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
        <a href="<?= \Madar\View::url('admin/articles') ?>" class="hover:text-brand-blue">&larr; العودة لقائمة المقالات</a>
      </div>
      <h1 class="text-2xl font-black text-brand-navy">
        <?= $article ? 'تعديل المقال' : 'كتابة مقال أو دليل جمركي جديد' ?>
      </h1>
    </div>
  </div>

  <form action="<?= $article ? \Madar\View::url("admin/articles/{$article['id']}/update") : \Madar\View::url('admin/articles/store') ?>" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6 text-xs">
    <?= \Madar\Security::csrfField() ?>

    <div>
      <label class="block font-bold text-slate-700 mb-1" for="title">عنوان المقال الرئيسي *</label>
      <input type="text" name="title" id="title" required value="<?= htmlspecialchars($article['title'] ?? '') ?>"
             class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm font-bold focus:ring-2 focus:ring-brand-blue">
    </div>

    <!-- Article Cover Image Upload & Preview -->
    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
      <label class="block font-bold text-slate-800">صورة غلاف المقال (Cover Image):</label>
      <div class="flex flex-col sm:flex-row items-center gap-4">
        <div class="w-32 h-20 rounded-xl bg-white border border-slate-300 overflow-hidden shrink-0 shadow-sm">
          <img id="article-img-preview" 
               src="<?= \Madar\View::asset(!empty($article['image_url']) ? $article['image_url'] : 'images/panoramic_containers.png') ?>" 
               alt="معاينة الصورة" 
               class="w-full h-full object-cover">
        </div>
        <div class="flex-1 space-y-1">
          <input type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp" onchange="previewArticleImg(this)"
                 class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#1467B3] file:text-white hover:file:bg-[#0A192F] cursor-pointer">
          <p class="text-[10px] text-slate-400">يمكنك رفع صورة جديدة من جهازك بصيغة (JPG, PNG, WebP) بدقة واضحة لتظهر كغلاف للمقال.</p>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div>
        <label class="block font-bold text-slate-700 mb-1" for="category">التصنيف:</label>
        <select name="category" id="category" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs">
          <option value="إرشادات جمركية" <?= ($article['category'] ?? '') === 'إرشادات جمركية' ? 'selected' : '' ?>>إرشادات جمركية</option>
          <option value="التعريفة الجمركية" <?= ($article['category'] ?? '') === 'التعريفة الجمركية' ? 'selected' : '' ?>>التعريفة الجمركية (HS Code)</option>
          <option value="المواصفات والمقاييس" <?= ($article['category'] ?? '') === 'المواصفات والمقاييس' ? 'selected' : '' ?>>المواصفات والمقاييس (سابر)</option>
          <option value="حلول الشحن" <?= ($article['category'] ?? '') === 'حلول الشحن' ? 'selected' : '' ?>>حلول الشحن والموانئ</option>
          <option value="لوائح تنظيمية" <?= ($article['category'] ?? '') === 'لوائح تنظيمية' ? 'selected' : '' ?>>لوائح تنظيمية (الغذاء والدواء)</option>
          <option value="نصائح لوجستية" <?= ($article['category'] ?? '') === 'نصائح لوجستية' ? 'selected' : '' ?>>نصائح لوجستية</option>
        </select>
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1" for="author_name">اسم الكاتب:</label>
        <input type="text" name="author_name" id="author_name" value="<?= htmlspecialchars($article['author_name'] ?? 'فريق خبراء مدار الأرض') ?>"
               class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs">
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1" for="read_time_minutes">وقت القراءة (بالدقائق):</label>
        <input type="number" name="read_time_minutes" id="read_time_minutes" value="<?= (int)($article['read_time_minutes'] ?? 5) ?>" min="1"
               class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs">
      </div>
    </div>

    <div>
      <label class="block font-bold text-slate-700 mb-1" for="excerpt">المقتطف التعريفي (Excerpt) *</label>
      <textarea name="excerpt" id="excerpt" rows="2" required placeholder="موجز المقال الذي يظهر في بطاقات المعاينة..."
                class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs"><?= htmlspecialchars($article['excerpt'] ?? '') ?></textarea>
    </div>

    <div>
      <label class="block font-bold text-slate-700 mb-1" for="content">محتوى المقال الكامل (يدعم عناوين Markdown ##) *</label>
      <textarea name="content" id="content" rows="12" required placeholder="نص المقال الكامل..."
                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 text-xs leading-relaxed font-mono"><?= htmlspecialchars($article['content'] ?? '') ?></textarea>
    </div>

    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
      <span class="block font-bold text-slate-800">بيانات محركات البحث (SEO):</span>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-slate-600 mb-1">عنوان الميتا (Meta Title):</label>
          <input type="text" name="meta_title" value="<?= htmlspecialchars($article['meta_title'] ?? '') ?>"
                 class="w-full px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs">
        </div>
        <div>
          <label class="block text-slate-600 mb-1">وصف الميتا (Meta Description):</label>
          <input type="text" name="meta_description" value="<?= htmlspecialchars($article['meta_description'] ?? '') ?>"
                 class="w-full px-3 py-2 rounded-xl bg-white border border-slate-300 text-xs">
        </div>
      </div>
    </div>

    <div>
      <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-800">
        <input type="checkbox" name="is_published" value="1" <?= empty($article) || !empty($article['is_published']) ? 'checked' : '' ?> class="rounded text-sky-600">
        <span>نشر المقال فوراً (المقالات المنشورة فقط هي المتاحة للزوار)</span>
      </label>
    </div>

    <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
      <a href="<?= \Madar\View::url('admin/articles') ?>" class="px-5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-bold">إلغاء</a>
      <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold shadow-md transition-all">
        حفظ المقال &larr;
      </button>
    </div>

  </form>

  <script>
    function previewArticleImg(input) {
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          const prev = document.getElementById('article-img-preview');
          if (prev) prev.src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>

</div>
