<!-- BEGIN: Admin Quote Detail & Convert Page -->
<div class="max-w-4xl mx-auto space-y-6">
  
  <div class="flex items-center justify-between pb-4 border-b border-slate-200">
    <div class="space-y-1">
      <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
        <a href="<?= \Madar\View::url('admin/quotes') ?>" class="hover:text-brand-blue">&larr; العودة لقائمة الطلبات</a>
        <span>/</span>
        <span class="font-code-tracking font-bold text-brand-navy" dir="ltr"><?= htmlspecialchars($quote['reference_no']) ?></span>
      </div>
      <h1 class="text-2xl font-black text-brand-navy">
        تفاصيل طلب عرض السعر: <span class="font-code-tracking text-brand-blue" dir="ltr"><?= htmlspecialchars($quote['reference_no']) ?></span>
      </h1>
    </div>

    <!-- Status Badge -->
    <div>
      <?php if ($quote['status'] === 'new'): ?>
        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-300">طلب جديد</span>
      <?php elseif ($quote['status'] === 'converted'): ?>
        <span class="px-3 py-1 rounded-full bg-blue-100 text-brand-blue text-xs font-bold border border-blue-300">
          تم التحويل لشحنة: <?= htmlspecialchars($quote['converted_tracking'] ?? '') ?>
        </span>
      <?php else: ?>
        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-800 text-xs font-bold border border-slate-300"><?= htmlspecialchars($quote['status']) ?></span>
      <?php endif; ?>
    </div>
  </div>

  <!-- Duplicate conversion warning / banner if already converted -->
  <?php if ($quote['status'] === 'converted' || !empty($quote['converted_shipment_id'])): ?>
    <div class="p-6 rounded-3xl bg-blue-50 border border-blue-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div class="space-y-1">
        <div class="flex items-center gap-2 text-brand-blue font-bold text-sm">
          <span class="material-symbols-outlined text-lg">check_circle</span>
          <span>تم تحويل هذا الطلب بنجاح إلى شحنة جمركية نشطة</span>
        </div>
        <p class="text-xs text-slate-600">
          رقم الشحنة المربوطة: <strong class="font-code-tracking text-brand-navy" dir="ltr"><?= htmlspecialchars($quote['converted_tracking']) ?></strong>. تم قفل التحويل لمنع التكرار.
        </p>
      </div>

      <a href="<?= \Madar\View::url("admin/shipment/{$quote['shipment_id']}") ?>" class="px-5 py-2.5 rounded-full bg-brand-navy hover:bg-brand-blue text-white text-xs font-bold transition-all shadow-md shrink-0">
        الذهاب للشحنة ومتابعة الإجراءات &larr;
      </a>
    </div>
  <?php endif; ?>

  <!-- Quote Information Box -->
  <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pb-6 border-b border-slate-100 text-xs">
      <div>
        <span class="text-slate-400 block mb-1">العميل والمستورد:</span>
        <div class="text-sm font-bold text-slate-900"><?= htmlspecialchars($quote['client_name']) ?></div>
        <?php if (!empty($quote['company_name'])): ?>
          <span class="text-slate-600 font-semibold block mt-0.5"><?= htmlspecialchars($quote['company_name']) ?></span>
        <?php endif; ?>
      </div>

      <div>
        <span class="text-slate-400 block mb-1">رقم الجوال والبريد:</span>
        <div class="font-code-tracking font-bold text-slate-800 text-sm" dir="ltr"><?= htmlspecialchars($quote['phone']) ?></div>
        <?php if (!empty($quote['email'])): ?>
          <div class="font-code-tracking text-slate-500 mt-0.5" dir="ltr"><?= htmlspecialchars($quote['email']) ?></div>
        <?php endif; ?>
      </div>

      <div>
        <span class="text-slate-400 block mb-1">تاريخ ووقت الطلب:</span>
        <div class="font-bold text-slate-800"><?= date('d M Y - H:i', strtotime($quote['created_at'])) ?></div>
        <span class="text-slate-400">IP: <?= htmlspecialchars($quote['ip_address'] ?? '127.0.0.1') ?></span>
      </div>
    </div>

    <!-- Details -->
    <div class="space-y-2">
      <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">تفاصيل الشحنة والبضاعة:</span>
      <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 leading-relaxed font-normal">
        <?= nl2br(htmlspecialchars($quote['shipment_details'])) ?>
      </div>
    </div>

    <!-- Client Attached Document if present -->
    <?php if (!empty($quote['attachment_path'])): ?>
      <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs">
        <div class="flex items-center gap-3.5">
          <div class="w-11 h-11 rounded-2xl bg-white shadow-sm border border-slate-200 flex items-center justify-center text-red-500 shrink-0">
            <span class="material-symbols-outlined text-2xl">picture_as_pdf</span>
          </div>
          <div>
            <span class="font-bold text-slate-900 block text-sm">ملف الشحنة / البوليصة المرفق من العميل</span>
            <span class="text-slate-500 font-mono text-[11px] block mt-0.5" dir="ltr"><?= htmlspecialchars($quote['attachment_name'] ?? 'shipment_document.pdf') ?></span>
          </div>
        </div>
        <a href="<?= \Madar\View::url("admin/quote/{$quote['id']}/attachment") ?>" target="_blank" class="px-4 py-2 rounded-full bg-brand-navy hover:bg-brand-blue text-white font-bold transition-all flex items-center gap-1.5 shadow-sm shrink-0">
          <span class="material-symbols-outlined text-sm">download</span>
          <span>معاينة وتحميل المستند</span>
        </a>
      </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
      <div class="p-4 rounded-2xl bg-slate-50">
        <span class="text-slate-400 block mb-0.5">نوع الخدمة المطلوبة:</span>
        <span class="font-bold text-brand-navy text-sm"><?= htmlspecialchars($quote['service_type']) ?></span>
      </div>
      <div class="p-4 rounded-2xl bg-slate-50">
        <span class="text-slate-400 block mb-0.5">المنفذ الجمركي للعملية:</span>
        <span class="font-bold text-brand-navy text-sm"><?= htmlspecialchars($quote['port_name'] ?: 'كافة المنافذ') ?></span>
      </div>
    </div>

    <!-- Convert to Shipment Action (Only if not already converted!) -->
    <?php if ($quote['status'] !== 'converted' && empty($quote['converted_shipment_id'])): ?>
      <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
          <h4 class="font-bold text-sm text-brand-navy">اعتماد الطلب وقيد المعاملة الجمركية</h4>
          <p class="text-xs text-slate-500 mt-0.5">سيتم توليد مرجع شحنة فريد (MAD-XXXXX)، ربط العميل، وإنشاء قائمة المستندات تلقائياً.</p>
        </div>

        <form action="<?= \Madar\View::url("admin/quote/{$quote['id']}/convert") ?>" method="POST" onsubmit="return confirm('هل أنت متأكد من رغبتك في تحويل طلب عرض السعر إلى شحنة جمركية نشطة؟');">
          <?= \Madar\Security::csrfField() ?>
          <button type="submit" class="px-6 py-3 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-lg shadow-sky-900/20 transition-all flex items-center gap-1.5 shrink-0">
            <span class="material-symbols-outlined text-sm">swap_horiz</span>
            <span>تحويل الطلب إلى شحنة جمركية الآن</span>
          </button>
        </form>
      </div>
    <?php endif; ?>

  </div>

  <!-- Status & Direct Client Reply Box -->
  <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
      <div>
        <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">تحديث حالة المعاملة وإرسال الرد للعميل</h3>
        <p class="text-xs text-slate-500 mt-0.5">يتم حفظ الرد ليظهر فوراً في لوحة العميل (Client Portal)، ويمكنك إرساله بنقرة واحدة عبر الواتساب.</p>
      </div>
      
      <?php
        $cleanPhone = preg_replace('/[^0-9]/', '', $quote['phone']);
        $statusLabels = [
          'new'          => 'طلب جديد',
          'under_review' => 'قيد المراجعة والتدقيق',
          'quoted'       => 'تم تجهيز عرض السعر والرد',
          'in_progress'  => 'جاري إنهاء إجراءات الفسح الجمركي بالميناء',
          'cleared'      => 'تم الفسح الجمركي بنجاح',
          'delivered'    => 'مكتملة ومسلمة',
          'converted'    => 'تم التحويل لشحنة نشطة',
          'rejected'     => 'مرفوض / غير مطابق'
        ];
        $currentLabel = $statusLabels[$quote['status']] ?? $quote['status'];
        $initialWaText = "مرحباً {$quote['client_name']}،\nمعك مؤسسة مدار الأرض للتخليص الجمركي بخصوص معاملتك رقم ({$quote['reference_no']}):\n\nالحالة: {$currentLabel}\n" . (!empty($quote['admin_reply']) ? "الرد والتسعيرة: {$quote['admin_reply']}\n\n" : "\n") . "يمكنك متابعة تفاصيل معاملتك مباشرة عبر بوابتك:\n" . \Madar\View::url('portal');
        $initialWaUrl = "https://wa.me/{$cleanPhone}?text=" . rawurlencode($initialWaText);
      ?>

      <!-- Direct WhatsApp Action Button -->
      <a id="btn-send-whatsapp" href="<?= htmlspecialchars($initialWaUrl) ?>" target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white font-bold text-xs shadow-md shadow-emerald-600/20 hover:shadow-lg transition-all shrink-0">
        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm.01 1.67c4.54 0 8.24 3.7 8.24 8.24 0 2.2-.86 4.27-2.42 5.82a8.188 8.188 0 01-5.82 2.42c-1.46 0-2.89-.39-4.14-1.12l-.3-.18-3.08.81.82-3-.19-.31a8.167 8.167 0 01-1.25-4.44c0-4.54 3.7-8.24 8.24-8.24zm4.51 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.49-1.39-1.74-.15-.25-.02-.39.11-.51.11-.11.25-.29.37-.43.13-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.08 0 1.23.89 2.42 1.02 2.59.13.17 1.76 2.69 4.26 3.77.6.26 1.06.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.14-1.18-.06-.11-.22-.18-.47-.3z"/></svg>
        <span>إرسال الرد عبر واتساب للعميل</span>
      </a>
    </div>
    
    <form action="<?= \Madar\View::url("admin/quote/{$quote['id']}/update-status") ?>" method="POST" class="space-y-5 text-xs">
      <?= \Madar\Security::csrfField() ?>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-bold text-slate-700 mb-1">حالة المعاملة الجمركية:</label>
          <select id="select-status" name="status" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-bold text-brand-navy">
            <option value="new" <?= $quote['status'] === 'new' ? 'selected' : '' ?>>طلب جديد</option>
            <option value="under_review" <?= $quote['status'] === 'under_review' ? 'selected' : '' ?>>قيد المراجعة والتدقيق الميداني</option>
            <option value="quoted" <?= $quote['status'] === 'quoted' ? 'selected' : '' ?>>تم تجهيز عرض السعر والرد</option>
            <option value="in_progress" <?= $quote['status'] === 'in_progress' ? 'selected' : '' ?>>جاري الفسح الجمركي بالميناء</option>
            <option value="cleared" <?= $quote['status'] === 'cleared' ? 'selected' : '' ?>>تم الفسح الجمركي بنجاح</option>
            <option value="delivered" <?= $quote['status'] === 'delivered' ? 'selected' : '' ?>>مكتملة ومسلمة للعميل</option>
            <option value="converted" <?= $quote['status'] === 'converted' ? 'selected' : '' ?>>تم التحويل لشحنة نشطة</option>
            <option value="rejected" <?= $quote['status'] === 'rejected' ? 'selected' : '' ?>>مرفوضة / غير مطابقة</option>
          </select>
        </div>

        <div>
          <label class="block font-bold text-slate-700 mb-1">تاريخ آخر رد وتحديث:</label>
          <input type="text" readonly value="<?= !empty($quote['reply_date']) ? date('d M Y - H:i', strtotime($quote['reply_date'])) : 'لم يتم إرسال رد بعد' ?>"
                 class="w-full px-3 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-xs text-slate-500 font-mono">
        </div>
      </div>

      <!-- Official Client Reply Textarea -->
      <div class="p-4 rounded-2xl bg-sky-50/60 border border-sky-200/80 space-y-2">
        <label class="flex items-center gap-2 font-bold text-brand-navy text-xs">
          <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3]"></span>
          <span>الرد الرسمي المرسل للعميل (يظهر فوراً في لوحة العميل):</span>
        </label>
        <textarea id="textarea-reply" name="admin_reply" rows="3" placeholder="اكتب ردك أو عرض السعر، تفاصيل الرسوم الجمركية، المستندات المتبقية، أو توجيهات الشحن..."
                  class="w-full px-3 py-2.5 rounded-xl bg-white border border-sky-300 text-xs leading-relaxed text-slate-900 font-medium focus:ring-2 focus:ring-sky-500"><?= htmlspecialchars($quote['admin_reply'] ?? '') ?></textarea>
        <p class="text-[11px] text-slate-500">
          💡 عند حفظ هذا الرد، سيتمكن العميل من قراءته فوراً عند دخوله برقم جواله، ويمكنك أيضاً مشاركته بنقرة زر عبر واتساب.
        </p>
      </div>

      <!-- Staff Internal Notes -->
      <div>
        <label class="block font-bold text-slate-700 mb-1">ملاحظات داخلية لفريق العمل (سرية ولا تظهر للعميل):</label>
        <textarea name="admin_notes" rows="2" placeholder="ملاحظات المنسق الجمركي، حسابات داخلية، ملاحظات الرصيف..."
                  class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-300 text-xs"><?= htmlspecialchars($quote['admin_notes'] ?? '') ?></textarea>
      </div>

      <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 border-t border-slate-100">
        <span class="text-[11px] text-slate-400">التعديلات تنعكس فورياً في قاعدة البيانات ونظام تتبع العميل.</span>
        
        <div class="flex items-center gap-2 w-full sm:w-auto">
          <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white font-bold text-xs transition-all shadow-md">
            حفظ الرد وتحديث الحالة في لوحة العميل &larr;
          </button>
        </div>
      </div>
    </form>
  </div>

  <script>
    // Live WhatsApp URL Generator based on Admin Input
    (function() {
      const replyEl = document.getElementById('textarea-reply');
      const statusEl = document.getElementById('select-status');
      const waBtn = document.getElementById('btn-send-whatsapp');
      const clientName = <?= json_encode($quote['client_name']) ?>;
      const refNo = <?= json_encode($quote['reference_no']) ?>;
      const phoneClean = <?= json_encode($cleanPhone) ?>;
      const portalUrl = <?= json_encode(\Madar\View::url('portal')) ?>;

      function updateWaLink() {
        if (!waBtn) return;
        const currentStatusText = statusEl ? statusEl.options[statusEl.selectedIndex].text : '';
        const replyText = replyEl ? replyEl.value.trim() : '';

        let msg = `مرحباً ${clientName}،\nمعك مؤسسة مدار الأرض للتخليص الجمركي بخصوص معاملتك رقم (${refNo}):\n\nالحالة: ${currentStatusText}\n`;
        if (replyText) {
          msg += `الرد والتسعيرة: ${replyText}\n\n`;
        } else {
          msg += `\n`;
        }
        msg += `يمكنك متابعة تفاصيل معاملتك مباشرة عبر بوابتك:\n${portalUrl}`;

        waBtn.href = `https://wa.me/${phoneClean}?text=${encodeURIComponent(msg)}`;
      }

      if (replyEl) replyEl.addEventListener('input', updateWaLink);
      if (statusEl) statusEl.addEventListener('change', updateWaLink);
    })();
  </script>

</div>
