<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$errors = [];

if (is_post()) {
    verify_csrf();
    $name = post_string('name');
    $email = post_string('email');
    $phone = post_string('phone');
    $message = post_string('message');

    if ($name === '') {
        $errors[] = 'Укажите имя.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректную почту.';
    }
    if ($message === '') {
        $errors[] = 'Введите сообщение.';
    }

    if (!$errors) {
        db_execute('INSERT INTO feedback (id_user, username, email, message_text) VALUES (:id_user, :username, :email, :message)', [
            'id_user' => (int) (current_user()['id'] ?? 0) ?: null,
            'username' => $name,
            'email' => $email,
            'message' => $message,
        ]);
        flash_set('success', 'Сообщение отправлено.');
        redirect('contacts.php');
    }
}

render_layout(__DIR__ . '/views/contacts.php', [
    'pageTitle' => 'Контакты',
    'activePage' => 'contacts',
    'bodyClass' => 'public-page',
    'errors' => $errors,
]);
