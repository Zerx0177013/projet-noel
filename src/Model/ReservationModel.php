<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;
use Bungalows\Dates;
use Bungalows\Model\BungalowModel;
use DateTimeImmutable;

final class ReservationModel
{
    public function __construct(private PDO $db) {}

    public function flashDate(?DateTimeImmutable $date, string $nom) : ?string{
        if ($date === null) {
            return "La date $nom n'est pas une date valide";
        }
        return null;
    }

    public function checkCapacite(int $idBungalow, int $adulte, int $enfants) : int | string {
        $bungalowModel = new BungalowModel($this->db);
        $bungalow   = $bungalowModel->findById($idBungalow);
        if ($bungalow === null) {
            return "Ce bungalow n'existe pas";
        }

        $nbrEnfants = intdiv(($enfants + 1 ), 2);

        $capaciteOccupe = $adulte + $nbrEnfants;
        $left = $bungalow['capacite'] - $capaciteOccupe;
        return $left;
    }

    public function validerDates(string $depart, string $arrive, string $dateJour) : ?string{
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
        } else if ($dateDepart < $dateArrive){
            $erreur = "La date de départ doit être avant la date d'arrivée";
        }

        return $erreur;
    }

    public function validerReservation(int $idBungalow, string $arrivee, string $depart, int $adultes, int $enfants, string $dateJour) : array {
        $erreurs = [];

        $erreurDates = $this->validerDates($depart, $arrivee, $dateJour);
        if ($erreurDates !== null) {
            $erreurs[] = $erreurDates;
        }

        $capacite = $this->checkCapacite($idBungalow, $adultes, $enfants);
        if (is_string($capacite)) {
            $erreurs[] = $capacite;
        } else if ($capacite < 0) {
            $erreurs[] = "Capacité du bungalow dépassée";
        }

        return $erreurs;
    }
}
