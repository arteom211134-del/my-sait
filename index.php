<?php
session_start();
require 'db.php';

// ===== ОТЛАДКА (можно убрать) =====
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ===== ПОИСК =====
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// ===== ПАГИНАЦИЯ =====
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// ===== SQL ДЛЯ ТОВАРОВ (только не удаленные) =====
$sql = "SELECT * FROM products WHERE is_deleted = 0";
$countSql = "SELECT COUNT(*) FROM products WHERE is_deleted = 0";
$params = [];

if ($q !== '') {
    $sql .= " AND title LIKE ?";
    $countSql .= " AND title LIKE ?";
    $params[] = "%$q%";
}

$sql .= " ORDER BY id DESC LIMIT $limit OFFSET $offset";

// ===== ВЫПОЛНЯЕМ ЗАПРОС =====
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ===== ОБЩЕЕ КОЛ-ВО ТОВАРОВ =====
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$total_rows = $countStmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Главная</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-light bg-light px-4 mb-4">
    <span class="navbar-brand">Мой Проект</span>
    <div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="profile.php" class="btn btn-outline-primary btn-sm">Мои заказы</a>
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <a href="admin_panel.php" class="btn btn-danger btn-sm">Админка</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-dark btn-sm">Выйти</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary btn-sm">Войти</a>
            <a href="register.php" class="btn btn-success btn-sm ms-2">Регистрация</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">

    <!-- ===== ФОРМА ПОИСКА ===== -->
    <div class="card mb-4 p-3 bg-light">
        <form method="GET" class="row g-2">
            <div class="col-md-9">
                <input type="text" name="q" class="form-control" placeholder="Поиск товара..." value="<?= htmlspecialchars($q) ?>">
            </div>
            <div class="col-md-3">
                <button class="btn btn-primary w-100">Найти</button>
            </div>
        </form>
    </div>

    <!-- ===== СПИСОК ТОВАРОВ ===== -->
    <div class="row">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $p): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <img src="<?= !empty($p['image_url']) ? htmlspecialchars($p['image_url']) : 'https://via.placeholder.com/300' ?>" 
                             class="card-img-top" style="height:200px;object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($p['title']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($p['description']) ?></p>
                            <p class="text-primary fw-bold"><?= htmlspecialchars($p['price']) ?> ₽</p>
                            <a href="make_order.php?id=<?= $p['id'] ?>" class="btn btn-primary mt-2 w-100">Купить</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">Товары не найдены.</div>
            </div>
        <?php endif; ?>
    </div>

    <!-- ===== ПАГИНАЦИЯ ===== -->
    <?php if ($total_pages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?q=<?= urlencode($q) ?>&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>

</div>

</body>
</html>
