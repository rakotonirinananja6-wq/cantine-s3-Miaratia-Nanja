<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * T5 : calcul du montant d'une réservation.
 * Pour l'instant : R5 (prix de base + majoration express). R6 et R7 viendront ensuite.
 */
final class Tarif
{
    /** Prix d'un couvert pour un menu (lu dans la table menus). */
    public static function prixDuMenu(PDO $pdo, string $menu): int
    {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);

        return (int) $stmt->fetchColumn();
    }

    /** Nombre de jours entre deux dates AAAA-MM-JJ (négatif si la 2e est avant la 1re). */
    public static function joursEntre(string $depuis, string $jusqua): int
    {
        $a = new DateTime($depuis);
        $b = new DateTime($jusqua);

        return (int) $a->diff($b)->format('%r%a');
    }

    /** R5 : prix de base = repas x prix du couvert, +10 % si l'écart est de 2 à 4 jours. */
    public static function calculerMontant(int $prixCouvert, int $couverts, int $nbJours, int $ecart): int
    {
        $repas = $couverts * $nbJours;
        $montant = $repas * $prixCouvert;          // R5 : base

        if ($ecart >= 2 && $ecart <= 4) {          // R5 : majoration express
            $montant += intdiv($montant, 10);
        }

        if ($repas >= 100) {                       // R6 : remise grand groupe
            $montant -= intdiv($montant, 10);
        }

        return intdiv($montant + 99, 100) * 100;   // R7 : centaine supérieure
    }


}