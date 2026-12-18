# Journal de bord individuel

**Nom et prénom :** RAKOTONDRANONY Noah Mbolarivomanana
**Numéro étudiant :** ETU4351
**Binôme avec :** ANDRIAMIHAJANIAINA Rohan Johnson  (ETU3918)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 12h18 | 1 | Contrôle de disponibilité (R2) : réservations CONFIRMEE et fermetures, une requête SQL, paramètre `$ignorer` | `76d2983` | Ylang 14→16, 13→15, 12→16 : occupé ; Ylang 16→18 : libre ; Vanille 2→4 mars : occupé (fermeture) ; Vanille 27 fév→1er mars et 8→10 mars : libre | Fermetures oubliées au premier essai, puis `OR` au lieu de `AND` : corrigés. Pas encore branché sur `POST /devis` |
| 2 | 18/12 13h43 | 2 | Remise de longue durée (R8) : pourcentage selon le nombre de nuits, montant arrondi en entiers, valeurs dans des constantes | `b552369` | 6 nuits : 0 % ; 7 : 10 % ; 13 : 10 % ; 14 : 15 % ; B : 133 200 ; G : 260 000 ; F : 555 000 | Palier 14 testé avant 7, sinon 14 nuits donnait 10 %. `montantRemise` resservira pour R9 et R10 (D : 74 880, D2 : 46 800 vérifiés) |
| 3 | 18/12 14h11 | 2 | Remise de fidélité (R9) : comptage SQL des séjours terminés (courriel normalisé, CONFIRMEE, départ ≤ date du jour), pourcentage 0/5/8 écarté en haute saison | `ad8789b` | Date du jour 2026-12-18 : Faly 5, Rakoto 2, Rasoa 0, inconnu 0, `  FALY@Exemple.mg ` 5 ; Rakoto au 2027-01-14 : 3 ; séjour annulé non compté ; fidélité(5, haute saison) = 0 | Logique haute saison inversée et chaîne SQL mal fermée au premier essai, corrigés. Le booléen haute saison viendra de R5 (Rohan) |
| 4 | 18/12 14h28 | 2 | Lien entre la tarification de Rohan (R5, R6) et mes remises (R8, R9) : détail nuit par nuit, sous-total, haute saison, les deux pourcentages | `3055307` | Exemples A à H du TP : nombre de nuits, sous-total, % durée et % fidélité justes (9 sur 9) ; haute saison : 13→18 juillet oui, 8→13 février non, 14→15 juillet non | Mes fonctions R8 et R9 réutilisées sans modification. Le coefficient 150 est recopié dans `Remise` car celui de `Tarif` est privé : à voir avec Rohan. Choix de la plus forte remise : R10 |
| 5 | 18/12 14h51 | 2 | Choix de la remise (R10) : la plus forte des deux, longue durée en cas d'égalité, montant arrondi ; type affiché en constante | `e436cfd` | A, E : aucune ; B, G : longue durée 10 % (133 200, 260 000) ; C : longue durée 10 %, fidélité 8 % écartée ; D : fidélité 8 % (74 880) ; D2 : fidélité 5 % (46 800) ; F : longue durée 15 % (555 000) ; égalité 10/10 : longue durée | Premier essai avec `=` au lieu de `===` et pourcentages recalculés inutilement. Avec les valeurs du TP, l'égalité n'arrive qu'à 0 % : la règle est testée avec un cas fictif 10/10 |
| 6 | 18/12 15h01 | 2 | Taxe de séjour (R11) : 2 000 Ar par adulte et par nuit, 7 premières nuits au plus, enfants exonérés ; classe `Taxe` séparée des remises | `a905e63` | A : 12 000 ; B : 28 000 ; D (3 adultes + 1 enfant) : 30 000 ; E : 20 000 ; F (14 nuits) : 28 000 ; G : 28 000 ; H (2 adultes + 2 enfants) : 24 000 ; 6, 7, 8 nuits : 24 000, 28 000, 28 000 | Plafond avec `min(nuits, 7)`. La taxe n'est jamais remisée : elle s'ajoute au net pour le total et n'entre pas dans l'acompte (R12) |
| 7 | 18/12 15h15 | 2 | Acompte (R12), premier essai : classe `Acompte`, net entier si arrivée dans moins de 7 jours, sinon 30 % du net arrondi au millier supérieur, plafonné au net | `d6de242` | G (3 jours) : 2 340 000 juste ; A : 2 000 au lieu de 184 000 → **faux** | Bogue : division par 100 faite deux fois (30 % calculé, puis formule ÷ 100 000 appliquée dessus). Ce commit contient aussi le reformatage automatique de `ReservationModel.php` (fichier de Rohan) par l'éditeur |
| 8 | 18/12 15h18 | 2 | Acompte (R12), correction : une seule division `net × 30 ÷ 100 000` arrondie vers le haut ; valeurs en constantes | `7e3d317` | A : 184 000 ; B/C : 360 000 ; D : 259 000 ; D2 : 267 000 ; E : 405 000 ; F : 944 000 ; G : 2 340 000 ; H : 519 000 ; Rakoto (niveau 3) : 137 000 ; 7 jours : 30 %, 6 jours et jour même : net entier ; net 1 000 001 : 301 000 ; net 500 : 500 (14 sur 14) | Arrondi au millier **supérieur** ≠ arrondi à l'ariary le plus proche des remises. Les nets du TP finissent tous par 0 : le cas 1 000 001 révèle la troncature trop tôt |
| 9 | 18/12 15h31 | 2 | Assemblage du devis : classe `Devis` (ordre de calcul du TP, mise en forme des lignes), route `POST /devis` qui affiche le devis et le détail nuit par nuit, refus du séjour minimal (R7) avec R2 | `dda1f8f` | Dans la page, date du jour 2026-12-18 : A, B, C, D, D2, E, F, H justes (nuits, sous-total, remise, net, taxe, acompte) ; G avec 2027-02-26 : acompte = net ; séjour minimal : 24 → 27 déc. refus 5 nuits, 14 → 16 juil. refus 3 nuits, 20 → 23 déc. accepté ; refus du niveau 1 inchangés | Le nombre de nuits est passé en texte, sinon la page l'affiche « 3 Ar ». R7 ajouté dans `validerReservation` (fichier de Rohan) : prévenu. Le bouton « Réserver » mène à `POST /reserver`, prévu au niveau 3 |
| 10 | 18/12 15h53 | 3 | Réservation sûre (R15) : classe `Reservation`, contrôles + devis + `INSERT` dans une transaction `BEGIN IMMEDIATE`, `COMMIT` ou `ROLLBACK` dans tous les cas ; route `POST /reserver` | `076ef20` | Base neuve, date du jour 2026-12-18 : Vanille 10 → 15 août 2027 enregistrée (net 1 458 000, taxe 20 000, versé 438 000) ; même séjour une 2e fois : refusé (occupé) ; annulée au 2027-07-13 puis recréée : acceptée ; R9 : réservation future ou annulée non comptée ; verrou tenu par une autre connexion : réservation bloquée puis acceptée après libération ; exception pendant l'`INSERT` : `ROLLBACK`, aucun verrou restant | `beginTransaction()` de PDO lance un simple `BEGIN` : remplacé par `exec('BEGIN IMMEDIATE')`. Les contrôles utilisent la même connexion que la transaction. Ajout d'un refus si le nom ou le courriel est vide. Reste : `concurrence.php` |
| 11 | 18/12 15h58 | 3 | Preuve de concurrence (R15) : script `concurrence.php`, deux connexions SQLite sur le même fichier ; (a) vérifier puis insérer sans verrou, (b) `Reservation::reserver` pendant qu'un autre client tient le verrou | `5c998bb` | `php concurrence.php` : (a) 2 réservations de Baobab sur le 1er → 5 mai 2027 (double réservation) ; (b) client 2 refusé (« database is locked ») tant que le client 1 n'a pas fait `COMMIT`, puis refusé car occupé : 1 seule réservation ; la base de l'application `data/bungalows.sqlite` n'est pas modifiée | Un seul script ne peut pas lancer deux clients au même instant : il entrelace leurs étapes dans l'ordre du pire cas. Délai d'attente du verrou réduit à 1 s (`PDO::ATTR_TIMEOUT`, 60 s par défaut). Base séparée `data/concurrence.sqlite`, recréée puis supprimée |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `0d52995` (état final de la validation de Rohan, R1, R3, R4 : `validerDates`, `checkCapacite`, `checkSejour`, `validerReservation` dans `src/Model/ReservationModel.php`) |qlq fonction mon paru flou au debut | |
| 2 | `e9f287a` (`src/Tarif.php` de Rohan, R5 à R7 : `coefSaison`, `coefWeekEnd`, `prixNuit`, `sejourMinimal`) |j'ai tous compris , la communication etai bien faite | |
| 3 | `7b1a9f8` (annulation de Rohan, R13, R14 : `getPenalitePourcentage`, `getMontantPenalite`, `getRemboursement`, `getResteDu`, `annuler` dans `ReservationModel.php`, route `POST /annuler/@id`) | la fonction annule a qlq syntaxe que je ne comprends pas mais j'ai compris le but de celle ci | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
