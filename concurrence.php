<?php
declare(strict_types=1);

/**
 * Preuve de concurrence (niveau 3, R15). Lancer depuis le dossier du projet :
 *     php concurrence.php
 *
 * Deux connexions SQLite sur le MÊME fichier jouent deux clients qui veulent
 * Baobab du 1er au 5 mai 2027 au même moment.
 *   (a) sans verrou : vérifier puis insérer laisse passer une double réservation ;
 *   (b) avec Reservation::reserver (BEGIN IMMEDIATE) : la seconde demande est refusée
 *       tant que la première est en cours, puis refusée car le bungalow est occupé.
 *
 * Le script utilise sa propre base (data/concurrence.sqlite), recréée à chaque lancement :
 * la base de l'application (data/bungalows.sqlite) n'est pas touchée.
 */

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Model\Reservation;
use Bungalows\Model\ReservationModel;

const FICHIER = __DIR__ . '/data/concurrence.sqlite';
const JOUR = '2026-12-18';
const BUNGALOW = 3;            // Baobab
const ARRIVEE = '2027-05-01';
const DEPART = '2027-05-05';

/** Une connexion, comme celle d'un client de l'application. */
function connexion(): PDO
{
    $db = new PDO('sqlite:' . FICHIER);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_TIMEOUT, 1);   // attendre le verrou 1 seconde au plus (60 par défaut)
    return $db;
}

/** Base neuve : schéma et données de démonstration. */
function baseNeuve(): void
{
    if (file_exists(FICHIER)) {
        unlink(FICHIER);
    }
    $db = connexion();
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}

/** Insertion directe, sans aucun contrôle (ce que ferait un code naïf après sa vérification). */
function insererSansVerrou(PDO $db, string $client): void
{
    $stmt = $db->prepare(
        "INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, net, taxe, verse, cree_le)
         VALUES (:b, :nom, :email, :a, :d, 2, 0, 1000000, 16000, 300000, :jour)"
    );
    $stmt->execute([
        'b' => BUNGALOW, 'nom' => $client, 'email' => strtolower($client) . '@exemple.mg',
        'a' => ARRIVEE, 'd' => DEPART, 'jour' => JOUR,
    ]);
}

/** Nombre de réservations CONFIRMEE de Baobab qui chevauchent le 1er → 5 mai. */
function nbReservations(PDO $db): int
{
    $stmt = $db->prepare(
        "SELECT COUNT(*) FROM reservation
          WHERE id_bungalow = :b AND statut = 'CONFIRMEE' AND arrivee < :d AND :a < depart"
    );
    $stmt->execute(['b' => BUNGALOW, 'a' => ARRIVEE, 'd' => DEPART]);
    return (int) $stmt->fetchColumn();
}

function demande(string $client): array
{
    return [
        'id_bungalow' => BUNGALOW, 'nom_client' => $client, 'email' => strtolower($client) . '@exemple.mg',
        'arrivee' => ARRIVEE, 'depart' => DEPART, 'adultes' => 2, 'enfants' => 0,
    ];
}

function etape(string $qui, string $texte): void
{
    printf("  %-9s %s\n", $qui, $texte);
}

$libre = fn (PDO $db) => ReservationModel::estLibre($db, BUNGALOW, ARRIVEE, DEPART) ? 'libre' : 'occupé';

// ---------------------------------------------------------------------------
echo "\n(a) SANS VERROU : vérifier, puis insérer\n";
echo str_repeat('-', 60), "\n";
baseNeuve();
$client1 = connexion();
$client2 = connexion();

etape('Client 1', 'vérifie Baobab 1er → 5 mai : ' . $libre($client1));
etape('Client 2', 'vérifie Baobab 1er → 5 mai : ' . $libre($client2) . '   (le client 1 n\'a encore rien inséré)');
insererSansVerrou($client1, 'Rakoto');
etape('Client 1', 'insère sa réservation');
insererSansVerrou($client2, 'Rasoa');
etape('Client 2', 'insère sa réservation');

$n = nbReservations($client1);
echo "  → Réservations de Baobab sur ces dates : $n";
echo $n > 1 ? "   DOUBLE RÉSERVATION\n" : "\n";

// ---------------------------------------------------------------------------
echo "\n(b) AVEC Reservation::reserver (BEGIN IMMEDIATE)\n";
echo str_repeat('-', 60), "\n";
baseNeuve();
$client1 = connexion();
$client2 = connexion();

// Le client 1 est EN COURS de réservation : verrou pris, vérification et insertion faites, pas encore de COMMIT.
// (on déroule à la main les étapes de Reservation::reserver pour pouvoir s'arrêter au milieu)
$client1->exec('BEGIN IMMEDIATE');
etape('Client 1', 'BEGIN IMMEDIATE : verrou d\'écriture pris');
etape('Client 1', 'vérifie : ' . $libre($client1));
insererSansVerrou($client1, 'Rakoto');
etape('Client 1', 'insère sa réservation (pas encore de COMMIT)');

// Le client 2 appelle la méthode protégée pendant ce temps.
try {
    Reservation::reserver($client2, demande('Rasoa'), JOUR);
    etape('Client 2', 'réservation acceptée   ← ne devrait pas arriver');
} catch (PDOException $e) {
    etape('Client 2', 'Reservation::reserver → REFUSÉE tant que le client 1 est en cours');
    etape('', '(SQLite : « ' . $e->getMessage() . ' »)');
}

$client1->exec('COMMIT');
etape('Client 1', 'COMMIT : verrou libéré');

// Le client 2 réessaie : le verrou est libre, mais sa vérification voit maintenant la réservation du client 1.
$resultat = Reservation::reserver($client2, demande('Rasoa'), JOUR);
if (isset($resultat['erreurs'])) {
    etape('Client 2', 'réessaie → REFUSÉE : ' . implode(' ; ', $resultat['erreurs']));
} else {
    etape('Client 2', "réessaie → acceptée (n° {$resultat['id']})   ← ne devrait pas arriver");
}

$n = nbReservations($client1);
echo "  → Réservations de Baobab sur ces dates : $n";
echo $n === 1 ? "   une seule, pas de doublon\n\n" : "   DOUBLE RÉSERVATION\n\n";

$client1 = $client2 = null;
unlink(FICHIER);
