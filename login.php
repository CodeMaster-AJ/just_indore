<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirect(SITE_URL . '/index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (loginUser($email, $password)) {
        setFlash('success', 'Welcome back!');
        if (hasRole('admin')) {
            redirect(SITE_URL . '/admin/index.php');
        } elseif (hasRole('owner')) {
            redirect(SITE_URL . '/dashboard/index.php');
        }
        redirect(SITE_URL . '/index.php');
    } else {
        $error = 'Invalid email or password.';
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
      <h1 class="text-2xl font-bold font-jakarta text-brand-navy">Welcome Back</h1>
      <p class="text-gray-500 text-sm mt-1">Sign in to your account</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/60 border border-gray-100 p-6 sm:p-8">
      <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-5"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" class="space-y-4" autocomplete="off">
        <?= csrfField() ?>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
          <input type="email" name="email" required placeholder="your@email.com"
                 class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
          <input type="password" name="password" required placeholder="••••••••" autocomplete="off"
                 class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400" />
        </div>
        <button type="submit" class="w-full bg-brand-orange text-white px-6 py-3.5 rounded-xl text-base font-bold btn-glow shadow-lg shadow-brand-orange/20">
          Sign In
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-6">
        Don't have an account? <a href="register.php" class="text-brand-orange font-semibold hover:underline">Register</a>
      </p>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
