<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/init.php';

header('Content-Type: application/json; charset=utf-8');

function register_response(bool $success, array $payload = []): never
{
    echo json_encode(array_merge(['success' => $success], $payload), JSON_UNESCAPED_UNICODE);
    exit;
}

if (!is_post()) {
    http_response_code(405);
    register_response(false, ['message' => 'Метод не поддерживается.']);
}

if (!csrf_is_valid((string) ($_POST['_csrf_token'] ?? ''))) {
    http_response_code(419);
    register_response(false, ['message' => 'Обновите страницу и повторите регистрацию.']);
}

$firstName = post_string('first_name');
$lastName = post_string('last_name');
$email = post_string('email');
$phone = post_string('phone');
$password = (string) ($_POST['password'] ?? '');
$passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
$errors = [];

if ($firstName === '') {
    $errors[] = 'Укажите имя.';
}
if ($lastName === '') {
    $errors[] = 'Укажите фамилию.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Укажите корректный email.';
}
if ($phone === '') {
    $errors[] = 'Укажите телефон.';
}
if (strlen($password) < 5) {
    $errors[] = 'Пароль должен быть не короче 5 символов.';
}
if ($password !== $passwordConfirm) {
    $errors[] = 'Пароли не совпадают.';
}

if ($errors) {
    register_response(false, ['message' => implode(' ', $errors)]);
}

try {
    if (db_one('SELECT id_user FROM users WHERE login_user = :email LIMIT 1', ['email' => $email])) {
        register_response(false, ['message' => 'Пользователь с таким email уже существует.']);
    }

    db_execute('INSERT INTO users (first_name, last_name, login_user, phone, password_user, role_user) VALUES (:first_name, :last_name, :email, :phone, :password, :role)', [
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'phone' => $phone,
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'Пользователь',
    ]);

    $user = db_one('SELECT * FROM users WHERE id_user = :id LIMIT 1', ['id' => db_insert_id()]);
    login_user($user);
} catch (Throwable) {
    register_response(false, ['message' => 'Не удалось сохранить аккаунт. Проверьте подключение к MySQL.']);
}

register_response(true, ['redirect' => base_url('profile.php')]);
