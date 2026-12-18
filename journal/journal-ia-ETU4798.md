# Journal IA : ETU<4798>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RANAIVOARISOA Sandambola Christian
- **Numéro d'étudiant** : ETU004798

## Usages de l'IA: GEMINI

Une ligne par demande.

| N°  | Date  | Outil  | Demande (résumé)                              | Réponse : gardée, modifiée ou rejetée (pourquoi)                                                      | Vérification faite   | Hash du commit |
| --- | ----- | ------ | --------------------------------------------- | ----------------------------------------------------------------------------------------------------- | -------------------- | -------------- |
| 1   | 18dec | Gemini | Comment faire pour la lecture du formulaire?? | la route lit `client` (espaces retirés), `menu`, `couverts`, `date_debut`, `date_fin` et `date_jour`. | verification du POST | b17c49c        |
| 2   | 18dc  | Gemini |                                               | corrige le  requete dusql                                                                             | sql                  | c5a23ed        |
| 3   | 18dec | Claude | Route `POST /reserver` (T1) | gardée : lecture du formulaire et enregistrement avec montant 0 | test du formulaire, ligne ajoutée en base | b17c49c |
| 4   | 18dec | Claude | Validation R1 et R2 (T2) | gardée : fichier `src/Validation.php` | cas N1-01 à N1-14 | c5a23ed |
| 5   | 18dec | Claude | Script de test `bin/test-niveau1.sh` et réponses aux questions du niveau 1 | gardée, réponses reformulées | script lancé : 24 cas sur 24 | 934e30b |
| 6   | 18dec | Claude | Route `POST /annuler/@id` et R8 (T6), fichier `src/Annulation.php` | gardée | cas N2-10 à N2-19 avec `bin/test-niveau2.sh` | à compléter après le commit |
| 7   | 18dec | Claude | Réponses aux questions du niveau 2 et journaux (T8) | modifiée : relue et corrigée par nous | `0.1 + 0.2 == 0.3` essayé en PHP | à compléter après le commit |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le code existant ne suffisait pas : R3 et R4 n'étaient pas appelées par la route. Je l'ai vu en rejouant les 24 cas du niveau 1 (12 en échec).
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : les methodes POST de php et les requetes
