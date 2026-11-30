<!-- BEGIN: Public Tracking Lookup Page -->
<?php $isEn = (\Madar\View::lang() === 'en'); ?>
<div class="pt-28 pb-20">
  <div class="max-w-4xl mx-auto px-4">
    
    <!-- Hero Header -->
    <div class="mb-10 text-center space-y-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-lightBlue text-brand-blue text-xs font-bold">
        <span class="material-symbols-outlined text-sm">track_changes</span>
        <span><?= $isEn ? 'Direct Customs Clearance Inquiry' : 'الاستعلام المباشر عن حالة المعاملة الجمركية' ?></span>
      </div>
      <h1 class="text-3xl sm:text-4xl font-black text-brand-navy">
        <?= $isEn ? 'Track Your Customs Shipment' : 'تتبع حالة شحنتك الجمركية' ?>
      </h1>
      <p class="text-sm sm:text-base text-gray-600 max-w-xl mx-auto font-normal">
        <?= $isEn ? 'Enter your shipment reference number, Bill of Lading (B/L), or Customs Declaration number to check the current stage and customs lane.' : 'أدخل رقم مرجع الشحنة أو بوليصة الشحن (B/L) أو رقم البيان الجمركي للاطلاع على المرحلة الحالية والمسار الجمركي.' ?>
      </p>
    </div>

    <!-- Search Form Card -->
    <div class="bg-white p-6 md:p-8 rounded-3xl border border-slate-200/80 shadow-lg mb-10">
      <form action="<?= \Madar\View::url('track') ?>" method="GET" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
          <input type="text" name="ref" value="<?= htmlspecialchars($query ?? '') ?>" required
                 placeholder="<?= $isEn ? 'e.g., MAD-98421 or MAEU-94827110' : 'مثال: MAD-98421 أو MAEU-94827110 أو 24-1049281' ?>" dir="ltr"
                 class="w-full px-5 py-3.5 pr-12 rounded-2xl bg-slate-50 border border-slate-300 text-sm font-code-tracking focus:outline-none focus:ring-2 focus:ring-brand-blue">
          <span class="material-symbols-outlined text-slate-400 absolute right-4 top-3.5">search</span>
        </div>
        <button type="submit" class="px-8 py-3.5 rounded-2xl bg-brand-navy hover:bg-brand-blue text-white font-bold text-sm shadow-md transition-all shrink-0">
          <?= $isEn ? 'Track Now' : 'استعلام الآن' ?>
        </button>
      </form>
      <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
        <span><?= $isEn ? 'Direct electronic integration with FASAH platform' : 'ربط إلكتروني مباشر مع منصة «فسح»' ?></span>
        <a href="<?= \Madar\View::url('portal') ?>" class="text-sky-600 font-bold hover:underline"><?= $isEn ? 'Client Phone Login &rarr;' : 'تسجيل الدخول برقم الجوال للعملاء &larr;' ?></a>
      </div>
    </div>

    <!-- Error message if not found -->
    <?php if (!empty($error)): ?>
      <div class="p-6 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-sm font-semibold text-center mb-10">
        <span class="material-symbols-outlined text-2xl mb-1 block">error</span>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <!-- Shipment Result Card -->
    <?php if (!empty($shipment)): ?>
      <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden mb-10">
        
        <!-- Header -->
        <div class="bg-brand-navy text-white p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <div class="flex items-center gap-3">
              <span class="font-code-tracking text-2xl font-black text-sky-400" dir="ltr"><?= htmlspecialchars($shipment['tracking_no']) ?></span>
              <span class="px-3 py-1 rounded-full bg-white/10 text-white text-xs font-bold"><?= htmlspecialchars($shipment['service_label']) ?></span>
            </div>
            <p class="text-xs text-slate-300 mt-1"><?= $isEn ? 'Port / Terminal:' : 'المنفذ:' ?> <?= htmlspecialchars($shipment['port_name']) ?></p>
          </div>

          <!-- Customs Track Badge -->
          <div>
            <?php if ($shipment['customs_track'] === 'green'): ?>
              <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-sky-500/20 text-sky-200 text-xs font-bold border border-sky-500/40">
                <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                <?= $isEn ? 'Green Lane (Instant Clearance)' : 'المسار الأخضر (فسح فوري)' ?>
              </span>
            <?php elseif ($shipment['customs_track'] === 'yellow'): ?>
              <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-amber-500/20 text-sky-300 text-xs font-bold border border-amber-500/40">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                <?= $isEn ? 'Yellow Lane (Document Audit)' : 'المسار الأصفر (تدقيق وثائقي)' ?>
              </span>
            <?php else: ?>
              <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-red-500/20 text-red-300 text-xs font-bold border border-red-500/40">
                <span class="w-2 h-2 rounded-full bg-red-400"></span>
                <?= $isEn ? 'Red Lane (Physical Inspection)' : 'المسار الأحمر (معاينة وتفتيش)' ?>
              </span>
            <?php endif; ?>
          </div>
        </div>

        <!-- Body -->
        <div class="p-6 sm:p-8 space-y-6">
          
          <!-- Current Stage Box -->
          <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
            <span class="text-xs text-slate-500 font-bold block mb-1"><?= $isEn ? 'Current Stage:' : 'المرحلة الحالية:' ?></span>
            <h3 class="text-lg font-bold text-brand-navy"><?= htmlspecialchars($shipment['current_stage_label']) ?></h3>
            <?php if (!empty($shipment['current_stage_note'])): ?>
              <p class="text-xs text-slate-600 mt-1 leading-relaxed"><?= htmlspecialchars($shipment['current_stage_note']) ?></p>
            <?php endif; ?>
          </div>

          <!-- Details Grid -->
          <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
            <div class="p-3 rounded-xl bg-slate-50">
              <span class="text-slate-400 block mb-0.5"><?= $isEn ? 'Bill of Lading (B/L):' : 'رقم البوليصة (B/L):' ?></span>
              <span class="font-code-tracking font-bold text-slate-800" dir="ltr"><?= htmlspecialchars($shipment['bl_number'] ?: ($isEn ? 'Pending Retrieval' : 'قيد السحب')) ?></span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
              <span class="text-slate-400 block mb-0.5"><?= $isEn ? 'Customs Declaration:' : 'البيان الجمركي:' ?></span>
              <span class="font-code-tracking font-bold text-slate-800" dir="ltr"><?= htmlspecialchars($shipment['customs_declaration_no'] ?: ($isEn ? 'Pending Issuance' : 'قيد الإصدار')) ?></span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
              <span class="text-slate-400 block mb-0.5"><?= $isEn ? 'Containers / Packages:' : 'الحاويات / الطرود:' ?></span>
              <span class="font-bold text-slate-800"><?= (int)$shipment['containers_count'] ?> <?= $isEn ? 'Containers' : 'حاوية' ?> / <?= (int)$shipment['packages_count'] ?> <?= $isEn ? 'Packages' : 'طرد' ?></span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50">
              <span class="text-slate-400 block mb-0.5"><?= $isEn ? 'Field Broker:' : 'المخلص الميداني:' ?></span>
              <span class="font-bold text-slate-800"><?= htmlspecialchars($shipment['assigned_agent_name'] ?: ($isEn ? 'Port Terminal Team' : 'فريق الميناء')) ?></span>
            </div>
          </div>

          <!-- Portal Prompt -->
          <div class="p-6 rounded-2xl bg-brand-lightBlue/60 border border-brand-lightBlue flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="<?= $isEn ? 'text-left' : 'text-right' ?>">
              <h4 class="text-sm font-bold text-brand-navy"><?= $isEn ? 'Are you the owner of this shipment?' : 'هل أنت صاحب هذه الشحنة؟' ?></h4>
              <p class="text-xs text-slate-600 mt-0.5"><?= $isEn ? 'Log in with your registered phone number to view the full timeline, upload documents, and download clearance cards.' : 'سجل دخولك عبر رقم الجوال المعتمد لاستعراض الخط الزمني الكامل ورفع الوثائق وتنزيل بطاقات الفسح.' ?></p>
            </div>
            <a href="<?= \Madar\View::url('portal') ?>" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] text-white text-xs font-bold shadow-md hover:from-sky-600 hover:to-[#0A192F] transition-all shrink-0">
              <?= $isEn ? 'Access Client Portal &rarr;' : 'دخول بوابة العميل &larr;' ?>
            </a>
          </div>

        </div>

      </div>
    <?php endif; ?>

  </div>
</div>
