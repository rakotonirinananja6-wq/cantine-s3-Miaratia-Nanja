# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | ANDRIANIRINA Miaratia Rian'Iavo | ETU004852 | miaratiaandrianirina9-glitch |
| Étudiant B | RAKOTONIRINA Nanja | ETU004805 | rakotonirinananja6-wq |

Adresse du dépôt public : https://github.com/rakotonirinananja6-wq/cantine-s3-Miaratia-Nanja.git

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

- **T1** : la route `POST /reserver` est dans `public/index.php`. La date du jour vient du champ `date_jour` du formulaire, jamais de l'horloge du serveur.
- **R1 et R2** : `src/Validation.php` (méthodes `r1` et `r2`). Un fichier par tâche limite les conflits Git.
- **R3 et R4** : `src/Disponibilite.php` (méthodes `r3`, `r4` et `couvertsReserves`).
- **Ordre des contrôles** : la route enchaîne `r1 ?? r2 ?? r3 ?? r4`. Le premier refus s'affiche seul et rien n'est enregistré.
- **Difficultés** : (à compléter avec vos propres mots)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur (champ « nombre », champ « date ») se contournent facilement : on peut modifier la page avec les outils du navigateur, désactiver JavaScript ou envoyer la requête directement avec `curl`. Le serveur reçoit alors n'importe quoi. Seul le contrôle fait en PHP, côté serveur, est fiable. Le cas N1-08 (menu `poulet`) en est un exemple : la liste déroulante ne permet pas de l'envoyer, mais une requête directe le peut.
2. La règle est appliquée dans la requête SQL de `Disponibilite::couvertsReserves()`, par la condition `statut = 'confirmee'`. Si on l'oubliait, Mme Hanta verrait des demandes refusées avec R4 alors que la cuisine a de la place : les places d'une réservation annulée resteraient comptées. C'est ce que montre le cas N1-22 (80 + 40 = 120 doit être accepté).
3. Avec un ordre fixe, un seul message s'affiche et il est toujours le même pour une même saisie : l'utilisateur corrige les erreurs une par une, dans un ordre prévisible. L'ordre est aussi nécessaire au code : R3 et R4 lisent les dates et les couverts, qui doivent d'abord avoir été validés par R1 et R2. Exemple : un nom vide et la date `10/04/2026` violent R1 et R2 en même temps ; c'est R1 qui s'affiche, car il est contrôlé avant R2.

### Niveau 2

1. 
2. 
3.