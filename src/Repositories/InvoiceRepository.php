<?php

namespace App\Repositories;

use App\Interfaces\InvoiceRepositoryInterface;
use App\Models\Invoice;
use DomainException;
use PDO;

class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function __construct(
        private PDO $connection
    ) {
    }

    // Get booking and customer details for the invoice
    public function findBooking(int $bookingID): ?array
    {
        $statement = $this->connection->prepare(
            "SELECT
                b.bookingID,
                b.status AS bookingStatus,
                b.totalPrice,
                b.bookedAt,

                u.firstName,
                u.lastName,
                u.email AS customerEmail,

                m.title AS movieTitle,
                s.startDateTime,
                v.name AS venueName,

                c.name AS companyName,
                c.email AS companyEmail,
                c.phone AS companyPhone,
                c.address AS companyAddress,

                (
                    SELECT COUNT(*)
                    FROM BookingSeat bs
                    WHERE bs.bookingID = b.bookingID
                ) AS ticketCount

             FROM Booking b
             JOIN UserAccount u ON b.userID = u.userID
             JOIN Showing s ON b.showingID = s.showingID
             JOIN Movie m ON s.movieID = m.movieID
             JOIN Venue v ON s.venueID = v.venueID
             JOIN Company c ON v.companyID = c.companyID

             WHERE b.bookingID = :bookingID"
        );

        $statement->execute([
            "bookingID" => $bookingID
        ]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    // Find an existing invoice for a booking
    public function findByBookingID(int $bookingID): ?Invoice
    {
        $statement = $this->connection->prepare(
            "SELECT
                invoiceID,
                bookingID,
                invoiceNumber,
                issuedAt,
                totalAmount,
                status
             FROM Invoice
             WHERE bookingID = :bookingID"
        );

        $statement->execute([
            "bookingID" => $bookingID
        ]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->mapRowToInvoice($row) : null;
    }

    // Create an invoice using data already saved in Booking
    public function createForBooking(int $bookingID): void
    {
        $statement = $this->connection->prepare(
            "INSERT INTO Invoice (
                bookingID,
                invoiceNumber,
                totalAmount,
                status
            )
            SELECT
                b.bookingID,
                b.bookingID,
                b.totalPrice,
                'issued'
            FROM Booking b
            WHERE b.bookingID = :bookingID
              AND b.status IN ('confirmed', 'completed')"
        );

        $statement->execute([
            "bookingID" => $bookingID
        ]);

        if ($statement->rowCount() !== 1) {
            throw new DomainException(
                "Booking is not eligible for an invoice."
            );
        }
    }

    private function mapRowToInvoice(array $row): Invoice
    {
        // Convert database row into an Invoice object
        return new Invoice(
            (int) $row["invoiceID"],
            (int) $row["bookingID"],
            (int) $row["invoiceNumber"],
            $row["issuedAt"],
            (string) $row["totalAmount"],
            $row["status"]
        );
    }
}
