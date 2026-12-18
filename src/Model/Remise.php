<?php
declare(strict_types=1);

namespace Bungalows\Model;

use Bungalows\Dates;
use Bungalows\Tarif;
use PDO;

final class Remise
{
    // R8 : remise de longue durée
    public const NUITS_PALIER_1 = 7;     // à partir de 7 nuits...
    public const POURCENT_PALIER_1 = 10; // ...10 %
    public const NUITS_PALIER_2 = 14;    // à partir de 14 nuits...
    public const POURCENT_PALIER_2 = 15; // ...15 %

    // R9 : remise de fidélité
    public const SEJOURS_PALIER_1 = 2;   // à partir de 2 séjours terminés...
    public const FIDELITE_PALIER_1 = 5;  // ...5 %
    public const SEJOURS_PALIER_2 = 5;   // à partir de 5 séjours terminés...
    public const FIDELITE_PALIER_2 = 8;  // ...8 %

    // R10 : types de remise affichés dans le devis
    public const TYPE_AUCUNE = 'aucune';
    public const TYPE_DUREE = 'longue durée';
    public const TYPE_FIDELITE = 'fidélité';

    // Coefficient renvoyé par Tarif::coefSaison() pour une nuit de haute saison (R5)
    private const COEF_HAUTE_SAISON = 150;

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

    /** R9 : nombre de séjours terminés du client (CONFIRMEE, départ à la date du jour ou avant). */
    public static function nbSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $email = strtolower(trim($email));
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM reservation
              WHERE LOWER(TRIM(email)) = :email
                AND statut = 'CONFIRMEE'
                AND depart <= :jour"
        );
        $stmt->execute(['email' => $email, 'jour' => $jour]);
        $nbSejours = (int) $stmt->fetchColumn();
        return $nbSejours;
    }

    /** R9 : 0, 5 ou 8. Pas de fidélité si au moins une nuit est en haute saison. */
    public static function pourcentageFidelite(int $nbSejours, bool $hauteSaison): int
    {
        if ($hauteSaison) {
            return 0;
        }
        if ($nbSejours >= self::SEJOURS_PALIER_2) {
            return self::FIDELITE_PALIER_2;
        } else if ($nbSejours >= self::SEJOURS_PALIER_1) {
            return self::FIDELITE_PALIER_1;
        }
        return 0;
    }

    // ---------- Lien avec les fonctions de Rohan (Tarif, R5 et R6) ----------

    /** Prix de chaque nuit du séjour : [[nuit, prix], ...] (pour le « détail nuit par nuit »). */
    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, Tarif::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    /** Sous-total = somme des prix des nuits. */
    public static function sousTotal(array $detail): int
    {
        $sousTotal = 0;
        foreach ($detail as [$nuit, $prix]) {
            $sousTotal += $prix;
        }
        return $sousTotal;
    }

    /** R9 : vrai si au moins une nuit du séjour est de haute saison. */
    public static function aUneNuitHauteSaison(string $arrivee, string $depart): bool
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (Tarif::coefSaison($nuit) === self::COEF_HAUTE_SAISON) {
                return true;
            }
        }
        return false;
    }

    /** R8 + R9 : les deux pourcentages possibles. Le choix de la plus forte, c'est R10. */
    public static function pourcentages(PDO $db, string $arrivee, string $depart, string $email, string $jour): array
    {
        $nbNuits = count(Dates::nuits($arrivee, $depart));
        $nbSejours = self::nbSejoursTermines($db, $email, $jour);
        $hauteSaison = self::aUneNuitHauteSaison($arrivee, $depart);

        return [
            'duree' => self::pourcentageDuree($nbNuits),
            'fidelite' => self::pourcentageFidelite($nbSejours, $hauteSaison),
        ];
    }

    /** R10 : la plus forte des deux remises (durée si égalité), avec son montant. */
    public static function choisirRemise(int $pctDuree, int $pctFidelite, int $sousTotal): array
    {
        // 1. aucune remise (les deux à 0)
        if ($pctDuree === 0 && $pctFidelite === 0) {
            return ['type' => self::TYPE_AUCUNE, 'pourcentage' => 0, 'montant' => 0];
        }
        // 2. fidélité STRICTEMENT plus forte : en cas d'égalité, on tombe sur la durée
        if ($pctFidelite > $pctDuree) {
            return [
                'type' => self::TYPE_FIDELITE,
                'pourcentage' => $pctFidelite,
                'montant' => self::montantRemise($sousTotal, $pctFidelite),
            ];
        }
        // 3. sinon (durée plus forte, ou égalité) : longue durée
        return [
            'type' => self::TYPE_DUREE,
            'pourcentage' => $pctDuree,
            'montant' => self::montantRemise($sousTotal, $pctDuree),
        ];
    }
}
