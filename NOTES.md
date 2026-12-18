# NOTES du binôme

## Le binôme

|            | Nom et prénom                        | Numéro d'étudiant | Identifiant GitHub ou GitLab |
| ---------- | ------------------------------------ | ----------------- | ---------------------------- |
| Étudiant A | RANAIVOARISOA Sandambola Christian   | ETU004798         | rsc-sanda                    |
| Étudiant B | RAMAROLAHINIRINA Emma Vaninat Julien | ETU004654         | Vanj31029                    |

Adresse du dépôt public :  https://github.com/rsc-sanda/cantine-s3--Sandambola---Vaninat-

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

- R1 et R2 : `src/Validation.php`.
- R3 et R4 : `src/Disponibilite.php`. R4 compte seulement les réservations `confirmee`.
- R5, R6, R7 : `src/Tarif.php`, une seule fonction, tout en entiers (`intdiv`).
- R8 : `src/Annulation.php`, appelée par la route `POST /annuler/@id`.
- Les routes sont dans `public/index.php`. L'ordre des contrôles est R1, R2, R3, R4.
- Un fichier par règle pour éviter les conflits Git entre A et B.
- Difficulté : R3 et R4 n'étaient pas appelées par la route et un appel visait une méthode inexistante. Trouvé avec les scripts `bin/test-niveau1.sh` et `bin/test-niveau2.sh`, qui rejouent les jeux d'essai.

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur se contournent facilement (on peut envoyer le formulaire sans passer par la page). Le serveur doit donc toujours vérifier lui-même. Ici, les champs sont en texte libre : seul notre code PHP contrôle les saisies.
2. Elle est appliquée dans la requête SQL de R4, avec `statut = 'confirmee'`. Si on l'oubliait, Mme Hanta verrait des refus « complet » alors qu'il reste des places libérées par les annulations.
3. Avec un ordre fixe, une même saisie donne toujours le même message d'erreur. Exemple : un nom vide et la date `2026-02-30` violent R1 et R2. Seul « R1 : ... » s'affiche, car R1 est vérifiée avant R2.

### Niveau 2

1. Les nombres à virgule ne sont pas exacts en machine : `0.1 + 0.2 == 0.3` donne `false` en PHP (le résultat est 0.30000000000000004). Avec des entiers en Ariary, les calculs sont exacts.
2. Pour garder l'historique. Avec une suppression, on perdrait par exemple la `date_annulation` et le `remboursement` (et la trace du client et du montant d'origine).
3. Avec une date du jour en paramètre, les tests donnent toujours le même résultat, quel que soit le jour où on les lance. On peut aussi tester les limites (début dans 2 jours, 7 jours avant) sans attendre.
