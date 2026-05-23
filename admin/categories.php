<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
validateCsrf();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = sanitize($_POST['name']);
    $slug = createSlug($name);
    if (!empty($name)) {
        $stmt = $db->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        $stmt->execute([$name, $slug]);
        setFlash('success', 'Category added.');
        redirect('categories.php');
    }
}

if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    setFlash('success', 'Category deleted.');
    redirect('categories.php');
}

$pageTitle = 'Manage Categories';
include __DIR__ . '/header.php';
$categories = getCategories();
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
    <h2 class="font-bold font-jakarta text-brand-navy mb-4">Add Category</h2>
    <form method="POST">
      <?= csrfField() ?>
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Category Name</label>
          <input type="text" name="name" required placeholder="e.g. Dentists" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
        </div>
        <button type="submit" name="add" class="w-full bg-brand-orange text-white px-5 py-3 rounded-xl text-sm font-bold btn-glow">Add Category</button>
      </div>
    </form>
  </div>

  <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
      <h2 class="font-bold font-jakarta text-brand-navy">All Categories</h2>
    </div>
    <table class="w-full text-sm">
      <thead class="bg-gray-50 text-left">
        <tr>
          <th class="px-5 py-3 font-semibold text-gray-600">Name</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Slug</th>
          <th class="px-5 py-3 font-semibold text-gray-600">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($categories as $c): ?>
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-5 py-4 font-medium text-gray-900"><?= htmlspecialchars($c['name']) ?></td>
          <td class="px-5 py-4 text-gray-500 text-xs"><?= $c['slug'] ?></td>
          <td class="px-5 py-4">
            <a href="?delete=<?= $c['id'] ?>" class="text-red-600 hover:underline text-xs font-semibold" onclick="return confirm('Delete this category?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/footer.php'; ?>
