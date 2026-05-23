<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/header.php';

$db = getDB();
$userId = $_SESSION['user_id'];
$myBiz = getOwnerBusinesses($userId);

$totalViews = 0;
$totalInquiries = 0;
foreach ($myBiz as $b) {
    $totalViews += $b['views'];
    $totalInquiries += $b['inquiry_count'];
}
?>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
    <p class="text-2xl font-bold font-jakarta text-brand-navy"><?= count($myBiz) ?></p>
    <p class="text-xs text-gray-500 mt-1">My Businesses</p>
  </div>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
    <p class="text-2xl font-bold font-jakarta text-brand-orange"><?= number_format($totalViews) ?></p>
    <p class="text-xs text-gray-500 mt-1">Total Views</p>
  </div>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
    <p class="text-2xl font-bold font-jakarta text-green-600"><?= $totalInquiries ?></p>
    <p class="text-xs text-gray-500 mt-1">Total Inquiries</p>
  </div>
</div>

<?php if (empty($myBiz)): ?>
  <div class="text-center py-16 bg-white rounded-xl border border-gray-200 shadow-sm">
    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" /></svg>
    <h2 class="text-xl font-bold font-jakarta text-brand-navy mb-2">No Businesses Yet</h2>
    <p class="text-gray-500 text-sm mb-4">List your first business to start getting discovered.</p>
    <a href="add-business.php" class="bg-brand-orange text-white px-6 py-3 rounded-full text-sm font-semibold btn-glow inline-flex items-center gap-2">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
      Add Your First Business
    </a>
  </div>
<?php else: ?>
  <div class="space-y-3">
    <?php foreach ($myBiz as $b): ?>
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div class="flex items-start gap-4">
        <?php if ($b['logo']): ?>
          <img src="<?= imageUrl($b['logo']) ?>" class="w-12 h-12 rounded-xl object-cover border border-gray-100 shrink-0" />
        <?php endif; ?>
        <div>
          <h3 class="font-bold font-jakarta text-brand-navy"><?= htmlspecialchars($b['name']) ?></h3>
          <p class="text-sm text-brand-orange"><?= htmlspecialchars($b['category_name']) ?></p>
          <div class="flex items-center gap-3 mt-1 text-xs text-gray-400">
            <span><?= number_format($b['views']) ?> views</span>
            <span><a href="inquiries.php?business_id=<?= $b['id'] ?>" class="hover:text-brand-orange transition-colors"><?= $b['inquiry_count'] ?> inquiries</a></span>
            <?= statusBadge($b['status']) ?>
          </div>
        </div>
      </div>
      <div class="flex items-center gap-2 shrink-0">
        <a href="edit-business.php?id=<?= $b['id'] ?>" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-200 transition-colors">Edit</a>
        <?php if ($b['status'] === 'approved'): ?>
          <a href="<?= SITE_URL ?>/business.php?slug=<?= $b['slug'] ?>" class="px-4 py-2 bg-brand-orange/10 text-brand-orange rounded-xl text-xs font-semibold hover:bg-brand-orange/20 transition-colors" target="_blank">View</a>
        <?php endif; ?>
        <a href="inquiries.php?business_id=<?= $b['id'] ?>" class="px-4 py-2 bg-blue-50 text-blue-600 rounded-xl text-xs font-semibold hover:bg-blue-100 transition-colors">Inquiries</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
