<?php
session_start();
require 'db.php';

header('Content-Type: text/html; charset=utf-8');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Ошибка: не передан товар");
}

$product_id = (int)$_GET['id'];

if (!isset($_SESSION['user_id'])) {
    die("Сначала войдите в аккаунт");
}

$user_id = (int)$_SESSION['user_id'];

/* Проверяем товар */
$stmt = $pdo->prepare("SELECT id FROM products WHERE id=?");
$stmt->execute([$product_id]);

if (!$stmt->fetch()) {
    die("Товар не найден");
}

/* Проверяем дубль заказа */
$check = $pdo->prepare("
    SELECT id FROM orders 
    WHERE user_id=? AND product_id=? AND status!='cancelled'
");
$check->execute([$user_id, $product_id]);

if ($check->fetch()) {
    die("Вы уже заказывали этот товар");
}

/* Добавляем заказ */
$insert = $pdo->prepare("
    INSERT INTO orders (user_id, product_id, created_at)
    VALUES (?, ?, NOW())
");
$insert->execute([$user_id, $product_id]);

echo "✅ Заказ оформлен! <br><br>";
echo "<a href='index.php'>Назад</a>";
