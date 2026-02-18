<?php
session_start();
require 'db.php';
require 'check_admin.php';

// --- Инициализация CSRF токена для форм ---
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
}

// --- ПАГИНАЦИЯ ---
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// --- ОБЩЕЕ КОЛ-ВО ТОВАРОВ ---
$total_stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE is_deleted = 0");
$total_rows = $total_stmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);

// --- ПОЛУЧАЕМ ТОВАРЫ ДЛЯ ТЕКУЩЕЙ СТРАНИЦЫ ---
$stmt = $pdo->prepare("SELECT * FROM products WHERE is_deleted = 0 ORDER BY id DESC LIMIT ?, ?");
$stmt->bindValue(1, (int)$offset, PDO::PARAM_INT);
$stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>

<!doctype html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Админка</title>
</head>
<body class="p-5">
<h2>Админка</h2>

<div class="mb-3">
    <a class="btn btn-primary" href="add_item.php">Добавить товар</a>
    <a class="btn btn-warning" href="admin_orders.php">Заказы</a>
    <a class="btn btn-dark" href="logout.php">Выход</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Картинка</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $item): ?>
        <tr>
            <td><?= $item['id'] ?></td>
            <td><?= htmlspecialchars($item['title']) ?></td>
            <td><?= htmlspecialchars($item['price']) ?> ₽</td>
            <td>
                <img src="<?= htmlspecialchars($item['image_url'] ?: 'https://via.placeholder.com/100') ?>"
                     style="height:50px; object-fit:cover;">
            </td>
            <td>
                <!-- Редактировать -->
                <a href="edit_item.php?id=<?= $item['id'] ?>" class="btn btn-warning btn-sm">✏️</a>

                <!-- Удалить (Soft Delete) -->
                <form action="delete_item.php" method="POST" style="display:inline;"
                      onsubmit="return confirm('Вы уверены, что хотите удалить этот товар?');">
                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- ПАГИНАЦИЯ -->
<nav>
  <ul class="pagination">
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
      <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>

</body>
</html>
