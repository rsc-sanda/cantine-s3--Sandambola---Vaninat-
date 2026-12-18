# Journal de travail : ETU<4654>

- **Nom et prénom** : RAMAROLAHINIRINA Emma Vaninat Julien
- **Numéro d'étudiant** : ETU4654
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/rsc-sanda/cantine-s3--Sandambola---Vaninat-
- **Binôme** : RANAIVOARISOA Sandambola Christian

## Journal des tâches

| Date       | Tâche                                                                                                                                      | Hash du commit                  | Jeux d'essai vérifiés (numéros)                                  | Relecture croisée (qui a relu, remarque)                                                     |
| ---------- | ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------- | ---------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| 2026-12-18 | Relecture de T1 (route POST /reserver) et T2 (R1, R2) de A                                                                                 | (aucun commit, relecture seule) | N1-01 à N1-15                                                    | Relu par B : code correct, requêtes préparées, aucune lecture de l'horloge. Rien à corriger. |
| 2026-12-18 | T3 : R3 (délai) et R4 (disponibilité) dans `src/Disponibilite.php`, appelés depuis la fin de `Validation::dates()` (index.php non modifié) | (à compléter après commit)      | N1-15 à N1-24, puis N1-01 à N1-14 sans régression                | À relire par A : une ligne modifiée dans `Validation.php` (son fichier T2)                   |
| 2026-12-18 | T5 : R5, R6, R7 dans `src/Tarif.php`, enregistrement du montant et message dans `public/index.php`                                         | (à compléter après commit)      | N2-01 à N2-09                                                    | À relire par A                                                                               |
| 2026-12-18 | B1 (bonus) : pas de chevauchement pour un même client, méthode `Disponibilite::chevauchement()` appelée après R4                           | (à compléter après commit)      | B1-01 à B1-04, puis N1-01 à N1-24, N2-01 à N2-19 sans régression | À relire par A                                                                               |
| 2026-12-18 | T8 : journaux à jour, étiquettes `niveau-1` et `niveau-2`, vérification du dépôt en ligne                                                  | (à compléter)                   | tous les jeux d'essai N1, N2 et B1 repassés une dernière fois    | À faire ensemble avec A                                                                      |

Remarque : T6 (annulation R8) est la tâche de A. Je l'ai relue : N2-10 à N2-19 vérifiés.

## Difficultés rencontrées

Appeler R3 et R4 sans modifier `index.php` : la solution a été de renvoyer `Disponibilite::verifier()` à la fin de `Validation::dates()`, qui lit la date du jour et les couverts dans le formulaire. Pour B1, `mb_strtolower` n'existe pas si l'extension mbstring est absente : la comparaison des noms retombe alors sur `strtolower`. Pour T5, il a fallu modifier `index.php` (montant dans le INSERT et message), car le `0` y était écrit en dur.

## Apprentissages

Le calcul se fait toujours dans l'ordre base, majoration, remise, arrondi, avec `intdiv` et sans nombre à virgule. Une réservation annulée doit être exclue de la somme des couverts par `statut = 'confirmee'`.
