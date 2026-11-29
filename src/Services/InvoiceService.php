<?php

namespace App\Services;

use App\Interfaces\InvoiceRepositoryInterface;
use App\Models\Invoice;
use DomainException;
use InvalidArgumentException;
use PDOException;

class InvoiceService
{
    public function __construct(
        private InvoiceRepositoryInterface $invoiceRepository
    ) {
    }

    // Get booking information for an invoice
    public function getBooking(int $bookingID): ?array
    {
        return $this->invoiceRepository->findBooking($bookingID);
    }

    // Get an existing invoice
    public function getInvoice(int $bookingID): ?Invoice
    {
        return $this->invoiceRepository->findByBookingID(
            $bookingID
        );
    }

    // Create one invoice for a confirmed booking
    public function createInvoice(int $bookingID): void
    {
        if ($bookingID < 1) {
            throw new InvalidArgumentException(
                "Invalid booking ID."
            );
        }

        $booking = $this->getBooking($bookingID);

        if ($booking === null) {
            throw new DomainException(
                "Booking not found."
            );
        }

        if (!in_array(
            $booking["bookingStatus"],
            ["confirmed", "completed"],
            true
        )) {
            throw new DomainException(
                "Only confirmed or completed bookings can be invoiced."
            );
        }

        if ($this->getInvoice($bookingID) !== null) {
            throw new DomainException(
                "An invoice already exists for this booking."
            );
        }

        try {
            $this->invoiceRepository->createForBooking(
                $bookingID
            );

        } catch (PDOException $error) {
            // Unique constraints also prevent duplicates
            if ($error->getCode() === "23000") {
                throw new DomainException(
                    "An invoice already exists for this booking."
                );
            }

            throw $error;
        }
    }
}
