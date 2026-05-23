<?php
// Just Indore - Helper Functions

require_once __DIR__ . '/db.php';

if (!function_exists('sanitize')) {
function sanitize($input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}
}

if (!function_exists('sanitizeEmail')) {
function sanitizeEmail(string $email): string {
    return filter_var(trim($email), FILTER_SANITIZE_EMAIL);
}
}

if (!function_exists('createSlug')) {
function createSlug(string $string): string {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}
}

if (!function_exists('redirect')) {
function redirect(string $url): void {
    header("Location: " . $url);
    exit;
}
}

if (!function_exists('setFlash')) {
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
}

if (!function_exists('getFlash')) {
function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
}

if (!function_exists('uploadImage')) {
function uploadImage(array $file, ?string $subdir = null): ?string {
    $targetDir = UPLOAD_DIR;
    if ($subdir) {
        $targetDir .= '/' . $subdir;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return null;
    }

    if ($file['size'] > MAX_FILE_SIZE) {
        return null;
    }

    $filename = uniqid() . '_' . time() . '.' . $ext;
    $filepath = $targetDir . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ($subdir ? $subdir . '/' : '') . $filename;
    }

    return null;
}
}

if (!function_exists('imageUrl')) {
function imageUrl(?string $path): string {
    if ($path && file_exists(UPLOAD_DIR . '/' . $path)) {
        return SITE_URL . '/uploads/' . $path;
    }
    return '';
}
}

if (!function_exists('timeAgo')) {
function timeAgo(string $datetime): string {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return round($diff / 60) . ' min ago';
    if ($diff < 86400) return round($diff / 3600) . ' hours ago';
    if ($diff < 604800) return round($diff / 86400) . ' days ago';
    return date('d M Y', $timestamp);
}
}

if (!function_exists('statusBadge')) {
function statusBadge(string $status): string {
    $map = [
        'pending' => 'bg-yellow-100 text-yellow-700',
        'approved' => 'bg-green-100 text-green-700',
        'rejected' => 'bg-red-100 text-red-700',
        'active' => 'bg-green-100 text-green-700',
    ];
    $class = $map[$status] ?? 'bg-gray-100 text-gray-600';
    return '<span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold ' . $class . '">' . ucfirst($status) . '</span>';
}
}

// === CATEGORIES ===

if (!function_exists('getCategories')) {
function getCategories(): array {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM categories ORDER BY name ASC");
    return $stmt->fetchAll();
}
}

if (!function_exists('getCategoryBySlug')) {
function getCategoryBySlug(string $slug): ?array {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}
}

if (!function_exists('getCategoryById')) {
function getCategoryById(int $id): ?array {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
}

// === BUSINESSES ===

if (!function_exists('getFeaturedBusinesses')) {
function getFeaturedBusinesses(int $limit = 6): array {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT b.*, c.name as category_name, c.slug as category_slug
        FROM businesses b
        JOIN categories c ON b.category_id = c.id
        WHERE b.status = 'approved' AND b.is_featured = 1
        ORDER BY b.views DESC
        LIMIT ?
    ");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}
}

if (!function_exists('getBusinessBySlug')) {
function getBusinessBySlug(string $slug): ?array {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT b.*, c.name as category_name, c.slug as category_slug,
               u.name as owner_name, u.phone as owner_phone
        FROM businesses b
        JOIN categories c ON b.category_id = c.id
        JOIN users u ON b.user_id = u.id
        WHERE b.slug = ?
    ");
    $stmt->execute([$slug]);
    $business = $stmt->fetch();
    return $business ?: null;
}
}

if (!function_exists('incrementViews')) {
function incrementViews(int $businessId): void {
    $db = getDB();
    $stmt = $db->prepare("UPDATE businesses SET views = views + 1 WHERE id = ?");
    $stmt->execute([$businessId]);
}
}

if (!function_exists('getBusinessImages')) {
function getBusinessImages(int $businessId): array {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM business_images WHERE business_id = ?");
    $stmt->execute([$businessId]);
    return $stmt->fetchAll();
}
}

if (!function_exists('getBusinessesByCategory')) {
function getBusinessesByCategory(string $slug): array {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT b.*, c.name as category_name, c.slug as category_slug
        FROM businesses b
        JOIN categories c ON b.category_id = c.id
        WHERE c.slug = ? AND b.status = 'approved'
        ORDER BY b.is_featured DESC, b.created_at DESC
    ");
    $stmt->execute([$slug]);
    return $stmt->fetchAll();
}
}

if (!function_exists('searchBusinesses')) {
function searchBusinesses(string $keyword, ?int $categoryId = null, ?string $area = null): array {
    $db = getDB();
    $sql = "
        SELECT b.*, c.name as category_name, c.slug as category_slug
        FROM businesses b
        JOIN categories c ON b.category_id = c.id
        WHERE b.status = 'approved'
    ";
    $params = [];

    if (!empty($keyword)) {
        $sql .= " AND (b.name LIKE ? OR b.description LIKE ? OR b.area LIKE ? OR c.name LIKE ?)";
        $k = '%' . $keyword . '%';
        $params = array_merge($params, [$k, $k, $k, $k]);
    }

    if ($categoryId) {
        $sql .= " AND b.category_id = ?";
        $params[] = $categoryId;
    }

    if (!empty($area)) {
        $sql .= " AND b.area LIKE ?";
        $params[] = '%' . $area . '%';
    }

    $sql .= " ORDER BY b.is_featured DESC, b.views DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
}

if (!function_exists('getOwnerBusinesses')) {
function getOwnerBusinesses(int $userId): array {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT b.*, c.name as category_name,
               (SELECT COUNT(*) FROM inquiries WHERE business_id = b.id) as inquiry_count
        FROM businesses b
        JOIN categories c ON b.category_id = c.id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}
}

if (!function_exists('getAllBusinesses')) {
function getAllBusinesses(?string $status = null): array {
    $db = getDB();
    $sql = "
        SELECT b.*, c.name as category_name, u.name as owner_name, u.email as owner_email
        FROM businesses b
        JOIN categories c ON b.category_id = c.id
        JOIN users u ON b.user_id = u.id
    ";
    $params = [];
    if ($status) {
        $sql .= " WHERE b.status = ?";
        $params[] = $status;
    }
    $sql .= " ORDER BY b.created_at DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
}

// === INQUIRIES ===

if (!function_exists('createInquiry')) {
function createInquiry(int $businessId, int $userId, string $message): int {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO inquiries (business_id, user_id, message)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$businessId, $userId, $message]);
    return $db->lastInsertId();
}
}

if (!function_exists('getBusinessInquiries')) {
function getBusinessInquiries(int $businessId): array {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT i.*, u.name as customer_name, u.phone as customer_phone, u.email as customer_email
        FROM inquiries i
        JOIN users u ON i.user_id = u.id
        WHERE i.business_id = ?
        ORDER BY i.created_at DESC
    ");
    $stmt->execute([$businessId]);
    return $stmt->fetchAll();
}
}

if (!function_exists('getAllInquiries')) {
function getAllInquiries(): array {
    $db = getDB();
    $stmt = $db->query("
        SELECT i.*, u.name as customer_name, u.phone as customer_phone,
               b.name as business_name, b.slug as business_slug
        FROM inquiries i
        JOIN users u ON i.user_id = u.id
        JOIN businesses b ON i.business_id = b.id
        ORDER BY i.created_at DESC
    ");
    return $stmt->fetchAll();
}
}

// === USERS ===

if (!function_exists('getAllUsers')) {
function getAllUsers(): array {
    $db = getDB();
    $stmt = $db->query("
        SELECT u.*,
               (SELECT COUNT(*) FROM businesses WHERE user_id = u.id) as business_count
        FROM users u
        ORDER BY u.created_at DESC
    ");
    return $stmt->fetchAll();
}
}

if (!function_exists('getUserById')) {
function getUserById(int $id): ?array {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
}

if (!function_exists('updateProfile')) {
function updateProfile(int $userId, string $name, string $phone, ?string $password = null): bool {
    $db = getDB();
    if ($password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $db->prepare("UPDATE users SET name = ?, phone = ?, password = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $hash, $userId]);
    } else {
        $stmt = $db->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $userId]);
    }
    return true;
}
}

// === SETTINGS ===

if (!function_exists('getSetting')) {
function getSetting(string $key): ?string {
    $db = getDB();
    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row['setting_value'] ?? null;
}
}

if (!function_exists('setSetting')) {
function setSetting(string $key, string $value): void {
    $db = getDB();
    $stmt = $db->prepare("
        INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ");
    $stmt->execute([$key, $value]);
}
}

if (!function_exists('getAllSettings')) {
function getAllSettings(): array {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM settings");
    $result = [];
    foreach ($stmt->fetchAll() as $row) {
        $result[$row['setting_key']] = $row['setting_value'];
    }
    return $result;
}
}

if (!function_exists('categoryIcon')) {
function categoryIcon(string $icon): string {
    $icons = [
        'restaurant' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-6m0 0l-3-3m3 3l3-3m-3-9v3m0 0l-3 3m3-3l3 3M4.5 21h15" stroke-width="1.5"/>',
        'local_hospital' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="1.5"/>',
        'plumbing' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17l-7.06 7.06a2.25 2.25 0 01-3.18 0 2.25 2.25 0 010-3.18l7.06-7.06m3.18 3.18l6.01-6.01a2.25 2.25 0 000-3.18 2.25 2.25 0 00-3.18 0l-6.01 6.01m0 0L9.72 8.47M12.6 15.6l-2.88-2.88" stroke-width="1.5"/>',
        'electrical' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" stroke-width="1.5"/>',
        'grocery' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" stroke-width="1.5"/>',
        'school' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" stroke-width="1.5"/>',
        'fitness' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h.008M9 12.75h.008M12 12.75h.008M12 9.75h.008M12 6.75h.008M15 12.75h.008M15 9.75h.008M15 6.75h.008M9 18h-.008a2.25 2.25 0 01-2.25-2.25V9.75A2.25 2.25 0 018.992 7.5h6.016A2.25 2.25 0 0117.258 9.75v6A2.25 2.25 0 0115.008 18H9z" stroke-width="1.5"/>',
        'salon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7.848 8.25l1.536.887M7.848 8.25a3 3 0 11-5.196-3 3 3 0 015.196 3zm0 0l1.536.887m0 0a2.983 2.983 0 014.712 3.646m-6.248-4.533L12 12m0 0l3.848 6.703M12 12l-3.848 6.703" stroke-width="1.5"/>',
        'hotel' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" stroke-width="1.5"/>',
        'law' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" stroke-width="1.5"/>',
        'construction' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205l3 1m1.5.5l-1.5-.5M6.75 7.364V3h-3v18m3-13.636l10.5-3.819" stroke-width="1.5"/>',
        'auto_repair' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.25 13.5L15 15.75m-6-3l-2.25-2.25m12 0l-2.25 2.25m-6 3L9 18.75M8.25 21h7.5a2.25 2.25 0 002.25-2.25V5.25A2.25 2.25 0 0015.75 3h-7.5A2.25 2.25 0 006 5.25v13.5A2.25 2.25 0 008.25 21z" stroke-width="1.5"/>',
    ];
    return $icons[$icon] ?? '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" stroke-width="1.5"/>';
}
}
