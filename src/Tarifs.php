<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    private const SAISONS = [
        ['07-15', '09-15', 150],
        ['12-15', '12-31', 150],
        ['01-01', '01-05', 150],
        ['05-01', '07-14', 120],
        ['09-16', '11-30', 120],
    ];

    public static function coefSaison(string $nuit): int
    {
        $md = substr($nuit, 5);
        foreach (self::SAISONS as [$debut, $fin, $coef]) {
            if ($debut <= $md && $md <= $fin) {
                return $coef;
            }
        }
        return 100;
    }
}