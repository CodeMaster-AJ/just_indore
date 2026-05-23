<?php
$pageTitle = 'Dashboard';
include __DIR__ . '/header.php';

$db = getDB();
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalBusinesses = $db->query("SELECT COUNT(*) FROM businesses")->fetchColumn();
$totalInquiries = $db->query("SELECT COUNT(*) FROM inquiries")->fetchColumn();
$pendingBusinesses = $db->query("SELECT COUNT(*) FROM businesses WHERE status='pending'")->fetchColumn();
$recentBiz = $db->query("SELECT b.*, c.name as category_name, u.name as owner_name FROM businesses b JOIN categories c ON b.category_id = c.id JOIN users u ON b.user_id = u.id ORDER BY b.created_at DESC LIMIT 5")->fetchAll();
$recentInquiries = $db->query("SELECT i.*, u.name as customer_name, b.name as business_name FROM inquiries i JOIN users u ON i.user_id = u.id JOIN businesses b ON i.business_id = b.id ORDER BY i.created_at DESC LIMIT 5")->fetchAll();
?>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
    <p class="text-2xl font-bold font-jakarta text-brand-navy"><?= $totalUsers ?></p>
    <p class="text-xs text-gray-500 mt-1">Users</p>
  </div>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
    <p class="text-2xl font-bold font-jakarta text-brand-orange"><?= $totalBusinesses ?></p>
    <p class="text-xs text-gray-500 mt-1">Businesses</p>
  </div>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
    <p class="text-2xl font-bold font-jakarta text-yellow-600"><?= $pendingBusinesses ?></p>
    <p class="text-xs text-gray-500 mt-1">Pending</p>
  </div>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
    <p class="text-2xl font-bold font-jakarta text-green-600"><?= $totalInquiries ?></p>
    <p class="text-xs text-gray-500 mt-1">Inquiries</p>
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Recent Businesses -->
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
      <h2 class="font-bold font-jakarta text-brand-navy">Recent Businesses</h2>
      <a href="businesses.php" class="text-xs text-brand-orange font-semibold hover:underline">View All</a>
    </div>
    <?php if (empty($recentBiz)): ?>
      <p class="text-gray-400 text-sm text-center py-8">No businesses yet.</p>
    <?php else: ?>
      <div class="divide-y divide-gray-100">
        <?php foreach ($recentBiz as $b): ?>
        <div class="px-5 py-3 flex items-center justify-between">
          <div>
            <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($b['name']) ?></p>
            <p class="text-xs text-gray-500"><?= htmlspecialchars($b['owner_name']) ?> &middot; <?= htmlspecialchars($b['category_name']) ?></p>
          </div>
          <div class="flex items-center gap-2">
            <?= statusBadge($b['status']) ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Recent Inquiries -->
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
      <h2 class="font-bold font-jakarta text-brand-navy">Recent Inquiries</h2>
      <a href="inquiries.php" class="text-xs text-brand-orange font-semibold hover:underline">View All</a>
    </div>
    <?php if (empty($recentInquiries)): ?>
      <p class="text-gray-400 text-sm text-center py-8">No inquiries yet.</p>
    <?php else: ?>
      <div class="divide-y divide-gray-100">
        <?php foreach ($recentInquiries as $inq): ?>
        <div class="px-5 py-3">
          <p class="text-sm font-medium text-gray-900"><?= htmlspecialchars($inq['customer_name']) ?></p>
          <p class="text-xs text-gray-500"><?= htmlspecialchars($inq['business_name']) ?> &middot; <?= timeAgo($inq['created_at']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
