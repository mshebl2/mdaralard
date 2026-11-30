<!-- BEGIN: Direct Client Portal Login (No SMS OTP Required) -->
<div class="max-w-xl mx-auto my-8 sm:my-12 px-4">
  <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl overflow-hidden">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-brand-navy via-slate-900 to-brand-navy p-7 text-white text-center relative overflow-hidden">
      <div class="absolute top-0 right-0 w-32 h-32 bg-sky-500/10 rounded-full blur-2xl pointer-events-none"></div>
      <div class="p-2 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-lg mx-auto mb-3 w-fit flex items-center justify-center">
        <img src="<?= \Madar\View::asset('images/logo.png') ?>" alt="مدار الأرض" class="h-14 w-auto object-contain drop-shadow">
      </div>
      <h1 class="text-2xl font-black text-white">بوابة متابعة الشحنات الجمركية</h1>
      <p class="text-xs text-slate-300 mt-1.5 font-normal">
        دخول فوري ومباشر برقم الجوال ورقم الشحنة بدون أي أكواد أو رسائل SMS
      </p>
    </div>

    <div class="p-6 sm:p-8 space-y-6">
      
      <!-- Flash Messages -->
      <?php $flashes = \Madar\View::getFlashes(); ?>
      <?php if (!empty($flashes)): ?>
        <?php foreach ($flashes as $type => $messages): ?>
          <?php foreach ($messages as $msg): ?>
            <div class="p-3.5 rounded-2xl text-xs font-bold flex items-center gap-2 <?= $type === 'error' ? 'bg-red-50 border border-red-200 text-red-800' : 'bg-sky-50 border border-sky-200 text-sky-800' ?>">
              <span class="material-symbols-outlined text-base"><?= $type === 'error' ? 'error' : 'check_circle' ?></span>
              <span><?= $msg ?></span>
            </div>
          <?php endforeach; ?>
        <?php endforeach; ?>
      <?php endif; ?>

      <!-- Direct Login Form (Phone + Shipment Reference) -->
      <form action="<?= \Madar\View::url('portal/login') ?>" method="POST" class="space-y-4">
        <?= \Madar\Security::csrfField() ?>
        
        <!-- Field 1: Phone Number -->
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5" for="phone">
            رقم الجوال المسجل في المعاملة: <span class="text-red-500">*</span>
          </label>
          <div class="relative">
            <input type="text" id="phone" name="phone" required placeholder="05xxxxxxxx" dir="ltr"
                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-300 text-base font-code-tracking font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:bg-white transition-all">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
              <span class="material-symbols-outlined text-lg">smartphone</span>
            </span>
          </div>
          <p class="text-[11px] text-slate-400 mt-1">أدخل رقم الجوال بصيغة: 05xxxxxxxx</p>
        </div>

        <!-- Field 2: Shipment / B/L Reference -->
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1.5" for="shipment_ref">
            رقم المعاملة أو الشحنة أو بوليصة الشحن (اختياري):
          </label>
          <div class="relative">
            <input type="text" id="shipment_ref" name="shipment_ref" placeholder="مثال: RFQ-2026-4745 أو MAD-98421" dir="ltr"
                   value="<?= htmlspecialchars($_POST['shipment_ref'] ?? '') ?>"
                   class="w-full px-4 py-3.5 rounded-2xl bg-slate-50 border border-slate-300 text-base font-code-tracking font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:bg-white transition-all">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
              <span class="material-symbols-outlined text-lg">inventory_2</span>
            </span>
          </div>
          <p class="text-[11px] text-slate-400 mt-1">يمكنك ترك هذا الحقل فارغاً لاستعراض كافة معاملاتك وطلباتك</p>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full py-4 mt-2 rounded-2xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold text-base shadow-xl shadow-sky-950/20 transition-all transform hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center gap-2">
          <span>دخول ومتابعة الشحنة فوراً</span>
          <span class="material-symbols-outlined text-lg">arrow_back</span>
        </button>
      </form>

      <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
        <span>تريد تسعيراً جديداً لشحنة قادمة؟</span>
        <a href="<?= \Madar\View::url('quote') ?>" class="text-xs font-bold text-sky-600 hover:underline">
          طلب عرض سعر جديد &larr;
        </a>
      </div>

    </div>
  </div>
</div>