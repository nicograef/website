<?php

declare(strict_types=1);

require_once __DIR__ . '/content.php';

/**
 * @return CvData
 */
function loadCV(string $lang): array
{
    /** @var CvData $cv */
    $cv = loadContent('cv.json', $lang);
    return $cv;
}

/** $date is YYYY-MM or YYYY. */
function formatCVDate(string $date, string $lang): string
{
    if (strlen($date) === 4) {
        return $date;
    }
    $months_en = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $months_de = ['Jan', 'Feb', 'Mär', 'Apr', 'Mai', 'Jun', 'Jul', 'Aug', 'Sep', 'Okt', 'Nov', 'Dez'];
    $parts = explode('-', $date);
    $monthIndex = (int)$parts[1] - 1;
    $months = $lang === 'de' ? $months_de : $months_en;
    return $months[$monthIndex] . ' ' . $parts[0];
}

/**
 * @return array<string, string>
 */
function cvLabels(string $lang): array
{
    $de = $lang === 'de';
    return [
        'present'        => $de ? 'heute' : 'present',
        'experience'     => $de ? 'Erfahrung' : 'Experience',
        'education'      => $de ? 'Ausbildung' : 'Education',
        'certifications' => $de ? 'Zertifikate' : 'Certificates',
        'languages'      => $de ? 'Sprachen' : 'Languages',
        'volunteering'   => $de ? 'Ehrenamt' : 'Volunteering',
        'grade'          => $de ? 'Note' : 'Grade',
    ];
}
