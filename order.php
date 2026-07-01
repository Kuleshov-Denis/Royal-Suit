<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

require_auth();
$user = current_user();
$id = (int) get_string('id', '0');
$order = db_one('SELECT
        o.id_order AS id,
        o.id_order AS order_number,
        o.status_order AS status,
        o.created_at,
        od.start_date AS rent_start,
        od.end_date AS rent_end,
        s.id_suit AS product_id,
        s.name_suit AS product_name_snapshot,
        s.price_rental AS total,
        s.price_rental AS price_snapshot,
        s.image_suit,
        ss.size_value AS size_label_snapshot
    FROM orders o
    LEFT JOIN order_details od ON od.id_order = o.id_order
    LEFT JOIN suits s ON s.id_suit = od.id_suit
    LEFT JOIN suit_sizes ss ON ss.id_suit = s.id_suit
    WHERE o.id_order = :id AND o.id_user = :user_id
    GROUP BY o.id_order, od.id_detail, s.id_suit
    LIMIT 1', [
    'id' => $id,
    'user_id' => (int) $user['id'],
]);

if (!$order) {
    http_response_code(404);
    exit('Заказ не найден.');
}

$product = get_product((int) $order['product_id']);
$order['image_path'] = $product['image_path'] ?? 'assets/images/logo/logo.png';
$history = [];

render_layout(__DIR__ . '/views/account/order.php', [
    'pageTitle' => 'Заказ №' . $order['order_number'],
    'bodyClass' => 'account-page',
    'accountActive' => 'orders',
    'order' => $order,
    'history' => $history,
]);
