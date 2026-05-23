<?php
require_once __DIR__ . '/includes/auth.php';

$keyword = sanitize($_GET['q'] ?? '');
$categoryId = (int)($_GET['category'] ?? 0);
$area = sanitize($_GET['area'] ?? '');
$results = [];

if (!empty($keyword) || $categoryId || !empty($area)) {
    $results = searchBusinesses($keyword, $categoryId ?: null, $area ?: null);
} else {
    $results = getAllBusinesses('approved');
}

$pageTitle = $keyword ? 'Search: ' . $keyword : ($area ? 'Businesses in ' . $area : 'Browse All Businesses');
$pageDesc = $keyword ? 'Search results for "' . $keyword . '" in Indore. Find local businesses, services, and professionals near you.' : 'Browse all local businesses in Indore. Discover trusted restaurants, salons, gyms, hotels, and more.';

$categories = getCategories();
?>
<?php include 'includes/header.php'; ?>

<section class="py-8 sm:py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
      <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold font-jakarta text-brand-navy">Search Businesses</h1>
      <form action="search.php" method="GET" class="mt-4">
        <div class="flex flex-col sm:flex-row gap-3">
          <div class="flex-1 flex items-stretch gap-2">
            <input type="text" name="q" value="<?= htmlspecialchars($keyword) ?>" placeholder="Search by keyword..."
                   class="form-input flex-1 px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400" />
            <select name="category" class="form-input px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm">
              <option value="">All Categories</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $categoryId == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="bg-brand-orange text-white px-6 py-3 rounded-xl text-sm font-semibold btn-glow flex items-center gap-2 justify-center">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            Search
          </button>
        </div>
      </form>
    </div>

    <?php if (empty($results)): ?>
      <div class="text-center py-16">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h2 class="text-xl font-bold font-jakarta text-brand-navy mb-2">No Results Found</h2>
        <p class="text-gray-500 text-sm">Try different keywords or browse categories.</p>
        <a href="index.php" class="inline-block mt-4 text-brand-orange font-semibold text-sm hover:underline">Back to Home</a>
      </div>
    <?php else: ?>
      <p class="text-sm text-gray-500 mb-6"><?= count($results) ?> result<?= count($results) !== 1 ? 's' : '' ?> found</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        <?php foreach ($results as $biz): ?>
        <a href="business.php?slug=<?= $biz['slug'] ?>" class="card-lift bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden group">
          <div class="h-36 sm:h-40 bg-gradient-to-br from-brand-navy/5 to-brand-orange/5 relative overflow-hidden">
            <?php if ($biz['cover']): ?>
              <img src="<?= imageUrl($biz['cover']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
            <?php else: ?>
              <div class="w-full h-full flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" /></svg>
              </div>
            <?php endif; ?>
            <?php if ($biz['is_featured']): ?>
              <span class="absolute top-3 left-3 bg-brand-orange text-white text-xs font-bold px-2.5 py-1 rounded-full">Featured</span>
            <?php endif; ?>
          </div>
          <div class="p-4 sm:p-5">
            <div class="flex items-start gap-3">
              <?php if ($biz['logo']): ?>
                <img src="<?= imageUrl($biz['logo']) ?>" class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl object-cover border border-gray-100 shrink-0" />
              <?php endif; ?>
              <div class="min-w-0">
                <h3 class="font-bold font-jakarta text-brand-navy text-base sm:text-lg truncate"><?= htmlspecialchars($biz['name']) ?></h3>
                <p class="text-xs sm:text-sm text-brand-orange font-medium"><?= htmlspecialchars($biz['category_name']) ?></p>
                <?php if ($biz['area']): ?>
                  <p class="text-xs text-gray-400 mt-1"><?= htmlspecialchars($biz['area']) ?></p>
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
