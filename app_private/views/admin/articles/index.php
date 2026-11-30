<!-- BEGIN: Admin Articles List -->
<div class="space-y-6">
  
  <div class="flex items-center justify-between pb-4 border-b border-slate-200">
    <div>
      <h1 class="text-2xl font-black text-brand-navy">إدارة المقالات والأدلة الجمركية</h1>
      <p class="text-xs text-slate-500 mt-0.5">المقالات المنشورة في المدونة الجمركية لمحركات البحث وتثقيف المستوردين.</p>
    </div>

    <a href="<?= \Madar\View::url('admin/articles/create') ?>" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md transition-all flex items-center gap-1.5">
      <span class="material-symbols-outlined text-sm">add</span>
      <span>كتابة مقال جديد</span>
    </a>
  </div>

  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-right text-xs">
        <thead>
          <tr class="bg-slate-50 text-slate-500 border-b border-slate-200 font-bold uppercase">
            <th class="p-4">عنوان المقال والتصنيف</th>
            <th class="p-4">الكاتب والوقت</th>
            <th class="p-4">الحالة</th>
            <th class="p-4">المشاهدات</th>
            <th class="p-4">تاريخ النشر</th>
            <th class="p-4 text-center">الإجراءات</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-800">
          <?php foreach ($articles as $art): ?>
            <tr class="hover:bg-slate-50 transition-colors">
              <td class="p-4">
                <div class="font-bold text-slate-900 line-clamp-1"><?= htmlspecialchars($art['title']) ?></div>
                <span class="text-[10px] text-brand-blue font-semibold"><?= htmlspecialchars($art['category']) ?></span>
              </td>
              <td class="p-4 text-slate-600"><?= htmlspecialchars($art['author_name']) ?></td>
              <td class="p-4">
                <?php if ($art['is_published']): ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-200">منشور</span>
                <?php else: ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">مسودة</span>
                <?php endif; ?>
              </td>
              <td class="p-4 font-bold text-slate-700"><?= number_format($art['views_count']) ?></td>
              <td class="p-4 text-slate-400"><?= date('d M Y', strtotime($art['published_at'])) ?></td>
              <td class="p-4 text-center">
                <div class="flex items-center justify-center gap-2">
                  <a href="<?= \Madar\View::url('blog/' . rawurlencode($art['slug'])) ?>" target="_blank" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700" title="معاينة">
                    <span class="material-symbols-outlined text-sm">open_in_new</span>
                  </a>
                  <a href="<?= \Madar\View::url("admin/articles/{$art['id']}/edit") ?>" class="px-3 py-1.5 rounded-lg bg-brand-navy hover:bg-brand-blue text-white font-bold text-[11px]" title="تعديل">
                    تعديل
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
