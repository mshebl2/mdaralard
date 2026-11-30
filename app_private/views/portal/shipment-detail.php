<!-- BEGIN: Client Shipment Detail Page (Matching Stitch Screen _9) -->
<div class="space-y-8">
  
  <!-- Breadcrumb & Top Bar -->
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
      <a href="<?= \Madar\View::url('portal/shipments') ?>" class="hover:text-brand-blue flex items-center gap-1">
        <span class="material-symbols-outlined text-sm">arrow_forward</span>
        <span>العودة لقائمة شحناتي</span>
      </a>
      <span>/</span>
      <span class="font-code-tracking font-bold text-brand-navy" dir="ltr"><?= htmlspecialchars($shipment['tracking_no']) ?></span>
    </div>

    <!-- Quick Status Pill -->
    <div class="flex items-center gap-2">
      <span class="status-badge-pill bg-brand-lightBlue text-brand-navy text-xs">
        الحالة: <?= htmlspecialchars($shipment['status_label']) ?>
      </span>
      <?php if ($shipment['customs_track'] === 'green'): ?>
        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200">المسار الأخضر (فوري)</span>
      <?php elseif ($shipment['customs_track'] === 'yellow'): ?>
        <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-xs font-bold border border-amber-200">المسار الأصفر (تدقيق)</span>
      <?php else: ?>
        <span class="px-3 py-1 rounded-full bg-red-50 text-red-800 text-xs font-bold border border-red-200">المسار الأحمر (تفتيش)</span>
      <?php endif; ?>
    </div>
  </div>

  <!-- "مطلوب منك" Card (Prompt requirement: prominent at top when action is needed) -->
  <?php if (!empty($shipment['action_required_for_client'])): ?>
    <div class="p-6 sm:p-8 rounded-3xl bg-amber-500 text-white shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border-2 border-amber-400">
      <div class="space-y-2">
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/20 text-xs font-bold uppercase tracking-wider">
          <span class="material-symbols-outlined text-sm">priority_high</span>
          <span>مطلوب إجراء فوري منك لاستكمال الفسح الجمركي</span>
        </div>
        <h2 class="text-xl sm:text-2xl font-black">
          <?= htmlspecialchars($shipment['action_required_title'] ?: 'مطلوب رفع وثائق إضافية') ?>
        </h2>
        <p class="text-xs sm:text-sm text-amber-100 max-w-2xl font-normal leading-relaxed">
          <?= htmlspecialchars($shipment['action_required_desc'] ?: 'يرجى مراجعة قائمة المستندات أدناه ورفع الملفات المطلوبة لتمكين المخلص الميداني من إتمام الإجراءات.') ?>
        </p>
      </div>

      <button onclick="openModal('uploadModal')" class="px-6 py-3 rounded-full bg-white text-amber-900 hover:bg-slate-100 font-black text-xs sm:text-sm shadow-lg transition-all shrink-0 flex items-center gap-2">
        <span class="material-symbols-outlined text-sm">upload_file</span>
        <span>رفع الملف المطلوب الآن</span>
      </button>
    </div>
  <?php endif; ?>

  <!-- Shipment Overview Card -->
  <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
      <div>
        <div class="flex items-center gap-3">
          <h2 class="font-code-tracking text-2xl sm:text-3xl font-black text-brand-navy" dir="ltr"><?= htmlspecialchars($shipment['tracking_no']) ?></h2>
          <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold"><?= htmlspecialchars($shipment['service_label']) ?></span>
        </div>
        <p class="text-xs text-slate-500 mt-1">المنفذ الجمركي: <strong class="text-slate-800"><?= htmlspecialchars($shipment['port_name']) ?></strong></p>
      </div>

      <div class="text-left sm:text-right text-xs text-slate-400">
        <div>المخلص الميداني المسؤول:</div>
        <div class="text-sm font-bold text-brand-navy"><?= htmlspecialchars($shipment['assigned_agent_name'] ?: 'عثمان الشهري') ?></div>
        <div class="text-[11px] text-slate-500"><?= htmlspecialchars($shipment['assigned_agent_location'] ?: 'ميداني • رصيف الميناء') ?></div>
      </div>
    </div>

    <!-- Current Stage Banner -->
    <div class="p-4 sm:p-5 rounded-2xl bg-brand-lightBlue/50 border border-brand-lightBlue space-y-1">
      <div class="flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-full bg-brand-blue animate-ping"></span>
        <span class="text-xs font-bold text-brand-blue uppercase">المرحلة الحالية:</span>
        <span class="text-sm font-bold text-brand-navy"><?= htmlspecialchars($shipment['current_stage_label']) ?></span>
      </div>
      <?php if (!empty($shipment['current_stage_note'])): ?>
        <p class="text-xs text-slate-600 leading-relaxed font-normal pr-5"><?= htmlspecialchars($shipment['current_stage_note']) ?></p>
      <?php endif; ?>
    </div>

    <!-- Quick Meta Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
      <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
        <span class="text-slate-400 block mb-1">رقم البوليصة (B/L):</span>
        <span class="font-code-tracking font-bold text-slate-800 text-sm" dir="ltr"><?= htmlspecialchars($shipment['bl_number'] ?: 'قيد السحب') ?></span>
      </div>
      <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
        <span class="text-slate-400 block mb-1">البيان الجمركي:</span>
        <span class="font-code-tracking font-bold text-slate-800 text-sm" dir="ltr"><?= htmlspecialchars($shipment['customs_declaration_no'] ?: 'قيد الإجراء') ?></span>
      </div>
      <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
        <span class="text-slate-400 block mb-1">عدد الحاويات / الطرود:</span>
        <span class="font-bold text-slate-800 text-sm"><?= (int)$shipment['containers_count'] ?> حاوية (<?= (int)$shipment['packages_count'] ?> طرد)</span>
      </div>
      <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
        <span class="text-slate-400 block mb-1">الوزن الإجمالي:</span>
        <span class="font-bold text-slate-800 text-sm"><?= number_format($shipment['weight_kg'], 2) ?> كجم</span>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Left Column: Procedural Timeline (Span 5) -->
    <div class="lg:col-span-5 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <h3 class="text-lg font-bold text-brand-navy flex items-center gap-2">
          <span class="material-symbols-outlined text-brand-blue">timeline</span>
          <span>المسار الإجرائي للشحنة</span>
        </h3>
        <span class="text-[11px] text-slate-400 font-semibold">تحديثات معتمدة</span>
      </div>

      <!-- Vertical Timeline List (Only Client-Visible Updates) -->
      <?php if (empty($timeline)): ?>
        <p class="text-xs text-slate-400 text-center py-6">جاري بدء الإجراءات وتسجيل الخط الزمني.</p>
      <?php else: ?>
        <div class="relative border-r-2 border-slate-100 mr-3 space-y-6">
          <?php foreach ($timeline as $t): ?>
            <div class="relative pr-6">
              <span class="absolute -right-[9px] top-1 w-4 h-4 rounded-full bg-brand-blue ring-4 ring-blue-50"></span>
              <div class="space-y-1">
                <span class="text-[10px] text-slate-400 font-semibold block"><?= date('d M Y - H:i', strtotime($t['created_at'])) ?></span>
                <h4 class="text-xs sm:text-sm font-bold text-brand-navy"><?= htmlspecialchars($t['title']) ?></h4>
                <?php if (!empty($t['description'])): ?>
                  <p class="text-xs text-slate-600 leading-relaxed font-normal"><?= htmlspecialchars($t['description']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Right Column: Documents & Files (Span 7) -->
    <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <div>
          <h3 class="text-lg font-bold text-brand-navy flex items-center gap-2">
            <span class="material-symbols-outlined text-sky-600">folder</span>
            <span>ملفات ووثائق المعاملة</span>
          </h3>
          <p class="text-[11px] text-slate-500 mt-0.5">رفع وتدقيق المستندات الجمركية المطلوبة للفسح.</p>
        </div>

        <button onclick="openModal('uploadModal')" class="px-4 py-2 rounded-xl bg-brand-blue hover:bg-brand-navy text-white text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm">
          <span class="material-symbols-outlined text-sm">cloud_upload</span>
          <span>رفع مستند جديد</span>
        </button>
      </div>

      <!-- Documents Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-right text-xs">
          <thead>
            <tr class="bg-slate-50 text-slate-500 border-b border-slate-200">
              <th class="p-3 font-bold">اسم المستند</th>
              <th class="p-3 font-bold">الحالة</th>
              <th class="p-3 font-bold">الملف المرفق</th>
              <th class="p-3 font-bold text-center">الإجراء</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php foreach ($documents as $doc): ?>
              <tr>
                <td class="p-3">
                  <div class="font-bold text-brand-navy"><?= htmlspecialchars($doc['document_name']) ?></div>
                  <span class="text-[10px] text-slate-400">
                    <?= $doc['is_required'] ? '<span class="text-red-500 font-bold">* إلزامي</span>' : 'اختياري' ?>
                    • الإصدار <?= (int)$doc['version'] ?>
                  </span>
                </td>

                <td class="p-3">
                  <?php if ($doc['status'] === 'approved'): ?>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-200">
                      <span class="w-1.5 h-1.5 rounded-full bg-[#1467B3]"></span> مقبول ومعتمد
                    </span>
                  <?php elseif ($doc['status'] === 'submitted'): ?>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 text-blue-800 text-[10px] font-bold border border-blue-200">
                      <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span> قيد المراجعة
                    </span>
                  <?php elseif ($doc['status'] === 'rejected'): ?>
                    <div class="space-y-1">
                      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-red-50 text-red-800 text-[10px] font-bold border border-red-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> مطلوب إعادة الرفع
                      </span>
                      <?php if (!empty($doc['rejection_reason'])): ?>
                        <p class="text-[10px] text-red-600 font-normal leading-tight"><?= htmlspecialchars($doc['rejection_reason']) ?></p>
                      <?php endif; ?>
                    </div>
                  <?php else: ?>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold border border-amber-200">
                      <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> بانتظار الرفع
                    </span>
                  <?php endif; ?>
                </td>

                <td class="p-3">
                  <?php if (!empty($doc['file_path'])): ?>
                    <div class="flex items-center gap-1 font-semibold text-slate-700">
                      <span class="material-symbols-outlined text-sm text-slate-400">description</span>
                      <span class="truncate max-w-[140px]" title="<?= htmlspecialchars($doc['file_name']) ?>"><?= htmlspecialchars($doc['file_name']) ?></span>
                    </div>
                    <span class="text-[10px] text-slate-400 block mt-0.5"><?= round(($doc['file_size'] ?? 0) / 1024) ?> ك.ب</span>
                  <?php else: ?>
                    <span class="text-slate-400 text-[11px]">— لم يرفع بعد</span>
                  <?php endif; ?>
                </td>

                <td class="p-3 text-center">
                  <div class="flex items-center justify-center gap-1.5">
                    <?php if (!empty($doc['file_path'])): ?>
                      <a href="<?= \Madar\View::url("portal/documents/download/{$doc['id']}") ?>" target="_blank" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-brand-navy" title="استعراض وتنزيل المستند">
                        <span class="material-symbols-outlined text-sm">download</span>
                      </a>
                    <?php endif; ?>

                    <?php if ($doc['status'] !== 'approved'): ?>
                      <button onclick="openUploadForDoc(<?= $doc['id'] ?>, '<?= htmlspecialchars(addslashes($doc['document_name'])) ?>', '<?= htmlspecialchars($doc['document_type']) ?>')"
                              class="px-2.5 py-1 rounded-lg bg-gradient-to-r from-sky-500 to-[#1467B3] text-white hover:from-sky-600 hover:to-[#0A192F] font-bold text-[10px] transition-colors" title="رفع ملف">
                        <?= $doc['status'] === 'rejected' ? 'إعادة رفع' : 'رفع' ?>
                      </button>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>

  </div>

</div>

<!-- Upload Document Modal Dialog -->
<div id="uploadModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-6 relative border border-slate-200">
    
    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
      <div>
        <h3 class="text-lg font-bold text-brand-navy">نافذة رفع وتصديق المستندات الجمركية</h3>
        <p class="text-xs text-slate-500 mt-0.5">الشحنة: <strong class="font-code-tracking" dir="ltr"><?= htmlspecialchars($shipment['tracking_no']) ?></strong></p>
      </div>
      <button onclick="closeModal('uploadModal')" class="text-slate-400 hover:text-slate-600 text-xl font-bold p-1">&times;</button>
    </div>

    <form action="<?= \Madar\View::url("portal/shipment/{$shipment['tracking_no']}/upload") ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
      <?= \Madar\Security::csrfField() ?>
      <input type="hidden" name="document_id" id="modal_doc_id" value="">

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1" for="modal_doc_name">اسم / تصنيف المستند:</label>
        <input type="text" name="document_name" id="modal_doc_name" required value="مستند إضافي"
               class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-brand-blue font-bold">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1" for="modal_doc_type">نوع المستند:</label>
        <select name="document_type" id="modal_doc_type" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-brand-blue">
          <option value="invoice">فاتورة تجارية (Invoice)</option>
          <option value="bl">بوليصة شحن (B/L / AWB)</option>
          <option value="coo">شهادة منشأ (Certificate of Origin)</option>
          <option value="saber">شهادة سابر (SABER)</option>
          <option value="packing_list">بيان التعبئة (Packing List)</option>
          <option value="msds">صحيفة السلامة الكيميائية (MSDS)</option>
          <option value="other">مستند أو إيضاح إضافي</option>
        </select>
      </div>

      <!-- File Drop Area -->
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">اختر الملف من جهازك *</label>
        <div class="border-2 border-dashed border-slate-300 hover:border-brand-blue rounded-2xl p-6 text-center space-y-2 bg-slate-50 cursor-pointer" onclick="document.getElementById('document_file').click()">
          <span class="material-symbols-outlined text-3xl text-brand-blue">upload_file</span>
          <div class="text-xs font-bold text-brand-navy">انقر لاختيار الملف أو اسحبه هنا</div>
          <p class="text-[11px] text-slate-400">الصيغ المدعومة: PDF، JPG، PNG (الحد الأقصى 10 ميجابايت)</p>
          <input type="file" name="document_file" id="document_file" required accept=".pdf,.jpg,.jpeg,.png" class="hidden">
          <div id="document_file_preview" class="file-preview hidden text-xs font-bold text-emerald-700 pt-2"></div>
        </div>
      </div>

      <div class="pt-2 flex items-center justify-end gap-3">
        <button type="button" onclick="closeModal('uploadModal')" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">
          إلغاء
        </button>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md transition-all flex items-center gap-1.5">
          <span class="material-symbols-outlined text-sm">cloud_upload</span>
          <span>رفع واعتماد الملف</span>
        </button>
      </div>
    </form>

  </div>
</div>

<script>
  function openUploadForDoc(id, name, type) {
    document.getElementById('modal_doc_id').value = id;
    document.getElementById('modal_doc_name').value = name;
    if (type) {
      document.getElementById('modal_doc_type').value = type;
    }
    openModal('uploadModal');
  }
</script>
