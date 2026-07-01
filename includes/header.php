<?php
declare(strict_types=1);

$activePage = $activePage ?? '';
$user = current_user();
?>
<header class="site-header">
    <div class="site-header__inner">
        <a class="site-header__logo" href="<?= e(base_url('index.php')) ?>" aria-label="Royal Suit">
            <img class="site-header__logo-image" src="<?= e(asset('assets/images/logo/logo.png')) ?>" alt="Royal Suit">
        </a>

        <nav class="site-nav" aria-label="Основная навигация">
            <a class="site-nav__link<?= nav_active('catalog', $activePage) ?>" href="<?= e(base_url('catalog.php')) ?>">Каталог</a>
            <a class="site-nav__link<?= nav_active('rental', $activePage) ?>" href="<?= e(base_url('rental.php')) ?>">Условия аренды</a>
            <a class="site-nav__link<?= nav_active('contacts', $activePage) ?>" href="<?= e(base_url('contacts.php')) ?>">Контакты</a>
            <a class="site-nav__link<?= nav_active('about', $activePage) ?>" href="<?= e(base_url('about.php')) ?>">О компании</a>
        </nav>

        <div class="site-header__auth">
            <?php if ($user): ?>
                <a class="site-nav__link<?= nav_active('profile', $activePage) ?>" href="<?= e(base_url('profile.php')) ?>">Личный кабинет</a>
            <?php else: ?>
                <button class="site-nav__link site-nav__button site-login-button<?= nav_active('login', $activePage) ?>" type="button" data-auth-open="login">Войти</button>
            <?php endif; ?>
        </div>
    </div>
</header>
