<?php
declare(strict_types=1);

namespace Bungalows\Model;

final class Remise
{
    // R8 : remise de longue durée
    public const NUITS_PALIER_1 = 7;     // à partir de 7 nuits...
    public const POURCENT_PALIER_1 = 10; // ...10 %
    public const NUITS_PALIER_2 = 14;    // à partir de 14 nuits...
    public const POURCENT_PALIER_2 = 15; // ...15 %

    // Arrondi d'un pourcentage à l'ariary le plus proche (0,5 vers le haut)
    private const DIVISEUR = 100;
    private const MOITIE_DIVISEUR = 50;

    public static function pourcentageDuree(int $nbNuits): int
    {
        if ($nbNuits >= self::NUITS_PALIER_2) {
            return self::POURCENT_PALIER_2;
        } else if ($nbNuits >= self::NUITS_PALIER_1) {
            return self::POURCENT_PALIER_1;
        }
        return 0;
    }

    public static function montantRemise(int $sousTotal, int $pourcentage): int
    {
        $remise = intdiv($sousTotal * $pourcentage + self::MOITIE_DIVISEUR, self::DIVISEUR);
        return $remise;
    }
}
