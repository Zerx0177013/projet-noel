<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;

/**
 * Niveau 2 : enchaîne les règles de tarification dans l'ordre du TP.
 * nuits → prix de chaque nuit → sous-total → remise la plus forte → net → taxe → total → acompte
 * La demande doit déjà être valide (niveau 1 et R7 contrôlés avant).
 */
final class Devis
{
    public static function calculer(
        PDO $db,
        int $prixBase,
        string $arrivee,
        string $depart,
        int $adultes,
        string $email,
        string $jour
    ): array {
        // 1. prix de chaque nuit (R5, R6) et sous-total
        $detail = Remise::detailNuits($prixBase, $arrivee, $depart);
        $sousTotal = Remise::sousTotal($detail);
        $nbNuits = count($detail);

        // 2. remise de durée (R8), de fidélité (R9), on garde la plus forte (R10)
        $pourcentages = Remise::pourcentages($db, $arrivee, $depart, $email, $jour);
        $remise = Remise::choisirRemise($pourcentages['duree'], $pourcentages['fidelite'], $sousTotal);

        // 3. net, taxe (R11), total, acompte (R12)
        $net = $sousTotal - $remise['montant'];
        $taxe = Taxe::taxe($nbNuits, $adultes);
        $total = $net + $taxe;
        $acompte = Acompte::acompte($net, $arrivee, $jour);

        return [
            'nbNuits' => $nbNuits,
            'sousTotal' => $sousTotal,
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
            'detail' => $detail,
        ];
    }

    /** Met le devis au format attendu par la page : paires [libellé, valeur]. Un entier est affiché en ariary. */
    public static function lignes(array $devis): array
    {
        $remise = $devis['remise'];
        $libelleRemise = $remise['type'] === Remise::TYPE_AUCUNE
            ? 'Remise (aucune)'
            : 'Remise (' . $remise['type'] . ' ' . $remise['pourcentage'] . ' %)';

        return [
            ['Nombre de nuits', (string) $devis['nbNuits']],   // texte : sinon la page afficherait « 3 Ar »
            ['Sous-total', $devis['sousTotal']],
            [$libelleRemise, $remise['montant']],
            ['Net', $devis['net']],
            ['Taxe de séjour (payée sur place)', $devis['taxe']],
            ['Total', $devis['total']],
            ['Acompte à verser en ligne', $devis['acompte']],
        ];
    }
}
