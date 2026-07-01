<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

require_auth();
$user = current_user();

if (is_post()) {
    verify_csrf();
    $title = post_string('title');
    $city = post_string('city');
    $street = post_string('street');
    $house = post_string('house');
    $apartment = post_string('apartment');
    $comment = post_string('comment');

    if ($city !== '' && $street !== '' && $house !== '') {
        db_execute('INSERT INTO addresses (user_id, title, city, street, house, apartment, comment, is_default) VALUES (:user_id, :title, :city, :street, :house, :apartment, :comment, 0)', [
            'user_id' => (int) $user['id'],
            'title' => $title,
            'city' => $city,
            'street' => $street,
            'house' => $house,
            'apartment' => $apartment,
            'comment' => $comment,
        ]);
        flash_set('success', 'Адрес добавлен.');
        redirect('addresses.php');
    }
}

$addresses = db_all('SELECT * FROM addresses WHERE user_id = :user_id ORDER BY is_default DESC, id DESC', [
    'user_id' => (int) $user['id'],
]);

render_layout(__DIR__ . '/views/account/addresses.php', [
    'pageTitle' => 'Адреса',
    'bodyClass' => 'account-page',
    'accountActive' => 'profile',
    'addresses' => $addresses,
]);
