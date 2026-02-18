<?php
require 'check_admin.php';
require 'db.php';

if ($_POST) {
    $stmt = $pdo->prepare(
        "INSERT INTO products (title,description,price,image_url) VALUES (?,?,?,?)"
    );
    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $_POST['price'],
        $_POST['image_url']
    ]);
}
?>
<!doctype html>
<html>
<head>
<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
<h3>Добавить товар</h3>
<form method="post">
<input class="form-control mb-2" name="title" placeholder="Название">
<input class="form-control mb-2" name="price" placeholder="Цена">
<input class="form-control mb-2" name="image_url" placeholder="Картинка URL">
<textarea class="form-control mb-2" name="description"></textarea>
<button class="btn btn-success">Сохранить</button>
</form>
</body>
</html>
