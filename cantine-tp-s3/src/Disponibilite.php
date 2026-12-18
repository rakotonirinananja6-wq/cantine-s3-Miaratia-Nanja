<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * T3 : délai de préparation (R3) et disponibilité (R4).
 * Chaque méthode renvoie null si la règle est respectée, sinon le message de refus.
 */
final class Disponibilite
{
    /** Nombre maximal de couverts que la cuisine sert par jour. */
    public const MAX_PAR_JOUR = 120;

    /**
     * R3 : le premier jour tombe au moins 2 jours après la date du jour.
     * Les dates sont déjà contrôlées par R2 ; la date du jour est lue ici dans le formulaire.
     */
    public static function r3(string $dateJour, string $dateDebut): ?string
    {
        $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
        if ($jour === false || $jour->format('Y-m-d') !== $dateJour) {
            return 'R3 : la date du jour est invalide (format AAAA-MM-JJ).';
        }

        $debut = new DateTime($dateDebut);
        $ecart = (int) $jour->diff($debut)->format('%r%a');   // négatif si le début est avant

        if ($ecart < 2) {
            return "R3 : la réservation doit commencer au moins 2 jours après la date du jour (écart : $ecart jour(s)).";
        }

        return null;
    }

    /**
     * R4 : pour chaque jour de la période, déjà réservés + demandés <= 120.
     * Un seul jour en dépassement suffit pour refuser toute la demande.
     */
    public static function r4(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $jour = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        while ($jour <= $fin) {
            $texte = $jour->format('Y-m-d');
            $deja = self::couvertsReserves($pdo, $texte);

            if ($deja + $couverts > self::MAX_PAR_JOUR) {
                $total = $deja + $couverts;
                return "R4 : le $texte, $deja couverts sont déjà réservés et $couverts sont demandés "
                    . "($total), la cuisine sert au plus " . self::MAX_PAR_JOUR . ' couverts par jour.';
            }

            $jour->modify('+1 day');
        }

        return null;
    }

    /**
     * Couverts déjà réservés un jour donné : somme des réservations CONFIRMÉES
     * dont la période contient ce jour (les annulées ne comptent pas).
     */
    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour2"
        );
        $stmt->execute([':jour' => $jour, ':jour2' => $jour]);

        return (int) $stmt->fetchColumn();
    }
}