# Journal de travail : ETU4654

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAMAROLAHINIRINA Emma Julien Vaninat
- **Numéro d'étudiant** : ETU4654
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/rsc-sanda/cantine-s3--Sandambola---Vaninat-
- **Binôme** : RANAIVOARISOA Sandambola Christian

## Journal des tâches

| Date  | Tâche                                           | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque)                           |
| ----- | ----------------------------------------------- | -------------- | ------------------------------- | ------------------------------------------------------------------ |
| 18dec | Relecture de T1 de Sanda (route de réservation) | b17c49c        | Page d'accueil affichée         | Lecture du premier commit « Projet de départ » en ligne avec Sanda |
| 18dec | relecture                                       | c5a23ed        | Validation du T2                | verification dans le base du doner                                 |
|       |                                                 |                |                                 |                                                                    |



## Difficultés rencontrées

- **Push refusé.** Tout ce deroule normalement
- **Réservations annulées dans R4.** Ma requête additionnait toutes les lignes. Il fallait ajouter `statut = 'confirmee'`. Le cas N1-22 (80 + 40 = 120) l'a montré.
- **Arrondi.** J'avais fait un arrondi vers le bas : 4 950 Ar devenait 4 900 Ar au lieu de 5 000 Ar (cas N2-05).

## Apprentissages

J'ai compris l'ordre de calcul : base, majoration, remise, puis arrondi. Si on arrondit avant la remise, le montant final change. J'ai aussi compris que le travail en binôme sert surtout à tester le code de l'autre : mes erreurs, c'est Tahina qui les a trouvées.
