<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

require_auth();
verify_csrf();

$productId = (int) post_string('product_id', '0');
$product = get_product($productId);

if (!$product) {
    flash_set('error', 'Товар не найден.');
    redirect('catalog.php');
}

// В пользовательской БД из темы УП изначально может быть только 3 костюма.
// Если пользователь бронирует демонстрационную карточку каталога, аккуратно создаём
// соответствующую запись в таблицах suits/suit_sizes перед оформлением заказа.
ensure_suit_exists($productId);

$user = current_user();
$rentStart = date('Y-m-d', strtotime('+1 day'));
$rentEnd = date('Y-m-d', strtotime('+3 day'));

try {
    $pdo = get_pdo();
    $pdo->beginTransaction();

    db_execute('INSERT INTO orders (id_user, status_order) VALUES (:id_user, :status_order)', [
        'id_user' => (int) $user['id'],
        'status_order' => 'Новая',
    ]);
    $orderId = (int) db_insert_id();

    db_execute('INSERT INTO order_details (id_order, id_suit, start_date, end_date) VALUES (:id_order, :id_suit, :start_date, :end_date)', [
        'id_order' => $orderId,
        'id_suit' => $productId,
        'start_date' => $rentStart,
        'end_date' => $rentEnd,
    ]);

    $pdo->commit();
    flash_set('success', 'Заказ создан. Статус: ожидает подтверждения.');
    redirect('order.php?id=' . $orderId);
} catch (Throwable) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash_set('error', 'Не удалось создать заказ. Проверьте подключение к базе данных.');
    redirect('catalog.php');
}
