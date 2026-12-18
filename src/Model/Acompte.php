<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Dates;

/** R12 : acompte payé en ligne, calculé sur le net (hors taxe). */
final class Acompte
{
    public const POURCENTAGE = 30;       // 30 % du net
    public const ARRONDI = 1000;         // arrondi au millier d'ariary supérieur
    public const JOURS_NET_ENTIER = 7;   // arrivée dans moins de 7 jours : net entier

    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        $joursAvant = Dates::ecartJours($jour, $arrivee);   // ex. 26 fév → 1er mars = 3

        if ($joursAvant < self::JOURS_NET_ENTIER) {
            return $net;          // le net entier
        }

        // 30 % puis millier supérieur en UNE seule division : net × 30 ÷ (100 × 1000), arrondi vers le haut
        $diviseur = 100 * self::ARRONDI;
        $acompte = intdiv($net * self::POURCENTAGE + $diviseur - 1, $diviseur) * self::ARRONDI;
        return min($acompte, $net);   // sans dépasser le net
    }
}
