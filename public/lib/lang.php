<?php

declare(strict_types=1);

/**
 * German for a German Accept-Language entry or a header that names no language, English otherwise.
 * An entry with q=0 is "not acceptable" (RFC 9110) and does not count.
 */
function detectLang(): string
{
    header('Vary: Accept-Language', false);
    $header = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
    if (!is_string($header)) {
        $header = '';
    }
    $header = preg_replace('/[^,]*;\s*q=0(?:\.0{1,3})?\s*(?=,|$)/i', '', $header) ?? '';
    if (!preg_match('/(^|,)\s*[a-z]/i', $header) || preg_match('/(^|,)\s*de\b/i', $header)) {
        return 'de';
    }
    return 'en';
}
