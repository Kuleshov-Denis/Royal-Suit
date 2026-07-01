<?php
declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

$viewRows = db_all('SHOW FULL TABLES WHERE Table_type = "VIEW"');
$viewData = [];

foreach ($viewRows as $row) {
    $viewName = array_values($row)[0];
    $viewData[$viewName] = db_all("SELECT * FROM `{$viewName}` LIMIT 100");
}

render_admin('SQL VIEW', __DIR__ . '/views/sql-views.php', [
    'viewData' => $viewData,
]);
