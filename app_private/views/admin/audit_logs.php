<!-- BEGIN: Admin Audit Logs Page -->
<div class="space-y-6">
  
  <div class="flex items-center justify-between pb-4 border-b border-slate-200">
    <div>
      <h1 class="text-2xl font-black text-brand-navy">سجل العمليات والرقابة الأمنية (Audit Logs)</h1>
      <p class="text-xs text-slate-500 mt-0.5">تسجيل آلي مشفر لكافة الأنشطة الحساسة (إنشاء الشحنات، اعتماد الوثائق، تحديث الحالات) بدون تسريب كلمات مرور أو محتوى ثنائي.</p>
    </div>
  </div>

  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-right text-xs">
        <thead>
          <tr class="bg-slate-50 text-slate-500 border-b border-slate-200 font-bold uppercase">
            <th class="p-4">الوقت والتاريخ</th>
            <th class="p-4">المستخدم / الفاعل</th>
            <th class="p-4">نوع الإجراء</th>
            <th class="p-4">الكيان والهدف</th>
            <th class="p-4">تفاصيل العملية</th>
            <th class="p-4">عنوان IP</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-800">
          <?php if (empty($logs)): ?>
            <tr><td colspan="6" class="p-8 text-center text-slate-400">لا توجد سجلات بعد.</td></tr>
          <?php else: ?>
            <?php foreach ($logs as $l): ?>
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="p-4 text-slate-500 font-code-tracking whitespace-nowrap" dir="ltr">
                  <?= date('Y-m-d H:i:s', strtotime($l['created_at'])) ?>
                </td>
                <td class="p-4 font-bold text-slate-900">
                  <?= htmlspecialchars($l['user_name'] ?? 'النظام / زائر') ?>
                  <?php if (!empty($l['user_email'])): ?>
                    <span class="text-[10px] text-slate-400 block font-code-tracking font-normal" dir="ltr"><?= htmlspecialchars($l['user_email']) ?></span>
                  <?php endif; ?>
                </td>
                <td class="p-4">
                  <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-800 font-mono text-[10px] font-bold">
                    <?= htmlspecialchars($l['action']) ?>
                  </span>
                </td>
                <td class="p-4 text-slate-600">
                  <?= htmlspecialchars($l['entity_type']) ?> #<?= (int)($l['entity_id'] ?? 0) ?>
                </td>
                <td class="p-4 text-slate-700 max-w-xs truncate" title="<?= htmlspecialchars($l['details'] ?? '') ?>">
                  <?= htmlspecialchars($l['details'] ?? '—') ?>
                </td>
                <td class="p-4 font-code-tracking text-slate-400" dir="ltr">
                  <?= htmlspecialchars($l['ip_address'] ?? '127.0.0.1') ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
