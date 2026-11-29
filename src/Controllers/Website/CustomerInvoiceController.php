<?php

namespace App\Controllers\Website;

use App\Core\View;
use App\Services\BookingService;
use App\Services\InvoiceService;

class CustomerInvoiceController
{
    public function __construct(
        private InvoiceService $invoiceService,
        private BookingService $bookingService
    ) {
    }

    // Display an invoice belonging to the logged-in user
    public function show(): void
    {
        $basePath = rtrim(
            dirname($_SERVER["SCRIPT_NAME"]),
            "/\\"
        );

        $userID = filter_var(
            $_SESSION["user_id"] ?? null,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if (!is_int($userID)) {
            header("Location: " . $basePath . "/login", true, 302);
            exit;
        }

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

        // Check that the booking belongs to this user
        $ownedBooking = $this->bookingService->getBooking(
            $bookingID,
            $userID
        );

        if ($ownedBooking === null) {
            http_response_code(404);
            echo "Booking not found.";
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
                "title" => "My Invoice",
                "invoice" => $invoice,
                "booking" => $booking,
                "backPath" => "/my-bookings",
                "backLabel" => "Back to My Bookings"
            ]
        );
    }
}
