<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$category = get_string('category', 'all');
$products = get_products($category);
$categories = get_categories();
$favoriteIds = get_user_favorite_ids();

render_layout(__DIR__ . '/views/catalog.php', [
    'pageTitle' => 'Каталог Royal Suit',
    'activePage' => 'catalog',
    'bodyClass' => 'catalog-page',
    'products' => $products,
    'categories' => $categories,
    'category' => $category,
    'favoriteIds' => $favoriteIds,
    'databaseNotice' => database_notice(),
]);
