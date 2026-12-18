<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Model\BungalowModel;
use Bungalows\Model\Devis;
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
        $jour = \jourDuFormulaire();
        $erreurs = $this->reservations->validerReservation(
            $d['id_bungalow'], $d['arrivee'], $d['depart'], $d['adultes'], $d['enfants'], $jour
        );

        $lignes = [];
        $detail = [];
        if ($erreurs === []) {
            $bungalow = (new BungalowModel($this->db))->findById($d['id_bungalow']);
            $devis = Devis::calculer(
                $this->db, (int) $bungalow['prix_base'], $d['arrivee'], $d['depart'], $d['adultes'], $d['email'], $jour
            );
            $lignes = Devis::lignes($devis);
            $detail = $devis['detail'];
        }

        \page([
            'saisie' => $d,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => $lignes, 'detail' => $detail, 'reservable' => $erreurs === []],
        ]);
    }

    public function annuler(int $id) : void
    {
        $resultat = $this->reservations->annuler($id, \jourDuFormulaire());

        if (is_string($resultat)) {
            \page(['message' => ['type' => 'erreur', 'texte' => $resultat]]);
            return;
        }

        $ar = fn (int $n) => number_format($n, 0, ',', ' ') . ' Ar';
        \page(['message' => [
            'type'  => 'ok',
            'texte' => "Réservation n° $id annulée. Pénalité : {$ar($resultat['penalite'])}, "
                . "remboursement : {$ar($resultat['remboursement'])}, reste dû : {$ar($resultat['reste_du'])}.",
        ]]);
    }

}
