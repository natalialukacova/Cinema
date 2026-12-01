<?php

namespace App\Repositories;

use App\Interfaces\AdminRepositoryInterface;
use PDO;

class AdminRepository implements AdminRepositoryInterface
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    public function isAdmin(int $userID): bool
    {
        $statement = $this->pdo->prepare(
            "SELECT 1
             FROM UserAccount
             WHERE userID = :userID
               AND userRank = 2
             LIMIT 1"
        );

        $statement->execute([
            "userID" => $userID
        ]);

        return $statement->fetchColumn() !== false;
    }

    public function getBookingStats(): array
    {
        $statement = $this->pdo->query(
            "SELECT
                COUNT(*) AS totalBookings,
                COALESCE(SUM(
                    CASE WHEN status = 'confirmed'
                    THEN 1 ELSE 0 END
                ), 0) AS confirmedBookings,
                COALESCE(SUM(
                    CASE WHEN status = 'pending'
                    THEN 1 ELSE 0 END
                ), 0) AS pendingBookings,
                COALESCE(SUM(
                    CASE WHEN status = 'cancelled'
                    THEN 1 ELSE 0 END
                ), 0) AS cancelledBookings
             FROM Booking"
        );

        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function findAllBookings(): array
    {
        $statement = $this->pdo->query(
            "SELECT *
            FROM BookingOverviewView
            ORDER BY bookedAt DESC, bookingID DESC"
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
