<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$db = getDB();
$statusFilter = $_GET['status'] ?? '';

if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM businesses WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    setFlash('success', 'Business deleted.');
    redirect('businesses.php');
}

$pageTitle = 'Manage Businesses';
include __DIR__ . '/header.php';

$sql = "SELECT b.*, c.name as category_name, u.name as owner_name, u.email as owner_email FROM businesses b JOIN categories c ON b.category_id = c.id JOIN users u ON b.user_id = u.id";
$params = [];
if ($statusFilter) {
    $sql .= " WHERE b.status = ?";
    $params[] = $statusFilter;
}
$sql .= " ORDER BY b.created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$businesses = $stmt->fetchAll();
?>

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div class="flex items-center gap-2">
    <a href="businesses.php" class="px-3 py-1.5 rounded-lg text-xs font-semibold <?= !$statusFilter ? 'bg-brand-navy text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?> transition-colors">All</a>
    <a href="businesses.php?status=pending" class="px-3 py-1.5 rounded-lg text-xs font-semibold <?= $statusFilter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?> transition-colors">Pending</a>
    <a href="businesses.php?status=approved" class="px-3 py-1.5 rounded-lg text-xs font-semibold <?= $statusFilter === 'approved' ? 'bg-green-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?> transition-colors">Approved</a>
    <a href="businesses.php?status=rejected" class="px-3 py-1.5 rounded-lg text-xs font-semibold <?= $statusFilter === 'rejected' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?> transition-colors">Rejected</a>
  </div>
  <span class="text-sm text-gray-500"><?= count($businesses) ?> business<?= count($businesses) !== 1 ? 'es' : '' ?></span>
</div>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 text-left">
        <tr>
          <th class="px-5 py-3 font-semibold text-gray-600">Business</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Owner</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Category</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Views</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Status</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($businesses as $b): ?>
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-5 py-4">
            <div class="flex items-center gap-3">
              <?php if ($b['logo']): ?>
                <img src="<?= imageUrl($b['logo']) ?>" class="w-8 h-8 rounded-lg object-cover border border-gray-100" />
              <?php endif; ?>
              <div>
                <p class="font-medium text-gray-900"><?= htmlspecialchars($b['name']) ?></p>
                <p class="text-xs text-gray-400"><?= $b['slug'] ?></p>
              </div>
            </div>
          </td>
          <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($b['owner_name']) ?></td>
          <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($b['category_name']) ?></td>
          <td class="px-5 py-4 text-gray-600"><?= number_format($b['views']) ?></td>
          <td class="px-5 py-4"><?= statusBadge($b['status']) ?></td>
          <td class="px-5 py-4">
            <div class="flex items-center gap-1.5 flex-wrap">
              <?php if ($b['status'] !== 'approved'): ?>
                <a href="approve.php?id=<?= $b['id'] ?>" class="px-2.5 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-semibold hover:bg-green-200 transition-colors">Approve</a>
              <?php endif; ?>
              <?php if ($b['status'] !== 'rejected'): ?>
                <a href="reject.php?id=<?= $b['id'] ?>" class="px-2.5 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-semibold hover:bg-red-200 transition-colors">Reject</a>
              <?php endif; ?>
              <a href="feature.php?id=<?= $b['id'] ?>" class="px-2.5 py-1 bg-brand-orange/10 text-brand-orange rounded-lg text-xs font-semibold hover:bg-brand-orange/20 transition-colors">
                <?= $b['is_featured'] ? 'Unfeature' : 'Feature' ?>
              </a>
              <a href="edit-business.php?id=<?= $b['id'] ?>" class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold hover:bg-blue-200 transition-colors">Edit</a>
              <a href="<?= SITE_URL ?>/business.php?slug=<?= $b['slug'] ?>" class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors" target="_blank">View</a>
              <a href="?delete=<?= $b['id'] ?>" class="px-2.5 py-1 bg-red-50 text-red-500 rounded-lg text-xs font-semibold hover:bg-red-100 transition-colors" onclick="return confirm('Delete this business?')">Delete</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
