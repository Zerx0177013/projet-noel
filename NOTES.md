# Notes du binôme

**Binôme :** Rohan Johnson ANDRIAMIHAJANIAINA (A, ETU3918) et Noah Mbolarivomanana RAKOTONDRANONY (B, ETU4351)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A (Rohan) | Personne B (Noah) |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4), route `POST /devis` | Disponibilité (R2) : tableau de chevauchement, requête SQL `estLibre` |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) : classe `Tarif` | Remises, taxe, acompte (R8 à R12) : classes `Remise`, `Taxe`, `Acompte` ; assemblage du devis (`Devis`) et branchement de R7 dans les refus |
| 3 | Annulation (R13, R14) — *à faire* | Réservation sûre (R9, R15) — *à faire* |

## Architecture choisie

Découpage modèle / contrôleur, espace de noms `Bungalows` (chargé par Composer).

- `src/Base.php` : ouvre la connexion SQLite et crée la base à partir de `schema.sql` et `seed.sql` (fourni).
- `src/Dates.php` : outils de dates (lecture stricte `AAAA-MM-JJ`, écart en jours, liste des nuits) (fourni).
- `src/Model/BungalowModel.php` : accès à la table `bungalow` (`findById`).
- `src/Model/ReservationModel.php` : règles du niveau 1 : `validerDates` (R1), `checkCapacite` (R3), `checkSejour` (R4), `estLibre` (R2, une seule requête qui compte les conflits dans les réservations `CONFIRMEE` et les fermetures, avec un paramètre `$ignorer`), et `validerReservation` qui les enchaîne dans l'ordre de la procédure.
- `src/Tarif.php` (niveau 2, Rohan) : coefficient de saison de chaque nuit (R5), majoration du week-end et prix d'une nuit arrondi en entiers (R6), séjour minimal (R7).
- `src/Model/Remise.php` (niveau 2, Noah) : remise de longue durée (R8), nombre de séjours terminés en base et remise de fidélité (R9), choix de la plus forte remise (R10), arrondi du montant ; plus les méthodes de liaison avec `Tarif` (`detailNuits`, `sousTotal`, `aUneNuitHauteSaison`, `pourcentages`).
- `src/Model/Taxe.php` (niveau 2, Noah) : taxe de séjour (R11), séparée des remises car elle n'est jamais remisée.
- `src/Model/Acompte.php` (niveau 2, Noah) : acompte (R12), arrondi au millier supérieur en une seule division entière.
- `src/Model/Devis.php` (niveau 2) : enchaîne les règles dans l'ordre du TP (nuits → sous-total → remise → net → taxe → total → acompte) et met le résultat au format de la page. Réutilisable par `POST /reserver` au niveau 3.
- Principe commun : chaque règle est une petite fonction qui reçoit ses données en paramètres (nombre de nuits, pourcentages, net, date du jour, connexion `PDO`) et ne lit ni le formulaire ni `date()`. C'est `Devis` qui fait circuler les valeurs de l'une à l'autre ; on peut ainsi tester chaque règle seule.
- `src/Model/FermetureModel.php` : accès à la table `fermeture` (vide pour l'instant, la fermeture est lue dans `estLibre`).
- `src/Controller/ReservationController.php` : lit le formulaire, appelle `validerReservation` (niveau 1, puis R7 et R2 seulement si la demande est valide) ; sans refus, lit le prix du bungalow, appelle `Devis` et transmet les lignes du devis et le détail nuit par nuit à la page (`POST /devis`).
- `src/Controller/BungalowController.php`, `src/Controller/FermetureController.php` : vides pour l'instant.
- `public/index.php` : routes courtes, qui appellent seulement le contrôleur.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour du départ d'un autre séjour (Ylang 16 → 18 janvier 2027, après Rasoa 14 → 16) | Pas de chevauchement : comparaisons strictes `arrivee < :depart AND :arrivee < depart` | Test sur l'interface : accepté. Ylang 14 → 16 et 13 → 15 : refusés |
| 2 | R2 | Fermeture Vanille du 1er au 8 mars 2027 (fin exclue) | La fermeture est traitée avec les mêmes bornes qu'une réservation, dans la même requête | Vanille 2 → 4 mars : refusé ; 27 février → 1er mars et 8 → 10 mars : acceptés |
| 3 | R1 | Date inexistante (`2027-02-30`) ou mal formée (`2027-2-5`) | Refus « date non valide », seul refus affiché (les autres contrôles ne sont pas faits) | Test sur l'interface : le champ date bloque la saisie. Refus du serveur vérifié par une requête hors formulaire : refus seul |
| 4 | R1 | Arrivée égale au départ (Vanille 10 → 10 février 2027) | Refus : le départ doit être strictement après l'arrivée | Test sur l'interface : refusé, « La date de départ doit être après la date d'arrivée » (message d'abord inversé, corrigé) |
| 5 | R3 | Nombre impair d'enfants (Vanille 2 adultes / 5 enfants) | Arrondi supérieur en entiers : `intdiv(enfants + 1, 2)`, soit 3 places | 2 / 4 : accepté (4 places) ; 2 / 5 : refusé (5 places pour 4) ; Ylang 2 / 1 : refusé |
| 6 | R4 | Exactement 31 nuits (Vanille 10 février → 13 mars 2027) | Refus au-delà de 30 nuits, avec le nombre de nuits demandé dans le message | Test sur l'interface : « 31 demandées », refusé |
| 7 | §2.4 | Numéro de bungalow inexistant (`id_bungalow=9`) | Refus « Ce bungalow n'existe pas » | Test sur l'interface : la liste ne propose que les 3 bungalows. Refus du serveur vérifié par une requête hors formulaire |
| 8 | §2.4 | Refus cumulés : Ylang, 0 adulte, 5 enfants, 31 nuits | Les refus durée, adulte et capacité s'affichent ensemble : `checkSejour` renvoie une liste d'erreurs | Test sur l'interface : les trois refus s'affichent (au départ seul celui de capacité, à cause d'un `else if`, corrigé) |
| 9 | R4 | Nombre d'adultes négatif (`adultes=-1`) | Refus de toute valeur inférieure à 1 (`< 1` au lieu de `== 0`) | Test sur l'interface : le champ (min = 0) bloque la saisie. Requête hors formulaire : « Il faut au moins un adulte » |
| 10 | R8 | Bornes des paliers : 6, 7, 13 et 14 nuits | « À partir de » = `>=` ; le palier de 14 nuits est testé avant celui de 7, sinon 14 nuits donnerait 10 % | Test de la fonction : 0 %, 10 %, 10 %, 15 % ; exemples B (7 nuits) et F (14 nuits) justes dans la page |
| 11 | R9 | Séjour dont le départ est exactement la date du jour (Rakoto, départ 14 janvier 2027) | Compté comme terminé : `depart <= :jour` ; courriel comparé avec `LOWER(TRIM(...))` des deux côtés | Rakoto : 2 séjours au 2026-12-18, 3 au 2027-01-14, 2 au 2027-01-13 ; `  FALY@Exemple.mg ` : 5 ; un séjour annulé n'est pas compté |
| 12 | R10 | Égalité de pourcentage entre durée et fidélité | La longue durée est retenue : la fidélité n'est choisie que si elle est **strictement** plus forte (`>`) | Avec les valeurs du TP, l'égalité n'arrive qu'à 0 % ; vérifiée par un test fictif 10 % / 10 % → longue durée. Exemple C : durée 10 % retenue, fidélité 8 % écartée |
| 13 | R11 | Séjour de plus de 7 nuits ; enfants présents | `min(nuits, 7)` nuits taxées ; seuls les adultes comptent | F (14 nuits) : 28 000 ; 6 / 7 / 8 nuits : 24 000 / 28 000 / 28 000 ; D (3 adultes + 1 enfant) : 30 000 |
| 14 | R12 | Arrivée dans exactement 7 jours, puis 6 jours | 7 jours : 30 % ; moins de 7 (`< 7`) : net entier | G (arrivée 1er mars 2027) : date du jour 2027-02-22 → 702 000 ; 2027-02-23 → 2 340 000 ; 2027-02-26 (exemple G) → 2 340 000 |
| 15 | R12 | Net qui ne finit pas par 0 (1 000 001), net très petit (500) | Une seule division entière `intdiv(net × 30 + 99 999, 100 000) × 1 000` pour ne pas tronquer avant l'arrondi ; `min(acompte, net)` | 1 000 001 → 301 000 (300 000 avec deux divisions) ; 500 → 500 au lieu de 1 000 |
| 16 | R7 | Nuit du 1er janvier, nuit du 15 juillet | 5 nuits si une nuit est entre le 24 décembre et le 1er janvier ; sinon 3 si une nuit vaut 150 ; refus contrôlé seulement si la demande est valide, en même temps que R2 | Page : Vanille 24 → 27 décembre 2027 refusé (5 nuits) ; 14 → 16 juillet 2027 refusé (3 nuits) ; 20 → 23 décembre 2027 accepté |

## Table de décision de l'annulation

`j` = nombre de jours entre la date d'annulation et l'arrivée (négatif si l'arrivée est dépassée). Saison déterminée par la **seule nuit d'arrivée** (R14). Pénalité en pourcentage du net.

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| j ≥ 28 | 0 % | 0 % |
| 14 ≤ j ≤ 27 | 0 % | 30 % |
| 7 ≤ j ≤ 13 | 30 % | 70 % |
| 4 ≤ j ≤ 6 | 70 % | 70 % |
| 2 ≤ j ≤ 3 | 70 % | 100 % |
| 0 ≤ j ≤ 1 | 100 % | 100 % |
| j < 0 (arrivée dépassée) | 100 % | 100 % |

Ensuite : `pénalité = intdiv(net × % + 50, 100)`, `remboursement = max(0, versé − pénalité)`, `reste dû = max(0, pénalité − versé)`.
Refus avant tout calcul : réservation inconnue, déjà `ANNULEE`, ou date d'annulation ≥ départ.

Cas de test tirés de la table (énoncé) : hors haute saison j = 14, 7, 5 ; haute saison j = 28, 13, 4, 3.

## Réponses aux questions

1. **Condition de chevauchement.** Deux périodes [a1, d1[ et [a2, d2[ se chevauchent si et seulement si `a1 < d2 ET a2 < d1`. Les comparaisons sont strictes, parce que le jour du départ n'est pas une nuit : 10 → 14 et 14 → 16 donnent `14 < 14` faux, donc pas de chevauchement. Les trois autres cas du tableau (`tableau.md`) donnent « oui ».

2. **Arrivée le jour d'un départ.** Le jour du départ n'est pas une nuit : le premier client libère le bungalow le matin, le suivant arrive l'après-midi. Exemple : Rakoto quitte Ylang le 14 janvier à 10 h, Rasoa s'y installe le 14 à 14 h après le ménage. Refuser ce cas ferait perdre une nuit vendable à chaque rotation.

3. **« Non cumulable » et « non applicable ».** En C, le client a droit aux deux remises (10 % de durée, 8 % de fidélité) : R10 interdit de les additionner, on garde seulement la plus forte (10 %). La fidélité existe, mais elle est écartée. En E, une nuit est en haute saison : R9 dit que la fidélité ne s'applique pas du tout. Elle n'entre même pas dans la comparaison, et comme il n'y a pas de remise de durée (5 nuits), il ne reste aucune remise.

4. **Taxe de F.** La taxe ne compte que les **7 premières nuits** (R11) : 2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar, même pour 14 nuits. Les 7 nuits suivantes ne sont pas taxées.

5. **14 et 15 juillet 2027.** R14 ne regarde que la nuit d'arrivée. Le 14 juillet est en saison moyenne : 13 jours tombent dans la tranche 7 à 13, donc 30 %. Le 15 juillet est en haute saison, les seuils sont doublés : 13 jours tombent dans la tranche 4 à 13, donc 70 %. Un jour d'écart sur l'arrivée change de colonne dans la table.

6. **Pourquoi pas `DELETE`.** La gérante perdrait la trace de l'argent et de l'historique : (a) la pénalité et le remboursement calculés, ainsi que l'acompte versé, dont elle a besoin pour sa comptabilité et en cas de litige ; (b) la date d'annulation et l'existence même de la réservation, utiles pour ses statistiques (taux d'annulation) et pour vérifier le client. Le passage en `ANNULEE` garde tout cela, et la ligne ne bloque plus le bungalow puisque seules les `CONFIRMEE` comptent.

7. **Double réservation.**
   ```
   Client 1                          Client 2
   SELECT conflits → 0 (libre)
                                     SELECT conflits → 0 (libre)
   INSERT réservation
                                     INSERT réservation   ← doublon
   ```
   Sans verrou, la vérification et l'insertion ne sont pas atomiques : les deux clients lisent l'état avant l'écriture de l'autre. `BEGIN IMMEDIATE` prend le verrou d'écriture de SQLite **dès le début** de la transaction, avant le `SELECT`. Le client 2 ne peut pas commencer sa propre transaction tant que le client 1 n'a pas fait `COMMIT` ou `ROLLBACK`. Il attend (ou reçoit « base occupée »), puis sa vérification voit la réservation du client 1 et refuse. Un simple `BEGIN` ne suffit pas : il ne verrouille qu'à la première écriture, donc après les deux lectures.

## Bogue le plus instructif

- **Symptôme :** la disponibilité acceptait Vanille du 2 au 4 mars 2027 alors que le bungalow est fermé pour travaux, puis, après une première correction, elle refusait des séjours sans rapport avec la fermeture.
- **Cause 1 :** la requête ne comptait que la table `reservation`, la table `fermeture` était oubliée.
- **Cause 2 :** en ajoutant les fermetures, la condition avait été écrite `debut < :depart OR :arrivee < fin`, qui est vraie pour presque toute période.
- **Correction :** une requête qui additionne les conflits des deux tables, avec `AND` entre les deux comparaisons strictes (commit `76d2983`).
- **Leçon :** tester d'abord les cas aux bornes (27 février → 1er mars, 8 → 10 mars), pas seulement le cas qui doit être refusé.
