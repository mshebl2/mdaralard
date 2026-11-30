<!-- BEGIN: Admin Shipment Management & Operations Page -->
<div class="space-y-8">
  
  <!-- Breadcrumb & Actions -->
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-200">
    <div class="space-y-1">
      <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
        <a href="<?= \Madar\View::url('admin/shipments') ?>" class="hover:text-brand-blue">&larr; العودة لقائمة الشحنات</a>
        <span>/</span>
        <span class="font-code-tracking font-bold text-brand-navy" dir="ltr"><?= htmlspecialchars($shipment['tracking_no']) ?></span>
      </div>
      <h1 class="text-2xl font-black text-brand-navy">
        إدارة وتتبع المعاملة: <span class="font-code-tracking text-brand-blue" dir="ltr"><?= htmlspecialchars($shipment['tracking_no']) ?></span>
      </h1>
    </div>

    <!-- Quick Action Buttons -->
    <div class="flex flex-wrap items-center gap-2">
      <button onclick="openModal('updateStatusModal')" class="px-4 py-2 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
        <span class="material-symbols-outlined text-sm">edit_note</span>
        <span>تحديث المرحلة والحالة</span>
      </button>

      <button onclick="openModal('requestDocModal')" class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
        <span class="material-symbols-outlined text-sm">add_alert</span>
        <span>طلب مستند من العميل</span>
      </button>

      <button onclick="openModal('addTimelineModal')" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition-all flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">post_add</span>
        <span>إضافة ملاحظة / تحديث</span>
      </button>
    </div>
  </div>

  <!-- Shipment Meta Card -->
  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 pb-6 border-b border-slate-100">
      <div>
        <span class="text-xs text-slate-400 block mb-1">العميل والمستورد:</span>
        <div class="font-bold text-sm text-slate-900"><?= htmlspecialchars($shipment['company_name'] ?: $shipment['client_name']) ?></div>
        <div class="text-xs text-slate-500 font-code-tracking mt-0.5" dir="ltr">جوال: <?= htmlspecialchars($shipment['client_phone']) ?></div>
      </div>

      <div>
        <span class="text-xs text-slate-400 block mb-1">المنفذ والمحطة:</span>
        <div class="font-bold text-sm text-slate-900"><?= htmlspecialchars($shipment['port_name']) ?></div>
        <div class="text-xs text-slate-500"><?= htmlspecialchars($shipment['service_label']) ?></div>
      </div>

      <div>
        <span class="text-xs text-slate-400 block mb-1">البوليصة والبيان:</span>
        <div class="font-code-tracking font-bold text-xs text-slate-800" dir="ltr">B/L: <?= htmlspecialchars($shipment['bl_number'] ?: 'قيد السحب') ?></div>
        <div class="font-code-tracking font-bold text-xs text-brand-blue mt-0.5" dir="ltr">البيان: <?= htmlspecialchars($shipment['customs_declaration_no'] ?: 'قيد الإجراء') ?></div>
      </div>

      <div>
        <span class="text-xs text-slate-400 block mb-1">المسار والحالة:</span>
        <div class="flex items-center gap-2">
          <?php if ($shipment['customs_track'] === 'green'): ?>
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-bold border border-emerald-200">أخضر (فوري)</span>
          <?php elseif ($shipment['customs_track'] === 'yellow'): ?>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-bold border border-amber-200">أصفر (تدقيق)</span>
          <?php else: ?>
            <span class="px-2.5 py-0.5 rounded-full bg-red-50 text-red-800 text-[11px] font-bold border border-red-200">أحمر (تفتيش)</span>
          <?php endif; ?>
          <span class="status-badge-pill bg-slate-100 text-slate-800 text-[11px]"><?= htmlspecialchars($shipment['status_label']) ?></span>
        </div>
      </div>
    </div>

    <!-- Active Stage & Action Required Status -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200">
      <div class="space-y-1">
        <div class="flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-brand-blue"></span>
          <span class="text-xs font-bold text-slate-500">المرحلة الحالية:</span>
          <span class="text-sm font-bold text-brand-navy"><?= htmlspecialchars($shipment['current_stage_label']) ?></span>
        </div>
        <?php if (!empty($shipment['current_stage_note'])): ?>
          <p class="text-xs text-slate-600 pr-4"><?= htmlspecialchars($shipment['current_stage_note']) ?></p>
        <?php endif; ?>
      </div>

      <?php if (!empty($shipment['action_required_for_client'])): ?>
        <span class="px-3 py-1 rounded-full bg-amber-500 text-white text-xs font-bold flex items-center gap-1 shrink-0 animate-pulse">
          <span class="material-symbols-outlined text-sm">warning</span>
          <span>تنبيه «مطلوب منك» مفعل للعميل</span>
        </span>
      <?php endif; ?>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Documents Management Section (Span 7) -->
    <div class="lg:col-span-7 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div>
          <h3 class="text-base font-bold text-brand-navy flex items-center gap-2">
            <span class="material-symbols-outlined text-sky-600">folder_open</span>
            <span>المستندات الجمركية والتدقيق</span>
          </h3>
          <p class="text-xs text-slate-500 mt-0.5">مراجعة وتصديق ملفات العميل أو طلب إعادة الرفع.</p>
        </div>

        <button onclick="openModal('requestDocModal')" class="px-3 py-1.5 rounded-xl bg-brand-lightBlue text-brand-blue text-xs font-bold hover:bg-blue-100 transition-colors">
          + طلب مستند إضافي
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-right text-xs">
          <thead>
            <tr class="bg-slate-50 text-slate-500 border-b border-slate-200">
              <th class="p-3 font-bold">المستند</th>
              <th class="p-3 font-bold">الحالة</th>
              <th class="p-3 font-bold">الملف المرفق</th>
              <th class="p-3 font-bold text-center">الإجراء والتدقيق</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php foreach ($documents as $doc): ?>
              <tr>
                <td class="p-3">
                  <div class="font-bold text-slate-900"><?= htmlspecialchars($doc['document_name']) ?></div>
                  <span class="text-[10px] text-slate-400"><?= $doc['is_required'] ? '<span class="text-red-600 font-bold">* إلزامي</span>' : 'اختياري' ?> • إصدار <?= (int)$doc['version'] ?></span>
                </td>

                <td class="p-3">
                  <?php if ($doc['status'] === 'approved'): ?>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-200">معتمد</span>
                  <?php elseif ($doc['status'] === 'submitted'): ?>
                    <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-800 text-[10px] font-bold border border-blue-200 animate-pulse">قيد المراجعة</span>
                  <?php elseif ($doc['status'] === 'rejected'): ?>
                    <div class="space-y-0.5">
                      <span class="px-2.5 py-0.5 rounded-full bg-red-50 text-red-800 text-[10px] font-bold border border-red-200">مرفوض</span>
                      <?php if (!empty($doc['rejection_reason'])): ?>
                        <div class="text-[10px] text-red-600 truncate max-w-[120px]" title="<?= htmlspecialchars($doc['rejection_reason']) ?>"><?= htmlspecialchars($doc['rejection_reason']) ?></div>
                      <?php endif; ?>
                    </div>
                  <?php else: ?>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold border border-amber-200">بانتظار الرفع</span>
                  <?php endif; ?>
                </td>

                <td class="p-3">
                  <?php if (!empty($doc['file_path'])): ?>
                    <div class="font-bold text-slate-800 truncate max-w-[120px]" title="<?= htmlspecialchars($doc['file_name']) ?>">
                      <?= htmlspecialchars($doc['file_name']) ?>
                    </div>
                    <a href="<?= \Madar\View::url("admin/documents/download/{$doc['id']}") ?>" target="_blank" class="text-brand-blue hover:underline text-[10px] font-bold inline-flex items-center gap-0.5">
                      <span class="material-symbols-outlined text-[12px]">download</span>
                      <span>تنزيل (<?= round(($doc['file_size'] ?? 0) / 1024) ?> ك.ب)</span>
                    </a>
                  <?php else: ?>
                    <span class="text-slate-400 text-[10px]">لم يرفع بعد</span>
                  <?php endif; ?>
                </td>

                <td class="p-3 text-center">
                  <?php if (!empty($doc['file_path']) && $doc['status'] !== 'approved'): ?>
                    <div class="flex items-center justify-center gap-1">
                      <!-- Approve Button -->
                      <form action="<?= \Madar\View::url("admin/shipment/{$shipment['id']}/review-doc") ?>" method="POST">
                        <?= \Madar\Security::csrfField() ?>
                        <input type="hidden" name="document_id" value="<?= $doc['id'] ?>">
                        <input type="hidden" name="review_action" value="approve">
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#1467B3] hover:bg-emerald-700 text-white font-bold text-[10px] transition-colors" title="اعتماد المستند">
                          اعتماد
                        </button>
                      </form>

                      <!-- Reject Button -->
                      <button onclick="openRejectModal(<?= $doc['id'] ?>, '<?= htmlspecialchars(addslashes($doc['document_name'])) ?>')"
                              class="px-2.5 py-1 rounded-lg bg-red-100 hover:bg-red-200 text-red-800 font-bold text-[10px] transition-colors" title="طلب إعادة الرفع">
                        رفض
                      </button>
                    </div>
                  <?php elseif ($doc['status'] === 'approved'): ?>
                    <span class="material-symbols-outlined text-emerald-600 text-base" title="معتمد بواسطة <?= htmlspecialchars($doc['reviewer_name'] ?? 'الموظف') ?>">verified</span>
                  <?php else: ?>
                    <span class="text-slate-400 text-[11px]">—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Timeline & Notes Section (Span 5) -->
    <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div>
          <h3 class="text-base font-bold text-brand-navy flex items-center gap-1.5">
            <span class="material-symbols-outlined text-brand-blue">history_edu</span>
            <span>سجل الإجراءات والملاحظات</span>
          </h3>
          <p class="text-[10px] text-slate-500">فصل تام بين التحديثات العلنية للعميل والملاحظات الداخلية.</p>
        </div>

        <button onclick="openModal('addTimelineModal')" class="px-3 py-1.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-xs font-bold transition-all">
          + إضافة
        </button>
      </div>

      <!-- Timeline List -->
      <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2">
        <?php foreach ($timeline as $item): ?>
          <div class="p-3.5 rounded-2xl border text-xs space-y-1 <?= !empty($item['is_internal_note']) ? 'bg-amber-50/70 border-amber-200' : 'bg-slate-50 border-slate-200' ?>">
            <div class="flex items-center justify-between">
              <span class="font-bold text-slate-900"><?= htmlspecialchars($item['title']) ?></span>
              <?php if (!empty($item['is_internal_note'])): ?>
                <span class="px-2 py-0.5 rounded-full bg-amber-200 text-amber-900 font-bold text-[9px] flex items-center gap-0.5">
                  <span class="material-symbols-outlined text-[10px]">lock</span>
                  <span>ملاحظة داخلية خاصة</span>
                </span>
              <?php else: ?>
                <span class="px-2 py-0.5 rounded-full bg-blue-100 text-brand-blue font-bold text-[9px]">
                  يظهر للعميل في البوابة
                </span>
              <?php endif; ?>
            </div>

            <?php if (!empty($item['description'])): ?>
              <p class="text-slate-600 leading-relaxed font-normal"><?= htmlspecialchars($item['description']) ?></p>
            <?php endif; ?>

            <div class="pt-1 flex items-center justify-between text-[10px] text-slate-400 border-t border-slate-100">
              <span>بواسطة: <?= htmlspecialchars($item['author_name'] ?? 'النظام') ?></span>
              <span><?= date('d M Y - H:i', strtotime($item['created_at'])) ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

</div>

<!-- Modal 1: Update Status -->
<div id="updateStatusModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-4 border border-slate-200">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 class="text-base font-bold text-brand-navy">تحديث مرحلة وحالة الشحنة</h3>
      <button onclick="closeModal('updateStatusModal')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
    </div>

    <form action="<?= \Madar\View::url("admin/shipment/{$shipment['id']}/status") ?>" method="POST" class="space-y-4 text-xs">
      <?= \Madar\Security::csrfField() ?>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-bold text-slate-700 mb-1">الحالة الإجرائية العامة:</label>
          <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
            <option value="registered" <?= $shipment['status'] === 'registered' ? 'selected' : '' ?>>تسجيل الشحنة</option>
            <option value="docs_review" <?= $shipment['status'] === 'docs_review' ? 'selected' : '' ?>>مراجعة المستندات</option>
            <option value="customs_inspection" <?= $shipment['status'] === 'customs_inspection' ? 'selected' : '' ?>>المعاينة الجمركية والتفتيش</option>
            <option value="fees_payment" <?= $shipment['status'] === 'fees_payment' ? 'selected' : '' ?>>سداد الرسوم والضريبة</option>
            <option value="final_clearance" <?= $shipment['status'] === 'final_clearance' ? 'selected' : '' ?>>تم الفسح الجمركي</option>
            <option value="delivered" <?= $shipment['status'] === 'delivered' ? 'selected' : '' ?>>تم التسليم بالكامل</option>
            <option value="on_hold" <?= $shipment['status'] === 'on_hold' ? 'selected' : '' ?>>معلقة بانتظار إجراء</option>
          </select>
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">المسار الجمركي:</label>
          <select name="customs_track" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
            <option value="green" <?= $shipment['customs_track'] === 'green' ? 'selected' : '' ?>>المسار الأخضر (فوري)</option>
            <option value="yellow" <?= $shipment['customs_track'] === 'yellow' ? 'selected' : '' ?>>المسار الأصفر (تدقيق)</option>
            <option value="red" <?= $shipment['customs_track'] === 'red' ? 'selected' : '' ?>>المسار الأحمر (تفتيش)</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">عنوان المرحلة الحالية (يظهر للعميل):</label>
        <input type="text" name="current_stage_label" value="<?= htmlspecialchars($shipment['current_stage_label']) ?>" required
               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold">
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">الملاحظة والموقع الميداني (يظهر للعميل):</label>
        <input type="text" name="current_stage_note" value="<?= htmlspecialchars($shipment['current_stage_note'] ?? '') ?>"
               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block font-bold text-slate-700 mb-1">رقم البوليصة (B/L):</label>
          <input type="text" name="bl_number" value="<?= htmlspecialchars($shipment['bl_number'] ?? '') ?>" dir="ltr"
                 class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
        </div>
        <div>
          <label class="block font-bold text-slate-700 mb-1">رقم البيان الجمركي:</label>
          <input type="text" name="customs_declaration_no" value="<?= htmlspecialchars($shipment['customs_declaration_no'] ?? '') ?>" dir="ltr"
                 class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking">
        </div>
      </div>

      <!-- Action Required Toggle -->
      <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 space-y-2">
        <label class="flex items-center gap-2 cursor-pointer font-bold text-amber-900">
          <input type="checkbox" name="action_required_for_client" value="1" <?= $shipment['action_required_for_client'] ? 'checked' : '' ?> class="rounded text-amber-600">
          <span>تفعيل بطاقة «مطلوب منك» للعميل في أعلى صفحته</span>
        </label>
        <div>
          <input type="text" name="action_required_title" value="<?= htmlspecialchars($shipment['action_required_title'] ?? '') ?>" placeholder="عنوان الإجراء المطلوب..."
                 class="w-full px-3 py-1.5 rounded-lg bg-white border border-amber-300 text-xs">
        </div>
        <div>
          <textarea name="action_required_desc" rows="2" placeholder="تفاصيل الإجراء والمستندات المطلوبة..."
                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-amber-300 text-xs"><?= htmlspecialchars($shipment['action_required_desc'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" onclick="closeModal('updateStatusModal')" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100">إلغاء</button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-brand-navy hover:bg-brand-blue text-white font-bold">حفظ وتحديث المعاملة</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 2: Request Document -->
<div id="requestDocModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl space-y-4 border border-slate-200">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 class="text-base font-bold text-brand-navy">طلب مستند من العميل</h3>
      <button onclick="closeModal('requestDocModal')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
    </div>

    <form action="<?= \Madar\View::url("admin/shipment/{$shipment['id']}/request-doc") ?>" method="POST" class="space-y-4 text-xs">
      <?= \Madar\Security::csrfField() ?>

      <div>
        <label class="block font-bold text-slate-700 mb-1">اسم المستند المطلوب:</label>
        <input type="text" name="document_name" required placeholder="مثال: شهادة تحليل المواد MSDS أو شهادة سابر"
               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold">
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">نوع المستند:</label>
        <select name="document_type" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs">
          <option value="msds">صحيفة السلامة الكيميائية (MSDS)</option>
          <option value="saber">شهادة مطابقة سابر (SABER)</option>
          <option value="sfda">موافقة هيئة الغذاء والدواء (SFDA)</option>
          <option value="invoice">فاتورة معدلة أو مصادقة</option>
          <option value="bank_slip">إشعار تحويل بنكي</option>
          <option value="other">مستند إضافي آخر</option>
        </select>
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">ملاحظة توضيحية للعميل:</label>
        <textarea name="request_note" rows="3" placeholder="اشرح للعميل سبب طلب المستند والمواصفات المطلوبة فيه..."
                  class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs"></textarea>
      </div>

      <div>
        <label class="flex items-center gap-2 cursor-pointer font-bold text-slate-700">
          <input type="checkbox" name="is_required" value="1" checked class="rounded text-sky-600">
          <span>مستند إلزامي (يمنع الفسح بدونه)</span>
        </label>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" onclick="closeModal('requestDocModal')" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100">إلغاء</button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold">إرسال طلب المستند</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 3: Reject Document -->
<div id="rejectDocModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl space-y-4 border border-slate-200">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 class="text-base font-bold text-red-700">طلب إعادة رفع المستند</h3>
      <button onclick="closeModal('rejectDocModal')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
    </div>

    <form action="<?= \Madar\View::url("admin/shipment/{$shipment['id']}/review-doc") ?>" method="POST" class="space-y-4 text-xs">
      <?= \Madar\Security::csrfField() ?>
      <input type="hidden" name="document_id" id="reject_doc_id" value="">
      <input type="hidden" name="review_action" value="reject">

      <p class="text-slate-600" id="reject_doc_name_label">المستند: ...</p>

      <div>
        <label class="block font-bold text-slate-700 mb-1">سبب الرفض وطلب إعادة الرفع (يظهر للعميل):</label>
        <textarea name="rejection_reason" rows="3" required placeholder="مثال: الملف المرفوع غير واضح أو غير مترجم أو ينقصه ختم الغرفة التجارية..."
                  class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-red-300 text-xs focus:ring-2 focus:ring-red-500"></textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" onclick="closeModal('rejectDocModal')" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100">إلغاء</button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold">تأكيد الرفض وإشعار العميل</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal 4: Add Timeline Note (Explicit toggle between client-visible and internal note) -->
<div id="addTimelineModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl space-y-4 border border-slate-200">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 class="text-base font-bold text-brand-navy">إضافة تحديث أو ملاحظة للسجل</h3>
      <button onclick="closeModal('addTimelineModal')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
    </div>

    <form action="<?= \Madar\View::url("admin/shipment/{$shipment['id']}/timeline") ?>" method="POST" class="space-y-4 text-xs">
      <?= \Madar\Security::csrfField() ?>

      <!-- Explicit Toggle: Client Visible vs Internal Note -->
      <div class="p-3 bg-slate-50 rounded-2xl border border-slate-200 space-y-2">
        <span class="block font-bold text-slate-800">نوع التسجيل والظهور:</span>
        <div class="grid grid-cols-2 gap-2">
          <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-slate-200 cursor-pointer font-bold text-brand-blue">
            <input type="radio" name="is_internal_note" value="0" checked class="text-brand-blue">
            <span>تحديث يظهر للعميل</span>
          </label>
          <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-amber-200 cursor-pointer font-bold text-amber-900">
            <input type="radio" name="is_internal_note" value="1" class="text-amber-600">
            <span>ملاحظة داخلية خاصة</span>
          </label>
        </div>
        <p class="text-[10px] text-slate-500">الملاحظات الداخلية لا تظهر للعميل مطلقاً في البوابة ولا في أي استجابة برمجية.</p>
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">العنوان الرئيسي:</label>
        <input type="text" name="title" required placeholder="مثال: مطابقة شهادة المنشأ مع الفاتورة"
               class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold">
      </div>

      <div>
        <label class="block font-bold text-slate-700 mb-1">التفاصيل والشرح:</label>
        <textarea name="description" rows="3" placeholder="تفاصيل الملاحظة أو التحديث الميداني..."
                  class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs"></textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" onclick="closeModal('addTimelineModal')" class="px-4 py-2 rounded-xl text-slate-600 hover:bg-slate-100">إلغاء</button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-brand-navy hover:bg-brand-blue text-white font-bold">تسجيل في السجل</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openRejectModal(id, name) {
    document.getElementById('reject_doc_id').value = id;
    document.getElementById('reject_doc_name_label').textContent = 'المستند المراد رفضه: ' + name;
    openModal('rejectDocModal');
  }
</script>
