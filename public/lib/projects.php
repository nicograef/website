<?php

declare(strict_types=1);

require_once __DIR__ . '/content.php';

/**
 * @return list<Project>
 */
function loadProjects(string $lang): array
{
    /** @var list<Project> $projects */
    $projects = loadContent('projects.json', $lang);
    return $projects;
}
