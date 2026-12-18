<?php
declare(strict_types=1);

namespace Bungalows\Model;

use PDO;
use Throwable;

/**
 * R15 : réservation sûre. La vérification de disponibilité et l'enregistrement se font
 * dans UNE transaction, verrouillée dès le début (BEGIN IMMEDIATE) : deux clients simultanés
 * ne peuvent pas obtenir le même bungalow.
 */
final class Reservation
{
    /**
     * Refait tous les contrôles et le devis, puis enregistre la réservation (l'acompte est considéré comme versé).
     * Renvoie ['id' => numéro, 'devis' => devis] si la réservation est acceptée, ['erreurs' => [textes]] sinon.
     * $d : champs du formulaire (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants).
     */
    public static function reserver(PDO $db, array $d, string $jour): array
    {
        // Verrou d'écriture pris AVANT la vérification : un autre client attend ici que l'on ait fini.
        // (pas $db->beginTransaction() : il lance un simple BEGIN, qui ne verrouille qu'à la première écriture)
        $db->exec('BEGIN IMMEDIATE');
        try {
            // 1. tous les contrôles (niveau 1, R7, R2), sur la MÊME connexion que la transaction
            $erreurs = (new ReservationModel($db))->validerReservation(
                $d['id_bungalow'], $d['arrivee'], $d['depart'], $d['adultes'], $d['enfants'], $jour
            );
            if (trim($d['nom_client']) === '' || trim($d['email']) === '') {
                $erreurs[] = 'Le nom et le courriel du client sont obligatoires pour réserver';
            }
            if ($erreurs !== []) {
                $db->exec('ROLLBACK');   // refus : on ferme quand même la transaction
                return ['erreurs' => $erreurs];
            }

            // 2. le devis (niveau 2)
            $bungalow = (new BungalowModel($db))->findById($d['id_bungalow']);
            $devis = Devis::calculer(
                $db, (int) $bungalow['prix_base'], $d['arrivee'], $d['depart'], $d['adultes'], $d['email'], $jour
            );

            // 3. l'enregistrement : statut CONFIRMEE par défaut, acompte versé
            $stmt = $db->prepare(
                'INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le)
                 VALUES
                    (:bungalow, :nom, :email, :arrivee, :depart, :adultes, :enfants, :net, :taxe, :verse, :jour)'
            );
            $stmt->execute([
                'bungalow' => $d['id_bungalow'],
                'nom' => trim($d['nom_client']),
                'email' => trim($d['email']),
                'arrivee' => $d['arrivee'],
                'depart' => $d['depart'],
                'adultes' => $d['adultes'],
                'enfants' => $d['enfants'],
                'net' => $devis['net'],
                'taxe' => $devis['taxe'],
                'verse' => $devis['acompte'],
                'jour' => $jour,
            ]);
            $id = (int) $db->lastInsertId();

            $db->exec('COMMIT');
            return ['id' => $id, 'devis' => $devis];
        } catch (Throwable $e) {
            // toute autre sortie (exception) : on libère le verrou, puis on laisse remonter l'erreur
            if ($db->inTransaction()) {
                $db->exec('ROLLBACK');
            }
            throw $e;
        }
    }
}
