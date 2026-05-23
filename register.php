<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirect(SITE_URL . '/index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $role = sanitize($_POST['role'] ?? 'customer');

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['explorer', 'owner'])) {
        $error = 'Invalid role selected.';
    } elseif (!registerUser($name, $email, $phone, $password, $role)) {
        $error = 'Email already registered.';
    } else {
        $success = 'Registration successful! You can now login.';
    }
}
?>
<?php include 'includes/header.php'; ?>

<section class="min-h-screen flex items-center justify-center py-12 px-4">
  <div class="w-full max-w-md">
    <div class="text-center mb-8">
      <div class="flex items-center justify-center gap-1.5 text-2xl font-extrabold font-jakarta mb-2">
        <span class="text-brand-navy">Just</span><span class="text-brand-orange">Indore</span>
      </div>
      <h1 class="text-2xl font-bold font-jakarta text-brand-navy">Create Account</h1>
      <p class="text-gray-500 text-sm mt-1">Join the Just Indore community</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/60 border border-gray-100 p-6 sm:p-8">
      <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm mb-5"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" class="space-y-4">
        <?= csrfField() ?>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name *</label>
          <input type="text" name="name" required placeholder="Your full name"
                 class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Email *</label>
          <input type="email" name="email" required placeholder="your@email.com"
                 class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
          <input type="tel" name="phone" placeholder="+91 99999 99999"
                 class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Password *</label>
          <input type="password" name="password" required placeholder="•••••••• (min 6 chars)"
                 class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password *</label>
          <input type="password" name="confirm" required placeholder="••••••••"
                 class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">I want to *</label>
          <select name="role" required
                  class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900">
            <option value="explorer">Explore & Send Inquiries</option>
            <option value="owner">List My Business</option>
          </select>
        </div>
        <button type="submit" class="w-full bg-brand-orange text-white px-6 py-3.5 rounded-xl text-base font-bold btn-glow shadow-lg shadow-brand-orange/20">
          Create Account
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-6">
        Already have an account? <a href="login.php" class="text-brand-orange font-semibold hover:underline">Sign in</a>
      </p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
