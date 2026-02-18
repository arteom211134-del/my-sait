<?php
/*
 * Файл конфигурации базы данных
 * Используется паттерн PDO (PHP Data Objects)
 */

// 1. НАСТРОЙКИ (Измените на свои данные из Beget!)
$host = 'localhost';          // На Beget хост ВСЕГДА localhost
$db   = 'm98312lw_1';         // Имя базы данных
$user = 'm98312lw_1';         // Имя пользователя
$pass = 'asS$dw332d';         // Пароль к базе
$charset = 'utf8mb4';         // Кодировка

// 2. DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// 3. ОПЦИИ PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Исключения при ошибках
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Ассоциативные массивы
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Без эмуляции
];

try {
    // 4. ПОДКЛЮЧЕНИЕ
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // 5. ВЫВОД ОШИБКИ НА ЭКРАН (для отладки)
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
?>
