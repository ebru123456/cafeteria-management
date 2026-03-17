<?php
require 'db.php';

$id            = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$kullanici_adi = $_POST['kullanici_adi'] ?? '';
$email         = $_POST['email'] ?? '';
$rol           = $_POST['rol'] ?? '';
$sifre         = $_POST['sifre'] ?? '';

if ($id > 0) {
    // Güncelleme
    $stmt = $pdo->prepare("UPDATE kullanici SET kullanici_adi = ?, email = ?, rol = ? WHERE id = ?");
    $stmt->execute([$kullanici_adi, $email, $rol, $id]);
} else {
    // Yeni kayıt
    if (empty($sifre)) {
        die("Şifre zorunludur.");
    }
    $hash = password_hash($sifre, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO kullanici (kullanici_adi, email, rol, sifre) VALUES (?, ?, ?, ?)");
    $stmt->execute([$kullanici_adi, $email, $rol, $hash]);
}

header("Location: kullanici_list.php");
exit;
