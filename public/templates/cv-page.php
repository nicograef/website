<?php

declare(strict_types=1);

/**
 * @var string $lang 'de' or 'en'
 * @var CvData $cv
 */

$isGerman = $lang === 'de';
$basics = $cv['basics'];

/* Presentation only: the design bolds the product name inside the summary. */
$summaryHtml = str_replace('jotti', '<strong>jotti</strong>', htmlspecialchars($basics['summary']));
?>
<main id="content" class="cv">
    <div class="cv-hero">
        <div class="glow cv-glow-blue"></div>
        <div class="glow glow-amber cv-glow-amber"></div>
        <div class="container cv-head">
            <img class="cv-photo" src="/assets/img/nico-small.webp" alt="<?= htmlspecialchars($basics['name']) ?>" width="120" height="120">
            <div class="cv-head-text">
                <h1><?= htmlspecialchars($basics['name']) ?></h1>
                <p class="cv-headline"><?= htmlspecialchars($basics['headline']) ?> · <?= htmlspecialchars($basics['location']) ?></p>
                <div class="cv-contacts">
                    <a href="mailto:<?= htmlspecialchars($basics['email']) ?>"><?= htmlspecialchars($basics['email']) ?></a>
                    <?php foreach ([$basics['github'], $basics['linkedin']] as $url): ?>
                        <a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noreferrer"><?= htmlspecialchars(str_replace(['https://', 'www.'], '', $url)) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="container cv-summary-wrap">
            <p class="cv-summary"><?= $summaryHtml ?></p>
        </div>
    </div>

    <div class="container cv-grid">
        <section class="cv-experience">
            <h2><?= $isGerman ? 'Erfahrung' : 'Experience' ?></h2>
            <?php foreach ($cv['experience'] as $exp): ?>
                <?php $endLabel = $exp['end'] === null ? ($isGerman ? 'heute' : 'present') : formatCVDate($exp['end'], $lang); ?>
                <div class="cv-station<?= $exp['end'] === null ? ' is-ongoing' : '' ?>">
                    <div class="cv-marker"></div>
                    <div class="cv-station-body">
                        <p class="cv-period"><?= htmlspecialchars(formatCVDate($exp['start'], $lang)) ?> – <?= htmlspecialchars($endLabel) ?></p>
                        <h3><?= htmlspecialchars($exp['title']) ?> · <?= htmlspecialchars($exp['company']) ?></h3>
                        <p class="cv-location"><?= htmlspecialchars($exp['location']) ?></p>
                        <p class="cv-description"><?= htmlspecialchars($exp['description']) ?></p>
                        <div class="tags">
                            <?php foreach ($exp['tags'] as $tag): ?>
                                <span class="chip"><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <aside class="cv-sidebar">
            <section>
                <h2><?= $isGerman ? 'Ausbildung' : 'Education' ?></h2>
                <?php foreach ($cv['education'] as $edu): ?>
                    <div class="card cv-education-card">
                        <p class="cv-period"><?= htmlspecialchars($edu['start'] . '–' . $edu['end']) ?></p>
                        <p class="cv-degree"><?= htmlspecialchars($edu['degree']) ?> <?= htmlspecialchars($edu['field']) ?></p>
                        <p class="cv-school"><?= htmlspecialchars($edu['school']) ?> · <?= $isGerman ? 'Note' : 'Grade' ?> <?= htmlspecialchars($edu['grade']) ?></p>
                        <p class="cv-focus"><?= htmlspecialchars($edu['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </section>

            <section>
                <h2><?= $isGerman ? 'Sprachen' : 'Languages' ?></h2>
                <div class="cv-languages">
                    <?php foreach ($cv['languages'] as $language): ?>
                        <div class="cv-language">
                            <span class="cv-language-name"><?= htmlspecialchars($language['name']) ?></span>
                            <span class="cv-language-level"><?= htmlspecialchars($language['level']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section>
                <h2><?= $isGerman ? 'Zertifikate' : 'Certificates' ?></h2>
                <div class="cv-list">
                    <?php foreach ($cv['certifications'] as $cert): ?>
                        <div>
                            <p class="cv-item-name"><?= htmlspecialchars($cert['name']) ?></p>
                            <p class="cv-item-meta"><?= htmlspecialchars($cert['issuer']) ?> · <?= htmlspecialchars(substr($cert['date'], 0, 4)) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section>
                <h2><?= $isGerman ? 'Ehrenamt' : 'Volunteering' ?></h2>
                <div class="cv-list">
                    <?php foreach ($cv['volunteering'] as $vol): ?>
                        <div>
                            <p class="cv-item-name"><?= htmlspecialchars($vol['role']) ?></p>
                            <p class="cv-item-meta"><?= htmlspecialchars($vol['organization']) ?> · <?= htmlspecialchars($vol['start'] . '–' . $vol['end']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </aside>
    </div>
</main>
