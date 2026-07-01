<form class="auth-box auth-box--register" method="post">
    <?= csrf_field() ?>
    <a class="auth-box__close" href="<?= e(base_url('index.php')) ?>">×</a>
    <img class="auth-box__logo" src="<?= e(asset('assets/images/logo/logo.png')) ?>" alt="Royal Suit">
    <h1>Регистрация</h1>
    <?php if ($errors): ?><div class="auth-errors"><?php foreach ($errors as $error): ?><span><?= e($error) ?></span><?php endforeach; ?></div><?php endif; ?>
    <label>Имя<input type="text" name="first_name" value="<?= e($_POST['first_name'] ?? '') ?>" required></label>
    <label>Фамилия<input type="text" name="last_name" value="<?= e($_POST['last_name'] ?? '') ?>" required></label>
    <label>Почта<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
    <label>Телефон<input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" required></label>
    <label>Пароль<input type="password" name="password" required></label>
    <label>Подтверждение пароля<input type="password" name="password_confirm" required></label>
    <button class="auth-box__button" type="submit">Зарегистрироваться</button>
    <div class="auth-box__links">
        <a href="<?= e(base_url('login.php')) ?>">Назад ко входу</a>
    </div>
</form>
