<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$id = (int) get_string('id', '0');
$product = get_product($id);

if (!$product) {
    http_response_code(404);
    exit('Товар не найден.');
}

$features = get_product_features($id);
$favoriteIds = get_user_favorite_ids();

render_layout(__DIR__ . '/views/product.php', [
    'pageTitle' => $product['name'] . ' - Royal Suit',
    'activePage' => 'catalog',
    'bodyClass' => 'catalog-page',
    'product' => $product,
    'features' => $features,
    'favoriteIds' => $favoriteIds,
]);
