<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;

final class ReservationModel
{
    public function __construct(private PDO $db) {}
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
            'b'       => $idBungalow,
            'arrivee' => $arrivee,
            'depart'  => $depart,
            'ignorer' => $ignorer ?? 0,   // 0 : aucun id réel, donc rien n'est ignoré
        ]);
        $nbConflits = (int) $stmt->fetchColumn();
        return $nbConflits === 0;
    }

}
