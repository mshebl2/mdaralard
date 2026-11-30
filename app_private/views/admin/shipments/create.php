<!-- BEGIN: Create Shipment Page -->
<div class="max-w-4xl mx-auto space-y-6">
  
  <div class="flex items-center justify-between pb-4 border-b border-slate-200">
    <div class="space-y-1">
      <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
        <a href="<?= \Madar\View::url('admin/shipments') ?>" class="hover:text-brand-blue">&larr; العودة لجدول الشحنات</a>
      </div>
      <h1 class="text-2xl font-black text-brand-navy">قيد وقيد معاملة جمركية جديدة</h1>
    </div>
  </div>

  <form action="<?= \Madar\View::url('admin/shipments/store') ?>" method="POST" class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    <?= \Madar\Security::csrfField() ?>

    <!-- Client Selection / Input -->
    <div class="space-y-4 pb-6 border-b border-slate-100">
      <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">1. بيانات العميل والمستورد</h3>
      
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1" for="client_id">اختر عميلاً مسجلاً مسبقاً (أو اتركه لإضافة عميل جديد أدناه):</label>
        <select name="client_id" id="client_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
          <option value="">-- عميل جديد / إدخال يدوي --</option>
          <?php foreach ($clients as $c): ?>
            <option value="<?= $c['id'] ?>">
              <?= htmlspecialchars($c['company_name'] ?: $c['name']) ?> (<?= htmlspecialchars($c['phone']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="client_name">اسم المستورد / المسؤول:</label>
          <input type="text" name="client_name" id="client_name" placeholder="مثال: عبد الرحمن الفنار"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="company_name">اسم الشركة / المؤسسة:</label>
          <input type="text" name="company_name" id="company_name" placeholder="مثال: شركة الفنار للمقاولات"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="client_phone">رقم الجوال (05xxxxxxxx):</label>
          <input type="text" name="client_phone" id="client_phone" placeholder="0501234567" dir="ltr"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:ring-2 focus:ring-brand-blue">
        </div>
      </div>
    </div>

    <!-- Shipment Details -->
    <div class="space-y-4 pb-6 border-b border-slate-100">
      <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">2. بيانات الشحنة والمنفذ</h3>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="service_type">نوع الشحنة والخدمة:</label>
          <select name="service_type" id="service_type" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
            <option value="fcl_sea">وارد بحري (FCL)</option>
            <option value="lcl_sea">وارد بحري مجزأ (LCL)</option>
            <option value="air_cargo">شحن جوي سريع</option>
            <option value="export">صادر سعودي</option>
            <option value="transit">عبور ترانزيت</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="port_id">المنفذ الجمركي والمحطة:</label>
          <select name="port_id" id="port_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
            <option value="dammam_sea">ميناء الملك عبد العزيز - الدمام</option>
            <option value="jeddah_sea">ميناء جدة الإسلامي</option>
            <option value="riyadh_air">مطار الملك خالد الدولي - الرياض</option>
            <option value="dammam_air">مطار الملك فهد الدولي - الدمام</option>
            <option value="riyadh_dry">الميناء الجاف بالرياض</option>
            <option value="bridge">جمرك جسر الملك فهد</option>
            <option value="bathaa">جمرك منفذ البطحاء</option>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="bl_number">رقم بوليصة الشحن (B/L):</label>
          <input type="text" name="bl_number" id="bl_number" placeholder="MAEU-94827110" dir="ltr"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:ring-2 focus:ring-brand-blue">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="customs_declaration_no">رقم البيان الجمركي:</label>
          <input type="text" name="customs_declaration_no" id="customs_declaration_no" placeholder="24-1049281" dir="ltr"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs font-code-tracking focus:ring-2 focus:ring-brand-blue">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="customs_track">المسار الجمركي الأولي:</label>
          <select name="customs_track" id="customs_track" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
            <option value="green">المسار الأخضر (فوري)</option>
            <option value="yellow">المسار الأصفر (تدقيق)</option>
            <option value="red">المسار الأحمر (تفتيش)</option>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="containers_count">عدد الحاويات:</label>
          <input type="number" name="containers_count" id="containers_count" value="1" min="1"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="weight_kg">الوزن الإجمالي التقريبي (كجم):</label>
          <input type="number" step="0.01" name="weight_kg" id="weight_kg" value="24500.00"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
        </div>
      </div>
    </div>

    <!-- Assigned Field Agent -->
    <div class="space-y-4">
      <h3 class="text-sm font-bold text-brand-navy uppercase tracking-wider">3. تعيين المخلص الميداني</h3>
      
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="assigned_agent_name">اسم المخلص الميداني:</label>
          <input type="text" name="assigned_agent_name" id="assigned_agent_name" value="عثمان الشهري"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1" for="assigned_agent_location">الموقع والتمركز:</label>
          <input type="text" name="assigned_agent_location" id="assigned_agent_location" value="ميداني • رصيف 14"
                 class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs focus:ring-2 focus:ring-brand-blue">
        </div>
      </div>
    </div>

    <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
      <a href="<?= \Madar\View::url('admin/shipments') ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100">
        إلغاء
      </a>
      <button type="submit" class="px-8 py-3 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold text-xs shadow-md transition-all">
        قيد الشحنة وتوليد المرجع &larr;
      </button>
    </div>

  </form>

</div>
