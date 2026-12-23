<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/lang.php';
require_once __DIR__ . '/lib/projects.php';
require_once __DIR__ . '/lib/render.php';

$lang = detectLang();
$isGerman = $lang === 'de';

render(__DIR__ . '/templates/home.php', [
    'pageTitle' => $isGerman
        ? 'Nico Gräf – Senior Softwareentwickler'
        : 'Nico Gräf – Senior Software Engineer',
    'pageDescription' => $isGerman
        ? 'Portfolio von Nico Gräf, Senior Softwareentwickler aus Freiburg im Breisgau. Aktuell: Plattformkern der KI-Diagnose bei Gyva, nebenbei jotti, ein Kassensystem für Vereine.'
        : 'Portfolio of Nico Gräf, senior software engineer from Freiburg im Breisgau. Currently building the platform core for AI diagnosis at Gyva, plus jotti, a point-of-sale system for clubs.',
    'pageUrl' => '/',
    'pageStyles' => ['/assets/css/home.css'],
    'lang' => $lang,
    'currentPage' => 'home',
    'earlyProjects' => loadProjects($lang),
]);
