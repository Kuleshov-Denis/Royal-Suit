<?php
declare(strict_types=1);

function database_notice(?string $message = null): ?string
{
    if ($message !== null) {
        $GLOBALS['database_notice'] = $message;
    }

    return $GLOBALS['database_notice'] ?? null;
}

function settings_map(): array
{
    return [];
}

function setting_value(string $key, string $default = ''): string
{
    $defaults = [
        'site_phone_main' => '+7 (999) 123-45-67',
        'site_phone_secondary' => '+7 (999) 123-45-67',
        'site_email_main' => 'info@royalsuit.ru',
        'site_email_partner' => 'partner@royalsuit.ru',
        'site_address' => 'г. Москва, ул. ЛинкинП, д. 17',
        'site_working_hours' => 'ежедневно 10:00–22:00',
        'social_telegram' => 'https://t.me/royalsuit_premium',
        'social_vk' => 'https://vk.com/royalsuit',
        'social_instagram' => '#',
    ];

    return $defaults[$key] ?? $default;
}

function category_slug_from_name(string $name, int $id): string
{
    if (preg_match('/муж/iu', $name)) {
        return 'mens-suits';
    }
    if (preg_match('/жен/iu', $name)) {
        return 'womens-suits';
    }
    if (preg_match('/карнавал/iu', $name)) {
        return 'carnival-suits';
    }

    return 'category-' . $id;
}


function demo_categories(): array
{
    return [
        ['id' => 1, 'id_category' => 1, 'name' => 'Мужские костюмы', 'name_category' => 'Мужские костюмы', 'slug' => 'mens-suits', 'is_active' => 1, 'sort_order' => 1],
        ['id' => 2, 'id_category' => 2, 'name' => 'Женские костюмы', 'name_category' => 'Женские костюмы', 'slug' => 'womens-suits', 'is_active' => 1, 'sort_order' => 2],
        ['id' => 3, 'id_category' => 3, 'name' => 'Карнавальные костюмы', 'name_category' => 'Карнавальные костюмы', 'slug' => 'carnival-suits', 'is_active' => 1, 'sort_order' => 3],
    ];
}

function catalog_product_presets(): array
{
    return [
        1 => [
            'category_id' => 2,
            'name' => 'Черный строгий костюм',
            'short_description' => 'Строгий женский костюм для деловых и вечерних выходов.',
            'price_per_3_days' => 6500,
            'image_path' => 'assets/img/products/womens-black-suit.png',
            'category_slug' => 'womens-suits',
        ],
        2 => [
            'category_id' => 2,
            'name' => 'Бежевый брючный костюм',
            'short_description' => 'Светлый брючный костюм с мягкой премиальной посадкой.',
            'price_per_3_days' => 6800,
            'image_path' => 'assets/img/products/womens-beige-suit.png',
            'category_slug' => 'womens-suits',
        ],
        3 => [
            'category_id' => 2,
            'name' => 'Темный костюм в полоску',
            'short_description' => 'Графичный темный костюм в тонкую полоску.',
            'price_per_3_days' => 6900,
            'image_path' => 'assets/img/products/womens-striped-suit.png',
            'category_slug' => 'womens-suits',
        ],
        4 => [
            'category_id' => 1,
            'name' => 'Черный смокинг',
            'short_description' => 'Классический черный смокинг для торжественных мероприятий.',
            'price_per_3_days' => 7900,
            'image_path' => 'assets/img/products/mens-black-tuxedo.png',
            'category_slug' => 'mens-suits',
        ],
        5 => [
            'category_id' => 1,
            'name' => 'Темно-синий деловой костюм',
            'short_description' => 'Темно-синий костюм для деловых встреч и официальных приемов.',
            'price_per_3_days' => 7900,
            'image_path' => 'assets/img/products/mens-blue-suit.png',
            'category_slug' => 'mens-suits',
        ],
        6 => [
            'category_id' => 1,
            'name' => 'Серый костюм-тройка',
            'short_description' => 'Серый костюм-тройка с жилетом и статусной посадкой.',
            'price_per_3_days' => 8200,
            'image_path' => 'assets/img/products/mens-gray-three-piece.png',
            'category_slug' => 'mens-suits',
        ],
        7 => [
            'category_id' => 3,
            'name' => 'Красно-черный карнавальный костюм',
            'short_description' => 'Драматичный красно-черный образ для праздников и шоу.',
            'price_per_3_days' => 5900,
            'image_path' => 'assets/img/products/carnival-red-black.png',
            'category_slug' => 'carnival-suits',
        ],
        8 => [
            'category_id' => 3,
            'name' => 'Черно-золотой маскарадный костюм',
            'short_description' => 'Маскарадный костюм с золотым декором и выразительной маской.',
            'price_per_3_days' => 6400,
            'image_path' => 'assets/img/products/carnival-masquerade.png',
            'category_slug' => 'carnival-suits',
        ],
        9 => [
            'category_id' => 3,
            'name' => 'Королевский камзол',
            'short_description' => 'Костюм в стиле королевского камзола с черно-золотой отделкой.',
            'price_per_3_days' => 6900,
            'image_path' => 'assets/img/products/carnival-royal-coat.png',
            'category_slug' => 'carnival-suits',
        ],
    ];
}

function demo_products(): array
{
    return array_map(static function (int $id, array $preset): array {
        $categoryId = (int) $preset['category_id'];
        $categoryName = $categoryId === 1
            ? 'Мужские костюмы'
            : ($categoryId === 2 ? 'Женские костюмы' : 'Карнавальные костюмы');

        return [
            'id' => $id, 'id_suit' => $id, 'category_id' => $categoryId,
            'name' => $preset['name'], 'name_suit' => $preset['name'], 'slug' => 'demo-' . $id,
            'short_description' => $preset['short_description'], 'description' => $preset['short_description'],
            'price_per_3_days' => $preset['price_per_3_days'], 'price_rental' => $preset['price_per_3_days'],
            'rental_period_days' => 3, 'sort_order' => $id * 10, 'status' => 'active',
            'category_name' => $categoryName,
            'category_slug' => $preset['category_slug'], 'image_path' => $preset['image_path'],
        ];
    }, array_keys(catalog_product_presets()), catalog_product_presets());
}

function get_categories(bool $activeOnly = true): array
{
    try {
        $rows = db_all('SELECT id_category, name_category FROM categories ORDER BY id_category');
    } catch (Throwable $exception) {
        database_notice($exception->getMessage());
        return demo_categories();
    }

    return array_map(static function (array $row): array {
        $id = (int) $row['id_category'];
        $name = (string) $row['name_category'];

        return [
            'id' => $id,
            'id_category' => $id,
            'name' => $name,
            'name_category' => $name,
            'slug' => category_slug_from_name($name, $id),
            'is_active' => 1,
            'sort_order' => $id,
        ];
    }, $rows);
}

function suit_image_path(array $row): string
{
    $image = trim((string) ($row['image_suit'] ?? ''));

    $legacyMap = [
        'assets/images/products/men-black.png' => 'assets/img/products/mens-black-tuxedo.png',
        'assets/images/products/men-navy.png' => 'assets/img/products/mens-blue-suit.png',
        'assets/images/products/men-gray.png' => 'assets/img/products/mens-gray-three-piece.png',
        'assets/images/products/women-black.png' => 'assets/img/products/womens-black-suit.png',
        'assets/images/products/women-beige.png' => 'assets/img/products/womens-beige-suit.png',
        'assets/images/products/women-pinstripe.png' => 'assets/img/products/womens-striped-suit.png',
        'assets/images/products/carnival-red.png' => 'assets/img/products/carnival-red-black.png',
        'assets/images/products/carnival-dress.png' => 'assets/img/products/carnival-masquerade.png',
        'assets/images/products/carnival-pirate.png' => 'assets/img/products/carnival-royal-coat.png',
    ];

    if ($image !== '' && str_starts_with($image, 'assets/')) {
        return $legacyMap[$image] ?? $image;
    }

    $categoryId = (int) ($row['id_category'] ?? 0);

    $id = (int) ($row['id_suit'] ?? 0);
    $variants = [
        1 => ['assets/img/products/mens-black-tuxedo.png', 'assets/img/products/mens-blue-suit.png', 'assets/img/products/mens-gray-three-piece.png'],
        2 => ['assets/img/products/womens-black-suit.png', 'assets/img/products/womens-beige-suit.png', 'assets/img/products/womens-striped-suit.png'],
        3 => ['assets/img/products/carnival-red-black.png', 'assets/img/products/carnival-masquerade.png', 'assets/img/products/carnival-royal-coat.png'],
    ];
    if (isset($variants[$categoryId])) {
        return $variants[$categoryId][max(0, ($id - 1) % 3)];
    }

    return 'assets/images/logo/logo.png';
}

function normalize_product(array $row): array
{
    $categoryName = (string) ($row['name_category'] ?? '');
    $categoryId = (int) ($row['id_category'] ?? 0);

    $product = [
        'id' => (int) $row['id_suit'],
        'id_suit' => (int) $row['id_suit'],
        'category_id' => $categoryId,
        'name' => (string) $row['name_suit'],
        'name_suit' => (string) $row['name_suit'],
        'slug' => 'suit-' . (int) $row['id_suit'],
        'short_description' => (string) ($row['description_suit'] ?? ''),
        'description' => (string) ($row['description_suit'] ?? ''),
        'price_per_3_days' => (float) $row['price_rental'],
        'price_rental' => (float) $row['price_rental'],
        'rental_period_days' => 3,
        'sort_order' => (int) $row['id_suit'] * 10,
        'status' => 'active',
        'category_name' => $categoryName,
        'category_slug' => category_slug_from_name($categoryName, $categoryId),
        'image_path' => suit_image_path($row),
    ];

    $preset = catalog_product_presets()[$product['id']] ?? null;
    if ($preset !== null) {
        $product['category_id'] = (int) $preset['category_id'];
        $product['name'] = $preset['name'];
        $product['name_suit'] = $preset['name'];
        $product['short_description'] = $preset['short_description'];
        $product['description'] = $preset['short_description'];
        $product['price_per_3_days'] = (float) $preset['price_per_3_days'];
        $product['price_rental'] = (float) $preset['price_per_3_days'];
        $product['category_slug'] = $preset['category_slug'];
        $product['image_path'] = $preset['image_path'];
    }

    return $product;
}

function product_select_sql(): string
{
    return 'SELECT s.*, c.name_category
        FROM suits s
        JOIN categories c ON c.id_category = s.id_category';
}

function get_products(?string $categorySlug = null): array
{
    try {
        $rows = db_all(product_select_sql() . ' ORDER BY s.id_suit');
    } catch (Throwable $exception) {
        database_notice($exception->getMessage());
        $products = demo_products();
        if ($categorySlug !== null && $categorySlug !== '' && $categorySlug !== 'all') {
            $products = array_values(array_filter($products, static fn (array $product): bool => $product['category_slug'] === $categorySlug));
        }
        return $products;
    }

    $products = array_map('normalize_product', $rows);

    // Для демонстрации макета каталог всегда содержит по 3 товара каждой категории.
    if (count($products) < 9) {
        $demo = demo_products();
        $existing = [];
        foreach ($products as $product) {
            $existing[$product['category_slug']] = ($existing[$product['category_slug']] ?? 0) + 1;
        }
        foreach ($demo as $demoProduct) {
            if (($existing[$demoProduct['category_slug']] ?? 0) < 3) {
                $products[] = $demoProduct;
                $existing[$demoProduct['category_slug']] = ($existing[$demoProduct['category_slug']] ?? 0) + 1;
            }
        }
    }

    usort($products, static fn (array $a, array $b): int => ((int) $a['sort_order']) <=> ((int) $b['sort_order']));
    $products = array_slice($products, 0, 9);

    if ($categorySlug !== null && $categorySlug !== '' && $categorySlug !== 'all') {
        $products = array_values(array_filter($products, static fn (array $product): bool => $product['category_slug'] === $categorySlug));
    }

    return $products;
}

function get_product(int $id): ?array
{
    try {
        $row = db_one(product_select_sql() . ' WHERE s.id_suit = :id LIMIT 1', ['id' => $id]);
    } catch (Throwable $exception) {
        database_notice($exception->getMessage());
        foreach (demo_products() as $product) {
            if ((int) $product['id'] === $id) {
                return $product;
            }
        }
        return null;
    }

    if ($row) {
        return normalize_product($row);
    }

    foreach (demo_products() as $product) {
        if ((int) $product['id'] === $id) {
            return $product;
        }
    }

    return null;
}


function ensure_suit_exists(int $id): bool
{
    if ($id <= 0) {
        return false;
    }

    try {
        $exists = db_value('SELECT COUNT(*) FROM suits WHERE id_suit = :id', ['id' => $id]);
        if ((int) $exists > 0) {
            return true;
        }
    } catch (Throwable) {
        return false;
    }

    $preset = catalog_product_presets()[$id] ?? null;
    if ($preset === null) {
        return false;
    }

    try {
        db_execute('INSERT INTO suits (id_suit, name_suit, description_suit, id_category, price_rental, image_suit) VALUES (:id_suit, :name_suit, :description_suit, :id_category, :price_rental, :image_suit)', [
            'id_suit' => $id,
            'name_suit' => $preset['name'],
            'description_suit' => $preset['short_description'],
            'id_category' => (int) $preset['category_id'],
            'price_rental' => (float) $preset['price_per_3_days'],
            'image_suit' => $preset['image_path'],
        ]);

        $sizes = match ((int) $preset['category_id']) {
            1 => ['48', '50', '52'],
            2 => ['S', 'M', 'L'],
            default => ['M', 'L', 'XL'],
        };

        foreach ($sizes as $size) {
            db_execute('INSERT INTO suit_sizes (id_suit, size_value) VALUES (:id_suit, :size_value)', [
                'id_suit' => $id,
                'size_value' => $size,
            ]);
        }

        return true;
    } catch (Throwable) {
        return false;
    }
}

function get_product_features(int $productId): array
{
    $product = get_product($productId);
    $category = $product['category_slug'] ?? '';
    $features = $category === 'carnival-suits'
        ? ['Яркий образ', 'Качественные материалы', 'Аксессуары в комплекте']
        : ['Премиальная ткань', 'Идеальная посадка', 'Аксессуары в комплекте'];

    return array_map(static fn (string $text, int $index): array => [
        'feature_text' => $text,
        'sort_order' => ($index + 1) * 10,
    ], $features, array_keys($features));
}

function get_user_favorite_ids(?int $userId = null): array
{
    try {
        db_value('SELECT 1 FROM favorites LIMIT 1');
    } catch (Throwable) {
        return [];
    }

    $userId = $userId ?? (int) (current_user()['id'] ?? 0);

    if ($userId <= 0) {
        return [];
    }

    try {
        $rows = db_all('SELECT product_id FROM favorites WHERE user_id = :user_id', ['user_id' => $userId]);
    } catch (Throwable) {
        return [];
    }

    return array_map(static fn (array $row): int => (int) $row['product_id'], $rows);
}

function generate_order_number(): string
{
    return 'RS' . date('ymd') . random_int(100, 999);
}
