<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';

$host = "sql310.infinityfree.com";
$db   = "if0_43788888_voting35";
$user = "if0_43788888";
$pass = "shintakuasa";
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config/database.php dan pastikan MySQL XAMPP aktif.');
}
