<?php

declare(strict_types=1);

/** $date is YYYY-MM. */
function formatCVDate(string $date, string $lang): string
{
    $label = date('M Y', (int) strtotime($date . '-01'));
    return $lang === 'de' ? strtr($label, ['Mar' => 'Mär', 'May' => 'Mai', 'Oct' => 'Okt', 'Dec' => 'Dez']) : $label;
}
