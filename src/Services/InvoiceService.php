<?php

namespace App\Services;

use App\Interfaces\InvoiceRepositoryInterface;
use App\Models\Invoice;

class InvoiceService
{
    public function __construct(
        private InvoiceRepositoryInterface $invoiceRepository
    ) {
    }

    public function getBooking(int $bookingID): ?array
    {
        return $this->invoiceRepository->findBooking($bookingID);
    }

    public function getInvoice(int $bookingID): ?Invoice
    {
        return $this->invoiceRepository->findByBookingID($bookingID);
    }
}