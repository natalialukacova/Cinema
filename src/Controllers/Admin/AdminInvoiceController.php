<?php

namespace App\Controllers\Admin;

use App\Core\AdminGuard;
use App\Core\View;
use App\Services\InvoiceService;

class AdminInvoiceController
{
    public function __construct(
        private InvoiceService $invoiceService,
        private AdminGuard $adminGuard
    ) {
    }

    // Display an existing invoice
    public function show(): void
    {
        $this->adminGuard->requireAdmin();

        $bookingID = filter_var(
            $_GET["bookingID"] ?? null,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if (!is_int($bookingID)) {
            http_response_code(400);
            echo "Invalid booking ID.";
            return;
        }

        $invoice = $this->invoiceService->getInvoice($bookingID);

        if ($invoice === null) {
            http_response_code(404);
            echo "Invoice not found.";
            return;
        }

        $booking = $this->invoiceService->getBooking($bookingID);

        if ($booking === null) {
            http_response_code(404);
            echo "Booking not found.";
            return;
        }

        View::render(
            "pages/invoices/invoice-details",
            [
                "title" => "Invoice",
                "invoice" => $invoice,
                "booking" => $booking,
                "backPath" => "/admin/bookings",
                "backLabel" => "Back to Bookings"
            ]
        );
    }
}