<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$order_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT orders.*, products.title, products.price
    FROM orders
    JOIN products ON orders.product_id = products.id
    WHERE orders.id = ? AND orders.user_id = ?
");
$stmt->execute([$order_id, $user_id]);

$order = $stmt->fetch();

if (!$order) {
    die("Заказ не найден");
}
?>

<h1>Детали заказа</h1>
<p>ID: <?= $order['id'] ?></p>
<p>Товар: <?= htmlspecialchars($order['title']) ?></p>
<p>Цена: <?= $order['price'] ?> ₽</p>
<p>Дата: <?= $order['created_at'] ?></p>
