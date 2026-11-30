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

    <!-- Quote / RFQ Inquiry Result Card (With Official Company Reply) -->
    <?php if (!empty($quote)): ?>
      <?php
        $stLabels = [
          'new'          => ['label' => $isEn ? 'New - Under Processing' : 'طلب جديد - قيد المراجعة', 'class' => 'bg-sky-50 text-sky-800 border-sky-300'],
          'under_review' => ['label' => $isEn ? 'Under Review & Audit' : 'قيد المراجعة والتدقيق الجمركي', 'class' => 'bg-slate-100 text-slate-800 border-slate-300'],
          'quoted'       => ['label' => $isEn ? 'Quotation Ready & Replied' : 'تم الرد وتجهيز عرض السعر', 'class' => 'bg-emerald-50 text-emerald-900 border-emerald-300'],
          'in_progress'  => ['label' => $isEn ? 'In Clearance Progress' : 'جاري الفسح الجمركي بالميناء', 'class' => 'bg-blue-50 text-blue-900 border-blue-300'],
          'cleared'      => ['label' => $isEn ? 'Cleared Successfully' : 'تم الفسح الجمركي بنجاح', 'class' => 'bg-emerald-100 text-emerald-900 border-emerald-400 font-bold'],
          'delivered'    => ['label' => $isEn ? 'Delivered' : 'تم التسليم النهائي', 'class' => 'bg-blue-100 text-blue-900 border-blue-400'],
          'converted'    => ['label' => $isEn ? 'Converted to Active Shipment' : 'معتمدة ومحولة لشحنة نشطة', 'class' => 'bg-slate-100 text-slate-800 border-slate-300'],
          'rejected'     => ['label' => $isEn ? 'Declined' : 'معتذر عنها', 'class' => 'bg-slate-100 text-slate-500 border-slate-200']
        ];
        $st = $stLabels[$quote['status'] ?? 'new'] ?? ['label' => $quote['status'], 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
        $cleanWaPhone = preg_replace('/[^0-9]/', '', \Madar\View::setting('contact_whatsapp', \Madar\View::setting('contact_phone', '966500000000')));
      ?>
      <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden mb-10">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-brand-navy to-[#0A192F] text-white p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
          <div>
            <div class="flex items-center gap-3">
              <span class="font-code-tracking text-2xl font-black text-sky-400" dir="ltr"><?= htmlspecialchars($quote['reference_no']) ?></span>
              <span class="px-3 py-1 rounded-full bg-white/10 text-white text-xs font-bold"><?= $isEn ? 'Quotation / Custom Clearance RFQ' : 'طلب تسعير ومعاملة جمركية' ?></span>
            </div>
            <p class="text-xs text-slate-300 mt-1"><?= $isEn ? 'Client / Importer:' : 'العميل المستورد:' ?> <strong class="text-white"><?= htmlspecialchars($quote['client_name']) ?></strong> <?= !empty($quote['company_name']) ? '— ' . htmlspecialchars($quote['company_name']) : '' ?></p>
          </div>

          <div>
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold border <?= $st['class'] ?>">
              <?= $st['label'] ?>
            </span>
          </div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
          
          <!-- OFFICIAL COMPANY REPLY (HIGHLIGHTED) -->
          <?php if (!empty($quote['admin_reply'])): ?>
            <div class="p-6 rounded-3xl bg-gradient-to-r from-sky-50 via-blue-50/70 to-emerald-50/40 border-2 border-sky-400/80 shadow-md space-y-3">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                  <span class="w-8 h-8 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] text-white flex items-center justify-center text-sm shadow-md">
                    <span class="material-symbols-outlined text-base">verified</span>
                  </span>
                  <div>
                    <h3 class="text-sm sm:text-base font-black text-brand-navy"><?= $isEn ? 'Official Company Reply & Quotation:' : 'الرد الرسمي وتفاصيل التسعيرة من إدارة مدار الأرض:' ?></h3>
                    <?php if (!empty($quote['reply_date'])): ?>
                      <span class="text-[11px] text-sky-700 font-bold"><?= $isEn ? 'Reply Date:' : 'تاريخ الرد:' ?> <?= date('d M Y - H:i', strtotime($quote['reply_date'])) ?></span>
                    <?php endif; ?>
                  </div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold flex items-center gap-1">
                  <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                  <span><?= $isEn ? 'Active Reply' : 'رد معتمد ومتاح' ?></span>
                </span>
              </div>

              <div class="bg-white/95 p-4 sm:p-5 rounded-2xl border border-sky-200 text-slate-800 text-xs sm:text-sm leading-relaxed font-medium shadow-inner">
                <?= nl2br(htmlspecialchars($quote['admin_reply'])) ?>
              </div>

              <!-- WhatsApp Direct Action -->
              <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                <p class="text-xs text-slate-500"><?= $isEn ? 'You can confirm this quote or request more details directly with our customs broker:' : 'يمكنك اعتماد عرض السعر أو الاستفسار عن تفاصيل المعاملة مباشرة مع أخصائي الجمارك:' ?></p>
                <?php 
                  $waTxt = "السلام عليكم، بخصوص الرد على المعاملة رقم (" . $quote['reference_no'] . ")، أود الاستفسار عن: ";
                  $waUrl = "https://wa.me/{$cleanWaPhone}?text=" . rawurlencode($waTxt);
                ?>
                <a href="<?= $waUrl ?>" target="_blank"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md transition-all">
                  <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.971.53 1.77.813 2.796.813 3.179 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.999-5.768-5.999zm3.385 8.163c-.145.411-.847.781-1.177.83-.329.049-.757.069-2.222-.538-1.745-.724-2.884-2.5-2.971-2.617-.087-.116-.708-.941-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.299.144.347.491 1.2.534 1.288.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.353.101.173.449.741.964 1.2 1.01.899 1.488.941 1.69.839.203-.102.261-.202.376-.347.116-.145.261-.174.406-.116.145.058.917.433 1.076.512.159.079.264.118.304.188.04.07.04.707-.105 1.118z"/></svg>
                  <span><?= $isEn ? 'Reply & Confirm via WhatsApp' : 'الرد والاعتماد عبر واتساب' ?></span>
                </a>
              </div>
            </div>
          <?php else: ?>
            <div class="p-5 rounded-2xl bg-sky-50/70 border border-sky-200 text-xs text-sky-900 flex items-center justify-between">
              <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-sky-500 animate-pulse"></span>
                <span><?= $isEn ? 'Your inquiry is currently being evaluated by our customs operations desk. The reply will appear here shortly.' : 'طلبك قيد المراجعة وحساب التكاليف لدى فريق العمليات الجمركية. سيظهر الرد الرسمي هنا فور اعتماده.' ?></span>
              </div>
              <a href="https://wa.me/<?= $cleanWaPhone ?>?text=<?= rawurlencode("السلام عليكم، أود متابعة الطلب رقم " . $quote['reference_no']) ?>" target="_blank"
                 class="text-sky-700 font-bold hover:underline shrink-0">
                <?= $isEn ? 'Expedite Inquiry &rarr;' : 'استعجال المعاملة &larr;' ?>
              </a>
            </div>
          <?php endif; ?>

          <!-- Shipment Details & Specifications -->
          <?php if (!empty($quote['shipment_details'])): ?>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 text-xs text-slate-700 leading-relaxed">
              <strong class="text-slate-900 block mb-1"><?= $isEn ? 'Shipment Details:' : 'تفاصيل الشحنة والبضاعة المحددة:' ?></strong>
              <?= nl2br(htmlspecialchars($quote['shipment_details'])) ?>
            </div>
          <?php endif; ?>

          <!-- Access Portal -->
          <div class="p-5 rounded-2xl bg-brand-lightBlue/50 border border-brand-lightBlue flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
              <h4 class="text-sm font-bold text-brand-navy"><?= $isEn ? 'Manage All Your Declarations' : 'متابعة كافة معاملاتك وشحناتك' ?></h4>
              <p class="text-xs text-slate-600 mt-0.5"><?= $isEn ? 'Enter your mobile number to view all quotations and active customs declarations.' : 'سجل دخولك برقم جوالك للاطلاع على جميع عروض الأسعار والشحنات النشطة.' ?></p>
            </div>
            <a href="<?= \Madar\View::url('portal') ?>" class="px-6 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] text-white text-xs font-bold shadow-md hover:from-sky-600 hover:to-[#0A192F] transition-all shrink-0">
              <?= $isEn ? 'Client Portal &rarr;' : 'دخول بوابة العميل &larr;' ?>
            </a>
          </div>

        </div>

      </div>
    <?php endif; ?>

  </div>
</div>
