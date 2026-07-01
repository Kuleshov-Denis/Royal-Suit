<div class="account-layout">
    <?php require __DIR__ . '/../../includes/account-sidebar.php'; ?>
    <section class="account-content">
        <h1 class="account-title">Адреса</h1>
        <div class="profile-grid">
            <div class="profile-card">
                <h2>Новый адрес</h2>
                <form class="profile-form" method="post">
                    <?= csrf_field() ?>
                    <label>Название<input type="text" name="title"></label>
                    <label>Город<input type="text" name="city" required></label>
                    <label>Улица<input type="text" name="street" required></label>
                    <label>Дом<input type="text" name="house" required></label>
                    <label>Квартира<input type="text" name="apartment"></label>
                    <label>Комментарий<input type="text" name="comment"></label>
                    <button type="submit">Сохранить изменения</button>
                </form>
            </div>
            <div class="quick-card" style="height:auto;min-height:189px;">
                <h2>Сохраненные адреса</h2>
                <?php foreach ($addresses as $address): ?>
                    <a href="#"><?= e($address['city'] . ', ' . $address['street'] . ', ' . $address['house']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>
