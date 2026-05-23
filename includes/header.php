<?php
require_once __DIR__ . '/auth.php';
$flash = getFlash();
$currentPage = basename($_SERVER['PHP_SELF']);
$navCategories = getCategories();
$canonical = SITE_URL . $_SERVER['REQUEST_URI'];
$pageDesc = isset($pageDesc) ? $pageDesc : 'Discover trusted local businesses, restaurants, services, shops, and professionals across Indore. Find the best places in Indore — from cafes and salons to gyms and doctors.';
$pageKeywords = 'just indore, only in indore, indore business directory, indore local business, indore services, indore marketplace, local businesses in indore, best businesses in indore, indore business listings, indore local directory, discover indore, explore indore, top places in indore, best places in indore, indore near me, restaurants in indore, cafes in indore, salons in indore, gyms in indore, hotels in indore, shopping in indore, doctors in indore, indore startup, indore companies, street food indore, indore city guide, top restaurants in indore, best cafes in indore';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' - ' . SITE_DESC ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDesc) ?>" />
  <meta name="keywords" content="<?= htmlspecialchars($pageKeywords) ?>" />
  <meta name="theme-color" content="#E85D04" />
  <link rel="icon" type="image/svg+xml" href="<?= SITE_URL ?>/favicon.svg" />
  <link rel="apple-touch-icon" href="<?= SITE_URL ?>/favicon.svg" />
  <link rel="canonical" href="<?= $canonical ?>" />

  <meta property="og:title" content="<?= isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' - ' . SITE_DESC ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($pageDesc) ?>" />
  <meta property="og:url" content="<?= $canonical ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="<?= SITE_NAME ?>" />
  <meta property="og:locale" content="en_IN" />

  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' - ' . SITE_DESC ?>" />
  <meta name="twitter:description" content="<?= htmlspecialchars($pageDesc) ?>" />

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "Just Indore",
    "url": "<?= SITE_URL ?>",
    "description": "<?= SITE_DESC ?>",
    "inLanguage": "en-IN",
    "potentialAction": {
      "@type": "SearchAction",
      "target": {
        "@type": "EntryPoint",
        "urlTemplate": "<?= SITE_URL ?>/search.php?q={search_term_string}"
      },
      "query-input": "required name=search_term_string"
    }
  }
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        screens: {
          'sm': '640px',
          'md': '768px',
          'lg': '1024px',
          'xl': '1280px',
        },
        extend: {
          fontFamily: {
            jakarta: ['"Plus Jakarta Sans"', 'sans-serif'],
            inter: ['Inter', 'sans-serif'],
          },
          colors: {
            brand: { orange: '#E85D04', navy: '#1B2B5E' }
          }
        }
      }
    }
  </script>

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Inter', sans-serif;
      background: #fafbfc;
      color: #111827;
      overflow-x: hidden;
      -webkit-tap-highlight-color: transparent;
      padding-top: 48px;
    }
    @media (min-width: 640px) { body { padding-top: 56px; } }
    h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
    .glass {
      background: rgba(255, 255, 255, 0.72);
      backdrop-filter: blur(16px) saturate(180%);
      -webkit-backdrop-filter: blur(16px) saturate(180%);
      border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }
    .card-lift {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-lift:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.12);
    }
    .cat-card {
      transition: all 0.3s ease;
    }
    .cat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 28px -8px rgba(232, 93, 4, 0.18);
    }
    .btn-glow {
      transition: all 0.3s ease;
    }
    .btn-glow:hover {
      box-shadow: 0 8px 30px rgba(232, 93, 4, 0.35);
      transform: translateY(-2px);
    }
    .form-input {
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .form-input:focus {
      border-color: #E85D04;
      box-shadow: 0 0 0 3px rgba(232, 93, 4, 0.12);
      outline: none;
    }
    .nav-link { position: relative; }
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: #E85D04;
      transition: width 0.3s ease;
    }
    .nav-link:hover::after { width: 100%; }
    .mobile-menu-open { max-height: 300px !important; opacity: 1 !important; }
    .glow-line {
      height: 4px;
      width: 60px;
      background: #E85D04;
      border-radius: 4px;
      margin: 0 auto 1.5rem;
    }
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #f1f1f1; }
    ::-webkit-scrollbar-thumb { background: #c4c4c4; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #a0a0a0; }
    .area-chip {
      transition: all 0.2s ease;
    }
    .area-chip:hover {
      background: #E85D04;
      color: #fff;
      border-color: #E85D04;
    }
    @media (max-width: 639px) {
      .hero-headline { font-size: 1.75rem !important; }
    }
  </style>
</head>
<body>

<style>
#navbar { transition: transform 0.35s ease; }
.nav-hidden { transform: translateY(-100%); }
</style>

<!-- Navbar -->
<header class="fixed top-0 left-0 w-full z-50 glass" id="navbar">
  <nav class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-12 sm:h-14 flex items-center justify-between">
    <a href="<?= SITE_URL ?>/index.php" class="flex items-center gap-1 text-base sm:text-xl font-extrabold tracking-tight font-jakarta shrink-0">
      <svg class="w-4 h-4 sm:w-5 sm:h-5 text-brand-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
      </svg>
      <span class="text-brand-navy">Just</span><span class="text-brand-orange">Indore</span>
    </a>

    <div class="hidden md:flex items-center gap-3">
      <div class="relative group">
        <button class="flex items-center gap-1 text-xs font-semibold text-gray-700 hover:text-brand-orange transition-colors px-2.5 py-1.5">
          Categories
          <svg class="w-3 h-3 group-hover:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
        </button>
        <div class="absolute top-full left-0 mt-1 w-44 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-1.5 z-50">
          <?php foreach ($navCategories as $nc): ?>
          <a href="<?= SITE_URL ?>/category.php?slug=<?= $nc['slug'] ?>" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:text-brand-orange hover:bg-brand-orange/5 transition-colors"><?= htmlspecialchars($nc['name']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="relative group">
        <button class="flex items-center gap-1 text-xs font-semibold text-gray-700 hover:text-brand-orange transition-colors px-2.5 py-1.5">
          Areas
          <svg class="w-3 h-3 group-hover:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
        </button>
        <div class="absolute top-full left-0 mt-1 w-44 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 py-1.5 z-50 max-h-60 overflow-y-auto">
          <?php foreach (['Vijay Nagar', 'Palasia', 'AB Road', 'MG Road', 'Scheme 54', 'Nipania', 'South Tukoganj', 'LIG', 'Mahalaxmi Nagar', 'Rau', 'Kanadiya', 'Khandwa Road'] as $area): ?>
          <a href="<?= SITE_URL ?>/search.php?q=<?= urlencode($area) ?>" class="block px-4 py-2 text-xs font-medium text-gray-700 hover:text-brand-orange hover:bg-brand-orange/5 transition-colors"><?= $area ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <form action="<?= SITE_URL ?>/search.php" method="GET" class="relative">
        <input type="text" name="q" placeholder="Search..." class="w-36 lg:w-48 pl-8 pr-2.5 py-1.5 bg-gray-100 border border-transparent rounded-full text-xs focus:outline-none focus:bg-white focus:border-brand-orange focus:ring-2 focus:ring-brand-orange/10 transition-all" />
        <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
      </form>
      <?php if (isLoggedIn()): ?>
        <?php if (hasRole('admin')): ?>
          <a href="<?= SITE_URL ?>/admin/index.php" class="text-xs font-semibold text-gray-700 hover:text-brand-orange transition-colors px-2.5 py-1.5">Admin</a>
        <?php elseif (hasRole('owner')): ?>
          <a href="<?= SITE_URL ?>/dashboard/index.php" class="text-xs font-semibold text-gray-700 hover:text-brand-orange transition-colors px-2.5 py-1.5">Dashboard</a>
        <?php endif; ?>
        <a href="<?= SITE_URL ?>/logout.php" class="bg-brand-orange text-white px-3.5 py-1.5 rounded-full text-xs font-bold btn-glow">Logout</a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/login.php" class="text-xs font-semibold text-gray-700 hover:text-brand-orange transition-colors px-2.5 py-1.5">Login</a>
        <a href="<?= SITE_URL ?>/register.php" class="bg-brand-orange text-white px-3.5 py-1.5 rounded-full text-xs font-bold btn-glow">Register</a>
      <?php endif; ?>
    </div>

    <button id="mobileToggle" class="md:hidden flex items-center p-1.5 rounded-lg hover:bg-gray-100 transition-colors" aria-label="Toggle menu">
      <svg class="w-5 h-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
      </svg>
    </button>
  </nav>

  <div id="mobileMenu" class="md:hidden max-h-0 opacity-0 overflow-hidden transition-all duration-300 ease-in-out bg-white/90 backdrop-blur-md border-t border-gray-100">
    <div class="flex flex-col gap-2 px-4 py-3">
      <form action="<?= SITE_URL ?>/search.php" method="GET" class="relative">
        <input type="text" name="q" placeholder="Search businesses..." class="w-full pl-9 pr-3 py-2 bg-gray-100 border border-transparent rounded-full text-xs focus:outline-none focus:bg-white focus:border-brand-orange transition-all" />
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
      </form>
      <div class="border-t border-gray-100 my-1"></div>
      <button onclick="this.nextElementSibling.classList.toggle('hidden');this.querySelector('.chev').classList.toggle('rotate-180')" class="flex items-center justify-between w-full text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-1 py-1.5 hover:text-brand-orange transition-colors">
        Categories
        <svg class="chev w-3 h-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
      </button>
      <div class="hidden grid grid-cols-2 gap-x-2 gap-y-0.5 mt-1">
        <?php foreach ($navCategories as $nc): ?>
        <a href="<?= SITE_URL ?>/category.php?slug=<?= $nc['slug'] ?>" class="text-sm text-gray-700 py-1 hover:text-brand-orange transition-colors"><?= htmlspecialchars($nc['name']) ?></a>
        <?php endforeach; ?>
      </div>
      <div class="border-t border-gray-100 my-1"></div>
      <button onclick="this.nextElementSibling.classList.toggle('hidden');this.querySelector('.chev').classList.toggle('rotate-180')" class="flex items-center justify-between w-full text-[11px] font-semibold text-gray-400 uppercase tracking-wider px-1 py-1.5 hover:text-brand-orange transition-colors">
        Areas
        <svg class="chev w-3 h-3 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
      </button>
      <div class="hidden flex flex-wrap gap-1.5 mt-1">
        <?php foreach (['Vijay Nagar', 'Palasia', 'AB Road', 'MG Road', 'Scheme 54', 'Nipania', 'South Tukoganj', 'LIG', 'Mahalaxmi Nagar', 'Rau', 'Kanadiya', 'Khandwa Road'] as $area): ?>
        <a href="<?= SITE_URL ?>/search.php?q=<?= urlencode($area) ?>" class="text-xs bg-gray-100 text-gray-700 px-2.5 py-1 rounded-full hover:bg-brand-orange hover:text-white transition-colors"><?= $area ?></a>
        <?php endforeach; ?>
      </div>
      <div class="border-t border-gray-100 my-1"></div>
      <?php if (isLoggedIn()): ?>
        <?php if (hasRole('admin')): ?>
          <a href="<?= SITE_URL ?>/admin/index.php" class="text-sm font-medium text-gray-700 py-1.5 hover:text-brand-orange transition-colors">Admin</a>
        <?php elseif (hasRole('owner')): ?>
          <a href="<?= SITE_URL ?>/dashboard/index.php" class="text-sm font-medium text-gray-700 py-1.5 hover:text-brand-orange transition-colors">Dashboard</a>
        <?php endif; ?>
        <a href="<?= SITE_URL ?>/logout.php" class="bg-brand-orange text-white text-center px-5 py-2 rounded-full text-sm font-semibold btn-glow mt-1">Logout</a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/login.php" class="text-sm font-medium text-gray-700 py-1.5 hover:text-brand-orange transition-colors">Login</a>
        <a href="<?= SITE_URL ?>/register.php" class="bg-brand-orange text-white text-center px-5 py-2 rounded-full text-sm font-semibold btn-glow mt-1">Register</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<?php if ($flash): ?>
<div class="fixed top-20 right-4 z-50 max-w-sm" id="flashMsg">
  <div class="<?= $flash['type'] === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-green-50 border-green-200 text-green-800' ?> px-5 py-4 rounded-xl shadow-xl border toast" style="animation: slideUp 0.5s ease-out forwards;">
    <div class="flex items-start gap-3">
      <svg class="w-5 h-5 shrink-0 mt-0.5 <?= $flash['type'] === 'error' ? 'text-red-600' : 'text-green-600' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <?php if ($flash['type'] === 'error'): ?>
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
        <?php else: ?>
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        <?php endif; ?>
      </svg>
      <p class="font-semibold text-sm"><?= htmlspecialchars($flash['message']) ?></p>
      <button onclick="this.parentElement.parentElement.remove()" class="ml-auto">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>
  </div>
</div>
<?php endif; ?>

<style>
@keyframes slideUp {
  0% { transform: translateY(30px); opacity: 0; }
  100% { transform: translateY(0); opacity: 1; }
}
</style>

<!-- Content starts here -->
