<div class="account-layout">
    <?php require __DIR__ . '/../../includes/account-sidebar.php'; ?>
    <section class="account-content">
        <h1 class="account-title">Профиль</h1>
        <div class="profile-grid">
            <div class="profile-card">
                <h2>Личные<br>данные</h2>
                <?php if ($errors): ?><div class="auth-errors"><?php foreach ($errors as $error): ?><span><?= e($error) ?></span><?php endforeach; ?></div><?php endif; ?>
                <form class="profile-form" method="post">
                    <?= csrf_field() ?>
                    <label>Имя<input type="text" name="first_name" value="<?= e($_POST['first_name'] ?? $user['first_name']) ?>"></label>
                    <label>Фамилия<input type="text" name="last_name" value="<?= e($_POST['last_name'] ?? $user['last_name']) ?>"></label>
                    <label>Email<input type="email" name="email" value="<?= e($_POST['email'] ?? $user['email']) ?>"></label>
                    <label>Телефон<input type="text" name="phone" value="<?= e($_POST['phone'] ?? $user['phone']) ?>"></label>
                    <button type="submit">Сохранить изменения</button>
                </form>
            </div>
            <div class="quick-card">
                <h2>Быстрые действия</h2>
                <a href="<?= e(base_url('orders.php')) ?>">Мои заказы</a>
                <a href="<?= e(base_url('favorites.php')) ?>">Избранное</a>
                <a href="<?= e(base_url('addresses.php')) ?>">Адреса</a>
                <a href="<?= e(base_url('profile.php')) ?>">Настройки</a>
            </div>
        </div>
    </section>
</div>
