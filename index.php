<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

render_layout(__DIR__ . '/views/home.php', [
    'pageTitle' => 'Royal Suit',
    'metaDescription' => 'Royal Suit - премиальная аренда мужских, женских и карнавальных костюмов.',
    'activePage' => 'home',
    'bodyClass' => 'home-page',
]);
