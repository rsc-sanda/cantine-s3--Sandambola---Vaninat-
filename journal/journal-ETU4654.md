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
| 18dec | T3 : R3 et R4 (délai et disponibilité) | 08af088 | N1-15 à N1-24 | Relu par Sanda (A) : R3 et R4 n'étaient pas appelées dans la route, corrigé |
| 18dec | T5 : R5, R6, R7 (calcul du montant) | e0544be | N2-01 à N2-09 | Relu par Sanda (A) : ordre base, majoration, remise, arrondi correct |
| 18dec | T7 : test du code de Sanda (R8) | à compléter après le commit | N2-10 à N2-19 | Relu par moi : remboursements corrects (100 %, 50 %, 0 %) |
| 18dec | T8 : journaux, étiquette `niveau-2` | à compléter après le commit | N1-01 à N1-24 et N2-01 à N2-19 | Dépôt en ligne vérifié avec Sanda |



## Difficultés rencontrées

- **Push refusé.** Tout ce deroule normalement
- **Réservations annulées dans R4.** Ma requête additionnait toutes les lignes. Il fallait ajouter `statut = 'confirmee'`. Le cas N1-22 (80 + 40 = 120) l'a montré.
- **Appel de R3 et R4.** La route n'appelait pas `Disponibilite::delai` et `Disponibilite::disponibilite`, et `Validation::dates` appelait une méthode qui n'existe pas (`verifier`). Les scripts de test ont montré 12 cas en échec sur 24. Corrigé : 24 cas sur 24.
- **Arrondi.** J'avais fait un arrondi vers le bas : 4 950 Ar devenait 4 900 Ar au lieu de 5 000 Ar (cas N2-05).

## Apprentissages

J'ai compris l'ordre de calcul : base, majoration, remise, puis arrondi. Si on arrondit avant la remise, le montant final change. J'ai aussi compris que le travail en binôme sert surtout à tester le code de l'autre : mes erreurs, c'est Tahina qui les a trouvées.
