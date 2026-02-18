<?php
session_start();
require 'db.php';
require 'check_admin.php'; // проверка: только админ

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Получаем данные товара
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) die("Товар не найден");

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $price = floatval($_POST['price']);
    $description = trim($_POST['description']);

    $sql = "UPDATE products SET title = ?, price = ?, description = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title, $price, $description, $id]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Редактировать товар</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

<h3>Редактировать товар</h3>
<form method="POST">
    <div class="mb-3">
        <label>Название</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($product['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Цена</label>
        <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Описание</label>
        <textarea name="description" class="form-control"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-warning">Сохранить изменения</button>
    <a href="index.php" class="btn btn-secondary">Отмена</a>
</form>

</body>
</html>
