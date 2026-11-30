<!-- BEGIN: Admin Articles List -->
<div class="space-y-6">
  
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
    <div>
      <h1 class="text-2xl font-black text-brand-navy">إدارة المقالات والأدلة الجمركية</h1>
      <p class="text-xs text-slate-500 mt-0.5">المقالات المنشورة في المدونة الجمركية لمحركات البحث وتثقيف المستوردين.</p>
    </div>

    <div class="flex items-center gap-2.5">
      <form action="<?= \Madar\View::url('admin/articles/seed-defaults') ?>" method="POST" class="inline" onsubmit="return confirm('هل ترغب في مزامنة واستعادة المقالات الـ 6 الافتراضية للمدونة؟');">
        <?= \Madar\Security::csrfField() ?>
        <button type="submit" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all flex items-center gap-1.5 border border-slate-300">
          <span class="material-symbols-outlined text-sm text-[#0284C7]">sync</span>
          <span>استعادة المقالات الـ 6 الافتراضية</span>
        </button>
      </form>

      <a href="<?= \Madar\View::url('admin/articles/create') ?>" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md transition-all flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">add</span>
        <span>كتابة مقال جديد</span>
      </a>
    </div>
  </div>

  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <?php if (empty($articles)): ?>
      <div class="p-12 text-center space-y-4">
        <div class="w-16 h-16 rounded-full bg-sky-50 text-[#0284C7] mx-auto flex items-center justify-center">
          <span class="material-symbols-outlined text-3xl">article</span>
        </div>
        <div>
          <h3 class="text-base font-bold text-slate-800">لا توجد مقالات مسجلة حالياً في قاعدة البيانات</h3>
          <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">يمكنك البدء بكتابة مقال جديد أو استعادة المقالات والأدلة الجمركية الستة المتخصصة بضغطة زر واحدة.</p>
        </div>
        <form action="<?= \Madar\View::url('admin/articles/seed-defaults') ?>" method="POST" class="inline-block">
          <?= \Madar\Security::csrfField() ?>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-sm">download</span>
            <span>استعادة المقالات الستة المتخصصة الآن</span>
          </button>
        </form>
      </div>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="w-full text-right text-xs">
          <thead>
            <tr class="bg-slate-50 text-slate-500 border-b border-slate-200 font-bold uppercase">
              <th class="p-4">الصورة والمقال</th>
              <th class="p-4">التصنيف</th>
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
                  <div class="flex items-center gap-3">
                    <img src="<?= \Madar\View::asset($art['image_url'] ?: 'images/panoramic_containers.png') ?>" alt="" class="w-12 h-10 object-cover rounded-lg border border-slate-200 shrink-0">
                    <div>
                      <div class="font-bold text-slate-900 line-clamp-1"><?= htmlspecialchars($art['title']) ?></div>
                      <div class="text-[10px] text-slate-400 font-mono mt-0.5">/blog/<?= htmlspecialchars($art['slug']) ?></div>
                    </div>
                  </div>
                </td>
                <td class="p-4">
                  <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-brand-blue font-bold text-[10px]"><?= htmlspecialchars($art['category']) ?></span>
                </td>
                <td class="p-4 text-slate-600">
                  <div><?= htmlspecialchars($art['author_name']) ?></div>
                  <div class="text-[10px] text-slate-400"><?= (int)$art['read_time_minutes'] ?> دقائق قراءة</div>
                </td>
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
                  <div class="flex items-center justify-center gap-1.5">
                    <a href="<?= \Madar\View::url('blog/' . rawurlencode($art['slug'])) ?>" target="_blank" class="p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors" title="معاينة بالموقع">
                      <span class="material-symbols-outlined text-sm">open_in_new</span>
                    </a>
                    <a href="<?= \Madar\View::url("admin/articles/{$art['id']}/edit") ?>" class="px-3 py-1.5 rounded-lg bg-brand-navy hover:bg-brand-blue text-white font-bold text-[11px] transition-colors" title="تعديل">
                      تعديل
                    </a>
                    <form action="<?= \Madar\View::url("admin/articles/{$art['id']}/delete") ?>" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المقال نهائياً؟');">
                      <?= \Madar\Security::csrfField() ?>
                      <button type="submit" class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors" title="حذف المقال">
                        <span class="material-symbols-outlined text-sm">delete</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</div>
