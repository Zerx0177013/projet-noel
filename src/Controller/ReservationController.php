<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Model\ReservationModel;
use PDO;

final class ReservationController
{
    private ReservationModel $reservations;

    public function __construct(private PDO $db)
    {
        $this->reservations = new ReservationModel($db);
    }

    public function devis(): void
    {
        $d = \demande();
        $erreur = $this->reservations->validerDates($d['depart'], $d['arrivee'], \jourDuFormulaire());

        \page([
            'saisie' => $d,
            'resultat' => ['erreurs' => $erreur ? [$erreur] : [], 'lignes' => [], 'detail' => [], 'reservable' => $erreur === null],
        ]);
    }
}
