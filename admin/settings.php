<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
validateCsrf();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'setting_') === 0) {
            $settingKey = str_replace('setting_', '', $key);
            setSetting($settingKey, sanitize($value));
        }
    }
    setFlash('success', 'Settings saved.');
    redirect('settings.php');
}

$pageTitle = 'Site Settings';
include __DIR__ . '/header.php';
$settings = getAllSettings();
?>

<form method="POST" class="max-w-2xl">
  <?= csrfField() ?>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Site Name</label>
      <input type="text" name="setting_site_name" value="<?= htmlspecialchars($settings['site_name'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Site Description</label>
      <textarea name="setting_site_description" rows="2" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm resize-none"><?= htmlspecialchars($settings['site_description'] ?? '') ?></textarea>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Contact Email</label>
      <input type="email" name="setting_site_email" value="<?= htmlspecialchars($settings['site_email'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Contact Phone</label>
      <input type="tel" name="setting_site_phone" value="<?= htmlspecialchars($settings['site_phone'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Hero Title</label>
      <input type="text" name="setting_hero_title" value="<?= htmlspecialchars($settings['hero_title'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Hero Subtitle</label>
      <textarea name="setting_hero_subtitle" rows="2" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm resize-none"><?= htmlspecialchars($settings['hero_subtitle'] ?? '') ?></textarea>
    </div>
    <button type="submit" class="bg-brand-orange text-white px-6 py-3 rounded-xl text-sm font-bold btn-glow shadow-lg shadow-brand-orange/20">Save Settings</button>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
