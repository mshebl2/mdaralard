<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title><?= htmlspecialchars($pageTitle ?? 'بوابة العميل | مدار الأرض للتخليص الجمركي') ?></title>
  <meta name="description" content="<?= htmlspecialchars($metaDescription ?? 'بوابة العميل الرقمية لمتابعة الشحنات ورفع المستندات الجمركية.') ?>"/>

  <!-- Google Font: Cairo (World-Class Arabic & Latin Typography) -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&amp;display=swap" rel="stylesheet"/>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              navy: '#101F2E',
              blue: '#1467B3',
              cyan: '#0284C7',
              sky: '#0EA5E9',
              lightBlue: '#EAF4FC',
              border: '#DDE6EE'
            }
          },
          fontFamily: {
            sans: ['Cairo', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <link rel="icon" type="image/png" href="<?= \Madar\View::asset('images/favicon.png') ?>"/>
  <link rel="apple-touch-icon" href="<?= \Madar\View::asset('images/logo.png') ?>"/>
  <link rel="stylesheet" href="<?= \Madar\View::asset('css/style.css') ?>"/>
</head>
<body class="bg-[#F7F9FF] font-sans text-slate-800 min-h-screen flex flex-col justify-between antialiased selection:bg-[#0284C7] selection:text-white">

  <!-- Portal Navigation Header -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      
      <!-- Logo & Portal Tag -->
      <a href="<?= \Madar\View::url('portal/shipments') ?>" class="flex items-center gap-3">
        <div class="p-1 bg-white/10 rounded-xl border border-slate-200/60 shadow-sm shrink-0 flex items-center justify-center">
          <img src="<?= \Madar\View::asset(\Madar\View::setting('site_logo', 'images/logo.png')) ?>" alt="مدار الأرض" class="h-9 w-auto max-w-[110px] object-contain">
        </div>
        <div class="flex flex-col">
          <span class="font-extrabold text-base text-brand-navy leading-none">مدار الأرض</span>
          <span class="text-[11px] text-brand-blue font-bold mt-0.5">بوابة العميل الرقمية</span>
        </div>
      </a>

      <!-- User Info & Actions -->
      <div class="flex items-center gap-3">
        <?php if (\Madar\Auth::isClient()): ?>
          <?php $cli = \Madar\Auth::client(); ?>
          <div class="hidden sm:flex flex-col text-left border-l border-slate-200 pl-3">
            <span class="font-bold text-xs text-brand-navy"><?= htmlspecialchars($cli['name']) ?></span>
            <span class="text-[10px] text-slate-400 font-code-tracking" dir="ltr"><?= \Madar\SmsService::formatDisplayPhone($cli['phone']) ?></span>
          </div>

          <a href="<?= \Madar\View::url('portal/shipments') ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-brand-navy transition-colors">
            شحناتي
          </a>
          <a href="<?= \Madar\View::url('quote') ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-gradient-to-r from-sky-500 to-[#1467B3] text-white hover:from-sky-600 hover:to-[#0A192F] transition-colors">
            طلب تسعير جديد
          </a>
          <a href="<?= \Madar\View::url('portal/logout') ?>" class="p-1.5 rounded-xl text-slate-400 hover:text-red-600 transition-colors" title="تسجيل الخروج">
            <span class="material-symbols-outlined text-lg">logout</span>
          </a>
        <?php else: ?>
          <a href="<?= \Madar\View::url() ?>" class="text-xs font-bold text-slate-600 hover:text-brand-blue">
            &rarr; العودة للموقع العام
          </a>
        <?php endif; ?>
      </div>

    </div>
  </header>

  <!-- Flash Messages -->
  <?php $flashes = \Madar\View::getFlashes(); ?>
  <?php if (!empty($flashes)): ?>
    <div class="max-w-4xl mx-auto px-4 mt-6 space-y-2">
      <?php foreach ($flashes as $type => $messages): ?>
        <?php foreach ($messages as $msg): ?>
          <div class="flash-alert p-4 rounded-2xl shadow-sm border text-xs sm:text-sm font-bold flex items-center justify-between gap-3 <?= $type === 'success' ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : ($type === 'error' ? 'bg-red-50 border-red-300 text-red-900' : 'bg-blue-50 border-blue-300 text-blue-900') ?>">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-lg"><?= $type === 'success' ? 'check_circle' : ($type === 'error' ? 'error' : 'info') ?></span>
              <div><?= $msg ?></div>
            </div>
            <button onclick="this.parentElement.remove()" class="text-xs opacity-60 hover:opacity-100">&times;</button>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- Content -->
  <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
    <?= $content ?>
  </main>

  <!-- Footer -->
  <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-400">
    <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
      <span>مؤسسة مدار الأرض للتخليص الجمركي • رخصة رقم 4082 معتمدة من ZATCA</span>
      <span>الدعم الفني والمتابعة: <?= htmlspecialchars(\Madar\View::setting('contact_phone', '+966 13 833 0000')) ?></span>
    </div>
  </footer>

  <script src="<?= \Madar\View::asset('js/app.js') ?>"></script>
</body>
</html>
