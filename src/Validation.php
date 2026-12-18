<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Validation
{
    public static function saisies(PDO $pdo, string $client, string $menu, string $couverts): ?string
    {
        if (preg_match('/^.{1,40}$/su', trim($client)) !== 1) {
            return 'R1 : le nom du client doit contenir de 1 à 40 caractères.';
        }

        $couverts = trim($couverts);
        if (preg_match('/^[0-9]{1,3}$/', $couverts) !== 1 || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    public static function dates(string $dateDebut, string $dateFin): ?string
    {
        $debut = self::lireDate($dateDebut);
        $fin = self::lireDate($dateFin);

        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $jours = (int) $debut->diff($fin)->format('%a') + 1;
        if ($jours > 5) {
            return 'R2 : la durée ne peut pas dépasser 5 jours.';
        }

        return Disponibilite::verifier($dateDebut, $dateFin);
    }

    private static function lireDate(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }
}
