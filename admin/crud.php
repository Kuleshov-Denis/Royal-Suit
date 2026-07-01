<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

$entityKey = $entityKey ?? get_string('entity', 'users');
$entity = admin_entity($entityKey);
$table = $entity['table'];
$primary = $entity['primary'] ?? 'id';
$fields = $entity['fields'];
$id = (int) get_string('id', '0');
$action = get_string('action', 'list');
$scriptName = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'crud.php'));
$listPath = 'admin/' . $scriptName;

if ($scriptName === 'crud.php') {
    $listPath .= '?entity=' . urlencode($entityKey);
}

if (is_post()) {
    verify_csrf();

    if (post_string('_action') === 'delete') {
        try {
            db_execute("DELETE FROM {$table} WHERE {$primary} = :id", ['id' => (int) post_string('id')]);
            flash_set('success', 'Запись удалена.');
        } catch (Throwable) {
            flash_set('error', 'Запись нельзя удалить: есть связанные данные.');
        }
        redirect($listPath);
    }

    $values = [];
    foreach ($fields as $name => $meta) {
        $value = $_POST[$name] ?? null;
        $values[$name] = $value === '' ? null : $value;
    }

    if ($table === 'users') {
        if ($id > 0 && empty($values['password_user'])) {
            unset($values['password_user']);
        } elseif ($id === 0 && empty($values['password_user'])) {
            $values['password_user'] = password_hash('password', PASSWORD_DEFAULT);
        } elseif (!empty($values['password_user']) && !str_starts_with((string) $values['password_user'], '$2y$') && !str_starts_with((string) $values['password_user'], '$argon')) {
            $values['password_user'] = password_hash((string) $values['password_user'], PASSWORD_DEFAULT);
        }
    }

    if ($id > 0) {
        $updateNames = array_keys($values);
        $set = implode(', ', array_map(static fn (string $name): string => "{$name} = :{$name}", $updateNames));
        $values['id'] = $id;
        try {
            db_execute("UPDATE {$table} SET {$set} WHERE {$primary} = :id", $values);
            flash_set('success', 'Запись обновлена.');
        } catch (Throwable) {
            flash_set('error', 'Не удалось обновить запись.');
        }
    } else {
        $names = array_keys($values);
        $columns = implode(', ', $names);
        $placeholders = implode(', ', array_map(static fn (string $name): string => ':' . $name, $names));
        try {
            db_execute("INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})", $values);
            flash_set('success', 'Запись добавлена.');
        } catch (Throwable) {
            flash_set('error', 'Не удалось добавить запись.');
        }
    }

    redirect($listPath);
}

$row = null;
if ($id > 0) {
    $row = db_one("SELECT * FROM {$table} WHERE {$primary} = :id", ['id' => $id]);
}

$rows = db_all("SELECT * FROM {$table} ORDER BY {$primary} DESC LIMIT 200");

render_admin($entity['title'], __DIR__ . '/views/crud.php', [
    'entity' => $entity,
    'fields' => $fields,
    'rows' => $rows,
    'row' => $row,
    'action' => $action,
    'primary' => $primary,
    'listUrl' => base_url($listPath),
]);
