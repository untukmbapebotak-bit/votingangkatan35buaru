
<?php
require_once 'config/database.php';

$username = 'admin';
$passwordBaru = 'panitiassehatselalu!';

$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE admins SET password = ? WHERE username = ?"
);

$stmt->execute([$hash, $username]);

echo "Password admin berhasil diubah!";
