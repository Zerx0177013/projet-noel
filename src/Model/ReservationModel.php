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
    public function __construct(private PDO $db) {}

    public static final int $nbrNuitMax = 30;

    private static array $penalites = [
        [14, 28, 0],    // 14 jours ou plus (28 ou plus en haute saison)
        [7,  14, 30],   // 7 à 13 jours (14 à 27)
        [2,  4,  70],   // 2 à 6 jours (4 à 13)
        [0,  0,  100],  // 0 ou 1 jour (0 à 3)
    ];

    private static int $coefHauteSaison = 150;
    public function getPenalitePourcentage(string $dateAnnulation, string $dateArrive): int
    {
        $nbrjour = Dates::ecartJours($dateAnnulation, $dateArrive);

        //seule la nuit d'arrivée compte pour choisir la colonne de seuils
        $hauteSaison = Tarif::coefSaison($dateArrive) === self::$coefHauteSaison;

        foreach (self::$penalites as [$seuilNormal, $seuilHaute, $pourcentage]) {
            $seuil = $hauteSaison ? $seuilHaute : $seuilNormal;
            if ($nbrjour >= $seuil) {
                return $pourcentage;
            }
        }
        return 100;
    }

    private static int $diviseurPourcent = 100;

    // montant de la pénalité en ariary = net × pourcentage / 100, arrondi (0,5 vers le haut). */
    public function getMontantPenalite(int $net, string $dateAnnulation, string $dateArrive): int
    {
        $pourcentage = $this->getPenalitePourcentage($dateAnnulation, $dateArrive);
        // + la moitié du diviseur : arrondi à l'ariary le plus proche, 0,5 vers le haut
        return intdiv(
            $net * $pourcentage + intdiv(self::$diviseurPourcent, 2),
            self::$diviseurPourcent
        );
    }

    public function getRemboursement(int $verse, int $penalite) : int{
        //remboursement = max(0, versé − pénalité)
        return max(0, $verse - $penalite);
    }

    public function getResteDu(int $verse, int $penalite) : int {
        //reste dû = max(0, pénalité − versé)
        return max(0, $penalite - $verse);
    }

    public function annuler(int $idReservation, string $dateAnnulation) : array | string {
        $erreur = $this->flashDate(Dates::lire($dateAnnulation), "d'annulation");
        if ($erreur !== null) {
            return $erreur;
        }

        $stmt = $this->db->prepare("SELECT * FROM reservation WHERE id = :id");
        $stmt->execute(['id' => $idReservation]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($reservation === false) {
            return "Cette réservation n'existe pas.";
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return "Cette réservation est déjà annulée.";
        }
        if ($dateAnnulation >= $reservation['depart']) {
            return "Le séjour est terminé : la réservation ne peut plus être annulée.";
        }

        $verse = (int) $reservation['verse'];
        $penalite = $this->getMontantPenalite((int) $reservation['net'], $dateAnnulation, $reservation['arrivee']);
        $remboursement = $this->getRemboursement($verse, $penalite);
        $resteDu = $this->getResteDu($verse, $penalite);

        $stmt = $this->db->prepare(
            "UPDATE reservation
                SET statut = 'ANNULEE', penalite = :penalite, remboursement = :remboursement, annulee_le = :date
              WHERE id = :id"
        );
        $stmt->execute([
            'penalite'      => $penalite,
            'remboursement' => $remboursement,
            'date'          => $dateAnnulation,
            'id'            => $idReservation,
        ]);

        // le reste dû n'a pas de colonne dans la table : il est seulement renvoyé pour l'affichage
        return [
            'penalite'      => $penalite,
            'remboursement' => $remboursement,
            'reste_du'      => $resteDu,
        ];
    }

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
