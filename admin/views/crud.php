<div class="admin-topbar">
    <h1 class="admin-title"><?= e($entity['title']) ?></h1>
    <?php
    $listUrl = $listUrl ?? basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'crud.php'));
    $separator = str_contains($listUrl, '?') ? '&' : '?';
    ?>
    <a class="admin-button" href="<?= e($listUrl . $separator . 'action=create') ?>">Добавить</a>
</div>

<?php if ($action === 'create' || $row): ?>
    <div class="admin-card" style="margin-bottom:22px;">
        <form class="admin-form" method="post">
            <?= csrf_field() ?>
            <?php foreach ($fields as $name => $meta): ?>
                <?php $type = $meta['type']; $value = $row[$name] ?? ''; ?>
                <label class="<?= $type === 'textarea' ? 'is-wide' : '' ?>">
                    <?= e($meta['label']) ?>
                    <?php if ($type === 'textarea'): ?>
                        <textarea name="<?= e($name) ?>"><?= e((string) $value) ?></textarea>
                    <?php elseif ($type === 'select'): ?>
                        <select name="<?= e($name) ?>">
                            <?php foreach ($meta['options'] as $optionValue => $optionLabel): ?>
                                <option value="<?= e((string) $optionValue) ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>><?= e((string) $optionLabel) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input type="<?= e($type) ?>" name="<?= e($name) ?>" value="<?= e((string) $value) ?>" <?= $type === 'number' ? 'step="0.01"' : '' ?>>
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>
            <div class="is-wide admin-actions">
                <button class="admin-button" type="submit">Сохранить</button>
                <a class="admin-button admin-button--dark" href="<?= e($listUrl) ?>">Отмена</a>
            </div>
        </form>
    </div>
<?php endif; ?>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <?php foreach (array_keys($rows[0] ?? ['id' => '']) as $column): ?>
                    <th><?= e($column) ?></th>
                <?php endforeach; ?>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $item): ?>
                <tr>
                    <?php foreach ($item as $value): ?>
                        <td><?= e(strlen((string) $value) > 120 ? substr((string) $value, 0, 120) . '...' : (string) $value) ?></td>
                    <?php endforeach; ?>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-button admin-button--dark" href="<?= e($listUrl . $separator . 'action=edit&id=' . (int) $item[$primary]) ?>">Редактировать</a>
                            <form method="post" onsubmit="return confirm('Удалить запись?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $item[$primary] ?>">
                                <button class="admin-button admin-button--danger" type="submit">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
