<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

render_layout(__DIR__ . '/views/rental.php', [
    'pageTitle' => 'Условия аренды',
    'activePage' => 'rental',
    'bodyClass' => 'public-page',
]);
