<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';

require_auth();
verify_csrf();

$productId = (int) post_string('product_id', '0');
$userId = (int) current_user()['id'];

// См. комментарий в book.php: для демо-карточек каталога гарантируем наличие
// товара в таблице suits, чтобы внешний ключ favorites.product_id не падал.
ensure_suit_exists($productId);

try {
    $exists = db_one('SELECT id_favorite FROM favorites WHERE user_id = :user_id AND product_id = :product_id', [
        'user_id' => $userId,
        'product_id' => $productId,
    ]);

    if ($exists) {
        db_execute('DELETE FROM favorites WHERE user_id = :user_id AND product_id = :product_id', [
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
    } else {
        db_execute('INSERT INTO favorites (user_id, product_id) VALUES (:user_id, :product_id)', [
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
    }
} catch (Throwable) {
    flash_set('error', 'Не удалось обновить избранное.');
}

$back = (string) ($_SERVER['HTTP_REFERER'] ?? base_url('catalog.php'));
header('Location: ' . $back);
exit;
