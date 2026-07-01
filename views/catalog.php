<section class="catalog-shell catalog-section">
    <h1 class="catalog-title">Каталог эксклюзивных костюмов<br>Royal Suit</h1>

    <nav class="catalog-filter" aria-label="Фильтр каталога">
        <a class="<?= $category === 'all' ? 'is-active' : '' ?>" href="<?= e(base_url('catalog.php')) ?>">Все</a>
        <?php foreach ($categories as $item): ?>
            <a class="<?= $category === $item['slug'] ? 'is-active' : '' ?>" href="<?= e(base_url('catalog.php?category=' . $item['slug'])) ?>"><?= e(str_replace(' костюмы', '', $item['name'])) ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (!empty($databaseNotice)): ?>
        <div class="catalog-empty catalog-empty--notice">Не удалось подключиться к базе данных Royal Suit. Проверьте, что MySQL запущен в XAMPP на localhost:3308.</div>
    <?php endif; ?>

    <?php if (!$products): ?>
        <div class="catalog-empty">Пока нет доступных костюмов</div>
    <?php else: ?>
        <div class="catalog-grid products-grid">
            <?php foreach ($products as $index => $product): ?>
                <?php
                $product['features'] = get_product_features((int) $product['id']);
                $cardTheme = in_array($index, [1, 5, 7], true) ? 'light' : 'dark';
                require __DIR__ . '/../includes/product-card.php';
                ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
