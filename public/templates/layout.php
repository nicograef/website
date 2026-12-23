<?php

declare(strict_types=1);

/**
 * @var string      $pageTitle
 * @var string      $pageDescription
 * @var string      $lang            'de' or 'en'
 * @var string      $pageStyle       path of the page's stylesheet
 * @var string      $pageContent
 * @var string|null $pageUrl         canonical path; unset on the 404 page
 */

$baseUrl = 'https://nicograef.com';
$isGerman = $lang === 'de';
$pageUrl ??= null;
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="author" content="Nico Gräf">
    <?php if (isset($pageUrl)): ?>
        <link rel="canonical" href="<?= htmlspecialchars($baseUrl . $pageUrl) ?>">
        <meta property="og:url" content="<?= htmlspecialchars($baseUrl . $pageUrl) ?>">
    <?php else: ?>
        <meta name="robots" content="noindex">
    <?php endif; ?>

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta property="og:image" content="<?= $baseUrl ?>/assets/img/nico-social.jpg">
    <meta property="og:site_name" content="Nico Gräf">
    <meta property="og:locale" content="<?= $isGerman ? 'de_DE' : 'en_US' ?>">
    <meta name="twitter:card" content="summary_large_image">

    <?php /* Blocking and before the stylesheets: sets data-theme without a wrong-theme flash. */ ?>
    <script src="<?= htmlspecialchars(asset('/assets/js/theme.js')) ?>"></script>

    <link rel="icon" type="image/png" href="/assets/img/icon.png">
    <link rel="preload" href="/assets/fonts/SpaceGrotesk-Variable.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/Inter-Variable.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('/assets/css/base.css')) ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars(asset($pageStyle)) ?>">

    <title><?= htmlspecialchars($pageTitle) ?></title>
</head>

<body>
    <a class="skip-link" href="#content"><?= $isGerman ? 'Zum Inhalt springen' : 'Skip to content' ?></a>

    <header class="site-header">
        <div class="container site-header-inner">
            <a class="logo" href="/">nico gräf<span class="logo-dot">.</span></a>
            <nav class="site-nav" aria-label="<?= $isGerman ? 'Hauptnavigation' : 'Main navigation' ?>">
                <a href="/#portfolio"<?= $pageUrl === '/' ? ' aria-current="page"' : '' ?>>Portfolio</a>
                <a href="/cv"<?= $pageUrl === '/cv' ? ' aria-current="page"' : '' ?>><?= $isGerman ? 'Lebenslauf' : 'CV' ?></a>
                <a class="contact-pill" href="mailto:graef.nico@gmail.com"><?= $isGerman ? 'Kontakt' : 'Contact' ?></a>
            </nav>
            <button id="theme-toggle" type="button" aria-label="<?= $isGerman ? 'Theme wechseln' : 'Toggle theme' ?>"></button>
        </div>
    </header>

    <?= $pageContent ?>

    <footer class="site-footer">
        <div class="container site-footer-inner">
            <span>&copy; <?= date('Y') ?> Nico Gräf</span>
            <span class="site-footer-links">
                <a href="https://github.com/nicograef" target="_blank" rel="noreferrer">GitHub</a>
                <a href="https://www.linkedin.com/in/nicograef" target="_blank" rel="noreferrer">LinkedIn</a>
                <a href="https://xing.com/profile/Nico_Graef2/" target="_blank" rel="noreferrer">Xing</a>
                <a href="https://medium.com/@nicograef" target="_blank" rel="noreferrer">Medium</a>
                <a href="mailto:graef.nico@gmail.com"><?= $isGerman ? 'E-Mail' : 'Email' ?></a>
            </span>
        </div>
    </footer>
</body>

</html>
