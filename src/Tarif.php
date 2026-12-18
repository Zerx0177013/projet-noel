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

    private const DEFAULT_COEF = 100;
    private const COEF_WEEKEND = 120;

    public static function coefSaison(string $nuit): int
    {
        $md = substr($nuit, 5);
        foreach (self::SAISONS as [$debut, $fin, $coef]) {
            if ($debut <= $md && $md <= $fin) {
                return $coef;
            }
        }
        return self::DEFAULT_COEF;
    }

    public static function coefWeekEnd(string $nuit): int
    {
        $jour = (int) Dates::lire($nuit)->format('N');   // 1 = lundi ... 7 = dimanche
        return ($jour === 5 || $jour === 6) ? self::COEF_WEEKEND : self::DEFAULT_COEF;
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $produit = $prixBase * self::coefSaison($nuit) * self::coefWeekEnd($nuit);
        return intdiv($produit + 5000, 10000);
    }
}
