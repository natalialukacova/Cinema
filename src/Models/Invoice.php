<?php

namespace App\Models;

class Invoice
{
    public function __construct(
        private int $invoiceNumber,
        private int $bookingID,
        private string $issuedAt,
        private string $totalAmount,
        private string $status
    ) {
    }

    public function getInvoiceNumber(): int
    {
        return $this->invoiceNumber;
    }

    public function getBookingID(): int
    {
        return $this->bookingID;
    }

    public function getIssuedAt(): string
    {
        return $this->issuedAt;
    }

    public function getTotalAmount(): string
    {
        return $this->totalAmount;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}
