<!-- BEGIN: Admin Quotes List Page -->
<div class="space-y-6">
  
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-black text-brand-navy">الطلبات والشحنات - طلبات عروض الأسعار</h1>
      <p class="text-xs text-slate-500 mt-0.5">مراجعة طلبات التسعير، إعداد عروض الأسعار، وتحويل الطلبات المعتمدة إلى شحنات جمركية نشطة.</p>
    </div>

    <div class="flex items-center gap-2">
      <a href="<?= \Madar\View::url('admin/shipments/create') ?>" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-brand-blue hover:from-sky-600 hover:to-brand-navy text-white text-xs font-bold shadow-md shadow-sky-900/20 transition-all flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">add_circle</span>
        <span>+ إضافة شحنة يدوياً</span>
      </a>
    </div>
  </div>

  <!-- Dedicated Hub Switcher Tabs (Shipments vs Quotes) -->
  <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-2 rounded-2xl border border-slate-200/80 shadow-sm">
    <div class="flex items-center gap-2">
      <a href="<?= \Madar\View::url('admin/shipments') ?>" class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 text-slate-600 hover:text-brand-blue hover:bg-slate-50">
        <span class="material-symbols-outlined text-sm">local_shipping</span>
        <span>الشحنات الجمركية الميدانية</span>
      </a>
      <a href="<?= \Madar\View::url('admin/quotes') ?>" class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 bg-brand-navy text-white shadow-sm">
        <span class="material-symbols-outlined text-sm">request_quote</span>
        <span>طلبات عروض الأسعار والمعاملات الواردة (<?= count($quotes) ?>)</span>
      </a>
    </div>
    <span class="text-[11px] font-bold text-slate-400 hidden sm:inline px-2">بوابة التحكم الموحدة للشحنات والطلبات</span>
  </div>

  <!-- Filter & Search Bar -->
  <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
    <div class="flex flex-wrap items-center gap-2">
      <a href="<?= \Madar\View::url('admin/quotes') ?>" class="px-3.5 py-1.5 rounded-full font-bold <?= empty($status) || $status === 'all' ? 'bg-brand-navy text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
        كافة الطلبات (<?= count($quotes) ?>)
      </a>
      <a href="<?= \Madar\View::url('admin/quotes?status=new') ?>" class="px-3.5 py-1.5 rounded-full font-bold <?= ($status ?? '') === 'new' ? 'bg-brand-navy text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
        طلبات جديدة
      </a>
      <a href="<?= \Madar\View::url('admin/quotes?status=under_review') ?>" class="px-3.5 py-1.5 rounded-full font-bold <?= ($status ?? '') === 'under_review' ? 'bg-brand-navy text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
        قيد المراجعة
      </a>
      <a href="<?= \Madar\View::url('admin/quotes?status=converted') ?>" class="px-3.5 py-1.5 rounded-full font-bold <?= ($status ?? '') === 'converted' ? 'bg-brand-navy text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
        تم التحويل لشحنة
      </a>
    </div>

    <form action="<?= \Madar\View::url('admin/quotes') ?>" method="GET" class="w-full md:w-72 relative">
      <input type="text" name="q" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="بحث بالمرجع، الاسم، أو الجوال..."
             class="w-full px-4 py-2 pr-10 rounded-full bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-brand-blue">
      <span class="material-symbols-outlined text-slate-400 text-sm absolute right-3 top-2.5">search</span>
    </form>
  </div>

  <!-- Quotes Table -->
  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-right text-xs">
        <thead>
          <tr class="bg-slate-50 text-slate-500 border-b border-slate-200 font-bold uppercase">
            <th class="p-4">المرجع والتاريخ</th>
            <th class="p-4">اسم العميل والمنشأة</th>
            <th class="p-4">رقم الجوال والبريد</th>
            <th class="p-4">الخدمة والمنفذ</th>
            <th class="p-4">الحالة</th>
            <th class="p-4 text-center">الإجراءات</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-800">
          <?php if (empty($quotes)): ?>
            <tr><td colspan="6" class="p-8 text-center text-slate-400">لا توجد طلبات عروض أسعار مطابقة.</td></tr>
          <?php else: ?>
            <?php foreach ($quotes as $q): ?>
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="p-4">
                  <span class="font-code-tracking font-bold text-brand-navy block" dir="ltr"><?= htmlspecialchars($q['reference_no']) ?></span>
                  <span class="text-[10px] text-slate-400"><?= date('d M Y • H:i', strtotime($q['created_at'])) ?></span>
                </td>

                <td class="p-4">
                  <div class="font-bold text-slate-900"><?= htmlspecialchars($q['client_name']) ?></div>
                  <?php if (!empty($q['company_name'])): ?>
                    <span class="text-[10px] text-slate-500 block"><?= htmlspecialchars($q['company_name']) ?></span>
                  <?php endif; ?>
                </td>

                <td class="p-4 font-code-tracking" dir="ltr">
                  <div class="font-bold text-slate-800"><?= htmlspecialchars($q['phone']) ?></div>
                  <?php if (!empty($q['email'])): ?>
                    <span class="text-[10px] text-slate-400 block"><?= htmlspecialchars($q['email']) ?></span>
                  <?php endif; ?>
                </td>

                <td class="p-4">
                  <span class="font-bold text-slate-800 block"><?= htmlspecialchars($q['service_type']) ?></span>
                  <span class="text-[10px] text-slate-500 block"><?= htmlspecialchars($q['port_name'] ?: 'كافة المنافذ') ?></span>
                </td>

                <td class="p-4">
                  <?php if ($q['status'] === 'new'): ?>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 font-bold text-[10px] border border-emerald-200">جديد</span>
                  <?php elseif ($q['status'] === 'converted'): ?>
                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-brand-blue font-bold text-[10px] border border-blue-200">
                      محول: <?= htmlspecialchars($q['converted_tracking'] ?? 'شحنة') ?>
                    </span>
                  <?php elseif ($q['status'] === 'under_review'): ?>
                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 font-bold text-[10px] border border-amber-200">قيد الدراسة</span>
                  <?php else: ?>
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-[10px]"><?= htmlspecialchars($q['status']) ?></span>
                  <?php endif; ?>
                </td>

                <td class="p-4 text-center">
                  <a href="<?= \Madar\View::url("admin/quote/{$q['id']}") ?>" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-brand-navy hover:text-white font-bold transition-all inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">visibility</span>
                    <span>معاينة وتحويل</span>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
