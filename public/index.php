<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config/local.php';

echo '<meta charset="utf-8">';
echo '<h1>Проверка окружения</h1>';
echo '<p>PHP ' . PHP_VERSION . '</p>';
echo '<p>Драйверы PDO: ' . implode(', ', PDO::getAvailableDrivers()) . '</p>';

try {
    $dsn = "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4";
    $pdo = new PDO($dsn, $config['user'], $config['pass']);
    echo '<p>База данных доступна</p>';
} catch (PDOException $e) {
    echo '<p>Подключение не удалось: ' . htmlspecialchars($e->getMessage()) . '</p>';
}