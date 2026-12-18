<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\Validation;
use App\Tarif;
use App\Annulation;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

// T1 : enregistrer une réservation. T2 : R1 et R2. T3 : R3 et R4.
Flight::route('POST /reserver', function () {
    // 1. Lire les champs du formulaire ('' si un champ est absent).
    $donnees = Flight::request()->data->getData();
    $client = $donnees['client'] ?? '';
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '2026-03-02';   // jamais l'horloge du serveur

    $pdo = Database::connexion();
    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
    ];

    // 2. Contrôles, dans l'ordre : R1, R2 (T2), puis R3, R4 (T3).
    //    Le premier refus s'affiche seul et rien n'est enregistré.
    $erreur = Validation::r1($client, $couverts, $menu, $pdo)
        ?? Validation::r2($dateDebut, $dateFin)
        ?? Disponibilite::r3($dateJour, $dateDebut)
        ?? Disponibilite::r4($pdo, $dateDebut, $dateFin, (int) $couverts);

    if ($erreur !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => $saisie,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    // R5 : calcul du montant (l'écart part de la date du jour du formulaire).
    $prix = Tarif::prixDuMenu($pdo, $menu);
    $nbJours = Tarif::joursEntre($dateDebut, $dateFin) + 1;
    $ecart = Tarif::joursEntre($dateJour, $dateDebut);
    $montant = Tarif::calculerMontant($prix, (int) $couverts, $nbJours, $ecart);

    // 3. Enregistrer avec statut 'confirmee', date_reservation = date du jour reçue, montant 0.
    $stmt = $pdo->prepare(
        'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :date_debut, :date_fin, :montant, \'confirmee\', :date_reservation)'
    );
    $stmt->execute([
        ':client' => trim($client),
        ':menu' => $menu,
        ':couverts' => (int) $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':date_reservation' => $dateJour,
        ':montant' => $montant,
    ]);
    $numero = $pdo->lastInsertId();

    // 4. Réafficher la page avec un message de succès (mêmes clés que la route GET /).
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => "Réservation n° $numero enregistrée (montant : " . number_format($montant, 0, '', ' ') . ' Ar).',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

// T6 : annuler une réservation (R8).
Flight::route('POST /annuler/@id', function ($id) {
    $donnees = Flight::request()->data->getData();
    $dateJour = $donnees['date_jour'] ?? '2026-03-02';   // jamais l'horloge du serveur

    $pdo = Database::connexion();
    $resultat = Annulation::annuler($pdo, (string) $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $resultat['message'],
        'type' => $resultat['type'],
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();