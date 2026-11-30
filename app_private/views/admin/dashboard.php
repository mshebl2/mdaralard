<!-- BEGIN: Staff Dashboard Overview Page (Matching Stitch Screen _10) -->
<div class="space-y-8">
  
  <!-- Welcome Banner -->
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
    <div>
      <div class="flex items-center gap-2">
        <h1 class="text-2xl sm:text-3xl font-black text-brand-navy">
          مرحباً <?= htmlspecialchars($user['name']) ?> 👋
        </h1>
        <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold">
          نظام العمليات نشط
        </span>
      </div>
      <p class="text-xs sm:text-sm text-slate-500 mt-1">
        إليك نظرة عامة شاملة على مسارات الشحنات الجمركية، طلبات عروض الأسعار، والمستندات المنتظرة للتدقيق بالمنافذ.
      </p>
    </div>

    <div class="flex items-center gap-3">
      <a href="<?= \Madar\View::url('admin/shipments/create') ?>" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white text-xs font-bold shadow-md shadow-sky-900/20 transition-all flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">add</span>
        <span>قيد شحنة جديدة</span>
      </a>
      <a href="<?= \Madar\View::url('admin/quotes') ?>" class="px-5 py-2.5 rounded-full bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-bold transition-all flex items-center gap-1.5">
        <span class="material-symbols-outlined text-sm">request_quote</span>
        <span>طلبات الأسعار (<?= (int)$newQuotes ?>)</span>
      </a>
    </div>
  </div>

  <!-- 4 Stats Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    
    <!-- Stat 1: Active Shipments -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500">الشحنات النشطة</span>
        <div class="w-10 h-10 rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center">
          <span class="material-symbols-outlined text-xl">local_shipping</span>
        </div>
      </div>
      <div class="text-3xl font-black text-brand-navy"><?= (int)$activeShipments ?></div>
      <p class="text-[11px] text-slate-400">قيد المتابعة بالموانئ والمنافذ</p>
    </div>

    <!-- Stat 2: New Quotes -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500">طلبات عروض الأسعار</span>
        <div class="w-10 h-10 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center">
          <span class="material-symbols-outlined text-xl">request_quote</span>
        </div>
      </div>
      <div class="text-3xl font-black text-sky-600"><?= (int)$newQuotes ?></div>
      <p class="text-[11px] text-slate-400">طلبات واردة جديدة بانتظار التسعير</p>
    </div>

    <!-- Stat 3: Pending Documents -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500">مستندات قيد التدقيق</span>
        <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center">
          <span class="material-symbols-outlined text-xl">pending_actions</span>
        </div>
      </div>
      <div class="text-3xl font-black text-amber-800"><?= (int)$pendingDocs ?></div>
      <p class="text-[11px] text-slate-400">ملفات مرفوعة أو ناقصة بالمعاملات</p>
    </div>

    <!-- Stat 4: Total Cleared -->
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-3">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500">تم الفسح الجمركي</span>
        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
          <span class="material-symbols-outlined text-xl">verified</span>
        </div>
      </div>
      <div class="text-3xl font-black text-emerald-700"><?= (int)$clearedShipments ?></div>
      <p class="text-[11px] text-slate-400">شحنات اكتمل فسحها بنجاح</p>
    </div>

  </div>

  <!-- Two Columns: Urgent Operations & Recent Quotes -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Urgent Operations Column (Span 7) -->
    <div class="lg:col-span-7 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 rounded-full bg-red-500 animate-ping"></span>
          <h3 class="text-base font-bold text-brand-navy">معاملات تحتاج إجراءً فورياً ومتابعة ميدانية</h3>
        </div>
        <a href="<?= \Madar\View::url('admin/shipments?track=red') ?>" class="text-xs text-brand-blue font-bold hover:underline">عرض الكل &larr;</a>
      </div>

      <?php if (empty($urgentShipments)): ?>
        <p class="text-xs text-slate-400 text-center py-6">لا توجد معاملات متأخرة أو حرجة حالياً، كافة المسارات تعمل بانسيابية.</p>
      <?php else: ?>
        <div class="divide-y divide-slate-100">
          <?php foreach ($urgentShipments as $urg): ?>
            <div class="py-3 flex items-center justify-between gap-4">
              <div class="space-y-1">
                <div class="flex items-center gap-2">
                  <span class="font-code-tracking font-bold text-xs text-brand-navy" dir="ltr"><?= htmlspecialchars($urg['tracking_no']) ?></span>
                  <?php if ($urg['customs_track'] === 'red'): ?>
                    <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-[10px] font-bold">مسار أحمر</span>
                  <?php elseif ($urg['action_required_for_client']): ?>
                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">مطلوب مستند</span>
                  <?php endif; ?>
                </div>
                <div class="text-xs font-bold text-slate-800"><?= htmlspecialchars($urg['company_name'] ?: $urg['client_name']) ?></div>
                <div class="text-[11px] text-slate-500"><?= htmlspecialchars($urg['current_stage_label']) ?> • <?= htmlspecialchars($urg['port_name']) ?></div>
              </div>

              <div class="shrink-0 flex items-center gap-2">
                <a href="<?= \Madar\View::url("admin/shipment/{$urg['id']}") ?>" class="px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-brand-navy hover:text-white text-xs font-bold transition-all">
                  معاينة &larr;
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Recent Quotes Column (Span 5) -->
    <div class="lg:col-span-5 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <h3 class="text-base font-bold text-brand-navy flex items-center gap-1.5">
          <span class="material-symbols-outlined text-sky-600 text-lg">mark_email_unread</span>
          <span>أحدث طلبات عروض الأسعار</span>
        </h3>
        <a href="<?= \Madar\View::url('admin/quotes') ?>" class="text-xs text-brand-blue font-bold hover:underline">كافة الطلبات &larr;</a>
      </div>

      <?php if (empty($recentQuotes)): ?>
        <p class="text-xs text-slate-400 text-center py-6">لا توجد طلبات تسعير جديدة.</p>
      <?php else: ?>
        <div class="divide-y divide-slate-100">
          <?php foreach ($recentQuotes as $q): ?>
            <div class="py-3 flex items-center justify-between gap-3">
              <div class="space-y-0.5">
                <div class="flex items-center gap-2">
                  <span class="font-code-tracking font-bold text-xs text-slate-900" dir="ltr"><?= htmlspecialchars($q['reference_no']) ?></span>
                  <?php if ($q['status'] === 'new'): ?>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">جديد</span>
                  <?php elseif ($q['status'] === 'converted'): ?>
                    <span class="px-2 py-0.5 rounded-full bg-blue-100 text-brand-blue text-[10px] font-bold">تم تحويله لشحنة</span>
                  <?php else: ?>
                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold"><?= htmlspecialchars($q['status']) ?></span>
                  <?php endif; ?>
                </div>
                <div class="text-xs font-bold text-slate-800"><?= htmlspecialchars($q['client_name']) ?> <?= !empty($q['company_name']) ? '(' . htmlspecialchars($q['company_name']) . ')' : '' ?></div>
                <div class="text-[11px] text-slate-500 font-code-tracking" dir="ltr"><?= htmlspecialchars($q['phone']) ?></div>
              </div>

              <div class="shrink-0">
                <a href="<?= \Madar\View::url("admin/quote/{$q['id']}") ?>" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-gradient-to-r from-sky-500 to-[#1467B3] hover:text-white text-xs font-bold transition-all">
                  تفاصيل
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- Bottom Grid: Platform Status & Port Performance -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    
    <!-- Quick Response & Quotes Center (Span 4) -->
    <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
      <div class="flex items-center justify-between pb-2 border-b border-slate-100">
        <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">مركز المعاملات والرد السريع</h3>
        <a href="<?= \Madar\View::url('admin/quotes') ?>" class="text-[11px] font-bold text-sky-600 hover:underline">عرض المعاملات &larr;</a>
      </div>
      
      <div class="space-y-3 text-xs">
        <div class="p-3.5 rounded-2xl bg-amber-50/80 border border-amber-200/70 flex items-center justify-between">
          <div class="flex items-center gap-2.5 font-bold text-slate-800">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
            <span>طلبات ومعاملات تحتاج رداً</span>
          </div>
          <a href="<?= \Madar\View::url('admin/quotes') ?>" class="px-2.5 py-1 rounded-xl bg-amber-500 text-white font-bold text-[11px] hover:bg-[#1467B3] transition-colors shadow-sm">مراجعة والرد</a>
        </div>

        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
          <div class="flex items-center gap-2.5 font-bold text-slate-800">
            <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
            <span>ردود الإدارة المباشرة</span>
          </div>
          <span class="text-emerald-700 font-bold">تظهر فورا في بوابة العميل</span>
        </div>

        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
          <div class="flex items-center gap-2.5 font-bold text-slate-800">
            <span class="w-2.5 h-2.5 rounded-full bg-brand-blue"></span>
            <span>إرسال الرد عبر واتساب</span>
          </div>
          <span class="text-brand-blue font-bold">بنقرة واحدة من لوحة التحكم</span>
        </div>
      </div>
    </div>

    <!-- Ports Performance (Span 8) -->
    <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
      <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">مؤشرات الأداء الميداني بالمنافذ (اليوم)</h3>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php foreach ($portsStats as $p): ?>
          <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between">
            <div class="space-y-1">
              <h4 class="font-bold text-xs text-brand-navy"><?= htmlspecialchars($p['name']) ?></h4>
              <p class="text-[11px] text-slate-500"><?= (int)$p['active'] ?> معاملات نشطة • <?= (int)$p['cleared_today'] ?> مفسوحة اليوم</p>
            </div>
            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-white border border-slate-200 text-slate-700">
              <?= htmlspecialchars($p['status']) ?>
            </span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

</div>
