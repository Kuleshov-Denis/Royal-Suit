<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

$stats = [
    'Пользователи' => (int) db_value('SELECT COUNT(*) FROM users'),
    'Товары' => (int) db_value('SELECT COUNT(*) FROM suits'),
    'Заказы' => (int) db_value('SELECT COUNT(*) FROM orders'),
    'Сообщения' => (int) db_value('SELECT COUNT(*) FROM feedback'),
];

render_admin('Административная панель', __DIR__ . '/views/dashboard.php', [
    'stats' => $stats,
]);
