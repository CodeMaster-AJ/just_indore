<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
validateCsrf();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM businesses WHERE id = ?");
$stmt->execute([$id]);
$business = $stmt->fetch();

if (!$business) {
    setFlash('error', 'Business not found.');
    redirect('businesses.php');
}

$categories = getCategories();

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
        $flash = ['type' => 'error', 'message' => 'Business name and category are required.'];
    } else {
        $slug = createSlug($name);
        $check = $db->prepare("SELECT id FROM businesses WHERE slug = ? AND id != ?");
        $check->execute([$slug, $id]);
        if ($check->fetch()) $slug .= '-' . time();

        $logo = $business['logo'];
        if (!empty($_FILES['logo']['name'])) {
            $up = uploadImage($_FILES['logo'], 'logos');
            if ($up) $logo = $up;
        }
        $cover = $business['cover'];
        if (!empty($_FILES['cover']['name'])) {
            $up = uploadImage($_FILES['cover'], 'covers');
            if ($up) $cover = $up;
        }

        $stmt = $db->prepare("UPDATE businesses SET name=?, category_id=?, phone=?, whatsapp=?, email=?, address=?, area=?, description=?, logo=?, cover=? WHERE id=?");
        $stmt->execute([$name, $category_id, $phone, $whatsapp, $email, $address, $area, $description, $logo, $cover, $id]);

        if (!empty($_FILES['gallery']['name'][0])) {
            foreach ($_FILES['gallery']['tmp_name'] as $k => $tmp) {
                if ($_FILES['gallery']['error'][$k] === 0) {
                    $f = ['name' => $_FILES['gallery']['name'][$k], 'tmp_name' => $tmp, 'size' => $_FILES['gallery']['size'][$k], 'error' => $_FILES['gallery']['error'][$k]];
                    $img = uploadImage($f, 'gallery');
                    if ($img) {
                        $stmt = $db->prepare("INSERT INTO business_images (business_id, image) VALUES (?, ?)");
                        $stmt->execute([$id, $img]);
                    }
                }
            }
        }

        setFlash('success', 'Business updated.');
        redirect('edit-business.php?id=' . $id);
    }
}

$pageTitle = 'Edit Business';
include __DIR__ . '/header.php';
$images = getBusinessImages($id);
?>

<form method="POST" enctype="multipart/form-data" class="max-w-3xl">
  <?= csrfField() ?>
  <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div class="sm:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Business Name *</label>
        <input type="text" name="name" required value="<?= htmlspecialchars($business['name']) ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Category *</label>
        <select name="category_id" required class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm">
          <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $c['id'] == $business['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Area</label>
        <input type="text" name="area" value="<?= htmlspecialchars($business['area'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
        <input type="tel" name="phone" value="<?= htmlspecialchars($business['phone'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">WhatsApp</label>
        <input type="tel" name="whatsapp" value="<?= htmlspecialchars($business['whatsapp'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($business['email'] ?? '') ?>" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm" />
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
      <textarea name="address" rows="2" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm resize-none"><?= htmlspecialchars($business['address'] ?? '') ?></textarea>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
      <textarea name="description" rows="4" class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm resize-none"><?= htmlspecialchars($business['description'] ?? '') ?></textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Logo</label>
        <?php if ($business['logo']): ?><div class="mb-2"><img src="<?= imageUrl($business['logo']) ?>" class="h-14 rounded-xl border" /></div><?php endif; ?>
        <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-orange/10 file:text-brand-orange" />
        <p class="text-[10px] text-gray-400 mt-1">Square image recommended &middot; JPG, PNG, WebP &middot; Max 5MB</p>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Cover / Banner</label>
        <?php if ($business['cover']): ?><div class="mb-2"><img src="<?= imageUrl($business['cover']) ?>" class="h-14 rounded-xl border object-cover" /></div><?php endif; ?>
        <input type="file" name="cover" accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-orange/10 file:text-brand-orange" />
        <p class="text-[10px] text-gray-400 mt-1">Landscape recommended (1200&times;600) &middot; JPG, PNG, WebP &middot; Max 5MB</p>
      </div>
    </div>

    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1.5">Gallery Images</label>
      <?php if (!empty($images)): ?>
      <div class="flex flex-wrap gap-2 mb-3">
        <?php foreach ($images as $img): ?>
          <img src="<?= imageUrl($img['image']) ?>" class="h-16 w-16 rounded-lg object-cover border" />
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
      <input type="file" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-orange/10 file:text-brand-orange" />
      <p class="text-[10px] text-gray-400 mt-1">Landscape or square &middot; JPG, PNG, WebP &middot; Max 5MB each</p>
    </div>

    <div class="flex items-center gap-3 pt-2">
      <button type="submit" class="bg-brand-orange text-white px-6 py-3 rounded-xl text-sm font-bold btn-glow">Update Business</button>
      <a href="businesses.php" class="text-sm text-gray-500 hover:text-gray-700">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/footer.php'; ?>
