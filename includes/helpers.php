<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(string $path = ''): string
{
    $app = $GLOBALS['app'] ?? require __DIR__ . '/../config/app.php';
    $baseUrl = rtrim((string) ($app['base_url'] ?? ''), '/');
    $path = ltrim($path, '/');

    if ($baseUrl === '') {
        $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $scriptDir = trim(str_replace('\\', '/', dirname($scriptName)), '/');

        if ($scriptDir === '.' || $scriptDir === '') {
            $baseUrl = '';
        } else {
            $parts = explode('/', $scriptDir);
            if (in_array(end($parts), ['admin', 'handlers'], true)) {
                array_pop($parts);
            }
            $baseUrl = '/' . implode('/', $parts);
        }
    }

    if ($baseUrl === '') {
        return $path === '' ? '/' : '/' . $path;
    }

    return $path === '' ? $baseUrl : $baseUrl . '/' . $path;
}

function asset(string $path): string
{
    return base_url($path);
}

function nav_active(string $page, string $activePage = ''): string
{
    return $page === $activePage ? ' is-active' : '';
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function post_string(string $key, string $default = ''): string
{
    return trim((string) ($_POST[$key] ?? $default));
}

function get_string(string $key, string $default = ''): string
{
    return trim((string) ($_GET[$key] ?? $default));
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if (!csrf_is_valid((string) ($_POST['_csrf_token'] ?? ''))) {
        http_response_code(419);
        exit('CSRF token mismatch.');
    }
}

function csrf_is_valid(string $token): bool
{
    return $token !== '' && hash_equals((string) ($_SESSION['_csrf_token'] ?? ''), $token);
}

function flash_set(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function flash_get(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);

    return $messages;
}

function format_price(float|int|string $price): string
{
    return number_format((float) $price, 0, ',', ' ') . ' ₽';
}

function format_date_ru(?string $date): string
{
    if (!$date) {
        return '';
    }

    $months = [
        1 => 'января',
        2 => 'февраля',
        3 => 'марта',
        4 => 'апреля',
        5 => 'мая',
        6 => 'июня',
        7 => 'июля',
        8 => 'августа',
        9 => 'сентября',
        10 => 'октября',
        11 => 'ноября',
        12 => 'декабря',
    ];
    $time = strtotime($date);

    return date('j', $time) . ' ' . $months[(int) date('n', $time)] . ' ' . date('Y', $time);
}

function order_status_label(string $status): string
{
    return [
        'Новая' => 'Ожидает подтверждения',
        'Активный' => 'Активный',
        'Выдан' => 'Выдан',
        'Завершен' => 'Завершен',
        'Завершён' => 'Завершен',
        'Завершена' => 'Завершен',
        'Отменен' => 'Отменен',
        'pending' => 'Ожидает подтверждения',
        'accepted' => 'Принят',
        'confirmed' => 'Подтвержден',
        'prepared' => 'Подготовлен',
        'issued' => 'Выдан',
        'returned' => 'Возврат',
        'completed' => 'Завершен',
        'cancelled' => 'Отменен',
    ][$status] ?? $status;
}

function order_status_class(string $status): string
{
    return [
        'Новая' => 'active',
        'Активный' => 'active',
        'Выдан' => 'active',
        'Завершен' => 'completed',
        'Завершён' => 'completed',
        'Завершена' => 'completed',
        'Отменен' => 'cancelled',
        'pending' => 'active',
        'accepted' => 'active',
        'confirmed' => 'active',
        'prepared' => 'active',
        'issued' => 'active',
        'returned' => 'active',
        'completed' => 'completed',
        'cancelled' => 'cancelled',
    ][$status] ?? 'active';
}

function order_status_short_label(string $status): string
{
    if ($status === 'completed' || $status === 'Завершен' || $status === 'Завершён' || $status === 'Завершена') {
        return 'Завершен';
    }
    if ($status === 'cancelled' || $status === 'Отменен') {
        return 'Отменен';
    }

    return ($status === 'pending' || $status === 'Новая') ? 'Ожидает подтверждения' : 'Активный';
}

function current_path(): string
{
    return basename((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH));
}
