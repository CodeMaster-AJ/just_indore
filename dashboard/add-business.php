<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('owner');
validateCsrf();

$db = getDB();
$categories = getCategories();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $phone = sanitize($_POST['phone'] ?? '');
    $whatsapp = sanitize($_POST['whatsapp'] ?? '');
    $email = sanitizeEmail($_POST['email'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $area = sanitize($_POST['area'] ?? '');
    $description = sanitize($_POST['description'] ?? '');

    if (empty($name) || empty($category_id)) {
        $error = 'Business name and category are required.';
    } else {
        $slug = createSlug($name);
        $check = $db->prepare("SELECT id FROM businesses WHERE slug = ?");
        $check->execute([$slug]);
        if ($check->fetch()) $slug .= '-' . time();

        $logo = null;
        if (!empty($_FILES['logo']['name'])) $logo = uploadImage($_FILES['logo'], 'logos');

        $cover = null;
        if (!empty($_FILES['cover']['name'])) $cover = uploadImage($_FILES['cover'], 'covers');

        $stmt = $db->prepare("INSERT INTO businesses (user_id, category_id, name, slug, phone, whatsapp, email, address, area, description, logo, cover) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $category_id, $name, $slug, $phone, $whatsapp, $email, $address, $area, $description, $logo, $cover]);
        $businessId = $db->lastInsertId();

        if (!empty($_FILES['gallery']['name'][0])) {
            foreach ($_FILES['gallery']['tmp_name'] as $k => $tmp) {
                if ($_FILES['gallery']['error'][$k] === 0) {
                    $f = ['name' => $_FILES['gallery']['name'][$k], 'tmp_name' => $tmp, 'size' => $_FILES['gallery']['size'][$k], 'error' => $_FILES['gallery']['error'][$k]];
                    $img = uploadImage($f, 'gallery');
                    if ($img) {
                        $stmt = $db->prepare("INSERT INTO business_images (business_id, image) VALUES (?, ?)");
                        $stmt->execute([$businessId, $img]);
                    }
                }
            }
        }

        setFlash('success', 'Business listed successfully! Awaiting admin approval.');
        redirect('index.php');
    }
}

$pageTitle = 'Add Business';
include __DIR__ . '/header.php';
?>

<form method="POST" enctype="multipart/form-data" class="max-w-3xl">
  <?= csrfField() ?>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
    <?php if ($error): ?>
      <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Business Name *</label>
        <input type="text" name="name" required placeholder="Your business name" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Category *</label>
        <select name="category_id" required class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm">
          <option value="">Select category</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Area</label>
        <input type="text" name="area" placeholder="e.g. Vijay Nagar" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
        <input type="tel" name="phone" placeholder="+91 99999 99999" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">WhatsApp</label>
        <input type="tel" name="whatsapp" placeholder="+91 99999 99999" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
        <input type="email" name="email" placeholder="business@email.com" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
      <textarea name="address" rows="2" placeholder="Full address" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm resize-none"></textarea>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
      <textarea name="description" rows="4" placeholder="Tell people about your business..." class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm resize-none"></textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Logo</label>
        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-orange/10 file:text-brand-orange" />
        <p class="text-[10px] text-gray-400 mt-1">Square image recommended &middot; JPG, PNG, WebP &middot; Max 5MB</p>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Cover / Banner</label>
        <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-orange/10 file:text-brand-orange" />
        <p class="text-[10px] text-gray-400 mt-1">Landscape recommended (1200&times;600) &middot; JPG, PNG, WebP &middot; Max 5MB</p>
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Gallery Images (optional, select multiple)</label>
      <input type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-orange/10 file:text-brand-orange" />
      <p class="text-[10px] text-gray-400 mt-1">Landscape or square &middot; JPG, PNG, WebP &middot; Max 5MB each</p>
    </div>

    <button type="submit" class="w-full bg-brand-orange text-white px-6 py-3.5 rounded-xl text-base font-bold btn-glow shadow-lg shadow-brand-orange/20">List My Business</button>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
