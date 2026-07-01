<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

header('Content-Type: application/json; charset=utf-8');

function auth_response(bool $success, array $payload = []): never
{
    echo json_encode(array_merge(['success' => $success], $payload), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!is_post()) {
    http_response_code(405);
    auth_response(false, ['message' => 'Метод не поддерживается.']);
}

if (!csrf_is_valid((string) ($_POST['_csrf_token'] ?? ''))) {
    http_response_code(419);
    auth_response(false, ['message' => 'Обновите страницу и повторите вход.']);
}

$email = post_string('email');
$password = (string) ($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    auth_response(false, ['message' => 'Введите email и пароль.']);
}

try {
    $user = db_one('SELECT * FROM users WHERE login_user = :email LIMIT 1', ['email' => $email]);
} catch (Throwable) {
    auth_response(false, ['message' => 'Не удалось подключиться к базе данных. Проверьте MySQL в XAMPP.']);
}

$storedPassword = (string) ($user['password_user'] ?? '');
$passwordOk = $user && (
    password_verify($password, $storedPassword)
    || hash_equals($storedPassword, $password)
);

if (!$passwordOk) {
    auth_response(false, ['message' => 'Неверный email или пароль.']);
}

if (!str_starts_with($storedPassword, '$2y$') && !str_starts_with($storedPassword, '$argon')) {
    db_execute('UPDATE users SET password_user = :password WHERE id_user = :id', [
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'id' => (int) $user['id_user'],
    ]);
}

login_user($user);
$normalized = normalize_user($user);
$redirect = post_string('redirect', base_url('profile.php'));
if ($redirect === '' || str_starts_with($redirect, 'http://') || str_starts_with($redirect, 'https://')) {
    $redirect = base_url('profile.php');
}

auth_response(true, [
    'redirect' => $normalized['role'] === 'admin' ? base_url('admin/index.php') : $redirect,
]);
