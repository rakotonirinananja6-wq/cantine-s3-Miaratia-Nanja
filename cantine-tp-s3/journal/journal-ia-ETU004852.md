# Journal IA : ETU004852

- **Nom et prénom** : ANDRIANIRINA Miaratia Rian'Iavo
- **Numéro d'étudiant** : ETU004852

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 15:10 | Claude | Écrire la route `POST /reserver` (T1) : lecture du formulaire, enregistrement avec montant 0, message de succès | À compléter : gardée ou modifiée (dire ce que j'ai changé) | N1-09 dans le navigateur : la réservation n° 11 apparaît dans la liste | 40bcfb3 |
| 2 | 2026-12-18 15:20 | Claude | Écrire R1 et R2 (`src/Validation.php`) et les brancher dans la route (T2) | À compléter : gardée ou modifiée | Script `tester-niveau1.sh` : N1-01 à N1-14 réussis | HASH_T2 |
| 3 | 2026-12-18 15:54 | Claude | Écrire R3 et R4 (`src/Disponibilite.php`) et les brancher dans la route (T3) | À compléter : gardée ou modifiée | Script `tester-niveau1.sh` : N1-15 à N1-24 réussis | HASH_T3 |
| 4 | 2026-12-18 15:58 | Claude | Script de test `tester-niveau1.sh` (24 cas) et projet de réponses aux questions du niveau 1 dans `NOTES.md` | À compléter : gardée ou modifiée (réécrire les réponses avec mes mots) | 24 cas relus et exécutés sur mon ordinateur | HASH_T4 |

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :** Certaines réponses de l'IA étaient correctes dans leur principe, mais nécessitaient quelques ajustements pour fonctionner correctement avec la structure de mon projet. J'ai pu le constater en intégrant le code, puis en exécutant les tests pour vérifier que chaque fonctionnalité répondait bien aux attentes. Cela m'a appris qu'il ne faut pas simplement copier les réponses de l'IA sans les comprendre ni les vérifier.

- **Une partie de mon code que je sais expliquer sans l'aide de l'IA :** Je sais expliquer le fonctionnement de la route `POST /reserver`. Elle permet de récupérer les informations envoyées depuis le formulaire, de vérifier les données nécessaires, puis d'enregistrer la réservation dans la base de données avec un montant initial de 0. Je comprends également le rôle des validations qui permettent d'éviter l'enregistrement de données incorrectes.