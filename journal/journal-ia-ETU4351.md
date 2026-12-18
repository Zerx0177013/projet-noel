# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTONDRANONY Noah Mbolarivomanana
**Numéro étudiant :** ETU43510
**Binôme avec :** ANDRIAMIHAJANIAINA Rohan Johnson  (ETU3918)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h52|claude code| ou dans le projet le tableau a faire a la main est demander| Gardé| creation du fichier tableau.md| |`5617431` |
| 2 |12h18 |claude code  |correction de la requete SQL |Gardé||jeu de donnees dans la base plus unti test de claude  | `76d2983`|
| 3 | 13h30 | Claude Code (Claude Opus 5.5) | Comment commencer R8, puis remplacer les valeurs écrites en dur par des constantes | Modifiée | J'ai écrit moi-même `pourcentageDuree` et `montantRemise` à partir du squelette proposé. L'IA a remplacé les nombres par des constantes (`const` plutôt que `static`, pour rester compatible PHP 8.1) | Cas limites 6, 7, 13, 14 nuits ; montants B, G, F du TP, plus D et D2 pour la fidélité : 13 tests sur 13 | `b552369` |
| 4 | 14h11 | Claude Code (Claude Opus 5.5) | Relecture de mes méthodes R9 (`nbSejoursTermines`, `pourcentageFidelite`) et passage des valeurs en constantes | Modifiée | J'ai écrit la première version. L'IA a corrigé 8 erreurs : `use PDO` manquant, `$this` dans une méthode statique, chaîne SQL coupée, `execute` sans tableau, `execute` au lieu de `fetchColumn`, nom de variable, logique haute saison inversée, `return` final manquant | Comptage sur les données de démonstration (Faly, Rakoto, Rasoa, inconnu, majuscules/espaces, jour du départ, séjour annulé) et pourcentages 0/5/8 avec et sans haute saison : 20 tests sur 20 avec R8 | `ad8789b` |
| 5 | 14h28 | Claude Code (Claude Opus 5.5) | Relier les fonctions de tarification de Rohan (`Tarif::prixNuit`, `Tarif::coefSaison`) à mes remises R8 et R9 | Gardée | Aucune : l'IA a écrit `detailNuits`, `sousTotal`, `aUneNuitHauteSaison` et `pourcentages`, qui appellent mes fonctions sans les changer. J'ai relu et compris l'enchaînement des appels | Exemples A à H du TP : 9 sur 9 (nuits, sous-total, pourcentages) ; trois cas de haute saison | `3055307` |
| 6 | 14h51 | Claude Code (Claude Opus 5.5) | Comment commencer R10, puis corriger ma fonction `choisirRemise` qui ne compilait pas (erreur `documentSymbol` dans VS Code) | Modifiée | J'ai écrit la première version d'après le squelette. L'IA a corrigé : `=` au lieu de `===`, virgules et `;` manquants, guillemets autour de `$type`, faute `pourcentafe`, appel inutile de `pourcentageDuree`/`pourcentageFidelite` sur des pourcentages, cas « durée » et montant manquants ; ajout des constantes de type et suppression d'un commentaire en double | `php -l` sans erreur ; exemples A à G du TP et cas d'égalité 10/10 : 9 sur 9 | `e436cfd` |
| 7 | 15h01 | Claude Code (Claude Opus 5.5) | Explication de R11 puis écriture de la fonction de taxe de séjour ; question sur la façon dont les fonctions « savent » de quel client on parle | Gardée | Aucune : l'IA a écrit la classe `Taxe` (constantes et `min`). J'ai compris que les fonctions ne connaissent pas le client : c'est la fonction appelante qui leur passe les valeurs (courriel → nombre de séjours → pourcentage) | Exemples A à H du TP et cas limites 6, 7, 8 nuits : 11 sur 11 | `a905e63` |
| 8 | 15h18 | Claude Code (Claude Opus 5.5) | Explication de R12 (l'IA a dû simplifier : je n'avais pas compris « millier supérieur »), test de ma fonction, puis correction de l'arrondi | Modifiée | J'ai écrit `acompte` d'après le squelette simplifié (logique des 7 jours, `min` au net). L'IA a repéré que mon commit `d6de242` divisait deux fois par 100, a remplacé le calcul par une seule division et ajouté les constantes | 14 tests : exemples A à H du TP, Rakoto du niveau 3, 6 / 7 jours, jour même, net 1 000 001, net 500 : 14 sur 14 (1 sur 6 avant correction) | `d6de242` puis `7e3d317` |
| 9 | 15h31 | Claude Code (Claude Opus 5.5) | Faire l'assemblage du devis dans la route et compléter le travail du niveau 2 (NOTES.md, journaux) | Gardée | Aucune sur le code : l'IA a écrit `Devis`, le branchement dans le contrôleur et le refus R7. Elle a aussi complété NOTES.md (répartition, architecture, cas limites 10 à 16). J'ai relu l'ordre de calcul et je sais expliquer chaque appel | Essais A à H et séjour minimal du TP sur la vraie route `/devis` : tous justes ; refus du niveau 1 toujours corrects | `dda1f8f` |
| 10 | 15h53 | Claude Code (Claude Opus 5.5) | Explication de R15 (pourquoi vérifier puis insérer permet une double réservation, rôle de `BEGIN IMMEDIATE`), puis écriture de la réservation sûre et de la route `/reserver` | Gardée | Aucune sur le code : l'IA a écrit la classe `Reservation`, la méthode du contrôleur et la route. J'ai relu le déroulé (verrou, contrôles, devis, `INSERT`, `COMMIT` / `ROLLBACK`) et je sais expliquer pourquoi un simple `BEGIN` ne suffit pas | 15 tests sur une base temporaire (essais du TP, R9, verrou tenu par une 2e connexion, exception pendant l'`INSERT`) et essais dans la vraie page sur une base neuve : tous justes | `076ef20` |
| 11 | 15h58 | Claude Code (Claude Opus 5.5) | Écrire le script `concurrence.php` qui prouve (a) la double réservation sans verrou et (b) le refus avec ma méthode protégée | Gardée | Aucune : l'IA a écrit le script (deux connexions, entrelacement des étapes, délai d'attente de 1 s, base séparée). J'ai relu les deux scénarios et je sais expliquer pourquoi le client 2 est bloqué puis refusé | Exécution de `php concurrence.php` : (a) 2 réservations, (b) 1 seule ; empreinte de `data/bungalows.sqlite` identique avant et après | `5c998bb` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : l'ia ne s'est jamais trompe sur les reponses qu'elles ma donneés
2. Une chose comprise grâce à elle : comment bien utiliser intdicv , et les truc a faire pour que les cas comme 1000001 * 30% devait etre gerer , ou 500Ar * 30%
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R9

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
