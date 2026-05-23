<?php
// Just Indore - Authentication

require_once __DIR__ . '/functions.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CSRF token
if (!function_exists('generateCsrfToken')) {
function generateCsrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
}

if (!function_exists('verifyCsrfToken')) {
function verifyCsrfToken(string $token): bool {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
}

if (!function_exists('csrfField')) {
function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . generateCsrfToken() . '">';
}
}

if (!function_exists('validateCsrf')) {
function validateCsrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrfToken($token)) {
            setFlash('error', 'Security token invalid. Please try again.');
            redirect($_SERVER['HTTP_REFERER'] ?? SITE_URL . '/index.php');
        }
    }
}
}

if (!function_exists('registerUser')) {
function registerUser(string $name, string $email, string $phone, string $password, string $role): bool {
    $db = getDB();

    $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return false;
    }

    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $db->prepare("
        INSERT INTO users (role, name, email, phone, password)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$role, $name, $email, $phone, $hashed]);
    return true;
}
}

if (!function_exists('loginUser')) {
function loginUser(string $email, string $password): bool {
    $db = getDB();

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
        return true;
    }

    return false;
}
}

if (!function_exists('isLoggedIn')) {
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}
}

if (!function_exists('currentUser')) {
function currentUser(): ?array {
    if (!isLoggedIn()) return null;

    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}
}

if (!function_exists('hasRole')) {
function hasRole(string $role): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}
}

if (!function_exists('requireLogin')) {
function requireLogin(): void {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login to continue.');
        redirect(SITE_URL . '/login.php');
    }
}
}

if (!function_exists('requireRole')) {
function requireRole(string $role): void {
    requireLogin();
    if (!hasRole($role)) {
        setFlash('error', 'You do not have permission to access this page.');
        redirect(SITE_URL . '/index.php');
    }
}
}

if (!function_exists('logoutUser')) {
function logoutUser(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
}
