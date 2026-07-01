<form class="auth-box" method="post">
    <?= csrf_field() ?>
    <a class="auth-box__close" href="<?= e(base_url('index.php')) ?>">×</a>
    <img class="auth-box__logo" src="<?= e(asset('assets/images/logo/logo.png')) ?>" alt="Royal Suit">
    <h1>Вход</h1>
    <?php if ($errors): ?><div class="auth-errors"><?php foreach ($errors as $error): ?><span><?= e($error) ?></span><?php endforeach; ?></div><?php endif; ?>
    <label>Почта<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
    <label>Пароль<input type="password" name="password" required></label>
    <button class="auth-box__button" type="submit">Войти</button>
    <div class="auth-box__links">
        <a href="<?= e(base_url('register.php')) ?>">Регистрация</a>
        <a href="<?= e(base_url('forgot-password.php')) ?>">Восстановить пароль</a>
    </div>
</form>
