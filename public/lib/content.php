<?php

declare(strict_types=1);

/**
 * Decode a JSON file from public/content/ in one language; a missing or malformed file throws.
 *
 * @return array<array-key, mixed>
 */
function loadContent(string $file, string $lang): array
{
    $json = (string) file_get_contents(__DIR__ . '/../content/' . $file);
    /** @var array<array-key, mixed> $data */
    $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
    return resolveLocale($data, $lang);
}

/**
 * Collapse every `key_de` sibling into its base key: German takes the `_de` value.
 *
 * @param  array<array-key, mixed> $data
 * @return array<array-key, mixed>
 */
function resolveLocale(array $data, string $lang): array
{
    $resolved = [];
    foreach ($data as $key => $value) {
        if (str_ends_with((string) $key, '_de')) {
            continue;
        }
        if ($lang === 'de') {
            $value = $data[$key . '_de'] ?? $value;
        }
        $resolved[$key] = is_array($value) ? resolveLocale($value, $lang) : $value;
    }
    return $resolved;
}
