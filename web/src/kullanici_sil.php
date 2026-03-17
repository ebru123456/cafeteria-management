<?php
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM kullanici WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: kullanici_list.php");
exit;
