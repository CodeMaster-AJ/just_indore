<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$db = getDB();

if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([(int)$_GET['delete']]);
    setFlash('success', 'User deleted.');
    redirect('users.php');
}

$pageTitle = 'Manage Users';
include __DIR__ . '/header.php';
$users = getAllUsers();
?>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 text-left">
        <tr>
          <th class="px-5 py-3 font-semibold text-gray-600">Name</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Email</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Role</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Phone</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Businesses</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Joined</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($users as $u): ?>
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-5 py-4 font-medium text-gray-900"><?= htmlspecialchars($u['name']) ?></td>
          <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($u['email']) ?></td>
          <td class="px-5 py-4">
            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold
              <?= $u['role'] === 'admin' ? 'bg-purple-100 text-purple-700' : ($u['role'] === 'owner' ? 'bg-blue-100 text-blue-700' : ($u['role'] === 'explorer' ? 'bg-teal-100 text-teal-700' : 'bg-gray-100 text-gray-700')) ?>">
              <?= ucfirst($u['role']) ?>
            </span>
          </td>
          <td class="px-5 py-4 text-gray-600"><?= htmlspecialchars($u['phone'] ?: '-') ?></td>
          <td class="px-5 py-4 text-gray-600"><?= $u['business_count'] ?></td>
          <td class="px-5 py-4 text-gray-500 text-xs"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
          <td class="px-5 py-4">
            <?php if ($u['role'] !== 'admin'): ?>
              <a href="?delete=<?= $u['id'] ?>" class="text-red-600 hover:underline text-xs font-semibold" onclick="return confirm('Delete this user?')">Delete</a>
            <?php else: ?>
              <span class="text-gray-400 text-xs">-</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
