<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

header('Content-Type: application/json; charset=utf-8');

function forgot_response(bool $success, array $payload = []): never
{
    echo json_encode(array_merge(['success' => $success], $payload), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!is_post()) {
    http_response_code(405);
    forgot_response(false, ['message' => 'Метод не поддерживается.']);
}

if (!csrf_is_valid((string) ($_POST['_csrf_token'] ?? ''))) {
    http_response_code(419);
    forgot_response(false, ['message' => 'Обновите страницу и повторите запрос.']);
}

$email = post_string('email');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    forgot_response(false, ['message' => 'Укажите корректный email.']);
}

try {
    $exists = db_one('SELECT id_user FROM users WHERE login_user = :email LIMIT 1', ['email' => $email]);
} catch (Throwable) {
    forgot_response(false, ['message' => 'Не удалось подключиться к базе данных.']);
}

forgot_response(true, [
    'message' => $exists
        ? 'Инструкция по восстановлению отправлена на email.'
        : 'Пользователь с таким email не найден.',
]);
