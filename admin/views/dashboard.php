<div class="admin-topbar">
    <h1 class="admin-title">Административная панель</h1>
</div>
<div class="admin-dashboard">
    <?php foreach ($stats as $label => $value): ?>
        <div class="admin-stat">
            <strong><?= (int) $value ?></strong>
            <span><?= e($label) ?></span>
        </div>
    <?php endforeach; ?>
</div>
