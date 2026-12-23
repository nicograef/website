<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/lang.php';
require_once __DIR__ . '/lib/render.php';

http_response_code(404);

$lang = detectLang();
$isGerman = $lang === 'de';

render(__DIR__ . '/templates/404-page.php', [
    'pageTitle' => $isGerman
        ? '404 – Diese Seite gibt es nicht | Nico Gräf'
        : '404 – This page doesn’t exist | Nico Gräf',
    'pageDescription' => $isGerman
        ? 'Diese Seite gibt es nicht. Vielleicht ein alter Link – oder ein Tippfehler.'
        : 'This page doesn’t exist. Maybe an old link — or a typo.',
    'pageStyles' => ['/assets/css/error.css'],
    'lang' => $lang,
]);
