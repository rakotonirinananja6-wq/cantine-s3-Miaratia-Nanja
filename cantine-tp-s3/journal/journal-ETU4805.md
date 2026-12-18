# Journal de travail : ETU1057

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Rakoronirina Nanja
- **Numéro d'étudiant** : ETU4805
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/rakotonirinananja6-wq/cantine-s3-Miaratia-Nanja
- **Binôme** : Andrianirina Miaratia Rian'Iavo (ETU4852)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 4:18 | T5 : R5 prix de base et majoration express, classe `Tarif` (`src/Tarif.php`) et modification de `POST /reserver` | c3609d1 | N2-01, N2-02, N2-03, N2-04 : [montants obtenus]. N2-05 : 4 950 Ar (5 000 après R7) | |
| 2026-12-18 4:25 | T5 : R6 remise de 10 % si repas >= 100, dans `Tarif::calculerMontant` | df0bbb4 | N2-06 : [montant obtenu], N2-07 : [montant obtenu]. N2-08 : 425 250 Ar et N2-09 : 467 775 Ar (arrondi R7 à faire) | |
| 2026-12-18 4:35 | T5 : R7 arrondi à la centaine d'Ariary supérieure (`intdiv($montant + 99, 100) * 100`), calcul complet R5 + R6 + R7 |22f2245 | N2-01 à N2-09 vérifiés : N2-05 = [montant obtenu], N2-08 = [montant obtenu], N2-09 = [montant obtenu] | |
| 2026-12-18 4:44 | T6 : route `POST /annuler/@id` et R8 (classe `Annulation`, `src/Annulation.php`) | 9d012b0  | N2-10 à N2-19 vérifiés : [remboursements obtenus, par ex. N2-10 = 648 000 Ar, N2-14 = 202 500 Ar] et refus N2-17, N2-18, N2-19 | [à compléter par ton binôme] |



## Difficultés rencontrées

- L’arrondi à la centaine supérieure. Au début j’avais mis intdiv($montant, 100) * 100, ce qui arrondissait vers le bas. Le cas N2-05 (4 950 → 5 000) montrait l’erreur.

- L’ordre des calculs. J’avais mis la remise avant la majoration une fois, et le montant n’était plus le même.

## Apprentissages

J’ai compris qu’il faut toujours faire dans l’ordre : base > majoration > remise > arrondi. Et que pour arrondir à la centaine supérieure avec des entiers, il faut ajouter 99 avant de diviser.
