<?php require '../config/database.php';
$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
$stmt->execute([$_GET['id']]);
header("Location: index.php");