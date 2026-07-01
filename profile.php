<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

require_auth();
$user = current_user();
$errors = [];

if (is_post()) {
    verify_csrf();
    $firstName = post_string('first_name');
    $lastName = post_string('last_name');
    $email = post_string('email');
    $phone = post_string('phone');

    if ($firstName === '') {
        $errors[] = 'Укажите имя.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректную почту.';
    }

    $existing = db_one('SELECT id_user FROM users WHERE login_user = :email AND id_user <> :id', [
        'email' => $email,
        'id' => (int) $user['id'],
    ]);
    if ($existing) {
        $errors[] = 'Эта почта уже используется.';
    }

    if (!$errors) {
        db_execute('UPDATE users SET first_name = :first_name, last_name = :last_name, login_user = :email, phone = :phone WHERE id_user = :id', [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone,
            'id' => (int) $user['id'],
        ]);
        flash_set('success', 'Профиль сохранен.');
        redirect('profile.php');
    }
}

render_layout(__DIR__ . '/views/account/profile.php', [
    'pageTitle' => 'Профиль',
    'bodyClass' => 'account-page',
    'accountActive' => 'profile',
    'user' => $user,
    'errors' => $errors,
]);
