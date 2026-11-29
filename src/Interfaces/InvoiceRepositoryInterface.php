<?php

namespace App\Interfaces;

use App\Models\Invoice;

interface InvoiceRepositoryInterface
{
    public function findBooking(int $bookingID): ?array;

    public function findByBookingID(int $bookingID): ?Invoice;

    public function createForBooking(int $bookingID): void;
}
