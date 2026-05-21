<?php
include 'config/koneksi.php';

// Password baru admin123
$passwordBaru = password_hash(
    "admin123",
    PASSWORD_DEFAULT
);

// Update password
$sql = "
UPDATE m_user
SET password = ?
WHERE username = ?
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $passwordBaru,
    'admin'
]);

echo "Password berhasil diubah!";
?>