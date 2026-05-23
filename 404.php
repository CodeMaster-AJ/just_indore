<?php
$pageTitle = 'Page Not Found';
include 'includes/header.php';
?>
<section class="min-h-[80dvh] flex items-center justify-center py-16 px-4">
  <div class="text-center max-w-lg mx-auto">
    <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-brand-orange/10 flex items-center justify-center mx-auto mb-6">
      <svg class="w-10 h-10 sm:w-12 sm:h-12 text-brand-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
    </div>
    <h1 class="text-5xl sm:text-7xl font-extrabold font-jakarta text-brand-navy">404</h1>
    <p class="text-lg sm:text-xl text-gray-600 mt-3 font-medium">Page not found</p>
    <p class="text-sm text-gray-400 mt-2">The page you're looking for doesn't exist or has been moved.</p>
    <div class="flex flex-col sm:flex-row gap-3 justify-center mt-8">
      <a href="<?= SITE_URL ?>/index.php" class="bg-brand-orange text-white px-6 py-3 rounded-full text-sm font-semibold btn-glow inline-flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
        Go Home
      </a>
      <a href="<?= SITE_URL ?>/search.php" class="bg-white text-brand-navy border-2 border-gray-200 px-6 py-3 rounded-full text-sm font-semibold hover:border-brand-orange/40 transition-colors inline-flex items-center justify-center gap-2">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
        Browse Businesses
      </a>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
