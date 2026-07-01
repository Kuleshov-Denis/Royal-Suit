<div class="account-layout">
    <?php require __DIR__ . '/../../includes/account-sidebar.php'; ?>
    <section class="account-content account-content--narrow">
        <h1 class="account-title">Мои заказы</h1>
        <nav class="orders-tabs">
            <a class="<?= $filter === 'all' ? 'is-active' : '' ?>" href="<?= e(base_url('orders.php')) ?>">Все<br>заказы</a>
            <a class="<?= $filter === 'active' ? 'is-active' : '' ?>" href="<?= e(base_url('orders.php?status=active')) ?>">Активные</a>
            <a class="<?= $filter === 'completed' ? 'is-active' : '' ?>" href="<?= e(base_url('orders.php?status=completed')) ?>">Завершенные</a>
            <a class="<?= $filter === 'cancelled' ? 'is-active' : '' ?>" href="<?= e(base_url('orders.php?status=cancelled')) ?>">Отмененные</a>
        </nav>

        <div class="orders-list">
            <?php foreach ($orders as $item): ?>
                <article class="order-list-card">
                    <img src="<?= e(asset($item['image_path'] ?? 'assets/images/logo/logo.png')) ?>" alt="">
                    <div class="order-list-card__info">
                        <h3>Заказ<br>№<?= e($item['order_number']) ?></h3>
                        <strong><?= e($item['product_name_snapshot']) ?></strong><br>
                        <span>Размер: <?= e($item['size_label_snapshot'] ?? '') ?></span><br>
                        <span>Дата аренды: <?= e(format_date_ru($item['rent_start'])) ?> —<br><?= e(format_date_ru($item['rent_end'])) ?></span>
                        <div class="status-pill status-pill--<?= e(order_status_class($item['status'])) ?>"><?= e(order_status_short_label($item['status'])) ?></div>
                        <a class="account-outline-button" href="<?= e(base_url('order.php?id=' . (int) $item['id'])) ?>">Подробнее</a>
                    </div>
                    <div class="order-list-card__price"><?= e(format_price($item['total'])) ?></div>
                </article>
            <?php endforeach; ?>
        </div>
        <a class="show-more" href="#">Показать ещё</a>
    </section>
</div>
