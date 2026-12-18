<?php
declare(strict_types=1);

namespace Bungalows\Model;

/** R11 : taxe de séjour. Jamais remisée, payée sur place : elle s'ajoute au net pour faire le total. */
final class Taxe
{
    public const PAR_ADULTE_ET_NUIT = 2000; // en ariary
    public const NUITS_TAXEES_MAX = 7;      // seules les 7 premières nuits sont taxées

    /** Les enfants sont exonérés : seuls les adultes comptent. */
    public static function taxe(int $nbNuits, int $adultes): int
    {
        $nuitsTaxees = min($nbNuits, self::NUITS_TAXEES_MAX);
        return self::PAR_ADULTE_ET_NUIT * $adultes * $nuitsTaxees;
    }
}
