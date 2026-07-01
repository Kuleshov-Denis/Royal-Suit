<?php
declare(strict_types=1);

$accountUser = current_user();
$accountActive = $accountActive ?? '';
?>
<aside class="account-sidebar">
    <a class="account-sidebar__logo" href="<?= e(base_url('index.php')) ?>" aria-label="Royal Suit">
        <img src="<?= e(asset('assets/images/logo/logo.png')) ?>" alt="Royal Suit">
    </a>

    <div class="account-sidebar__user">
        <strong><?= e(trim(($accountUser['first_name'] ?? '') . ' ' . ($accountUser['last_name'] ?? ''))) ?></strong>
        <span><?= e($accountUser['email'] ?? '') ?></span>
    </div>

    <nav class="account-sidebar__nav" aria-label="Личный кабинет">
        <a class="<?= $accountActive === 'profile' ? 'is-active' : '' ?>" href="<?= e(base_url('profile.php')) ?>">Профиль</a>
        <a class="<?= $accountActive === 'orders' ? 'is-active' : '' ?>" href="<?= e(base_url('orders.php')) ?>">Мои заказы</a>
        <a class="<?= $accountActive === 'favorites' ? 'is-active' : '' ?>" href="<?= e(base_url('favorites.php')) ?>">Избранное</a>
    </nav>

    <a class="account-sidebar__logout" href="<?= e(base_url('logout.php')) ?>">Выйти</a>
</aside>
