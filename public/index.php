<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Disponibilite;
use App\Tarif;
use App\Validation;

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

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = (string) ($donnees['menu'] ?? '');
    $couverts = (string) ($donnees['couverts'] ?? '');
    $dateDebut = (string) ($donnees['date_debut'] ?? '');
    $dateFin = (string) ($donnees['date_fin'] ?? '');
    $dateJour = (string) ($donnees['date_jour'] ?? '');

    $erreur = Validation::saisies($pdo, $client, $menu, $couverts)
        ?? Validation::dates($dateDebut, $dateFin)
        ?? Disponibilite::delai($dateJour, $dateDebut)
        ?? Disponibilite::disponibilite($pdo, $dateDebut, $dateFin, (int) $couverts);

    if ($erreur !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => $donnees,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    $montant = Tarif::calculer($pdo, $menu, (int) $couverts, $dateDebut, $dateFin, $dateJour);

    $stmt = $pdo->prepare(
        'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :date_debut, :date_fin, :montant, \'confirmee\', :date_reservation)'
    );
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => (int) $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':montant' => $montant,
        ':date_reservation' => $dateJour,
    ]);
    $id = $pdo->lastInsertId();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation n° ' . $id . ' enregistrée pour ' . $client . '. Montant : ' . number_format($montant, 0, '', ' ') . ' Ar.',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '');

    $resultat = Annulation::annuler($pdo, $id, $dateJour);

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
