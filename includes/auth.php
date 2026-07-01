<?php
declare(strict_types=1);

function normalize_user(array $row): array
{
    $login = (string) ($row['login_user'] ?? $row['email'] ?? '');
    $name = trim((string) ($row['first_name'] ?? ''));

    if ($name === '' && $login !== '') {
        $name = ucfirst((string) strtok($login, '@'));
    }

    $role = (string) ($row['role_user'] ?? $row['role'] ?? 'Пользователь');

    return array_merge($row, [
        'id' => (int) ($row['id_user'] ?? $row['id'] ?? 0),
        'first_name' => $name,
        'last_name' => (string) ($row['last_name'] ?? ''),
        'email' => $login,
        'phone' => (string) ($row['phone'] ?? ''),
        'role' => in_array($role, ['Администратор', 'admin'], true) ? 'admin' : 'client',
        'status' => 'active',
    ]);
}

function current_user(): ?array
{
    static $user = false;

    if ($user !== false) {
        return $user;
    }

    if (empty($_SESSION['user_id'])) {
        $user = null;
        return null;
    }

    try {
        $row = db_one('SELECT * FROM users WHERE id_user = :id LIMIT 1', [
            'id' => (int) $_SESSION['user_id'],
        ]);
    } catch (Throwable) {
        $row = null;
    }

    if (!$row) {
        unset($_SESSION['user_id']);
        $user = null;
        return null;
    }

    $user = normalize_user($row);
    return $user;
}

function is_authenticated(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $user = current_user();

    return $user !== null && $user['role'] === 'admin';
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) ($user['id'] ?? $user['id_user'] ?? 0);
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function require_auth(): void
{
    if (!is_authenticated()) {
        flash_set('error', 'Войдите в аккаунт, чтобы продолжить.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_auth();

    if (!is_admin()) {
        http_response_code(403);
        exit('Access denied.');
    }
}
