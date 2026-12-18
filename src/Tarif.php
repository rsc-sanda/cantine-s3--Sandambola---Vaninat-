<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Tarif
{
    public static function calculer(PDO $pdo, string $menu, int $couverts, string $dateDebut, string $dateFin, string $dateJour): int
    {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prix = (int) $stmt->fetchColumn();

        $debut = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);
        $jour = new DateTime($dateJour);

        $jours = (int) $debut->diff($fin)->format('%a') + 1;
        $ecart = (int) $jour->diff($debut)->format('%r%a');
        $repas = $couverts * $jours;

        $base = $repas * $prix;
        $montant = $base;

        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($base, 10);
        }

        if ($repas >= 100) {
            $montant -= intdiv($montant, 10);
        }

        return intdiv($montant + 99, 100) * 100;
    }
}
