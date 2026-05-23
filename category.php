<?php
require_once __DIR__ . '/includes/auth.php';

$slug = sanitize($_GET['slug'] ?? '');
$category = getCategoryBySlug($slug);

if (!$category) {
    setFlash('error', 'Category not found.');
    redirect(SITE_URL . '/index.php');
}

$businesses = getBusinessesByCategory($slug);
$pageTitle = htmlspecialchars($category['name']);
$pageDesc = 'Find the best ' . strtolower($category['name']) . ' in Indore. Browse trusted local ' . strtolower($category['name']) . ', contact directly, and find the perfect service near you.';
?>
<?php include 'includes/header.php'; ?>

<section class="py-8 sm:py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
      <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
        <a href="index.php" class="hover:text-brand-orange transition-colors">Home</a>
        <span>/</span>
        <span class="text-gray-800 font-medium"><?= htmlspecialchars($category['name']) ?></span>
      </nav>
      <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-jakarta text-brand-navy"><?= htmlspecialchars($category['name']) ?></h1>
      <p class="text-gray-500 mt-2 text-sm sm:text-base"><?= count($businesses) ?> business<?= count($businesses) !== 1 ? 'es' : '' ?> found in <?= htmlspecialchars($category['name']) ?></p>
    </div>

    <?php if (empty($businesses)): ?>
      <div class="text-center py-16">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
        </svg>
        <h2 class="text-xl font-bold font-jakarta text-brand-navy mb-2">No businesses yet</h2>
        <p class="text-gray-500 text-sm">Be the first to list your business in this category.</p>
        <a href="register.php" class="inline-block mt-4 bg-brand-orange text-white px-6 py-3 rounded-full text-sm font-semibold btn-glow">List Your Business</a>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        <?php foreach ($businesses as $biz): ?>
        <a href="business.php?slug=<?= $biz['slug'] ?>" class="card-lift bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden group">
          <div class="h-36 sm:h-40 bg-gradient-to-br from-brand-navy/5 to-brand-orange/5 relative overflow-hidden">
            <?php if ($biz['cover']): ?>
              <img src="<?= imageUrl($biz['cover']) ?>" alt="<?= htmlspecialchars($biz['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            <?php else: ?>
              <div class="w-full h-full flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                </svg>
              </div>
            <?php endif; ?>
            <?php if ($biz['is_featured']): ?>
              <span class="absolute top-3 left-3 bg-brand-orange text-white text-xs font-bold px-2.5 py-1 rounded-full">Featured</span>
            <?php endif; ?>
          </div>
          <div class="p-4 sm:p-5">
            <div class="flex items-start gap-3">
              <?php if ($biz['logo']): ?>
                <img src="<?= imageUrl($biz['logo']) ?>" alt="" class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl object-cover border border-gray-100 shrink-0" />
              <?php endif; ?>
              <div class="min-w-0">
                <h3 class="font-bold font-jakarta text-brand-navy text-base sm:text-lg truncate"><?= htmlspecialchars($biz['name']) ?></h3>
                <?php if ($biz['area']): ?>
                  <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <?= htmlspecialchars($biz['area']) ?>
                  </p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
