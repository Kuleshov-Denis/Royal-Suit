<?php
declare(strict_types=1);

$product = $product ?? [];
$favoriteIds = $favoriteIds ?? [];
$isFavorite = in_array((int) ($product['id'] ?? 0), $favoriteIds, true);
$features = $product['features'] ?? get_product_features((int) $product['id']);
$cardTheme = $cardTheme ?? (((int) ($product['sort_order'] ?? 0) % 20 === 0) ? 'light' : 'dark');
?>
<article class="catalog-card product-card catalog-card--<?= e($cardTheme) ?>">
    <a class="catalog-card__image-link" href="<?= e(base_url('product.php?id=' . (int) $product['id'])) ?>">
        <img class="catalog-card__image" src="<?= e(asset($product['image_path'] ?? 'assets/images/logo/logo.png')) ?>" alt="<?= e($product['name'] ?? '') ?>">
    </a>

    <form class="catalog-card__favorite" method="post" action="<?= e(base_url('favorite-toggle.php')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
        <button class="heart-button<?= $isFavorite ? ' is-active' : '' ?>" type="submit" aria-label="Избранное">♡</button>
    </form>

    <div class="catalog-card__body">
        <h3 class="catalog-card__title"><?= e($product['name']) ?></h3>
        <div class="catalog-card__price">
            <span><?= e(format_price($product['price_per_3_days'])) ?></span> / <?= (int) $product['rental_period_days'] ?> дня
        </div>
        <ul class="catalog-card__features">
            <?php foreach ($features as $feature): ?>
                <li><?= e($feature['feature_text']) ?></li>
            <?php endforeach; ?>
        </ul>

        <form method="post" action="<?= e(base_url('book.php')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <button class="catalog-card__button" type="submit">Забронировать</button>
        </form>
    </div>
</article>
