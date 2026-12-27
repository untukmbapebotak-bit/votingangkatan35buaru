<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . $path); exit; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman.');
    }
}
function flash(string $type, string $message): void { $_SESSION['flash'] = compact('type', 'message'); }
function get_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if (!is_admin()) redirect('/admin/login.php'); }
function setting(PDO $pdo, string $key, string $default = ''): string {
    $q = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key=?');
    $q->execute([$key]); $v = $q->fetchColumn(); return $v === false ? $default : (string)$v;
}
function set_setting(PDO $pdo, string $key, string $value): void {
    $q = $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
    $q->execute([$key, $value]);
}
function normalize_name(string $s): string { return mb_strtolower(trim(preg_replace('/\s+/', ' ', $s))); }
function student_count(PDO $pdo): int { return (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn(); }
function voted_count(PDO $pdo): int { return (int)$pdo->query('SELECT COUNT(*) FROM votes')->fetchColumn(); }
