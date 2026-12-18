<?php
declare(strict_types=1);

namespace Bungalows\Model;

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
}
