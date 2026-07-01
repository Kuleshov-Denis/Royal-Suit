<div class="account-layout">
    <?php require __DIR__ . '/../../includes/account-sidebar.php'; ?>
    <section class="account-content account-content--narrow">
        <h1 class="account-title">Избранное</h1>
        <div class="favorites-grid">
            <?php foreach ($products as $product): ?>
                <article class="favorite-card">
                    <form method="post" action="<?= e(base_url('favorite-toggle.php')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <button class="heart-button is-active" type="submit" aria-label="Удалить из избранного">♥</button>
                    </form>
                    <img src="<?= e(asset($product['image_path'])) ?>" alt="<?= e($product['name']) ?>">
                    <h3><?= e($product['name']) ?></h3>
                    <div class="favorite-card__price"><?= e(format_price($product['price_per_3_days'])) ?> / 3 дня</div>
                    <a class="favorite-card__link" href="<?= e(base_url('product.php?id=' . (int) $product['id'])) ?>">Подробнее</a>
                </article>
            <?php endforeach; ?>
        </div>
        <a class="show-more" href="#">Показать ещё</a>
    </section>
</div>
