<?php
declare(strict_types=1);

require_once __DIR__ . '/init.php';

function render_layout(string $viewPath, array $data = []): void
{
    if (!is_file($viewPath)) {
        throw new RuntimeException('View file not found: ' . $viewPath);
    }

    extract($data, EXTR_SKIP);

    $pageTitle = $pageTitle ?? ($GLOBALS['app']['name'] ?? 'Royal Suit');
    $metaDescription = $metaDescription ?? 'Royal Suit - премиальная аренда костюмов.';
    $activePage = $activePage ?? '';
    $bodyClass = trim('site-body ' . ($bodyClass ?? ''));
    $hideHeader = (bool) ($hideHeader ?? false);
    $hideFooter = (bool) ($hideFooter ?? false);
    $hideAi = (bool) ($hideAi ?? false);
    $hideAuthModal = (bool) ($hideAuthModal ?? false);
    $pageScripts = $pageScripts ?? [];
    $flashMessages = flash_get();
    ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($metaDescription) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/auth-modal.css')) ?>">
</head>
<body class="<?= e($bodyClass) ?>">
    <?php if (!$hideHeader) {
        require __DIR__ . '/header.php';
    } ?>

    <main class="site-main">
        <?php if ($flashMessages): ?>
            <div class="flash-stack" role="status">
                <?php foreach ($flashMessages as $message): ?>
                    <div class="flash-message flash-message--<?= e($message['type']) ?>"><?= e($message['message']) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php require $viewPath; ?>
    </main>

    <?php if (!$hideFooter) {
        require __DIR__ . '/footer.php';
    } ?>

    <?php if (!$hideAi) {
        require __DIR__ . '/ai-widget.php';
    } ?>

    <?php if (!$hideAuthModal) {
        require __DIR__ . '/auth-modal.php';
    } ?>

    <script src="<?= e(asset('assets/js/api.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/main.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/ai-chat.js')) ?>"></script>
    <script src="<?= e(asset('assets/js/auth-modal.js')) ?>"></script>
    <?php foreach ($pageScripts as $script): ?>
        <script src="<?= e(asset($script)) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
    <?php
}
