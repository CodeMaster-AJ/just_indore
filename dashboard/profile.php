<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('owner');
validateCsrf();

$db = getDB();
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (empty($name)) {
        $error = 'Name is required.';
    } elseif (!empty($password) && strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif (!empty($password) && $password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        updateProfile($user['id'], $name, $phone, !empty($password) ? $password : null);
        $_SESSION['user_name'] = $name;
        setFlash('success', 'Profile updated.');
        redirect('profile.php');
    }
}

$pageTitle = 'My Profile';
include __DIR__ . '/header.php';
?>

<form method="POST" class="max-w-lg">
  <?= csrfField() ?>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
    <?php if (isset($error)): ?>
      <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Name</label>
      <input type="text" name="name" required value="<?= htmlspecialchars($user['name']) ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
      <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-500 cursor-not-allowed" />
      <p class="text-xs text-gray-400 mt-1">Email cannot be changed.</p>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
      <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
    </div>
    <hr class="border-gray-100" />
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password (leave blank to keep current)</label>
      <input type="password" name="password" placeholder="••••••••" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New Password</label>
      <input type="password" name="confirm" placeholder="••••••••" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
    </div>

    <button type="submit" class="w-full bg-brand-orange text-white px-6 py-3 rounded-xl text-sm font-bold btn-glow shadow-lg shadow-brand-orange/20">Update Profile</button>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
