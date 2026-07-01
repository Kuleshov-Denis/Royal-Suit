<?php
declare(strict_types=1);

function get_pdo(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = require __DIR__ . '/../config/database.php';
    $dsn = sprintf(
        '%s:host=%s;port=%d;dbname=%s;charset=%s',
        $config['driver'],
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );

    try {
        $pdo = new PDO(
            $dsn,
            $config['username'],
            $config['password'],
            $config['options'] ?? []
        );
    } catch (PDOException $exception) {
        error_log('Royal Suit database connection failed: ' . $exception->getMessage());
        throw new RuntimeException(
            'Не удалось подключиться к базе данных Royal Suit. Проверьте, что MySQL запущен в XAMPP на localhost:3308.',
            0,
            $exception
        );
    }

    return $pdo;
}
