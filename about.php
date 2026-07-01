<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

render_layout(__DIR__ . '/views/about.php', [
    'pageTitle' => 'О компании',
    'activePage' => 'about',
    'bodyClass' => 'public-page',
]);
