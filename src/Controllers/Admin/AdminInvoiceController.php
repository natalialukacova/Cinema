<?php

namespace App\Controllers\Admin;

use App\Core\AdminGuard;
use App\Core\View;
use App\Services\InvoiceService;
use DomainException;
use Throwable;

class AdminInvoiceController
{
    public function __construct(
        private InvoiceService $invoiceService,
        private AdminGuard $adminGuard
    ) {
    }

    private function basePath(): string
    {
        return rtrim(
            dirname($_SERVER["SCRIPT_NAME"]),
            "/\\"
        );
    }

    // Generate or return the current CSRF token
    private function csrfToken(): string
    {
        if (empty($_SESSION["csrf_token"])) {
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
        }

        return $_SESSION["csrf_token"];
    }

    // Check the submitted CSRF token
    private function checkCsrf(): void
    {
        $token = $_POST["csrf_token"] ?? null;

        if (
            !is_string($token) ||
            !hash_equals($this->csrfToken(), $token)
        ) {
            http_response_code(403);
            echo "403 - Invalid CSRF token.";
            exit;
        }
    }

    // Show invoice details or the creation form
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

        $booking = $this->invoiceService->getBooking(
            $bookingID
        );

        if ($booking === null) {
            http_response_code(404);
            echo "Booking not found.";
            return;
        }

        $invoice = $this->invoiceService->getInvoice(
            $bookingID
        );

        $message = $_SESSION["invoice_message"] ?? null;
        $error = $_SESSION["invoice_error"] ?? null;

        unset(
            $_SESSION["invoice_message"],
            $_SESSION["invoice_error"]
        );

        View::render(
            "pages/admin/invoices/invoice-details",
            [
                "title" => "Invoice",
                "booking" => $booking,
                "invoice" => $invoice,
                "message" => $message,
                "error" => $error,
                "csrfToken" => $this->csrfToken()
            ]
        );
    }

    // Create an invoice for the selected booking
    public function store(): void
    {
        $this->adminGuard->requireAdmin();
        $this->checkCsrf();

        $bookingID = filter_var(
            $_POST["bookingID"] ?? null,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if (!is_int($bookingID)) {
            http_response_code(400);
            echo "Invalid booking ID.";
            return;
        }

        try {
            $this->invoiceService->createInvoice(
                $bookingID
            );

            $_SESSION["invoice_message"] =
                "Invoice created successfully.";

        } catch (DomainException $error) {
            $_SESSION["invoice_error"] =
                $error->getMessage();

        } catch (Throwable $error) {
            error_log($error->getMessage());

            $_SESSION["invoice_error"] =
                "Could not create invoice.";
        }

        header(
            "Location: " . $this->basePath()
            . "/admin/invoices?bookingID=" . $bookingID,
            true,
            303
        );
        exit;
    }
}
