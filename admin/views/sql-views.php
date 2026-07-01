<div class="admin-topbar">
    <h1 class="admin-title">SQL VIEW</h1>
</div>

<?php foreach ($viewData as $viewName => $rows): ?>
    <h2><?= e($viewName) ?></h2>
    <div class="admin-card" style="margin-bottom:28px;">
        <table class="admin-table">
            <thead>
                <tr>
                    <?php foreach (array_keys($rows[0] ?? ['empty' => '']) as $column): ?>
                        <th><?= e($column) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($row as $value): ?>
                            <td><?= e((string) $value) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endforeach; ?>
