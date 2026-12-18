# Journal de bord individuel

**Nom et prénom :** ANDRIAMIHAJANIAINA Rohan Johnson
**Numéro étudiant :** ETU3918
**Binôme avec :** RAKOTONDRANONY Noah Mbolarivomanana (ETU4351)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure           | Niveau | Tâche réalisée                 | Hash du commit | Jeu d'essai vérifié                                                                                                             | Remarque                              |
| --- | ----------------------- | ------ | ------------------------------ | -------------- | ------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------- |
| 0   | *(exemple)* 18/12 10h50 | 1      | Contrôle de capacité (R3)      | `a1b2c3d`      | Vanille 2/5 : refus                                                                                                             | Oubli de l'arrondi supérieur, corrigé |
| 1   | 18/12 12h               | 1      | Disponibilité et validité (R1) | `b84f9c2`      | Jeu de test sur les dates arrive, depart et du jour                                                                             | Pas encore habitué à la structure     |
| 2   | 18/12 12h21             | 1      | Disponibilité et validité (R3) | `622912c`      | en connaissant la capacité, j'ai testé pour 4 personnes . 2 adultes et 4 (ou 3) enfants passent mais 2 adultes et 5 enfants non |                                       |
| 3   | 12h35                   | 1      | Disponibilité et validité (R3) | `4f932a6`      | test de nombre de jours de sejours et si il y a pas d'adulte                                                                    |                                       |
| 4   | 13h                     | 1      | Disponibilité et validité (R3) | `0d52995`      | Tester sur l'interface chaque cas.                                                                                              |                                       |
| 5   | 13h39                   | 2      | Tarification (R5)              | `44ee2ce`      | Pas encore testé                                                                                                                |                                       |
| 6   | 13h53                   | 2      | Tarification (R6)              | `55d4dc8`      | Pas encore testé                                                                                                                |                                       |
| 7   | 14h04                   | 2      | Tarification (R7)              | `e9f287a`      | En attente de la partie de la personne B                                                                                        |                                       |
| 8   | 15h19                   | 3      | R13 et R14                     | `7b1a9f8`      | En attente de la partie de la personne B                                                                                        |                                       |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      | `b552369` |                          | `1cf1a0f`           |
| 2      | `d6de242` |                          | `aa06b5c`           |
| 3      |  `ae73080`         |                          |                     |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash      |
| ------ | ------------- | --------- |
| 1      | `niveau-1`    | `0503937` |
| 2      | `niveau-2`    | `508faee` |
| 3      | `niveau-3`    |  `ae73080`        |
