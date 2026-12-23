<?php

declare(strict_types=1);

/**
 * Render a template inside templates/layout.php; both see every entry of $vars as a variable.
 *
 * @param array<string, mixed> $vars
 */
function render(string $template, array $vars): void
{
    extract($vars);
    ob_start();
    include $template;
    $pageContent = ob_get_clean();
    include __DIR__ . '/../templates/layout.php';
}

/** The hash changes with the file, so the immutable cache entry turns over with it. */
function asset(string $path): string
{
    return $path . '?v=' . hash_file('crc32b', __DIR__ . '/..' . $path);
}
