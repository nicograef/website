<?php

declare(strict_types=1);

/**
 * Site header, included by layout.php on every page.
 *
 * @var string      $lang        'de' or 'en'
 * @var string|null $currentPage 'home', 'cv' or unset
 */

$currentPage = $currentPage ?? null;
$isGerman = $lang === 'de';
?>
<header class="site-header">
    <div class="site-header-inner">
        <a class="logo" href="/">nico gräf<span class="logo-dot">.</span></a>
        <nav class="site-nav" aria-label="<?= $isGerman ? 'Hauptnavigation' : 'Main navigation' ?>">
            <a href="/#portfolio"<?= $currentPage === 'home' ? ' aria-current="page"' : '' ?>>Portfolio</a>
            <a href="/cv"<?= $currentPage === 'cv' ? ' aria-current="page"' : '' ?>><?= $isGerman ? 'Lebenslauf' : 'CV' ?></a>
            <a class="contact-pill" href="mailto:graef.nico@gmail.com"><?= $isGerman ? 'Kontakt' : 'Contact' ?></a>
        </nav>
        <button id="theme-toggle" type="button" aria-label="<?= $isGerman ? 'Theme wechseln' : 'Toggle theme' ?>"></button>
    </div>
</header>
