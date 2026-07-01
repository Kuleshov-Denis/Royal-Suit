<?php
declare(strict_types=1);
?>
<div class="auth-modal" data-auth-modal aria-hidden="true" hidden>
    <div class="auth-modal__overlay" data-auth-close></div>
    <div class="auth-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
        <button class="auth-modal__close" type="button" data-auth-close aria-label="Закрыть">×</button>

        <section class="auth-modal__brand" aria-label="Royal Suit">
            <div class="auth-modal__brand-frame">
                <img class="auth-modal__logo" src="<?= e(asset('assets/images/logo/logo.png')) ?>" alt="Royal Suit">
                <div class="auth-modal__brand-name">ROYAL SUIT</div>
                <p>Властвуй своим стилем</p>
            </div>
        </section>

        <section class="auth-modal__forms">
            <form class="auth-modal__panel is-active" data-auth-panel="login" data-auth-form action="<?= e(base_url('handlers/login-handler.php')) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="redirect" value="<?= e((string) ($_SERVER['REQUEST_URI'] ?? base_url('index.php'))) ?>">
                <h2 id="auth-modal-title">Вход</h2>
                <p class="auth-modal__lead">Войдите в Royal Suit, чтобы управлять бронированиями и избранным</p>
                <div class="auth-modal__message" data-auth-message></div>

                <label class="auth-modal__field">
                    <span>Email</span>
                    <input type="email" name="email" placeholder="Email" autocomplete="email" required>
                </label>
                <label class="auth-modal__field">
                    <span>Пароль</span>
                    <input type="password" name="password" placeholder="Пароль" autocomplete="current-password" required>
                </label>

                <div class="auth-modal__row">
                    <label class="auth-modal__remember">
                        <input type="checkbox" name="remember" value="1">
                        <span>Запомнить меня</span>
                    </label>
                    <button class="auth-modal__link" type="button" data-auth-switch="forgot">Забыли пароль</button>
                </div>

                <button class="auth-modal__submit" type="submit">Войти</button>
                <p class="auth-modal__bottom">Нет аккаунта? <button type="button" data-auth-switch="register">Создать аккаунт</button></p>
            </form>

            <form class="auth-modal__panel" data-auth-panel="register" data-auth-form action="<?= e(base_url('handlers/register-handler.php')) ?>" method="post">
                <?= csrf_field() ?>
                <h2>Регистрация</h2>
                <p class="auth-modal__lead">Создайте аккаунт Royal Suit для бронирований и избранного</p>
                <div class="auth-modal__message" data-auth-message></div>

                <div class="auth-modal__two">
                    <label class="auth-modal__field">
                        <span>Имя</span>
                        <input type="text" name="first_name" placeholder="Имя" autocomplete="given-name" required>
                    </label>
                    <label class="auth-modal__field">
                        <span>Фамилия</span>
                        <input type="text" name="last_name" placeholder="Фамилия" autocomplete="family-name" required>
                    </label>
                </div>
                <label class="auth-modal__field">
                    <span>Email</span>
                    <input type="email" name="email" placeholder="Email" autocomplete="email" required>
                </label>
                <label class="auth-modal__field">
                    <span>Телефон</span>
                    <input type="tel" name="phone" placeholder="Телефон" autocomplete="tel" required>
                </label>
                <div class="auth-modal__two">
                    <label class="auth-modal__field">
                        <span>Пароль</span>
                        <input type="password" name="password" placeholder="Пароль" autocomplete="new-password" required>
                    </label>
                    <label class="auth-modal__field">
                        <span>Повтор пароля</span>
                        <input type="password" name="password_confirm" placeholder="Повтор пароля" autocomplete="new-password" required>
                    </label>
                </div>

                <button class="auth-modal__submit" type="submit">Создать аккаунт</button>
                <p class="auth-modal__bottom">Уже есть аккаунт? <button type="button" data-auth-switch="login">Войти</button></p>
            </form>

            <form class="auth-modal__panel" data-auth-panel="forgot" data-auth-form action="<?= e(base_url('handlers/forgot-handler.php')) ?>" method="post">
                <?= csrf_field() ?>
                <h2>Восстановление пароля</h2>
                <p class="auth-modal__lead">Укажите email, и мы подготовим восстановление доступа</p>
                <div class="auth-modal__message" data-auth-message></div>

                <label class="auth-modal__field">
                    <span>Email</span>
                    <input type="email" name="email" placeholder="Email" autocomplete="email" required>
                </label>

                <button class="auth-modal__submit" type="submit">Восстановить пароль</button>
                <p class="auth-modal__bottom">Вспомнили пароль? <button type="button" data-auth-switch="login">Войти</button></p>
            </form>
        </section>
    </div>
</div>
