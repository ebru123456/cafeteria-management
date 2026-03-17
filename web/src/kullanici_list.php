<?php require 'db.php'; ?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Kullanıcı Listesi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a.button { display: inline-block; padding: 6px 10px; margin: 4px 0; text-decoration: none; border: 1px solid #333; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Kullanıcılar</h1>
    <p><a class="button" href="kullanici_form.php">Yeni Kullanıcı Ekle</a></p>
    <table>
        <tr>
            <th>ID</th>
            <th>Kullanıcı Adı</th>
            <th>E-posta</th>
            <th>Rol</th>
            <th>Oluşturma Tarihi</th>
            <th>İşlemler</th>
        </tr>
        <?php
        $stmt = $pdo->query("SELECT id, kullanici_adi, email, rol, olusturma_tarihi FROM kullanici ORDER BY id DESC");
        foreach ($stmt as $row):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['kullanici_adi']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['rol']) ?></td>
            <td><?= $row['olusturma_tarihi'] ?></td>
            <td>
                <a href="kullanici_form.php?id=<?= $row['id'] ?>">Düzenle</a> |
                <a href="kullanici_sil.php?id=<?= $row['id'] ?>" onclick="return confirm('Silmek istediğinize emin misiniz?');">Sil</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
