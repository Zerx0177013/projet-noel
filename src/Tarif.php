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

    private static int $nuitsMinNoel = 5;          // une nuit entre le 24 décembre et le 1er janvier
    private static int $nuitsMinHauteSaison = 3;   // sinon, une nuit de haute saison
    private static int $nuitsMinDefaut = 1;        // sinon

    private static string $debutNoel = '12-24';
    private static string $finNoel = '01-01';

    private static int $coefHauteSaison = 150;

    private static array $joursWeekEnd = [5, 6];

    private static int $diviseurPrix = 10000;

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
        return in_array($jour, self::$joursWeekEnd, true) ? self::COEF_WEEKEND : self::DEFAULT_COEF;
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $produit = $prixBase * self::coefSaison($nuit) * self::coefWeekEnd($nuit);
        // + la moitié du diviseur : arrondi à l'ariary le plus proche, 0,5 vers le haut
        return intdiv($produit + intdiv(self::$diviseurPrix, 2), self::$diviseurPrix);
    }


    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = self::$nuitsMinDefaut;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= self::$debutNoel || $md <= self::$finNoel) {
                return self::$nuitsMinNoel;
            }
            if (self::coefSaison($nuit) === self::$coefHauteSaison) {
                $minimum = self::$nuitsMinHauteSaison;
            }
        }
        return $minimum;
    }
}
