<?php
require_once __DIR__ . '/includes/auth.php';
$categories = getCategories();
$featured = getFeaturedBusinesses(6);
$areas = ['Vijay Nagar', 'Palasia', 'AB Road', 'MG Road', 'Scheme 54', 'Nipania', 'South Tukoganj', 'LIG', 'Mahalaxmi Nagar', 'Rau', 'Kanadiya', 'Khandwa Road'];
?>
<?php include 'includes/header.php'; ?>

<section class="relative min-h-[92dvh] flex items-center pt-14 sm:pt-16 pb-12 sm:pb-20 overflow-hidden">
  <div class="absolute w-[600px] h-[600px] rounded-full pointer-events-none" style="background: radial-gradient(circle, rgba(232,93,4,0.12) 0%, rgba(232,93,4,0) 70%); top: -200px; right: -200px; z-index: 0;"></div>
  <div class="absolute w-[500px] h-[500px] rounded-full pointer-events-none" style="background: radial-gradient(circle, rgba(27,43,94,0.08) 0%, rgba(27,43,94,0) 70%); bottom: -150px; left: -150px; z-index: 0;"></div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10">
    <div class="text-center max-w-4xl mx-auto">
      <div class="flex flex-wrap justify-center gap-1.5 sm:gap-3 mb-5 sm:mb-10 max-w-full">
        <?php foreach (array_slice($categories, 0, 8) as $cat): ?>
          <a href="<?= SITE_URL ?>/category.php?slug=<?= $cat['slug'] ?>"
             class="px-2.5 py-1 sm:px-4 sm:py-2 bg-white rounded-full text-[10px] sm:text-sm font-medium text-brand-navy shadow-sm border border-gray-100 hover:border-brand-orange/40 transition-all whitespace-nowrap">
            <?= htmlspecialchars($cat['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <h1 class="text-[1.6rem] leading-tight sm:text-4xl md:text-5xl lg:text-6xl font-extrabold font-jakarta tracking-tight text-brand-navy">
        Find Local Businesses in<br class="hidden sm:block" />
        <span class="text-brand-orange">Indore</span>
      </h1>

      <p class="mt-3 sm:mt-6 text-sm sm:text-lg md:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed px-2 sm:px-0">
        <span class="hidden sm:inline">Discover trusted restaurants, services, shops, professionals, and local businesses across Indore — all in one clean, fast, mobile-first platform.</span>
        <span class="sm:hidden">Discover trusted local businesses across Indore — all in one fast, mobile-first platform.</span>
      </p>

      <div class="mt-6 sm:mt-10 flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center px-4 sm:px-0">
        <a href="<?= SITE_URL ?>/search.php" class="inline-flex items-center justify-center gap-2 bg-brand-orange text-white px-8 py-3.5 sm:px-10 sm:py-4 rounded-full text-sm sm:text-lg font-bold btn-glow shadow-lg shadow-brand-orange/20">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
          </svg>
          Explore
        </a>
        <a href="register.php" class="inline-flex items-center justify-center gap-2 bg-white text-brand-navy border-2 border-gray-200 hover:border-brand-orange/40 px-8 py-3.5 sm:px-10 sm:py-4 rounded-full text-sm sm:text-lg font-semibold transition-all duration-300 hover:shadow-lg">
          <svg class="w-5 h-5 text-brand-orange shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
          </svg>
          List Your Business
        </a>
      </div>


    </div>
  </div>
</section>

<!-- How It Works -->
<section class="py-12 sm:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-14">
      <span class="inline-block text-brand-orange font-semibold text-xs sm:text-sm tracking-widest uppercase mb-2 sm:mb-3">How It Works</span>
      <h2 class="text-xl sm:text-3xl md:text-4xl font-bold font-jakarta text-brand-navy">Three Simple Steps</h2>
      <div class="glow-line"></div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-8 max-w-3xl mx-auto">
      <div class="text-center card-lift bg-gray-50/50 rounded-2xl p-4 sm:p-8 border border-gray-100 col-span-1">
        <div class="w-10 h-10 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl bg-brand-orange/10 flex items-center justify-center mx-auto mb-2 sm:mb-4">
          <svg class="w-5 h-5 sm:w-8 sm:h-8 text-brand-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
          </svg>
        </div>
        <h3 class="text-xs sm:text-xl font-bold font-jakarta text-brand-navy">1. Search</h3>
        <p class="text-[10px] sm:text-sm text-gray-500 mt-1 sm:mt-2 leading-relaxed">Search thousands of local businesses by category, area, or keyword.</p>
      </div>

      <div class="text-center card-lift bg-gray-50/50 rounded-2xl p-4 sm:p-8 border border-gray-100 col-span-1">
        <div class="w-10 h-10 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl bg-brand-orange/10 flex items-center justify-center mx-auto mb-2 sm:mb-4">
          <svg class="w-5 h-5 sm:w-8 sm:h-8 text-brand-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
          </svg>
        </div>
        <h3 class="text-xs sm:text-xl font-bold font-jakarta text-brand-navy">2. Browse</h3>
        <p class="text-[10px] sm:text-sm text-gray-500 mt-1 sm:mt-2 leading-relaxed">View detailed profiles with photos, contact info, and descriptions.</p>
      </div>

      <div class="text-center card-lift bg-gray-50/50 rounded-2xl p-4 sm:p-8 border border-gray-100 col-span-2 md:col-span-1 md:col-start-auto max-w-[50%] md:max-w-none mx-auto md:mx-0">
        <div class="w-10 h-10 sm:w-16 sm:h-16 rounded-xl sm:rounded-2xl bg-brand-orange/10 flex items-center justify-center mx-auto mb-2 sm:mb-4">
          <svg class="w-5 h-5 sm:w-8 sm:h-8 text-brand-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
          </svg>
        </div>
        <h3 class="text-xs sm:text-xl font-bold font-jakarta text-brand-navy">3. Connect</h3>
        <p class="text-[10px] sm:text-sm text-gray-500 mt-1 sm:mt-2 leading-relaxed">Call, WhatsApp, or send an inquiry — connect with one tap.</p>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($featured)): ?>
<section class="py-12 sm:py-20 bg-gray-50/50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10">
      <span class="inline-block text-brand-orange font-semibold text-xs sm:text-sm tracking-widest uppercase mb-2 sm:mb-3">Featured</span>
      <h2 class="text-xl sm:text-3xl md:text-4xl font-bold font-jakarta text-brand-navy">Featured Businesses</h2>
      <p class="text-gray-500 mt-1.5 sm:mt-3 text-sm sm:text-base">Trusted businesses in Indore</p>
      <div class="glow-line"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6">
      <?php foreach ($featured as $biz): ?>
      <a href="business.php?slug=<?= $biz['slug'] ?>" class="card-lift bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden group">
        <div class="h-36 sm:h-44 bg-gradient-to-br from-brand-navy/5 to-brand-orange/5 relative overflow-hidden">
          <?php if ($biz['cover']): ?>
            <img src="<?= imageUrl($biz['cover']) ?>" alt="<?= htmlspecialchars($biz['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
          <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
              <svg class="w-10 h-10 sm:w-12 sm:h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
              </svg>
            </div>
          <?php endif; ?>
          <?php if ($biz['is_featured']): ?>
            <span class="absolute top-2 sm:top-3 left-2 sm:left-3 bg-brand-orange text-white text-[10px] sm:text-xs font-bold px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full">Featured</span>
          <?php endif; ?>
        </div>
        <div class="p-3.5 sm:p-5">
          <div class="flex items-start gap-2.5 sm:gap-3">
            <?php if ($biz['logo']): ?>
              <img src="<?= imageUrl($biz['logo']) ?>" alt="" class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl object-cover border border-gray-100 shrink-0" />
            <?php endif; ?>
            <div class="min-w-0">
              <h3 class="font-bold font-jakarta text-brand-navy text-sm sm:text-lg truncate"><?= htmlspecialchars($biz['name']) ?></h3>
              <p class="text-[11px] sm:text-sm text-brand-orange font-medium"><?= htmlspecialchars($biz['category_name']) ?></p>
              <?php if ($biz['area']): ?>
                <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5 sm:mt-1 flex items-center gap-1">
                  <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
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
  </div>
</section>
<?php endif; ?>

<!-- Popular Categories -->
<section class="py-12 sm:py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10">
      <span class="inline-block text-brand-orange font-semibold text-xs sm:text-sm tracking-widest uppercase mb-2 sm:mb-3">Categories</span>
      <h2 class="text-xl sm:text-3xl md:text-4xl font-bold font-jakarta text-brand-navy">Browse by Category</h2>
      <p class="text-gray-500 mt-1.5 sm:mt-3 text-sm sm:text-base">Find exactly what you need</p>
      <div class="glow-line"></div>
    </div>

    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2 sm:gap-4">
      <?php foreach ($categories as $cat): ?>
      <a href="category.php?slug=<?= $cat['slug'] ?>" class="cat-card bg-white rounded-xl sm:rounded-2xl p-3 sm:p-6 border border-gray-100 shadow-sm text-center group">
        <div class="w-9 h-9 sm:w-14 sm:h-14 rounded-lg sm:rounded-2xl bg-brand-orange/10 flex items-center justify-center mx-auto mb-1.5 sm:mb-3 group-hover:bg-brand-orange/20 transition-colors">
          <svg class="w-4 h-4 sm:w-7 sm:h-7 text-brand-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <?= categoryIcon($cat['icon']) ?>
          </svg>
        </div>
        <span class="text-[10px] sm:text-sm font-semibold text-gray-700 group-hover:text-brand-orange transition-colors leading-tight block"><?= htmlspecialchars($cat['name']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Areas Section -->
<section class="py-12 sm:py-20 bg-brand-navy text-white relative overflow-hidden">
  <div class="absolute inset-0 opacity-5">
    <div style="position:absolute;width:600px;height:600px;border-radius:50%;background:radial-gradient(circle,rgba(232,93,4,0.3),transparent 70%);top:-200px;right:-100px;"></div>
    <div style="position:absolute;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(232,93,4,0.2),transparent 70%);bottom:-100px;left:-100px;"></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <span class="inline-block text-brand-orange font-semibold text-xs sm:text-sm tracking-widest uppercase mb-2 sm:mb-3">Local Focus</span>
    <h2 class="text-xl sm:text-3xl md:text-4xl font-bold font-jakarta">Serving All of Indore</h2>
    <p class="text-gray-400 mt-1.5 sm:mt-3 text-sm sm:text-base max-w-lg mx-auto">Every corner of our city covered. From Vijay Nagar to Khandwa Road.</p>
    <div class="glow-line" style="background: #E85D04;"></div>

    <div class="flex flex-wrap justify-center gap-1.5 sm:gap-3 mt-4 sm:mt-8 max-w-3xl mx-auto">
      <?php foreach ($areas as $area): ?>
      <a href="search.php?q=<?= urlencode($area) ?>"
         class="area-chip px-3 py-1.5 sm:px-5 sm:py-2.5 border border-white/20 rounded-full text-[11px] sm:text-sm font-medium text-white/80 cursor-pointer transition-all hover:!bg-brand-orange hover:!text-white hover:!border-brand-orange">
        <?= $area ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-12 sm:py-20 bg-white">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <span class="inline-block text-brand-orange font-semibold text-xs sm:text-sm tracking-widest uppercase mb-2 sm:mb-3">Own a Business?</span>
    <h2 class="text-xl sm:text-3xl md:text-4xl font-bold font-jakarta text-brand-navy">Get Discovered by Thousands</h2>
    <p class="text-gray-500 mt-1.5 sm:mt-3 text-sm sm:text-base max-w-lg mx-auto">List your business on Just Indore and start receiving customer inquiries today.</p>
    <div class="glow-line"></div>
    <a href="register.php" class="inline-flex items-center gap-2 bg-brand-navy text-white px-6 py-3.5 sm:px-8 sm:py-4 rounded-full text-sm sm:text-lg font-semibold btn-glow shadow-lg shadow-brand-navy/20 transition-all hover:bg-brand-navy/90 mt-1 sm:mt-2">
      <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
      </svg>
      List Your Business Free
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
