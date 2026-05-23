<?php
$pageTitle = 'All Inquiries';
include __DIR__ . '/header.php';

$inquiries = getAllInquiries();
?>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
  <div class="px-5 py-4 border-b border-gray-100">
    <h2 class="font-bold font-jakarta text-brand-navy">All Inquiries (<?= count($inquiries) ?>)</h2>
  </div>
  <?php if (empty($inquiries)): ?>
    <p class="text-gray-400 text-sm text-center py-12">No inquiries yet.</p>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
          <tr>
            <th class="px-5 py-3 font-semibold text-gray-600">Customer</th>
            <th class="px-5 py-3 font-semibold text-gray-600">Business</th>
            <th class="px-5 py-3 font-semibold text-gray-600">Message</th>
            <th class="px-5 py-3 font-semibold text-gray-600">Date</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <?php foreach ($inquiries as $inq): ?>
          <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-5 py-4">
              <p class="font-medium text-gray-900"><?= htmlspecialchars($inq['customer_name']) ?></p>
              <p class="text-xs text-gray-400"><?= htmlspecialchars($inq['customer_phone'] ?? '') ?></p>
            </td>
            <td class="px-5 py-4">
              <a href="<?= SITE_URL ?>/business.php?slug=<?= $inq['business_slug'] ?>" class="text-brand-orange hover:underline font-medium" target="_blank"><?= htmlspecialchars($inq['business_name']) ?></a>
            </td>
            <td class="px-5 py-4 text-gray-600 max-w-xs truncate"><?= htmlspecialchars($inq['message']) ?></td>
            <td class="px-5 py-4 text-gray-500 text-xs"><?= date('d M Y, h:i A', strtotime($inq['created_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/footer.php'; ?>
