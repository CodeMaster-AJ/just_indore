<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('owner');

$db = getDB();
$userId = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("SELECT id FROM businesses WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    if ($stmt->fetch()) {
        $db->prepare("DELETE FROM businesses WHERE id = ?")->execute([$id]);
        setFlash('success', 'Business deleted.');
    }
    redirect('businesses.php');
}

$pageTitle = 'My Businesses';
include __DIR__ . '/header.php';
$myBiz = getOwnerBusinesses($userId);
?>

<div class="mb-6 flex items-center justify-between">
  <span class="text-sm text-gray-500"><?= count($myBiz) ?> business<?= count($myBiz) !== 1 ? 'es' : '' ?></span>
  <a href="add-business.php" class="bg-brand-orange text-white px-4 py-2 rounded-xl text-sm font-semibold btn-glow inline-flex items-center gap-2">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
    Add Business
  </a>
</div>

<?php if (empty($myBiz)): ?>
  <div class="text-center py-16 bg-white rounded-xl border border-gray-200 shadow-sm">
    <p class="text-gray-500 text-sm">You haven't listed any businesses yet.</p>
    <a href="add-business.php" class="mt-4 inline-block text-brand-orange font-semibold hover:underline text-sm">Add Your First Business</a>
  </div>
<?php else: ?>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
          <tr>
            <th class="px-5 py-3 font-semibold text-gray-600">Business</th>
            <th class="px-5 py-3 font-semibold text-gray-600">Category</th>
            <th class="px-5 py-3 font-semibold text-gray-600">Views</th>
            <th class="px-5 py-3 font-semibold text-gray-600">Inquiries</th>
            <th class="px-5 py-3 font-semibold text-gray-600">Status</th>
            <th class="px-5 py-3 font-semibold text-gray-600">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($myBiz as $b): ?>
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-5 py-4">
              <div class="flex items-center gap-3">
                <?php if ($b['logo']): ?>
                  <img src="<?= imageUrl($b['logo']) ?>" class="w-8 h-8 rounded-lg object-cover border" />
                <?php endif; ?>
                <span class="font-medium text-gray-900"><?= htmlspecialchars($b['name']) ?></span>
              </div>
            </td>
            <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($b['category_name']) ?></td>
            <td class="px-5 py-4 text-gray-600"><?= number_format($b['views']) ?></td>
            <td class="px-5 py-4">
              <a href="inquiries.php?business_id=<?= $b['id'] ?>" class="text-brand-orange hover:underline"><?= $b['inquiry_count'] ?></a>
            </td>
            <td class="px-5 py-4"><?= statusBadge($b['status']) ?></td>
            <td class="px-5 py-4">
              <div class="flex items-center gap-2">
                <a href="edit-business.php?id=<?= $b['id'] ?>" class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold hover:bg-blue-200">Edit</a>
                <?php if ($b['status'] === 'approved'): ?>
                  <a href="<?= SITE_URL ?>/business.php?slug=<?= $b['slug'] ?>" class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200" target="_blank">View</a>
                <?php endif; ?>
                <a href="?delete=<?= $b['id'] ?>" class="px-2.5 py-1 bg-red-50 text-red-500 rounded-lg text-xs font-semibold hover:bg-red-100 transition-colors" onclick="return confirm('Delete this business permanently?')">Delete</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
