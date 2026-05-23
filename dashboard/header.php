<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('owner');
validateCsrf();
$flash = getFlash();
$pageTitle = $pageTitle ?? 'Dashboard';
$currentPage = basename($_SERVER['PHP_SELF']);
$owner = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle) ?> | Just Indore</title>
  <meta name="robots" content="noindex, nofollow" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { jakarta: ['"Plus Jakarta Sans"', 'sans-serif'], inter: ['Inter', 'sans-serif'] },
          colors: { brand: { orange: '#E85D04', navy: '#1B2B5E' } }
        }
      }
    }
  </script>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background: #f1f5f9; color: #111827; }
    h1,h2,h3,h4,h5,h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
    .form-input { transition: border-color 0.2s ease, box-shadow 0.2s ease; }
    .form-input:focus { border-color: #E85D04; box-shadow: 0 0 0 3px rgba(232,93,4,0.12); outline: none; }
    .btn-glow { transition: all 0.3s ease; }
    .btn-glow:hover { box-shadow: 0 8px 30px rgba(232,93,4,0.35); transform: translateY(-2px); }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #f1f1f1; }
    ::-webkit-scrollbar-thumb { background: #c4c4c4; border-radius: 3px; }
    .sidebar-link { transition: all 0.2s ease; }
    .sidebar-link:hover { background: rgba(232,93,4,0.08); color: #E85D04; }
    .sidebar-link.active { background: rgba(232,93,4,0.12); color: #E85D04; font-weight: 600; border-right: 3px solid #E85D04; }
    @media (max-width: 767px) { .sidebar-open { transform: translateX(0) !important; } }
  </style>
</head>
<body>

<div class="flex h-screen overflow-hidden">
  <!-- Sidebar -->
  <aside id="sidebar" class="fixed md:static inset-y-0 left-0 z-40 w-64 bg-white border-r border-gray-200 transform -translate-x-full md:translate-x-0 transition-transform duration-300 flex flex-col">
    <div class="p-5 border-b border-gray-100">
      <a href="<?= SITE_URL ?>/dashboard/index.php" class="flex items-center gap-1.5 text-xl font-extrabold font-jakarta">
        <span class="text-brand-navy">Just</span><span class="text-brand-orange">Indore</span>
        <span class="text-xs bg-brand-orange/10 text-brand-orange px-2 py-0.5 rounded-full ml-1 font-semibold">Owner</span>
      </a>
    </div>
    <nav class="flex-1 overflow-y-auto p-3 space-y-1">
      <a href="index.php" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 <?= $currentPage === 'index.php' ? 'active' : '' ?>">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zm0 9.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zm0 9.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
        Dashboard
      </a>
      <a href="businesses.php" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 <?= $currentPage === 'businesses.php' ? 'active' : '' ?>">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" /></svg>
        My Businesses
      </a>
      <a href="add-business.php" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 <?= $currentPage === 'add-business.php' ? 'active' : '' ?>">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
        Add Business
      </a>
      <a href="profile.php" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-600 <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
        Profile
      </a>
    </nav>
    <div class="p-3 border-t border-gray-100">
      <a href="<?= SITE_URL ?>/logout.php" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-500 hover:text-red-600 hover:bg-red-50 transition-all">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
        Logout
      </a>
    </div>
  </aside>

  <!-- Overlay -->
  <div id="sidebarOverlay" class="fixed inset-0 bg-black/30 z-30 hidden md:hidden" onclick="toggleSidebar()"></div>

  <!-- Main -->
  <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <header class="bg-white border-b border-gray-200 px-4 sm:px-6 py-3 flex items-center justify-between sticky top-0 z-20">
      <div class="flex items-center gap-3">
        <button onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
          <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>
        <h1 class="text-lg font-bold font-jakarta text-brand-navy"><?= htmlspecialchars($pageTitle) ?></h1>
      </div>
      <div class="flex items-center gap-3">
        <a href="<?= SITE_URL ?>/index.php" class="text-sm text-gray-500 hover:text-brand-orange transition-colors" target="_blank">View Site</a>
        <span class="text-sm text-gray-400 hidden sm:inline"><?= htmlspecialchars($owner['name']) ?></span>
      </div>
    </header>

    <?php if ($flash): ?>
    <div class="px-4 sm:px-6 pt-4" id="flashMsg">
      <div class="<?= $flash['type'] === 'error' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-green-50 border-green-200 text-green-700' ?> px-4 py-3 rounded-xl border text-sm flex items-start gap-3">
        <svg class="w-5 h-5 shrink-0 mt-0.5 <?= $flash['type'] === 'error' ? 'text-red-500' : 'text-green-500' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <?php if ($flash['type'] === 'error'): ?>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
          <?php else: ?>
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          <?php endif; ?>
        </svg>
        <p class="font-medium"><?= htmlspecialchars($flash['message']) ?></p>
        <button onclick="this.parentElement.remove()" class="ml-auto">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>
    </div>
    <?php endif; ?>

    <div class="p-4 sm:p-6 flex-1">
