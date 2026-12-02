<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title><?= htmlspecialchars($pageTitle ?? 'لوحة العمليات والمتابعة | مدار الأرض') ?></title>

  <!-- Google Font: Cairo (World-Class Arabic & Latin Typography) -->
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&amp;display=swap" rel="stylesheet"/>

  <!-- Tailwind CSS & Stitch Tokens -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "surface": "#f7f9ff",
            "surface-dim": "#cbdcef",
            "surface-container-lowest": "#ffffff",
            "surface-container-low": "#edf4ff",
            "surface-container": "#e2efff",
            "surface-container-high": "#d9eafd",
            "surface-container-highest": "#d3e4f7",
            "on-surface": "#0c1d2b",
            "on-surface-variant": "#414751",
            "outline": "#717782",
            "outline-variant": "#c1c7d3",
            "primary": "#004f8e",
            "primary-container": "#1467b3",
            "on-primary": "#ffffff",
            "primary-fixed": "#d3e3ff",
            "on-primary-fixed": "#001c39",
            "secondary": "#516071",
            "secondary-container": "#d2e1f6",
            "tertiary": "#912800",
            "tertiary-fixed": "#ffdbd0",
            "on-tertiary-fixed": "#3a0a00",
            "error": "#ba1a1a",
            "error-container": "#ffdad6",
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
<body class="bg-[#F7F9FF] text-[#0C1D2B] min-h-screen flex antialiased">

  <!-- Desktop Sidebar Navigation -->
  <aside class="w-64 bg-[#101F2E] text-white shrink-0 hidden md:flex flex-col justify-between p-5 border-l border-slate-800 shadow-xl">
    <div class="space-y-6">
      <!-- Logo -->
      <a href="<?= \Madar\View::url('admin/dashboard') ?>" class="flex items-center gap-3 pb-6 border-b border-slate-800">
        <div class="p-1.5 bg-white/10 backdrop-blur-md rounded-2xl border border-white/15 shadow-sm shrink-0 flex items-center justify-center">
          <img src="<?= \Madar\View::asset(\Madar\View::setting('site_logo', 'images/logo.png')) ?>" alt="مدار الأرض" class="h-9 w-auto object-contain">
        </div>
        <div class="flex flex-col">
          <span class="font-black text-base text-white leading-tight">مدار الأرض</span>
          <span class="text-[10px] text-sky-400 font-bold leading-tight">لوحة الموظفين • رخصة <?= htmlspecialchars(\Madar\View::setting('license_number', '4082')) ?></span>
        </div>
      </a>

      <!-- Nav Links -->
      <nav class="space-y-4 text-xs font-bold">
        <div>
          <a href="<?= \Madar\View::url('admin/dashboard') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= \Madar\View::isActive('admin/dashboard') ? 'bg-[#0284C7] text-white shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
            <span class="material-symbols-outlined text-lg">dashboard</span>
            <span>لوحة العمليات</span>
          </a>
        </div>

        <!-- Section 1: الطلبات والشحنات (Orders & Shipments Hub) -->
        <div class="space-y-1">
          <div class="px-3 pb-1 text-[10px] uppercase tracking-wider text-sky-400 font-extrabold flex items-center justify-between">
            <span>الطلبات والشحنات</span>
            <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span>
          </div>

          <a href="<?= \Madar\View::url('admin/shipments') ?>" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all <?= (\Madar\View::isActive('admin/shipments') && !\Madar\View::isActive('admin/shipments/create')) ? 'bg-[#0284C7] text-white shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
            <div class="flex items-center gap-2.5">
              <span class="material-symbols-outlined text-base">local_shipping</span>
              <span>الشحنات الجمركية</span>
            </div>
          </a>

          <a href="<?= \Madar\View::url('admin/quotes') ?>" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all <?= \Madar\View::isActive('admin/quotes') ? 'bg-[#0284C7] text-white shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
            <div class="flex items-center gap-2.5">
              <span class="material-symbols-outlined text-base">rate_review</span>
              <span>طلبات ومعاملات العملاء</span>
            </div>
            <?php 
              try {
                $pendingCount = \Madar\Database::fetch("SELECT COUNT(*) as c FROM quotes WHERE status = 'new'")['c'] ?? 0;
                if ($pendingCount > 0):
            ?>
              <span class="px-2 py-0.5 rounded-full bg-amber-400 text-slate-950 font-black text-[10px]"><?= $pendingCount ?></span>
            <?php endif; } catch (\Throwable $e) {} ?>
          </a>

          <a href="<?= \Madar\View::url('admin/shipments/create') ?>" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition-all <?= \Madar\View::isActive('admin/shipments/create') ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : 'text-slate-400 hover:text-white hover:bg-white/5' ?>">
            <span class="material-symbols-outlined text-sm text-sky-400">add_circle</span>
            <span class="text-[11px]">+ إضافة شحنة يدوياً</span>
          </a>
        </div>

        <!-- Section 2: إدارة محتوى الموقع وصفحاته (Site & Pages Settings CMS) -->
        <div class="space-y-1">
          <div class="px-3 pb-1 text-[10px] uppercase tracking-wider text-slate-400 font-extrabold flex items-center justify-between">
            <span>إدارة الموقع والصفحات</span>
          </div>

          <a href="<?= \Madar\View::url('admin/settings') ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition-all <?= \Madar\View::isActive('admin/settings') ? 'bg-[#0284C7] text-white shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
            <span class="material-symbols-outlined text-base">tune</span>
            <span>إعدادات الموقع وصفحاته</span>
          </a>

          <a href="<?= \Madar\View::url('admin/services') ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition-all <?= \Madar\View::isActive('admin/services') ? 'bg-[#0284C7] text-white shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
            <span class="material-symbols-outlined text-base">category</span>
            <span>إدارة الخدمات وصورها</span>
          </a>

          <a href="<?= \Madar\View::url('admin/articles') ?>" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl transition-all <?= \Madar\View::isActive('admin/articles') ? 'bg-[#0284C7] text-white shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
            <span class="material-symbols-outlined text-base">menu_book</span>
            <span>المدونة والمقالات</span>
          </a>
        </div>

        <?php if (\Madar\Auth::isAdmin()): ?>
          <!-- Section 3: المستخدمون والأمان -->
          <div class="space-y-1">
            <div class="px-3 pb-1 text-[10px] uppercase tracking-wider text-slate-400 font-extrabold">
              <span>المستخدمون والأمان</span>
            </div>

            <a href="<?= \Madar\View::url('admin/users') ?>" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition-all <?= \Madar\View::isActive('admin/users') ? 'bg-[#0284C7] text-white shadow-md' : 'text-slate-400 hover:bg-white/10 hover:text-white' ?>">
              <span class="material-symbols-outlined text-base">manage_accounts</span>
              <span>فريق العمل والصلاحيات</span>
            </a>

            <a href="<?= \Madar\View::url('admin/audit-logs') ?>" class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl transition-all <?= \Madar\View::isActive('admin/audit-logs') ? 'bg-[#0284C7] text-white shadow-md' : 'text-slate-400 hover:bg-white/10 hover:text-white' ?>">
              <span class="material-symbols-outlined text-base">security</span>
              <span>سجل الرقابة (Audit)</span>
            </a>
          </div>
        <?php endif; ?>
      </nav>
    </div>

    <!-- Bottom User info -->
    <div class="pt-4 border-t border-slate-800 space-y-3">
      <?php $u = \Madar\Auth::user(); ?>
      <div class="flex items-center justify-between text-xs">
        <div>
          <span class="font-bold text-white block"><?= htmlspecialchars($u['name'] ?? 'الموظف') ?></span>
          <span class="text-[10px] text-slate-400"><?= ($u['role'] ?? '') === 'admin' ? 'المدير العام' : 'موظف عمليات ميدانية' ?></span>
        </div>
        <a href="<?= \Madar\View::url('admin/logout') ?>" class="text-slate-400 hover:text-red-400" title="تسجيل الخروج">
          <span class="material-symbols-outlined text-lg">logout</span>
        </a>
      </div>

      <a href="<?= \Madar\View::url() ?>" target="_blank" class="block text-center py-2 rounded-xl bg-white/5 hover:bg-white/10 text-[11px] text-slate-300 font-semibold transition-colors">
        معاينة الموقع العام &larr;
      </a>
    </div>
  </aside>

  <!-- Main Workspace Area -->
  <div class="flex-1 flex flex-col min-w-0">
    
    <!-- Top Bar -->
    <header class="bg-white border-b border-slate-200 px-6 py-3.5 flex items-center justify-between gap-4 sticky top-0 z-30">
      <div class="flex items-center gap-3">
        <!-- Mobile hamburger -->
        <button onclick="document.querySelector('aside').classList.toggle('hidden')" class="md:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100">
          <span class="material-symbols-outlined text-xl">menu</span>
        </button>

        <div class="flex items-center gap-2">
          <span class="font-bold text-sm text-brand-navy"><?= htmlspecialchars($pageTitle ?? 'لوحة العمليات') ?></span>
        </div>
      </div>

      <!-- System Status & Quick Action -->
      <div class="flex items-center gap-3 text-xs">
        <div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 font-semibold text-[11px]">
          <span class="w-2 h-2 rounded-full bg-sky-500"></span>
          <span>النظام نشط</span>
        </div>

        <a href="<?= \Madar\View::url('admin/shipments/create') ?>" class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-[#1467B3] hover:from-sky-600 hover:to-[#0A192F] text-white font-bold text-xs flex items-center gap-1 shadow-md shadow-sky-900/20 transition-all">
          <span class="material-symbols-outlined text-sm">add</span>
          <span>قيد شحنة جديدة</span>
        </a>
      </div>
    </header>

    <!-- Flash Messages Container -->
    <?php $flashes = \Madar\View::getFlashes(); ?>
    <?php if (!empty($flashes)): ?>
      <div class="px-6 pt-4 space-y-2">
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

    <!-- Workspace Content -->
    <main class="flex-1 p-6 overflow-y-auto">
      <?= $content ?>
    </main>

  </div>

  <script src="<?= \Madar\View::asset('js/app.js') ?>"></script>
</body>
</html>
