<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('owner');

$db = getDB();
$businessId = (int)($_GET['business_id'] ?? 0);

$stmt = $db->prepare("SELECT id, name FROM businesses WHERE id = ? AND user_id = ?");
$stmt->execute([$businessId, $_SESSION['user_id']]);
$business = $stmt->fetch();

if (!$business) {
    setFlash('error', 'Business not found.');
    redirect('index.php');
}

$pageTitle = 'Inquiries';
include __DIR__ . '/header.php';
$inquiries = getBusinessInquiries($businessId);
?>

<div class="mb-6">
  <h2 class="text-lg font-bold font-jakarta text-brand-navy"><?= htmlspecialchars($business['name']) ?></h2>
  <p class="text-sm text-gray-500"><?= count($inquiries) ?> inquiry<?= count($inquiries) !== 1 ? 'ies' : 'y' ?></p>
</div>

<?php if (empty($inquiries)): ?>
  <div class="text-center py-16 bg-white rounded-xl border border-gray-200 shadow-sm">
    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
    <h2 class="text-xl font-bold font-jakarta text-brand-navy mb-2">No Inquiries Yet</h2>
    <p class="text-gray-500 text-sm">Inquiries from customers will appear here.</p>
  </div>
<?php else: ?>
  <div class="space-y-3">
    <?php foreach ($inquiries as $inq): ?>
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
      <div class="flex items-start justify-between mb-3">
        <div>
          <h3 class="font-bold font-jakarta text-brand-navy"><?= htmlspecialchars($inq['customer_name']) ?></h3>
          <p class="text-xs text-gray-400"><?= htmlspecialchars($inq['customer_phone'] ?? $inq['customer_email']) ?> &middot; <?= timeAgo($inq['created_at']) ?></p>
        </div>
      </div>
      <p class="text-sm text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($inq['message'])) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>
