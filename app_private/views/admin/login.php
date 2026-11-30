?<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>تسجيل الدخول | مؤسسة مدار الأرض للتخليص الجمركي</title>
  
  <link rel="icon" type="image/png" href="<?= \Madar\View::asset('images/favicon.png') ?>"/>
  <link rel="apple-touch-icon" href="<?= \Madar\View::asset('images/logo.png') ?>"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { font-family: 'Cairo', system-ui, -apple-system, sans-serif; line-height: 1.8; }
  </style>
</head>
<body class="bg-[#EAECEF] text-slate-800 min-h-screen flex items-center justify-center p-3 sm:p-6 lg:p-8">
  
  <!-- Main Card Container Matching Reference (media_1795832681481_39ec3801.jpg) -->
  <div class="max-w-5xl w-full bg-white rounded-[28px] shadow-2xl overflow-hidden border border-slate-200/70 grid grid-cols-1 md:grid-cols-12 min-h-[580px] my-auto" dir="ltr">
    
    <!-- LEFT SIDE: 3D Isometric Logistics Illustration (Full Bleed matching Reference) -->
    <div class="md:col-span-7 bg-[#F4F6F8] relative flex items-center justify-center overflow-hidden border-b md:border-b-0 md:border-r border-slate-100 min-h-[320px] md:min-h-[580px]">
      
      <!-- Top Brand Tag -->
      <div class="absolute top-6 left-6 z-10 flex items-center gap-2 bg-white/90 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-slate-200/80 shadow-sm text-xs font-bold text-slate-700">
        <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
        <span>Madar Al Ard Logistics</span>
      </div>

      <!-- 3D Isometric Illustration Image (Full Bleed) -->
      <img src="<?= \Madar\View::asset('images/auth_isometric_logistics.jpg') ?>" 
           alt="3D Isometric Automated Logistics Center" 
           class="w-full h-full object-cover object-center transform hover:scale-105 transition-transform duration-1000">

      <!-- Bottom License Tag -->
      <div class="absolute bottom-6 left-6 z-10 text-[11px] text-slate-400 font-medium bg-white/80 backdrop-blur-md px-3 py-1 rounded-full border border-slate-200/60 hidden sm:block">
        Customs Clearance License No. 4082 • Saudi Customs (ZATCA)
      </div>
    </div>

    <!-- RIGHT SIDE: Minimalist Clean Form (Matching Reference Exactly) -->
    <div class="md:col-span-5 bg-white p-6 sm:p-10 md:p-12 flex flex-col justify-between" dir="rtl">
      
      <div>
        <!-- Heading -->
        <div class="mb-7 text-right">
          <div class="flex items-center gap-3 mb-4">
            <div class="p-1.5 bg-slate-50 rounded-2xl border border-slate-200 shadow-sm shrink-0">
              <img src="<?= \Madar\View::asset(\Madar\View::setting('site_logo', 'images/logo.png')) ?>" alt="مدار الأرض" class="h-10 w-auto object-contain">
            </div>
            <div>
              <span class="font-extrabold text-base text-slate-900 block leading-tight">مدار الأرض</span>
              <span class="text-[10px] text-sky-600 font-bold block">رخصة تخليص جمركي 4082</span>
            </div>
          </div>
          <div class="inline-block text-[11px] font-bold text-[#0047B3] bg-blue-50 px-3 py-1 rounded-full mb-2.5">
            بوابة العمليات والتحكم
          </div>
          <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
            تسجيل الدخول
          </h1>
          <p class="text-xs text-slate-400 font-normal leading-relaxed mt-1.5" dir="ltr">
            Welcome to logistics supply chain platform. Register or sign in to experience.
          </p>
        </div>

        <!-- Flash Alert -->
        <?php $flashes = \Madar\View::getFlashes(); ?>
        <?php if (!empty($flashes)): ?>
          <?php foreach ($flashes as $type => $messages): ?>
            <?php foreach ($messages as $msg): ?>
              <div class="p-3 mb-4 rounded-xl text-xs font-bold <?= $type === 'error' ? 'bg-red-50 border border-red-200 text-red-800' : 'bg-blue-50 border border-blue-200 text-blue-800' ?>">
                <?= $msg ?>
              </div>
            <?php endforeach; ?>
          <?php endforeach; ?>
        <?php endif; ?>

        <!-- Form -->
        <form action="<?= \Madar\View::url('admin/login') ?>" method="POST" class="space-y-4 text-right">
          <?= \Madar\Security::csrfField() ?>

          <!-- E-mail Field -->
          <div>
            <label class="block text-xs font-bold text-slate-600 mb-1" for="email">
              E-mail / البريد الإلكتروني
            </label>
            <div class="relative">
              <input type="email" id="email" name="email" required autofocus value="admin@mdaralard.com" dir="ltr"
                     placeholder="yatingzang0215@gmail.com"
                     class="w-full px-4 py-3 rounded-lg bg-[#EFF2F6] border-0 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#0047B3] font-sans placeholder-slate-400 transition-all">
            </div>
          </div>

          <!-- Password Field -->
          <div>
            <div class="flex items-center justify-between mb-1">
              <label class="block text-xs font-bold text-slate-600" for="password">
                Password / كلمة المرور
              </label>
              <a href="mailto:support@mdaralard.com" class="text-[11px] text-[#0047B3] hover:underline">
                نسيت كلمة المرور؟
              </a>
            </div>
            <input type="password" id="password" name="password" required value="Admin@123456" dir="ltr"
                   placeholder="••••••••••••"
                   class="w-full px-4 py-3 rounded-lg bg-[#EFF2F6] border-0 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#0047B3] font-sans placeholder-slate-400 transition-all">
          </div>

          <!-- Terms / Remember Checkbox -->
          <div class="flex items-center gap-2 pt-1 pb-1">
            <input type="checkbox" id="agree" name="remember" checked
                   class="w-4 h-4 rounded text-[#0047B3] focus:ring-[#0047B3] border-slate-300">
            <label for="agree" class="text-xs text-slate-500 cursor-pointer select-none">
              أوافق على الشروط وسياسة الخدمة (I agree to terms)
            </label>
          </div>

          <!-- Primary Submit Button Matching Reference Cobalt Blue -->
          <button type="submit" class="w-full py-3.5 rounded-lg bg-[#0047B3] hover:bg-[#003894] text-white font-bold text-sm shadow-md shadow-blue-900/15 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
            تسجيل الدخول (Sign in)
          </button>
        </form>

        <!-- Quick Demo Credentials Box -->
        <div class="mt-4 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-500 space-y-1 text-right">
          <div class="font-bold text-slate-700 flex items-center justify-between">
            <span class="flex items-center gap-1">
              <span class="material-symbols-outlined text-sm text-[#0047B3]">key</span>
              <span>حسابات الاختبار الافتراضية:</span>
            </span>
            <span class="text-[10px] bg-slate-200 px-1.5 py-0.5 rounded text-slate-600">جاهز للتجربة</span>
          </div>
          <div class="flex items-center justify-between font-mono text-[10px] text-slate-600" dir="ltr">
            <span>admin@mdaralard.com</span>
            <span>Admin@123456</span>
          </div>
        </div>

      </div>

      <!-- Footer Row -->
      <div class="pt-4 mt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
        <span class="text-slate-400">
          عميل تود متابعة شحنتك؟
          <a href="<?= \Madar\View::url('portal') ?>" class="text-[#0047B3] font-bold hover:underline">
            بوابة العميل (SMS)
          </a>
        </span>
        <a href="<?= \Madar\View::url() ?>" class="text-slate-400 hover:text-slate-600 font-medium">
          العودة للرئيسية &larr;
        </a>
      </div>

    </div>

  </div>

</body>
</html>
