<!-- BEGIN: 404 Error Page -->
<div class="pt-36 pb-28 text-center px-4 max-w-xl mx-auto space-y-6">
  <div class="w-20 h-20 rounded-3xl bg-sky-100 text-sky-600 flex items-center justify-center mx-auto shadow-md">
    <span class="material-symbols-outlined text-4xl">travel_explore</span>
  </div>
  
  <h1 class="text-4xl sm:text-5xl font-black text-brand-navy">404</h1>
  <h2 class="text-2xl font-bold text-slate-800">الصفحة المطلوبة غير موجودة</h2>
  
  <p class="text-sm text-slate-600 leading-relaxed font-normal">
    عذراً، الرابط الذي تحاول الوصول إليه ربما تم حذفه أو تغييره، أو تم إدخال العنوان بصورة غير صحيحة.
  </p>

  <div class="pt-4 flex items-center justify-center gap-4">
    <a href="<?= \Madar\View::url() ?>" class="px-6 py-3 rounded-full bg-brand-navy text-white text-xs font-bold hover:bg-brand-blue transition-all">
      العودة للرئيسية
    </a>
    <a href="<?= \Madar\View::url('track') ?>" class="px-6 py-3 rounded-full bg-slate-200 text-slate-800 text-xs font-bold hover:bg-slate-300 transition-all">
      تتبع شحنتك
    </a>
  </div>
</div>
