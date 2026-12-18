<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;
use Bungalows\Dates;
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
        } else if ($dateDepart <= $dateArrive){
            $erreur = "La date de départ doit être après la date d'arrivée";
        }

        return $erreur;
    }
}
