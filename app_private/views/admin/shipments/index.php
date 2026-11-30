<!-- BEGIN: Staff Shipments Table Page (Matching Stitch Screen _11 with corrected status column) -->
<div class="space-y-6">
  
  <!-- Header Bar -->
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-black text-brand-navy">الطلبات والشحنات الجمركية</h1>
      <p class="text-xs text-slate-500 mt-0.5">متابعة دقيقة لكافة المعاملات، المسارات الجمركية، وحالات التدقيق الميداني بالمنافذ.</p>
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
      <a href="<?= \Madar\View::url('admin/shipments') ?>" class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 bg-brand-navy text-white shadow-sm">
        <span class="material-symbols-outlined text-sm">local_shipping</span>
        <span>الشحنات الجمركية الميدانية (<?= count($shipments ?? []) ?>)</span>
      </a>
      <a href="<?= \Madar\View::url('admin/quotes') ?>" class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 text-slate-600 hover:text-brand-blue hover:bg-slate-50">
        <span class="material-symbols-outlined text-sm">request_quote</span>
        <span>طلبات عروض الأسعار والمعاملات الواردة</span>
      </a>
    </div>
    <span class="text-[11px] font-bold text-slate-400 hidden sm:inline px-2">بوابة التحكم الموحدة للشحنات والطلبات</span>
  </div>

  <!-- Filters Section (Matching Stitch _11 Filter Bar) -->
  <section class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm">
    <form action="<?= \Madar\View::url('admin/shipments') ?>" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 text-xs">
      
      <!-- Search Input (Span 4) -->
      <div class="lg:col-span-4 relative">
        <input type="text" name="q" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="بحث بالمرجع، البوليصة، البيان، أو اسم العميل..." dir="rtl"
               class="w-full px-4 py-2.5 pr-10 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-brand-blue">
        <span class="material-symbols-outlined text-slate-400 text-base absolute right-3 top-2.5">search</span>
      </div>

      <!-- Service Type (Span 2) -->
      <div class="lg:col-span-2">
        <select name="service" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          <option value="all">كافة أنواع الشحن</option>
          <option value="fcl_sea" <?= ($service ?? '') === 'fcl_sea' ? 'selected' : '' ?>>وارد بحري (FCL)</option>
          <option value="lcl_sea" <?= ($service ?? '') === 'lcl_sea' ? 'selected' : '' ?>>وارد بحري مجزأ (LCL)</option>
          <option value="air_cargo" <?= ($service ?? '') === 'air_cargo' ? 'selected' : '' ?>>شحن جوي سريع</option>
          <option value="export" <?= ($service ?? '') === 'export' ? 'selected' : '' ?>>صادر سعودي</option>
          <option value="transit" <?= ($service ?? '') === 'transit' ? 'selected' : '' ?>>عبور ترانزيت</option>
        </select>
      </div>

      <!-- Port (Span 2) -->
      <div class="lg:col-span-2">
        <select name="port" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          <option value="all">كافة المنافذ والموانئ</option>
          <option value="dammam_sea" <?= ($port ?? '') === 'dammam_sea' ? 'selected' : '' ?>>ميناء الملك عبد العزيز - الدمام</option>
          <option value="jeddah_sea" <?= ($port ?? '') === 'jeddah_sea' ? 'selected' : '' ?>>ميناء جدة الإسلامي</option>
          <option value="riyadh_air" <?= ($port ?? '') === 'riyadh_air' ? 'selected' : '' ?>>مطار الملك خالد الدولي بالرياض</option>
          <option value="riyadh_dry" <?= ($port ?? '') === 'riyadh_dry' ? 'selected' : '' ?>>الميناء الجاف بالرياض</option>
          <option value="bridge" <?= ($port ?? '') === 'bridge' ? 'selected' : '' ?>>جمرك جسر الملك فهد</option>
        </select>
      </div>

      <!-- Customs Track (Span 2) -->
      <div class="lg:col-span-2">
        <select name="track" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-blue">
          <option value="all">كافة المسارات الجمركية</option>
          <option value="green" <?= ($track ?? '') === 'green' ? 'selected' : '' ?>>المسار الأخضر (فوري)</option>
          <option value="yellow" <?= ($track ?? '') === 'yellow' ? 'selected' : '' ?>>المسار الأصفر (تدقيق)</option>
          <option value="red" <?= ($track ?? '') === 'red' ? 'selected' : '' ?>>المسار الأحمر (تفتيش)</option>
        </select>
      </div>

      <!-- Submit Filter & Reset (Span 2) -->
      <div class="lg:col-span-2 flex items-center gap-2">
        <button type="submit" class="flex-1 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white font-bold transition-all flex items-center justify-center gap-1">
          <span class="material-symbols-outlined text-sm">filter_alt</span>
          <span>تصفية</span>
        </button>
        <a href="<?= \Madar\View::url('admin/shipments') ?>" class="p-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors" title="إعادة تعيين">
          <span class="material-symbols-outlined text-sm">restart_alt</span>
        </a>
      </div>

    </form>
  </section>

  <!-- Main Shipments Data Table Card -->
  <section class="rounded-3xl bg-white border border-slate-200/90 shadow-sm overflow-hidden flex flex-col">
    
    <!-- Table Header Utility Info -->
    <div class="px-6 py-3.5 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
      <div class="flex items-center gap-2">
        <span class="font-bold text-brand-navy">قائمة المعاملات المحدثة (<?= count($shipments) ?>)</span>
      </div>

      <div class="flex items-center gap-4 text-[11px] text-slate-600 font-semibold">
        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span> المسار الأخضر</span>
        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> المسار الأصفر</span>
        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> المسار الأحمر</span>
      </div>
    </div>

    <!-- Responsive Table Container -->
    <div class="overflow-x-auto w-full">
      <table class="w-full text-right border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 text-slate-500 border-b border-slate-200 font-bold uppercase tracking-normal">
            <th class="py-4 px-5">المعاملة والنوع</th>
            <th class="py-4 px-5">العميل والمستورد</th>
            <th class="py-4 px-5">البوليصة والبيان</th>
            <th class="py-4 px-5">المنفذ والمحطة</th>
            <!-- Crucial column with sufficient fixed width to prevent wrapping -->
            <th class="py-4 px-5 w-64 min-w-[240px]">المسار والحالة الحالية</th>
            <th class="py-4 px-5 text-center">المستندات</th>
            <th class="py-4 px-5">المخلص الميداني</th>
            <th class="py-4 px-5 text-center">إجراءات سريعة</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-800">
          <?php if (empty($shipments)): ?>
            <tr>
              <td colspan="8" class="py-12 text-center text-slate-400">
                لم يتم العثور على أي شحنات مطابقة لمعايير البحث.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($shipments as $s): ?>
              <tr class="hover:bg-slate-50/80 transition-colors group">
                
                <!-- 1. Transaction & Type -->
                <td class="py-4 px-5 align-middle">
                  <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2">
                      <span class="font-code-tracking text-sm text-brand-blue font-black" dir="ltr"><?= htmlspecialchars($s['tracking_no']) ?></span>
                      <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold"><?= htmlspecialchars($s['service_label']) ?></span>
                    </div>
                    <span class="text-[11px] text-slate-400"><?= date('d M Y • H:i', strtotime($s['created_at'])) ?></span>
                  </div>
                </td>

                <!-- 2. Client & Importer -->
                <td class="py-4 px-5 align-middle">
                  <div class="flex flex-col gap-0.5">
                    <span class="font-bold text-slate-900 group-hover:text-brand-blue transition-colors text-xs leading-snug">
                      <?= htmlspecialchars($s['company_name'] ?: $s['client_name']) ?>
                    </span>
                    <span class="text-[11px] text-slate-500 font-code-tracking" dir="ltr">س.ت: <?= htmlspecialchars($s['cr_number'] ?: 'غير مسجل') ?></span>
                    <span class="text-[10px] text-slate-400 font-code-tracking" dir="ltr"><?= htmlspecialchars($s['client_phone']) ?></span>
                  </div>
                </td>

                <!-- 3. B/L & Declaration -->
                <td class="py-4 px-5 align-middle">
                  <div class="flex flex-col gap-1 font-code-tracking" dir="ltr">
                    <div class="flex items-center gap-1.5">
                      <span class="text-[10px] text-slate-400 font-sans">B/L:</span>
                      <span class="font-bold text-slate-800"><?= htmlspecialchars($s['bl_number'] ?: 'قيد السحب') ?></span>
                    </div>
                    <div class="flex items-center gap-1.5">
                      <span class="text-[10px] text-slate-400 font-sans">البيان:</span>
                      <span class="font-bold text-brand-blue"><?= htmlspecialchars($s['customs_declaration_no'] ?: 'قيد الإجراء') ?></span>
                    </div>
                  </div>
                </td>

                <!-- 4. Port & Station -->
                <td class="py-4 px-5 align-middle">
                  <div class="flex flex-col gap-0.5">
                    <span class="font-medium text-slate-800 leading-snug"><?= htmlspecialchars($s['port_name']) ?></span>
                    <span class="text-[11px] text-slate-400"><?= (int)$s['containers_count'] ?> حاوية • <?= number_format($s['weight_kg']) ?> كجم</span>
                  </div>
                </td>

                <!-- 5. Customs Track & Current Status (STRICT REQUIREMENT: Single-line horizontal badge + Stage and Note below right-aligned) -->
                <td class="py-4 px-5 align-middle w-64 min-w-[240px]">
                  <div class="flex flex-col items-start gap-1 w-full text-right">
                    
                    <!-- Top Status Badge: Horizontal single line, readable, no wrap -->
                    <?php if ($s['customs_track'] === 'green'): ?>
                      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-[11px] font-bold whitespace-nowrap border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#1467B3]"></span>
                        المسار الأخضر (فوري)
                      </span>
                    <?php elseif ($s['customs_track'] === 'yellow'): ?>
                      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-[11px] font-bold whitespace-nowrap border border-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        المسار الأصفر (تدقيق)
                      </span>
                    <?php else: ?>
                      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-800 text-[11px] font-bold whitespace-nowrap border border-red-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                        المسار الأحمر (معاينة)
                      </span>
                    <?php endif; ?>

                    <!-- Stage Name & Note Below, Independent Right-Aligned Text -->
                    <div class="flex flex-col mt-1 text-right w-full">
                      <span class="font-bold text-slate-900 leading-snug"><?= htmlspecialchars($s['current_stage_label']) ?></span>
                      <?php if (!empty($s['current_stage_note'])): ?>
                        <span class="text-[11px] text-slate-500 leading-relaxed mt-0.5"><?= htmlspecialchars($s['current_stage_note']) ?></span>
                      <?php endif; ?>
                    </div>

                  </div>
                </td>

                <!-- 6. Documents -->
                <td class="py-4 px-5 align-middle text-center">
                  <div class="inline-flex flex-col items-center gap-1">
                    <div class="flex items-center gap-1 font-bold <?= (int)$s['approved_docs'] === (int)$s['total_docs'] && (int)$s['total_docs'] > 0 ? 'text-emerald-700' : 'text-slate-700' ?>">
                      <span class="material-symbols-outlined text-sm"><?= (int)$s['approved_docs'] === (int)$s['total_docs'] && (int)$s['total_docs'] > 0 ? 'verified' : 'folder_open' ?></span>
                      <span class="font-code-tracking font-bold"><?= (int)$s['approved_docs'] ?>/<?= (int)$s['total_docs'] ?></span>
                    </div>
                    <span class="text-[10px] text-slate-400">سابر والجمارك</span>
                  </div>
                </td>

                <!-- 7. Field Agent -->
                <td class="py-4 px-5 align-middle">
                  <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-brand-lightBlue text-brand-blue flex items-center justify-center font-bold text-xs shrink-0">
                      <?= mb_substr($s['assigned_agent_name'] ?: 'ع‌ش', 0, 2) ?>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-bold text-slate-900 text-xs"><?= htmlspecialchars($s['assigned_agent_name'] ?: 'عثمان الشهري') ?></span>
                      <span class="text-[10px] text-slate-400"><?= htmlspecialchars($s['assigned_agent_location'] ?: 'ميداني • رصيف 14') ?></span>
                    </div>
                  </div>
                </td>

                <!-- 8. Actions -->
                <td class="py-4 px-5 align-middle text-center">
                  <a href="<?= \Madar\View::url("admin/shipment/{$s['id']}") ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-brand-navy hover:text-white text-brand-navy font-bold text-xs transition-all shadow-sm">
                    <span class="material-symbols-outlined text-sm">visibility</span>
                    <span>تفاصيل</span>
                  </a>
                </td>

              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </section>

</div>
