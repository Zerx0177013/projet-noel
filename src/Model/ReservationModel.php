<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;
use Bungalows\Dates;
use Bungalows\Tarif;
use Bungalows\Model\BungalowModel;
use DateTimeImmutable;

final class ReservationModel
{
    public function __construct(private PDO $db)
    {
    }
    public static final int $nbrNuitMax = 30;
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorer = null): bool
    {
        $stmt = $db->prepare(
            "SELECT
                (SELECT COUNT(*) FROM reservation
                   WHERE id_bungalow = :b AND statut = 'CONFIRMEE'
                     AND arrivee < :depart AND :arrivee < depart
                     AND id <> :ignorer)
              +
                (SELECT COUNT(*) FROM fermeture
                   WHERE id_bungalow = :b
                     AND debut < :depart AND :arrivee < fin)"
        );
        $stmt->execute([
            'b' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart,
            'ignorer' => $ignorer ?? 0,   // 0 : aucun id réel, donc rien n'est ignoré
        ]);
        $nbConflits = (int) $stmt->fetchColumn();
        return $nbConflits === 0;
    }

    public function flashDate(?DateTimeImmutable $date, string $nom): ?string
    {
        if ($date === null) {
            return "La date $nom n'est pas une date valide";
        }
        return null;
    }

    public function checkSejour(string $arrivee, string $depart, int $nbrAdulte): array
    {
        $erreurs = [];

        $nbrNuits = count(Dates::nuits($arrivee, $depart));
        if ($nbrNuits > $this::$nbrNuitMax) {
            $erreurs[] = "Le séjour ne peut pas dépasser 30 nuits ($nbrNuits demandées)";
        }
        if ($nbrAdulte < 1) {
            $erreurs[] = "Il faut au moins un adulte";
        }
        return $erreurs;
    }

    public function checkCapacite(int $idBungalow, int $adulte, int $enfants): int|string
    {
        $bungalowModel = new BungalowModel($this->db);
        $bungalow = $bungalowModel->findById($idBungalow);
        if ($bungalow === null) {
            return "Ce bungalow n'existe pas.";
        }

        $nbrEnfants = intdiv(($enfants + 1), 2);

        $capaciteOccupe = $adulte + $nbrEnfants;
        $left = $bungalow['capacite'] - $capaciteOccupe;
        return $left;
    }

    public function validerDates(string $depart, string $arrive, string $dateJour): ?string
    {
        $dateDepart = Dates::lire($depart);
        $dateArrive = Dates::lire($arrive);
        $dateJour = Dates::lire($dateJour);

        $erreur = $this->flashDate($dateArrive, "d'arrivée")
            ?? $this->flashDate($dateDepart, "de départ")
            ?? $this->flashDate($dateJour, "du jour");
        if ($erreur !== null) {
            return $erreur;
        }

        if ($dateArrive < $dateJour) {
            $erreur = "La date d'arrivée ne peut pas être dans le passé";
        } else if ($dateDepart <= $dateArrive) {
            $erreur = "La date de départ doit être après la date d'arrivée";
        }

        return $erreur;
    }

    public function validerReservation(int $idBungalow, string $arrivee, string $depart, int $adultes, int $enfants, string $dateJour): array
    {
        $erreurDates = $this->validerDates($depart, $arrivee, $dateJour);
        if ($erreurDates !== null) {
            return [$erreurDates];
        }

        $capacite = $this->checkCapacite($idBungalow, $adultes, $enfants);
        if (is_string($capacite)) {
            return [$capacite];
        }

        $erreurs = $this->checkSejour($arrivee, $depart, $adultes);
        if ($capacite < 0) {
            $erreurs[] = "Capacité du bungalow dépassée";
        }

        // R7 et R2 : contrôlés seulement si la demande est valide, et affichés ensemble (section 2.4)
        if ($erreurs === []) {
            $minimum = Tarif::sejourMinimal($arrivee, $depart);
            $nbrNuits = count(Dates::nuits($arrivee, $depart));
            if ($nbrNuits < $minimum) {
                $erreurs[] = "Séjour trop court : $minimum nuits minimum sur ces dates ($nbrNuits demandées)";
            }
            if (!self::estLibre($this->db, $idBungalow, $arrivee, $depart)) {
                $erreurs[] = "Le bungalow n'est pas disponible sur cette période (réservation ou fermeture)";
            }
        }

        return $erreurs;
    }
    
}
