<?php

declare(strict_types=1);

namespace App;

use DateInterval;
use DatePeriod;
use DateTime;
use PDO;

final class Disponibilite
{
    public const CAPACITE_JOUR = 120;
    public const DELAI_MINIMUM = 2;

    public static function delai(string $dateJour, string $dateDebut): ?string
    {
        $jour = self::lireDate($dateJour);
        $debut = self::lireDate($dateDebut);

        if ($jour === null || $debut === null) {
            return 'R3 : la date du jour doit être au format AAAA-MM-JJ et exister.';
        }

        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart < self::DELAI_MINIMUM) {
            return 'R3 : la réservation doit commencer au moins ' . self::DELAI_MINIMUM
                . ' jours après la date du jour.';
        }

        return null;
    }

    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    public static function disponibilite(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $debut = self::lireDate($dateDebut);
        $fin = self::lireDate($dateFin);
        if ($debut === null || $fin === null) {
            return 'R4 : période invalide.';
        }

        $periode = new DatePeriod($debut, new DateInterval('P1D'), (clone $fin)->modify('+1 day'));
        foreach ($periode as $jour) {
            $texte = $jour->format('Y-m-d');
            $reserves = self::couvertsReserves($pdo, $texte);
            if ($reserves + $couverts > self::CAPACITE_JOUR) {
                return 'R4 : plus assez de places le ' . $texte . ' (' . $reserves
                    . ' couverts déjà réservés, maximum ' . self::CAPACITE_JOUR . ' par jour).';
            }
        }

        return null;
    }

    private static function lireDate(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        return ($date === false || $date->format('Y-m-d') !== $texte) ? null : $date;
    }
}
