<?php
declare(strict_types=1);

$app = require __DIR__ . '/../config/app.php';
$GLOBALS['app'] = $app;

date_default_timezone_set($app['timezone'] ?? 'UTC');

if (session_status() === PHP_SESSION_NONE) {
    if (!empty($app['session_name'])) {
        session_name($app['session_name']);
    }

    session_start();
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/pdo.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/site-data.php';
