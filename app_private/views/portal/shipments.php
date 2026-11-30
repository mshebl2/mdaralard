<!-- BEGIN: Client Shipments & Transactions List Page -->
<div class="space-y-8">
  
  <!-- Header & Client Welcome -->
  <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pb-6 border-b border-slate-200">
    <div>
      <div class="flex items-center gap-2">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">معاملاتي وشحناتي المسجلة</h1>
        <span class="px-3 py-0.5 rounded-full bg-brand-lightBlue text-brand-blue text-xs font-bold">
          <?= count($shipments) + count($quotes ?? []) ?> معاملة
        </span>
      </div>
      <p class="text-xs sm:text-sm text-slate-500 mt-1">
        مرحباً بك يا <strong class="text-brand-navy"><?= htmlspecialchars($client['name']) ?></strong> <?= !empty($client['company_name']) ? '(' . htmlspecialchars($client['company_name']) . ')' : '' ?>. تتبع طلبات التسعير، ردود الإدارة المباشرة، وحالة الفسح الجمركي.
      </p>
    </div>

    <div class="flex items-center gap-3">
      <a href="<?= \Madar\View::url('quote') ?>" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md shadow-sky-900/20 transition-all flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">add</span>
        <span>طلب تسعير ومعاملة جديدة</span>
      </a>
    </div>
  </div>

  <?php 
    $quotesList = $quotes ?? [];
    $whatsappSetting = \Madar\View::setting('contact_whatsapp', \Madar\View::setting('contact_phone', '966500000000'));
    $cleanWhatsapp = preg_replace('/[^0-9]/', '', $whatsappSetting);
    $unreads = array_filter($quotesList, fn($item) => !empty($item['admin_reply']) && empty($item['is_client_read']));
  ?>

  <!-- NEW OFFICIAL REPLIES NOTIFICATION BANNER -->
  <?php if (!empty($unreads)): ?>
    <div class="space-y-3">
      <?php foreach ($unreads as $uq): ?>
        <div class="p-5 sm:p-6 rounded-3xl bg-gradient-to-r from-sky-50 via-blue-50 to-emerald-50/50 border-2 border-sky-400 shadow-md flex flex-col md:flex-row items-start md:items-center justify-between gap-4" id="unread-alert-<?= $uq['id'] ?>">
          <div class="flex items-start gap-3.5">
            <span class="w-10 h-10 rounded-2xl bg-gradient-to-r from-sky-500 to-[#1467B3] text-white flex items-center justify-center shrink-0 shadow-md">
              <span class="material-symbols-outlined text-xl">mark_chat_unread</span>
            </span>
            <div>
              <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-black animate-pulse">رد جديد متاح</span>
                <h3 class="text-sm sm:text-base font-extrabold text-brand-navy">
                  وردك رد رسمي من إدارة مدار الأرض على المعاملة رقم <span class="font-code-tracking font-bold text-sky-800" dir="ltr"><?= htmlspecialchars($uq['reference_no']) ?></span>
                </h3>
              </div>
              <p class="text-xs text-slate-700 mt-1 line-clamp-2 leading-relaxed font-medium">
                "<?= htmlspecialchars($uq['admin_reply']) ?>"
              </p>
            </div>
          </div>

          <div class="flex items-center gap-2 shrink-0 w-full md:w-auto justify-end">
            <a href="#quote-ref-<?= htmlspecialchars($uq['reference_no']) ?>" onclick="highlightQuoteCard('quote-ref-<?= htmlspecialchars($uq['reference_no']) ?>', 'quote_<?= $uq['id'] ?>')"
               class="px-5 py-2.5 rounded-xl bg-brand-blue hover:bg-sky-600 text-white text-xs font-bold shadow-md transition-all flex items-center gap-1.5">
              <span>عرض تفاصيل الرد</span>
              <span class="material-symbols-outlined text-sm">arrow_downward</span>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- SECTION 1: Quotes and Direct Requests with Admin Replies -->
  <?php if (!empty($quotesList)): ?>
    <section class="space-y-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-brand-navy text-xl">rate_review</span>
          <h2 class="text-lg font-extrabold text-brand-navy">طلبات التخليص وعروض الأسعار (الردود المباشرة)</h2>
          <span class="px-2.5 py-0.5 rounded-full bg-sky-100 text-sky-900 text-[11px] font-bold">
            <?= count($quotesList) ?> طلب
          </span>
        </div>
        <p class="text-xs text-slate-500 hidden sm:block">يتم تحديث الردود وحالة المعاملة مباشرة من لوحة التحكم</p>
      </div>

      <div class="grid grid-cols-1 gap-5">
        <?php foreach ($quotesList as $q): ?>
          <?php
            $statusLabels = [
              'new'          => ['label' => 'جديد - قيد الاستلام', 'class' => 'bg-sky-50 text-sky-800 border-sky-200'],
              'under_review' => ['label' => 'قيد المراجعة والتدقيق', 'class' => 'bg-slate-100 text-slate-800 border-slate-300'],
              'quoted'       => ['label' => 'تم التسعير وإرسال العرض', 'class' => 'bg-sky-100 text-sky-900 border-sky-300'],
              'in_progress'  => ['label' => 'جاري التخليص والمتابعة', 'class' => 'bg-blue-50 text-blue-800 border-blue-200'],
              'cleared'      => ['label' => 'تم الفسح الجمركي بنجاح', 'class' => 'bg-sky-50 text-brand-navy border-sky-200 font-bold'],
              'delivered'    => ['label' => 'تم التسليم النهائي', 'class' => 'bg-blue-100 text-blue-900 border-blue-300'],
              'converted'    => ['label' => 'معتمدة ومحولة لشحنة', 'class' => 'bg-slate-100 text-brand-navy border-slate-300'],
              'rejected'     => ['label' => 'معتذر عنها / ملغاة', 'class' => 'bg-slate-100 text-slate-500 border-slate-200']
            ];
            $st = $statusLabels[$q['status'] ?? 'new'] ?? ['label' => $q['status'], 'class' => 'bg-slate-100 text-slate-700 border-slate-200'];
            $serviceLabels = [
              'sea_import'   => 'تخليص وارد بحري',
              'air_import'   => 'تخليص وارد جوي',
              'land_import'  => 'تخليص بري',
              'export'       => 'تخليص صادر',
              'transit'      => 'ترانزيت ومناطق حرة',
              'saber_sfda'   => 'شهادات سابر والغذاء والدواء',
              'consultation' => 'استشارة وتعريفة جمركية'
            ];
            $svcName = $serviceLabels[$q['service_type'] ?? ''] ?? ($q['service_type'] ?? 'تخليص جمركي');
          ?>

          <div id="quote-ref-<?= htmlspecialchars($q['reference_no']) ?>" class="quote-card-item bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all duration-300 p-6 sm:p-7 space-y-4">
            
            <!-- Top Bar: Reference, Date, Status -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
              <div class="flex flex-wrap items-center gap-2.5">
                <span class="font-code-tracking text-base sm:text-lg font-black text-brand-navy" dir="ltr"><?= htmlspecialchars($q['reference_no']) ?></span>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold"><?= htmlspecialchars($svcName) ?></span>
                <?php if (!empty($q['port_name'])): ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs"><?= htmlspecialchars($q['port_name']) ?></span>
                <?php endif; ?>
              </div>

              <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold border <?= $st['class'] ?>">
                  <?= $st['label'] ?>
                </span>
                <span class="text-[11px] text-slate-400 font-medium">
                  <?= date('Y-m-d H:i', strtotime($q['created_at'])) ?>
                </span>
              </div>
            </div>

            <!-- Request Details Summary -->
            <?php if (!empty($q['shipment_details'])): ?>
              <div class="bg-slate-50/70 p-3.5 rounded-2xl text-xs text-slate-600 leading-relaxed border border-slate-100">
                <strong class="text-slate-800 block mb-1">تفاصيل ومواصفات الشحنة:</strong>
                <?= nl2br(htmlspecialchars($q['shipment_details'])) ?>
              </div>
            <?php endif; ?>

            <!-- Attached Documents List -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
              <span class="font-bold text-slate-700 flex items-center gap-1">
                <span class="material-symbols-outlined text-sm text-slate-500">attach_file</span>
                <span>المستندات المرفقة:</span>
              </span>

              <?php if (!empty($q['attachment_path'])): ?>
                <a href="<?= \Madar\View::url('portal/quote/' . $q['id'] . '/attachment') ?>" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-100 hover:bg-brand-blue/10 text-brand-blue font-bold border border-slate-200 transition-colors">
                  <span class="material-symbols-outlined text-sm">description</span>
                  <span>عرض الملف المرفق (<?= htmlspecialchars(pathinfo($q['attachment_path'], PATHINFO_EXTENSION)) ?>)</span>
                </a>
              <?php else: ?>
                <span class="text-slate-400 italic">لم ترفق ملفات مع هذا الطلب</span>
              <?php endif; ?>
            </div>

            <!-- ADMIN OFFICIAL REPLY BOX -->
            <?php if (!empty($q['admin_reply'])): ?>
              <div class="mt-3 p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-sky-50 to-blue-50/70 border border-sky-200/90 shadow-sm space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-brand-blue text-white flex items-center justify-center text-xs shadow-sm">
                      <span class="material-symbols-outlined text-sm">mark_chat_read</span>
                    </span>
                    <h4 class="font-bold text-xs sm:text-sm text-brand-navy">رد وتسعيرة الإدارة الرسمية:</h4>
                  </div>
                  <?php if (!empty($q['reply_date'])): ?>
                    <span class="text-[11px] font-semibold text-brand-blue">
                      تاريخ الرد: <?= date('d M Y - H:i', strtotime($q['reply_date'])) ?>
                    </span>
                  <?php endif; ?>
                </div>

                <div class="text-xs sm:text-sm text-slate-800 leading-relaxed font-medium bg-white/90 p-3.5 rounded-xl border border-sky-100">
                  <?= nl2br(htmlspecialchars($q['admin_reply'])) ?>
                </div>

                <!-- Action Button: Reply / Chat via WhatsApp -->
                <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                  <?php 
                    $waText = "السلام عليكم ورحمة الله، بخصوص الرد على المعاملة رقم (" . $q['reference_no'] . ")، أود الاستفسار عن: ";
                    $waLink = "https://wa.me/" . $cleanWhatsapp . "?text=" . rawurlencode($waText);
                  ?>
                  <a href="<?= $waLink ?>" target="_blank"
                     class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-blue hover:bg-sky-600 text-white text-xs font-bold transition-all shadow-sm">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                      <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.699c.971.53 1.77.813 2.796.813 3.179 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.999-5.768-5.999zm3.385 8.163c-.145.411-.847.781-1.177.83-.329.049-.757.069-2.222-.538-1.745-.724-2.884-2.5-2.971-2.617-.087-.116-.708-.941-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.299.144.347.491 1.2.534 1.288.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.353.101.173.449.741.964 1.2 1.01.899 1.488.941 1.69.839.203-.102.261-.202.376-.347.116-.145.261-.174.406-.116.145.058.917.433 1.076.512.159.079.264.118.304.188.04.07.04.707-.105 1.118z"/>
                    </svg>
                    <span>الرد أو المتابعة عبر واتساب</span>
                  </a>
                </div>
              </div>
            <?php else: ?>
              <div class="mt-2 p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between text-xs text-slate-500">
                <div class="flex items-center gap-2">
                  <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                  <span>المعاملة قيد تدقيق فريق العمليات، وسيظهر الرد والتسعيرة هنا وفوراً عبر واتساب.</span>
                </div>
                <?php 
                  $waText = "السلام عليكم ورحمة الله، أود الاستفسار عن حالة المعاملة رقم (" . $q['reference_no'] . ")";
                  $waLink = "https://wa.me/" . $cleanWhatsapp . "?text=" . rawurlencode($waText);
                ?>
                <a href="<?= $waLink ?>" target="_blank" class="text-brand-blue font-bold hover:underline shrink-0">استعجال الطلب &larr;</a>
              </div>
            <?php endif; ?>

          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>


  <!-- SECTION 2: Active Customs Shipments Tracker -->
  <section class="space-y-4 pt-4 border-t border-slate-200">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-brand-navy text-xl">directions_boat</span>
        <h2 class="text-lg font-extrabold text-brand-navy">الشحنات والبيانات الجمركية الميدانية</h2>
        <span class="px-2.5 py-0.5 rounded-full bg-brand-lightBlue text-brand-blue text-[11px] font-bold">
          <?= count($shipments) ?> شحنة
        </span>
      </div>

      <!-- Search Input -->
      <form action="<?= \Madar\View::url('portal/shipments') ?>" method="GET" class="w-full md:w-72 relative">
        <input type="text" name="q" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="بحث بالمرجع أو البوليصة..." dir="ltr"
               class="w-full px-4 py-2 pr-10 rounded-full bg-white border border-slate-200 text-xs font-code-tracking focus:outline-none focus:ring-2 focus:ring-brand-blue">
        <span class="material-symbols-outlined text-slate-400 text-sm absolute right-3 top-2.5">search</span>
      </form>
    </div>

    <!-- Shipments Cards List -->
    <?php if (empty($shipments) && empty($quotesList)): ?>
      <div class="p-12 text-center bg-white rounded-3xl border border-slate-200 space-y-3">
        <span class="material-symbols-outlined text-4xl text-slate-300">inventory_2</span>
        <h3 class="text-lg font-bold text-slate-700">لا توجد معاملات أو شحنات مسجلة</h3>
        <p class="text-xs text-slate-500 max-w-md mx-auto">
          يمكنك في أي وقت تقديم طلب تسعير أو إرسال تفاصيل شحنتك الميدانية وسيقوم فريق مدار الأرض بمتابعتها فوراً.
        </p>
        <a href="<?= \Madar\View::url('quote') ?>" class="inline-block px-5 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] text-white text-xs font-bold shadow-md hover:from-sky-600 hover:to-[#0A192F] transition-all">طلب تسعير وقيد معاملة جديدة &larr;</a>
      </div>
    <?php elseif (empty($shipments)): ?>
      <div class="p-6 text-center bg-slate-50 rounded-2xl border border-slate-200 text-xs text-slate-500">
        شحناتك المسجلة حالياً تظهر في قسم طلبات التخليص أعلاه مع ردود الإدارة المباشرة.
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 gap-6">
        <?php foreach ($shipments as $s): ?>
          <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-md transition-shadow p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            
            <!-- Column 1: Info -->
            <div class="space-y-3 flex-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="font-code-tracking text-lg font-black text-brand-blue" dir="ltr"><?= htmlspecialchars($s['tracking_no']) ?></span>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold"><?= htmlspecialchars($s['service_label']) ?></span>
                
                <!-- Customs Track Badge -->
                <?php if ($s['customs_track'] === 'green'): ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-bold flex items-center gap-1 border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> المسار الأخضر
                  </span>
                <?php elseif ($s['customs_track'] === 'yellow'): ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-bold flex items-center gap-1 border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> المسار الأصفر
                  </span>
                <?php else: ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-red-50 text-red-800 text-[11px] font-bold flex items-center gap-1 border border-red-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> المسار الأحمر
                  </span>
                <?php endif; ?>
              </div>

              <!-- Current Stage and Note -->
              <div class="space-y-1">
                <div class="flex items-center gap-2">
                  <span class="status-badge-pill bg-brand-lightBlue text-brand-navy">
                    <?= htmlspecialchars($s['status_label']) ?>
                  </span>
                  <span class="text-xs text-slate-400 font-medium">• آخر تحديث: <?= date('d M Y - H:i', strtotime($s['updated_at'])) ?></span>
                </div>
                <p class="text-xs sm:text-sm text-slate-700 font-bold"><?= htmlspecialchars($s['current_stage_label']) ?></p>
                <?php if (!empty($s['current_stage_note'])): ?>
                  <p class="text-xs text-slate-500 leading-relaxed"><?= htmlspecialchars($s['current_stage_note']) ?></p>
                <?php endif; ?>
              </div>

              <!-- Quick Meta Details -->
              <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500 pt-2 border-t border-slate-100">
                <div>المنفذ: <strong class="text-slate-700"><?= htmlspecialchars($s['port_name']) ?></strong></div>
                <div>B/L: <strong class="text-slate-700 font-code-tracking" dir="ltr"><?= htmlspecialchars($s['bl_number'] ?: 'قيد السحب') ?></strong></div>
                <div>البيان: <strong class="text-slate-700 font-code-tracking" dir="ltr"><?= htmlspecialchars($s['customs_declaration_no'] ?: 'قيد الإجراء') ?></strong></div>
              </div>
            </div>

            <!-- Column 2: Documents status & Action CTA -->
            <div class="w-full md:w-auto shrink-0 flex flex-col items-start md:items-end gap-3 pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
              <?php if (!empty($s['action_required_for_client'])): ?>
                <span class="px-3 py-1 rounded-full bg-amber-500 text-white text-[11px] font-bold flex items-center gap-1 animate-pulse">
                  <span class="material-symbols-outlined text-sm">priority_high</span>
                  <span>مطلوب إجراء منك</span>
                </span>
              <?php endif; ?>

              <?php if (!empty($s['missing_docs']) && $s['missing_docs'] > 0): ?>
                <span class="text-xs font-bold text-amber-700 bg-amber-50 px-3 py-1 rounded-xl border border-amber-200">
                  بانتظار رفع <?= (int)$s['missing_docs'] ?> مستندات
                </span>
              <?php else: ?>
                <span class="text-xs font-bold text-emerald-800 bg-emerald-50 px-3 py-1 rounded-xl border border-emerald-200 flex items-center gap-1">
                  <span class="material-symbols-outlined text-sm">verified</span>
                  <span>المستندات مدققة بالكامل</span>
                </span>
              <?php endif; ?>

              <a href="<?= \Madar\View::url("portal/shipment/{$s['tracking_no']}") ?>" class="w-full md:w-auto px-6 py-2.5 rounded-full bg-brand-navy hover:bg-brand-blue text-white text-xs font-bold transition-all shadow-sm flex items-center justify-center gap-2">
                <span>عرض المسار والمستندات</span>
                <span class="material-symbols-outlined text-sm transform -rotate-45">arrow_forward</span>
              </a>
            </div>

          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- Helpful Guide Card -->
  <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-4">
    <div class="flex items-center gap-3">
      <span class="material-symbols-outlined text-2xl text-sky-600">help</span>
      <h3 class="text-lg font-bold text-brand-navy">إرشادات متابعة معاملاتك</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-slate-600 leading-relaxed font-normal">
      <div>
        <strong class="text-slate-800 block mb-1">1. إرسال المستندات وتفاصيل المعاملة</strong>
        تأكد من إرفاق بوليصة الشحن والفاتورة التجارية عبر نموذج تقديم الطلب لمراجعتها فوراً وتسعيرها بدقة.
      </div>
      <div>
        <strong class="text-slate-800 block mb-1">2. مطابقة رقم الجوال المسجل</strong>
        تأكد من تسجيل الدخول بنفس رقم الجوال المسجل في طلبك لتظهر لك المعاملات والردود فور صدورها.
      </div>
      <div>
        <strong class="text-slate-800 block mb-1">3. التواصل المباشر مع العمليات</strong>
        يمكنك في أي لحظة التواصل مع فريق العمليات الميدانية على الرقم الموحد <strong><?= htmlspecialchars(\Madar\View::setting('contact_phone', '+966 13 833 0000')) ?></strong> أو عبر واتساب لمتابعة الفسح.
      </div>
    </div>
  </div>

  <script>
    function highlightQuoteCard(cardId, notifId) {
      const el = document.getElementById(cardId);
      if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.classList.add('ring-4', 'ring-sky-400', 'bg-sky-50/40');
        setTimeout(() => {
          el.classList.remove('ring-4', 'ring-sky-400', 'bg-sky-50/40');
        }, 3500);
      }
      if (notifId) {
        const fd = new FormData();
        fd.append('id', notifId);
        fd.append('csrf_token', '<?= \Madar\Security::csrfToken() ?>');
        fetch('<?= \Madar\View::url("portal/notifications/mark-read") ?>', {
          method: 'POST',
          body: fd,
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      if (window.location.hash) {
        const targetId = window.location.hash.substring(1);
        setTimeout(() => highlightQuoteCard(targetId), 200);
      }
    });
  </script>

</div>
