<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $db = getDB();
    $stmt = $db->prepare("UPDATE businesses SET status = 'approved' WHERE id = ?");
    $stmt->execute([$id]);
    setFlash('success', 'Business approved.');
}
redirect('businesses.php');
