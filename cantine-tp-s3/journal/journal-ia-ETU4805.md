# Journal IA : ETU1057

> **Exemple fictif.**

- **Nom et prénom** : Andrianaivo Miora
- **Numéro d'étudiant** : ETU1057

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 |Claude|2026-12-21 14:18 | Calcul écart en jours + paliers remboursement R8 |Modifiée. L’IA utilisait abs() et mettait > 7 / > 3. J’ai changé en >= 7 et >= 3, et gardé le signe avec diff()->format('%r%a').| Testé N2-10, N2-12, N2-15 et N2-17. Les pourcentages sont bons. | |


## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : Sur les paliers de remboursement (R8). L’IA mettait > 7 et > 3, du coup le cas avec exactement 7 jours donnait 50 % au lieu de 100 %. J’ai vu l’erreur en testant N2-11.
