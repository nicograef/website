<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/lang.php';
require_once __DIR__ . '/lib/content.php';
require_once __DIR__ . '/lib/cv.php';
require_once __DIR__ . '/lib/render.php';

$lang = detectLang();
/** @var CvData $cv */
$cv = loadContent('cv.json', $lang);
$isGerman = $lang === 'de';

render(__DIR__ . '/templates/cv-page.php', [
    'pageTitle' => $cv['basics']['name'] . ($isGerman ? ' – Lebenslauf' : ' – CV'),
    'pageDescription' => $isGerman
        ? 'Lebenslauf von ' . $cv['basics']['name'] . ', ' . $cv['basics']['headline'] . ' aus ' . $cv['basics']['location'] . ' – Erfahrung, Ausbildung, Sprachen und Zertifikate.'
        : 'CV of ' . $cv['basics']['name'] . ', ' . $cv['basics']['headline'] . ' from ' . $cv['basics']['location'] . ' — experience, education, languages, and certificates.',
    'pageUrl' => '/cv',
    'pageStyle' => '/assets/css/cv.css',
    'lang' => $lang,
    'cv' => $cv,
]);
