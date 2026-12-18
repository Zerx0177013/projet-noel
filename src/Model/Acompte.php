<?php
declare(strict_types=1);

namespace Bungalows\Model;
use Bungalows\Dates;

final class Acompte
{
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        $joursAvant = Dates::ecartJours($jour, $arrivee);   // ex. 26 fév → 1er mars = 3

        if ($joursAvant < 7) {
            return $net;          // le net entier
        }

        $trentepourcent = intdiv($net * 30, 100);
        $acompte = intdiv($trentepourcent + 99999, 100000) * 1000;
        return min($acompte, $net);
    }
}
