<section class="catalog-shell">
    <div class="product-detail">
        <img class="product-detail__image" src="<?= e(asset($product['image_path'])) ?>" alt="<?= e($product['name']) ?>">

        <div>
            <h1 class="product-detail__title"><?= e($product['name']) ?></h1>
            <div class="product-detail__price"><?= e(format_price($product['price_per_3_days'])) ?> / <?= (int) $product['rental_period_days'] ?> дня</div>
            <p><?= e($product['description'] ?? '') ?></p>

            <ul class="catalog-card__features">
                <?php foreach ($features as $feature): ?>
                    <li><?= e($feature['feature_text']) ?></li>
                <?php endforeach; ?>
            </ul>

            <div class="product-detail__actions">
                <form method="post" action="<?= e(base_url('book.php')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <button class="catalog-card__button" type="submit">Забронировать</button>
                </form>
                <form method="post" action="<?= e(base_url('favorite-toggle.php')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <button class="catalog-card__button" type="submit">Избранное</button>
                </form>
            </div>
        </div>
    </div>
</section>
