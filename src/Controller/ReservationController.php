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
        $erreurs = $this->reservations->validerReservation(
            $d['id_bungalow'], $d['arrivee'], $d['depart'], $d['adultes'], $d['enfants'], \jourDuFormulaire()
        );

        \page([
            'saisie' => $d,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => $erreurs === []],
        ]);
    }
}
