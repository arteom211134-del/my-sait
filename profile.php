<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "
    SELECT 
        orders.id as order_id,
        orders.created_at,
        orders.status,
        products.title,
        products.price
    FROM orders
    JOIN products ON orders.product_id = products.id
    WHERE orders.user_id = ?
    ORDER BY orders.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$my_orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Мой профиль</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h1>Мои заказы</h1>
<a href="index.php" class="btn btn-secondary mb-3">На главную</a>

<a href="change_password.php" class="btn btn-warning mb-3">Сменить пароль</a>


<?php if ($my_orders): ?>
<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Дата</th>
    <th>Товар</th>
    <th>Цена</th>
</tr>

<?php foreach ($my_orders as $o): ?>
<tr>
    <td>#<?= $o['order_id'] ?></td>
    <td><?= $o['created_at'] ?></td>
    <td><?= htmlspecialchars($o['title']) ?></td>
    <td><?= $o['price'] ?> ₽</td>
</tr>
<?php endforeach; ?>

</table>
<?php else: ?>
<div class="alert alert-info">У вас пока нет заказов</div>
<?php endif; ?>

</body>
</html>
