<div class="account-layout">
    <?php require __DIR__ . '/../../includes/account-sidebar.php'; ?>
    <section class="account-content account-content--narrow">
        <h1 class="account-title">Заказ №<?= e($order['order_number']) ?></h1>
        <a href="<?= e(base_url('orders.php')) ?>" style="color:#777;">← Назад к списку заказов</a>

        <div class="order-detail-grid">
            <div class="order-detail-card">
                <img src="<?= e(asset($order['image_path'] ?? 'assets/images/logo/logo.png')) ?>" alt="">
                <div>
                    <span style="color:#777;">Товар</span>
                    <h3><?= e($order['product_name_snapshot']) ?></h3>
                    <p>Размер: <?= e($order['size_label_snapshot'] ?? '') ?></p>
                    <div style="font-size:30px;font-weight:900;line-height:1.1;"><?= e(format_price($order['price_snapshot'])) ?> / 3 дня</div>
                </div>
            </div>
            <div class="order-info-card">
                <h2>Детали заказа</h2>
                <div class="order-info-row"><span>Дата заказа</span><strong><?= e(format_date_ru($order['created_at'])) ?></strong></div>
                <div class="order-info-row"><span>Период аренды</span><strong><?= e(format_date_ru($order['rent_start'])) ?> — <?= e(format_date_ru($order['rent_end'])) ?></strong></div>
                <div class="order-info-row"><span>Доставка</span><strong><?= $order['delivery_type'] === 'pickup' ? 'Самовывоз' : 'Курьер' ?></strong></div>
                <div class="order-info-row"><span>Оплата</span><strong><?= $order['payment_method'] === 'online' ? 'Онлайн оплата' : e($order['payment_method']) ?></strong></div>
                <div class="order-info-row"><span>Итого</span><strong><?= e(format_price($order['total'])) ?></strong></div>
            </div>
        </div>

        <div class="order-status-card">
            <strong>Статус заказа</strong>
            <?php $current = $order['status']; $steps = ['accepted', 'confirmed', 'prepared', 'issued', 'returned']; $done = ['pending' => 0, 'accepted' => 1, 'confirmed' => 2, 'prepared' => 3, 'issued' => 4, 'returned' => 5, 'completed' => 5]; ?>
            <div class="order-steps">
                <?php foreach ($steps as $index => $step): ?>
                    <div class="order-step <?= ($done[$current] ?? 0) > $index ? 'is-done' : '' ?>">
                        <?= e(order_status_label($step)) ?><br><span style="color:#777;font-weight:400;"><?= $index === 4 ? 'Ожидается' : '' ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="order-actions">
            <a class="button button--dark" href="<?= e(base_url('contacts.php')) ?>">Связаться с нами</a>
            <form method="post" action="<?= e(base_url('book.php')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $order['product_id'] ?>">
                <button class="button button--gold" type="submit">Повторить заказ</button>
            </form>
        </div>
    </section>
</div>
