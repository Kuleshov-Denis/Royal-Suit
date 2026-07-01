<?php
declare(strict_types=1);

function admin_menu(): array
{
    return [
        'index.php' => 'Главная',
        'users.php' => 'Пользователи',
        'categories.php' => 'Категории',
        'products.php' => 'Товары',
        'orders.php' => 'Заказы',
        'favorites.php' => 'Избранное',
        'messages.php' => 'Сообщения',
        'addresses.php' => 'Адреса',
        'notifications.php' => 'Уведомления',
        'views.php' => 'SQL VIEW',
        // '../index.php' => 'На сайт',
        '../logout.php' => 'Выйти',
    ];
}

function render_admin(string $title, string $viewPath, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $activeAdmin = $activeAdmin ?? basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - Royal Suit Admin</title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/auth-modal.css')) ?>">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <img src="<?= e(asset('assets/images/logo/logo.png')) ?>" alt="Royal Suit">
            <nav>
                <?php foreach (admin_menu() as $href => $label): ?>
                    <a class="<?= basename($href) === $activeAdmin ? 'is-active' : '' ?>" href="<?= e($href) ?>"><?= e($label) ?></a>
                <?php endforeach; ?>
            </nav>
        </aside>
        <main class="admin-main">
            <?php foreach (flash_get() as $message): ?>
                <div class="flash-message flash-message--<?= e($message['type']) ?>"><?= e($message['message']) ?></div>
            <?php endforeach; ?>
            <?php require $viewPath; ?>
        </main>
    </div>
    <script src="<?= e(asset('assets/js/main.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/auth-modal.js')) ?>"></script>
</body>
</html>
    <?php
}
