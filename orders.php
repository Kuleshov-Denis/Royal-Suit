<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

require_auth();
$user = current_user();
$filter = get_string('status', 'all');
$where = 'o.id_user = :user_id';
$params = ['user_id' => (int) $user['id']];

if ($filter === 'active') {
    $where .= ' AND o.status_order IN ("Новая", "Активный", "Выдан")';
} elseif ($filter === 'completed') {
    $where .= ' AND o.status_order IN ("Завершен", "Завершён", "Завершена")';
} elseif ($filter === 'cancelled') {
    $where .= ' AND o.status_order = "Отменен" OR o.status_order = "Отменена"';
}

$orders = db_all('SELECT
        o.id_order AS id,
        o.id_order AS order_number,
        o.status_order AS status,
        o.created_at,
        od.start_date AS rent_start,
        od.end_date AS rent_end,
        s.id_suit,
        s.name_suit AS product_name_snapshot,
        s.price_rental AS total,
        s.price_rental AS price_snapshot,
        s.image_suit,
        ss.size_value AS size_label_snapshot
    FROM orders o
    LEFT JOIN order_details od ON od.id_order = o.id_order
    LEFT JOIN suits s ON s.id_suit = od.id_suit
    LEFT JOIN suit_sizes ss ON ss.id_suit = s.id_suit
    WHERE ' . $where . '
    GROUP BY o.id_order, od.id_detail, s.id_suit
    ORDER BY o.created_at DESC', $params);

foreach ($orders as &$order) {
    $order['image_path'] = suit_image_path(['image_suit' => $order['image_suit'] ?? '', 'id_category' => 0]);
    if ($order['image_path'] === 'assets/images/logo/logo.png' && !empty($order['id_suit'])) {
        $product = get_product((int) $order['id_suit']);
        $order['image_path'] = $product['image_path'] ?? $order['image_path'];
    }
}
unset($order);

render_layout(__DIR__ . '/views/account/orders.php', [
    'pageTitle' => 'Мои заказы',
    'bodyClass' => 'account-page',
    'accountActive' => 'orders',
    'orders' => $orders,
    'filter' => $filter,
]);
