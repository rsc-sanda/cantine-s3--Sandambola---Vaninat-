# Journal IA : ETU<4654>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : RAMAROLAHINIRINA Emma Julien Vaninat
- **Numéro d'étudiant** : ETU4654

## Usages de l'IA

Une ligne par demande.

| N°  | Date   | Outil  | Demande (résumé)                    | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite        | Hash du commit |
| --- | ------ | ------ | ----------------------------------- | ------------------------------------------------ | ------------------------- | -------------- |
| 1   | 18 dec | Gemini | faire le lien avec le dipsonibiiter | garder car sans elle le code ne marche pas       | verification dans vs code | 4f75d46        |
| 2   | 18 dec | Gemini | pull                                | ajout du restore REPONSES.md dans le terminal    | fait dans terminale       | 4f75d48        |
| 3   | 18 dec | Claude | Vérifier tout le niveau 1 et le T5 | modifiée : correction de `Validation.php` (appel d'une méthode inexistante) et de `public/index.php` (appel de R3 et R4) | `bin/test-niveau1.sh` : 24 cas sur 24 | à compléter après le commit |
| 4   | 18 dec | Claude | Scripts de test du niveau 2 (T7) et test du prix R5, R6, R7 | gardée | `bin/test-niveau2.sh` : 19 cas sur 19 | à compléter après le commit |
| 5   | 18 dec | Claude | Réponses aux questions du niveau 2 et journaux (T8) | modifiée : relue et corrigée par nous | `0.1 + 0.2 == 0.3` essayé en PHP | à compléter après le commit |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :il ne comprend pas ce que je veux dire
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : la disponibilité (R4) : on additionne les couverts des réservations `confirmee` pour chaque jour de la période, et on refuse si le total dépasse 120.
