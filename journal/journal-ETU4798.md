# Journal de travail : ETU<4798>

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RANAIVOARISOA Sandambola Christian
- **Numéro d'étudiant** : ETU004798
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/rsc-sanda/cantine-s3--Sandambola---Vaninat-
- **Binôme** : RAMAROLAHINIRINA Emma Vaninat Julien

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date  | Tâche   | Hash du commit | Jeux d'essai vérifiés (numéros)     | Relecture croisée (qui a relu, remarque)    |
| ----- | ------- | -------------- | ----------------------------------- | ------------------------------------------- |
| 18dec | Etape 0 | 4f75d46        | GIT operationell                    | nice                                        |
| 18dec | T1      | b17c49         | NOTIF du message enregister apparus | Bien ajouter et enregister pour le register |
| 18dec | T2      | c5a23ed        | N1-01 à N1-14                       | Relu par Vaninat (B) : R1 et R2 corrects    |
| 18dec | T4      | 934e30b        | N1-01 à N1-24                       | Test du code de Vaninat (R3, R4) : ok       |
| 18dec | T6      | à compléter après le commit | N2-10 à N2-19                       | Relu par Vaninat (B) : R8 correct           |
| 18dec | T7      | à compléter après le commit | N2-01 à N2-09                       | Test du code de Vaninat (R5, R6, R7) : ok   |
| 18dec | T8      | à compléter après le commit | N1-01 à N1-24, N2-01 à N2-19        | Dépôt en ligne vérifié avec Vaninat         |

## Difficultés rencontrées

- **Cas acceptés qui faussent les suivants.** Chaque cas accepté ajoute une ligne en base. Solution : relancer `php bin/init-db.php` avant chaque cas.
- **R8 : calcul de l'écart.** Il faut garder le signe (`%r%a`) pour refuser une réservation déjà commencée.

## Apprentissages

J'ai compris comment une route Flight lit un formulaire et comment une requête préparée évite d'écrire les variables dans le SQL. Une erreur à ne plus faire : déclarer une tâche finie sans rejouer tous les jeux d'essai.
