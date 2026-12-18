<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Annulation
{
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        if (preg_match('/^[0-9]+$/', $id) !== 1) {
            return self::refus('R8 : numéro de réservation inconnu.');
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => (int) $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return self::refus('R8 : numéro de réservation inconnu.');
        }

        if ($reservation['statut'] === 'annulee') {
            return self::refus('R8 : cette réservation est déjà annulée.');
        }

        $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
        if ($jour === false || $jour->format('Y-m-d') !== $dateJour) {
            return self::refus('R8 : la date du jour doit être au format AAAA-MM-JJ et exister.');
        }

        $ecart = (int) $jour->diff(new DateTime($reservation['date_debut']))->format('%r%a');

        if ($ecart < 0) {
            return self::refus('R8 : la réservation a déjà commencé, annulation impossible.');
        }

        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        } else {
            $pourcentage = 0;
        }

        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':date_annulation' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => (int) $id,
        ]);

        return [
            'message' => 'Réservation n° ' . $id . ' annulée. Remboursement : '
                . number_format($remboursement, 0, '', ' ') . ' Ar (' . $pourcentage . ' %).',
            'type' => 'succes',
        ];
    }

    private static function refus(string $message): array
    {
        return ['message' => $message, 'type' => 'erreur'];
    }
}
