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

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
