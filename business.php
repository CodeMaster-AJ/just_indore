<?php
require_once __DIR__ . '/includes/auth.php';

$slug = sanitize($_GET['slug'] ?? '');
$pageTitle = 'Business';

$business = getBusinessBySlug($slug);

if (!$business || $business['status'] !== 'approved') {
    setFlash('error', 'Business not found.');
    redirect(SITE_URL . '/index.php');
}

$pageTitle = htmlspecialchars($business['name']);
$pageDesc = htmlspecialchars(substr($business['description'] ?: $business['name'] . ' - ' . $business['category_name'] . ' in Indore', 0, 160));
incrementViews($business['id']);
$images = getBusinessImages($business['id']);
$user = null;
if (isLoggedIn()) $user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_inquiry'])) {
    requireLogin();
    validateCsrf();

    $message = sanitize($_POST['message'] ?? '');

    if (empty($message)) {
        $error = 'Please enter a message.';
    } else {
        createInquiry($business['id'], $_SESSION['user_id'], $message);

        $waNumber = $business['whatsapp'] ?: $business['phone'];
        $waText = "👋 Hello! I came across your business listing on Just Indore and would like to connect with you.\n\n";
        $waText .= "━━━━━━━━━━━━━━━━━━\n";
        $waText .= "📌 Enquiry regarding: {$business['name']}\n";
        $waText .= "━━━━━━━━━━━━━━━━━━\n\n";
        $waText .= "📝 *My Details:*\n";
        $waText .= "├ Name: {$user['name']}\n";
        $waText .= "└ Phone: {$user['phone']}\n\n";
        $waText .= "💬 *My Message:*\n{$message}\n\n";
        $waText .= "━━━━━━━━━━━━━━━━━━\n";
        $waText .= "Sent via Just Indore — Discover Local Businesses in Indore\n";
        $waText .= "🌐 " . SITE_URL;
        $waUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', $waNumber) . "?text=" . urlencode($waText);

        setFlash('success', 'Inquiry sent! Redirecting to WhatsApp...');
        echo "<script>window.location.href = '" . addslashes($waUrl) . "';</script>";
        exit;
    }
}
?>
<?php
$schemaPhone = preg_replace('/[^0-9]/', '', $business['phone'] ?: '');
$schemaAddr = $business['area'] ? $business['area'] . ', Indore, Madhya Pradesh' : 'Indore, Madhya Pradesh';
?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "<?= htmlspecialchars($business['name'], ENT_QUOTES, 'UTF-8') ?>",
  "description": "<?= htmlspecialchars(substr($business['description'] ?: $business['name'] . ' in Indore', 0, 200), ENT_QUOTES, 'UTF-8') ?>",
  "url": "<?= SITE_URL ?>/business.php?slug=<?= $business['slug'] ?>",
  "telephone": "<?= $schemaPhone ?>",
  "areaServed": "Indore",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Indore",
    "addressRegion": "Madhya Pradesh",
    "addressCountry": "IN"
  },
  "category": "<?= htmlspecialchars($business['category_name'], ENT_QUOTES, 'UTF-8') ?>",
  "priceRange": "$$"
  <?php if ($business['logo']): ?>
  ,"image": "<?= SITE_URL . '/' . $business['logo'] ?>"
  <?php endif; ?>
}
</script>
<?php include 'includes/header.php'; ?>

<section class="py-8 sm:py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
      <a href="index.php" class="hover:text-brand-orange transition-colors">Home</a>
      <span>/</span>
      <a href="category.php?slug=<?= $business['category_slug'] ?>" class="hover:text-brand-orange transition-colors"><?= htmlspecialchars($business['category_name']) ?></a>
      <span>/</span>
      <span class="text-gray-800 font-medium"><?= htmlspecialchars($business['name']) ?></span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">
      <div class="lg:col-span-2 space-y-6">
        <div class="h-48 sm:h-64 lg:h-72 rounded-2xl overflow-hidden bg-gradient-to-br from-brand-navy/5 to-brand-orange/5">
          <?php if ($business['cover']): ?>
            <img src="<?= imageUrl($business['cover']) ?>" alt="<?= htmlspecialchars($business['name']) ?>" class="w-full h-full object-cover" />
          <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
              <svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
              </svg>
            </div>
          <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
          <div class="flex items-start gap-4 mb-6">
            <?php if ($business['logo']): ?>
              <img src="<?= imageUrl($business['logo']) ?>" alt="" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border border-gray-100 shrink-0" />
            <?php endif; ?>
            <div>
              <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold font-jakarta text-brand-navy"><?= htmlspecialchars($business['name']) ?></h1>
              <p class="text-brand-orange font-medium text-sm sm:text-base mt-1"><?= htmlspecialchars($business['category_name']) ?></p>
              <?php if ($business['area']): ?>
                <p class="text-gray-400 text-sm mt-1 flex items-center gap-1">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                  </svg>
                  <?= htmlspecialchars($business['area']) ?>
                </p>
              <?php endif; ?>
            </div>
          </div>

          <?php if ($business['description']): ?>
            <div class="border-t border-gray-100 pt-6">
              <h2 class="text-lg font-bold font-jakarta text-brand-navy mb-3">About</h2>
              <p class="text-gray-600 text-sm sm:text-base leading-relaxed whitespace-pre-line"><?= nl2br(htmlspecialchars($business['description'])) ?></p>
            </div>
          <?php endif; ?>
        </div>

        <?php if (!empty($images)): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
          <h2 class="text-lg font-bold font-jakarta text-brand-navy mb-4">Gallery</h2>
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <?php foreach ($images as $img): ?>
              <div class="rounded-xl overflow-hidden h-32 sm:h-40">
                <img src="<?= imageUrl($img['image']) ?>" alt="Gallery" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500" />
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
          <h3 class="text-lg font-bold font-jakarta text-brand-navy mb-4">Contact</h3>
          <div class="space-y-3">
            <?php if ($business['phone']): ?>
              <a href="tel:<?= htmlspecialchars($business['phone']) ?>" class="flex items-center gap-3 w-full p-3 rounded-xl bg-gray-50 hover:bg-brand-orange/5 transition-colors group">
                <div class="w-10 h-10 rounded-lg bg-brand-orange/10 flex items-center justify-center shrink-0 group-hover:bg-brand-orange/20 transition-colors">
                  <svg class="w-5 h-5 text-brand-orange" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                  </svg>
                </div>
                <div class="text-left">
                  <p class="text-xs text-gray-400">Call</p>
                  <p class="text-sm font-semibold text-gray-800 group-hover:text-brand-orange transition-colors"><?= htmlspecialchars($business['phone']) ?></p>
                </div>
              </a>
            <?php endif; ?>

            <?php $waNumber = $business['whatsapp'] ?: $business['phone']; if ($waNumber): ?>
              <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $waNumber) ?>?text=<?= urlencode("👋 Hello! I saw your business listing on Just Indore and would like to know more about your services.\n\n🌐 " . SITE_URL . "/business.php?slug=" . $business['slug']) ?>" target="_blank" class="flex items-center gap-3 w-full p-3 rounded-xl bg-gray-50 hover:bg-green-50 transition-colors group">
                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center shrink-0">
                  <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" /></svg>
                </div>
                <div class="text-left">
                  <p class="text-xs text-gray-400">WhatsApp</p>
                  <p class="text-sm font-semibold text-gray-800 group-hover:text-green-600 transition-colors">Chat on WhatsApp</p>
                </div>
              </a>
            <?php endif; ?>
          </div>
        </div>

        <?php if ($business['address']): ?>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
          <h3 class="text-lg font-bold font-jakarta text-brand-navy mb-3">Address</h3>
          <p class="text-sm text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($business['address'])) ?></p>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
          <h3 class="text-lg font-bold font-jakarta text-brand-navy mb-3">Send Inquiry</h3>
          <?php if (!isLoggedIn()): ?>
            <p class="text-sm text-gray-500 mb-3">Please <a href="login.php?redirect=business.php?slug=<?= $business['slug'] ?>" class="text-brand-orange font-semibold hover:underline">login</a> to send an inquiry.</p>
          <?php else: ?>
            <form method="POST">
              <?= csrfField() ?>
              <textarea name="message" required rows="3" placeholder="Hi, I'm interested in your services..."
                        class="form-input w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 resize-none mb-3"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
              <?php if (isset($error)): ?>
                <p class="text-red-500 text-xs mb-2"><?= htmlspecialchars($error) ?></p>
              <?php endif; ?>
              <button type="submit" name="send_inquiry" class="w-full bg-brand-orange text-white px-5 py-3 rounded-xl text-sm font-bold btn-glow flex items-center justify-center gap-2">
                Send Inquiry via WhatsApp
              </button>
            </form>
          <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
          <div class="flex items-center gap-2 text-sm text-gray-400">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span><?= number_format($business['views']) ?> views</span>
            <span class="mx-2">|</span>
            <span>Listed <?= timeAgo($business['created_at']) ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
