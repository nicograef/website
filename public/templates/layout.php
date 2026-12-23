<?php

declare(strict_types=1);

/**
 * Shared layout template
 *
 * @var string       $pageTitle
 * @var string       $pageDescription
 * @var string       $lang            'de' or 'en'
 * @var list<string> $pageStyles
 * @var string       $pageContent
 * @var string|null  $pageUrl         unset on the 404 page
 */

$baseUrl = 'https://nicograef.com';
$isGerman = $lang === 'de';
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO -->
    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="author" content="Nico Gräf">
    <?php if (isset($pageUrl)): ?>
        <link rel="canonical" href="<?= htmlspecialchars($baseUrl . $pageUrl) ?>">
        <meta property="og:url" content="<?= htmlspecialchars($baseUrl . $pageUrl) ?>">
    <?php else: ?>
        <meta name="robots" content="noindex">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta property="og:image" content="<?= $baseUrl ?>/assets/img/nico-social.jpg">
    <meta property="og:site_name" content="Nico Gräf">
    <meta property="og:locale" content="<?= $isGerman ? 'de_DE' : 'en_US' ?>">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Blocking and before the stylesheets: sets data-theme without a wrong-theme flash -->
    <script src="<?= htmlspecialchars(asset('/assets/js/theme.js')) ?>"></script>

    <!-- Favicon & Styles -->
    <link rel="icon" type="image/png" href="/assets/img/icon.png">
    <link rel="preload" href="/assets/fonts/SpaceGrotesk-Bold.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/Inter-Regular.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= htmlspecialchars(asset('/assets/css/base.css')) ?>">
    <?php foreach ($pageStyles as $style): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars(asset($style)) ?>">
    <?php endforeach; ?>

    <title><?= htmlspecialchars($pageTitle) ?></title>
</head>

<body>
    <a class="skip-link" href="#content"><?= $isGerman ? 'Zum Inhalt springen' : 'Skip to content' ?></a>

    <?php include __DIR__ . '/header.php'; ?>

    <?= $pageContent ?>

    <footer class="site-footer">
        <div class="site-footer-inner">
            <span>&copy; <?= date('Y') ?> Nico Gräf</span>
            <span class="site-footer-links">
                <a href="https://github.com/nicograef" target="_blank" rel="noopener noreferrer">GitHub</a>
                <a href="https://www.linkedin.com/in/nicograef" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                <a href="https://xing.com/profile/Nico_Graef2/" target="_blank" rel="noopener noreferrer">Xing</a>
                <a href="https://medium.com/@nicograef" target="_blank" rel="noopener noreferrer">Medium</a>
                <a href="mailto:graef.nico@gmail.com"><?= $isGerman ? 'E-Mail' : 'Email' ?></a>
            </span>
        </div>
    </footer>
</body>

</html>
