<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

require_auth();
$products = [];
$favoriteIds = [];

try {
    db_value('SELECT 1 FROM favorites LIMIT 1');
    $user = current_user();
    $rows = db_all('SELECT s.*, c.name_category
        FROM favorites f
        JOIN suits s ON s.id_suit = f.product_id
        JOIN categories c ON c.id_category = s.id_category
        WHERE f.user_id = :user_id
        ORDER BY f.created_at DESC', [
        'user_id' => (int) $user['id'],
    ]);
    $products = array_map('normalize_product', $rows);
    $favoriteIds = array_map(static fn (array $product): int => (int) $product['id'], $products);
} catch (Throwable) {
    $products = [];
}

render_layout(__DIR__ . '/views/account/favorites.php', [
    'pageTitle' => 'Избранное',
    'bodyClass' => 'account-page',
    'accountActive' => 'favorites',
    'products' => $products,
    'favoriteIds' => $favoriteIds,
]);
