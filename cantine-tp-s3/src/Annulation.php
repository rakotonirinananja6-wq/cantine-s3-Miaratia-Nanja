<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * T6 : annulation avec remboursement (R8).
 * Renvoie un tableau avec le type ('succes' ou 'erreur') et le message à afficher.
 */
final class Annulation
{
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        // Numéro inconnu : refus.
        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return ['type' => 'erreur', 'message' => "R8 : la réservation n° $id n'existe pas."];
        }

        // Déjà annulée : refus.
        if ($reservation['statut'] === 'annulee') {
            return ['type' => 'erreur', 'message' => "R8 : la réservation n° $id est déjà annulée."];
        }

        // La date du jour vient du formulaire : on vérifie son format.
        $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
        if ($jour === false || $jour->format('Y-m-d') !== $dateJour) {
            return ['type' => 'erreur', 'message' => 'R8 : la date du jour est invalide (format AAAA-MM-JJ).'];
        }

        // Écart entre la date du jour et le premier jour de la réservation.
        $ecart = Tarif::joursEntre($dateJour, $reservation['date_debut']);

        if ($ecart < 0) {
            return ['type' => 'erreur', 'message' => "R8 : la réservation n° $id a déjà commencé, annulation impossible."];
        }

        // Pourcentage remboursé selon l'écart.
        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        } else {
            $pourcentage = 0;
        }

        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        // On change le statut, on ne supprime rien. Le montant d'origine reste.
        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':date_annulation' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => $id,
        ]);

        $texte = number_format($remboursement, 0, '', ' ');

        return [
            'type' => 'succes',
            'message' => "Réservation n° $id annulée. Remboursement : $texte Ar ($pourcentage %).",
        ];
    }
}