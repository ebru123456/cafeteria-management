<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kullanici = [
    'kullanici_adi' => '',
    'email' => '',
    'rol' => ''
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM kullanici WHERE id = ?");
    $stmt->execute([$id]);
    $kullanici = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$kullanici) {
        die("Kullanıcı bulunamadı.");
    }
}
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title><?= $id > 0 ? 'Kullanıcı Düzenle' : 'Yeni Kullanıcı Ekle' ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        label { display: block; margin-top: 10px; }
        input[type=text], input[type=email], input[type=password] { width: 300px; padding: 6px; }
        select { padding: 6px; }
        button { margin-top: 15px; padding: 8px 14px; }
    </style>
</head>
<body>
    <h1><?= $id > 0 ? 'Kullanıcı Düzenle' : 'Yeni Kullanıcı Ekle' ?></h1>
    <form method="post" action="kullanici_kaydet.php">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label>
            Kullanıcı Adı:
            <input type="text" name="kullanici_adi" required
                   value="<?= htmlspecialchars($kullanici['kullanici_adi'] ?? '') ?>">
        </label>
        <label>
            E-posta:
            <input type="email" name="email"
                   value="<?= htmlspecialchars($kullanici['email'] ?? '') ?>">
        </label>
        <label>
            Rol:
            <select name="rol">
                <option value="">Seçiniz</option>
                <option value="ogrenci" <?= (isset($kullanici['rol']) && $kullanici['rol'] === 'ogrenci') ? 'selected' : '' ?>>Öğrenci</option>
                <option value="personel" <?= (isset($kullanici['rol']) && $kullanici['rol'] === 'personel') ? 'selected' : '' ?>>Personel</option>
                <option value="yonetici" <?= (isset($kullanici['rol']) && $kullanici['rol'] === 'yonetici') ? 'selected' : '' ?>>Yönetici</option>
            </select>
        </label>
        <?php if ($id == 0): ?>
        <label>
            Şifre:
            <input type="password" name="sifre" required>
        </label>
        <?php endif; ?>
        <button type="submit">Kaydet</button>
        <a href="kullanici_list.php">İptal</a>
    </form>
</body>
</html>
