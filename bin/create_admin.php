<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config/local.php';

$dsn = "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4";
$pdo = new PDO($dsn, $config['user'], $config['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$passwordHash = password_hash('Demo77', PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (login, password_hash, full_name, phone, email, role_id)
     VALUES (:login, :hash, :name, :phone, :email, 2)
     ON DUPLICATE KEY UPDATE password_hash = :updated_hash, role_id = 2'
);

$stmt->execute([
    'login'        => 'Conf2027',
    'hash'         => $passwordHash,
    'name'         => 'Администратор портала',
    'phone'        => '8(000)000-00-00',
    'email'        => 'admin@conferences.local',
    'updated_hash' => $passwordHash,
]);

echo "Учётная запись администратора готова\n";