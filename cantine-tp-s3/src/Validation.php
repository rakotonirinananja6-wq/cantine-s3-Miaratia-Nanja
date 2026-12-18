<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * T2 : validation des saisies (R1) et des dates (R2).
 * Chaque méthode renvoie null si tout est correct, sinon le message de refus
 * (qui commence par le numéro de la règle).
 */
final class Validation
{
    /**
     * R1 : nom du client, nombre de couverts, menu.
     */
    public static function r1(string $client, string $couverts, string $menu, PDO $pdo): ?string
    {
        // Nom : de 1 à 40 caractères une fois les espaces du début et de la fin enlevés.
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        // Couverts par jour : entier de 1 à 50 (refusés : 0, 51, abc, 12,5).
        if (preg_match('/\A[0-9]+\z/', $couverts) !== 1 || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        // Menu : il doit exister dans la table menus.
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return "R1 : le menu « $menu » n'existe pas.";
        }

        return null;
    }

    /**
     * R2 : dates au format AAAA-MM-JJ et existantes, fin pas avant début, durée de 5 jours au plus.
     */
    public static function r2(string $dateDebut, string $dateFin): ?string
    {
        $debut = self::lireDate($dateDebut);
        $fin = self::lireDate($dateFin);

        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister vraiment.';
        }

        // Les dates AAAA-MM-JJ se comparent comme du texte.
        if ($dateFin < $dateDebut) {
            return 'R2 : le dernier jour ne peut pas être avant le premier jour.';
        }

        // Durée en jours, premier et dernier jour compris.
        $duree = (int) $debut->diff($fin)->format('%a') + 1;
        if ($duree > 5) {
            return "R2 : la durée est de $duree jours, au maximum 5 jours.";
        }

        return null;
    }

    /**
     * Transforme un texte AAAA-MM-JJ en date, ou renvoie null si le format est faux
     * ou si la date n'existe pas (2026-02-30).
     */
    private static function lireDate(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }
}