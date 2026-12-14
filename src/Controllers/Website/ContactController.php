<?php

namespace App\Controllers\Website;

use App\Core\View;
use App\Services\ContactService;
use App\Services\CompanyService;
use InvalidArgumentException;
use Throwable;

class ContactController
{
    public function __construct(
        private ContactService $contactService,
        private CompanyService $companyService
    ) {
    }

    private function basePath(): string
    {
        return rtrim(
            dirname($_SERVER["SCRIPT_NAME"]),
            "/\\"
        );
    }

    // Generate or return the CSRF token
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

    // Display the contact form
    private function form(
        array $values = [],
        ?string $error = null,
        ?string $success = null
    ): void {
        View::render(
            "pages/website/contact/contact-form",
            [
                "title" => "Contact",
                "values" => $values,
                "error" => $error,
                "success" => $success,
                "csrfToken" => $this->csrfToken(),
                "company" => $this->companyService->getCompany()
            ]
        );
    }

    public function index(): void
    {
        $success = $_SESSION["contact_success"] ?? null;
        unset($_SESSION["contact_success"]);

        $this->form([], null, $success);
    }

    // Validate the request and send the email
    public function submit(): void
    {
        $this->checkCsrf();

        $values = [];

        foreach (["name", "email", "subject", "message"] as $field) {
            $value = $_POST[$field] ?? "";
            $values[$field] = is_string($value) ? $value : "";
        }

        try {
            // Prevent repeated submissions within 60 seconds
            $lastSent = (int) ($_SESSION["contact_last_sent"] ?? 0);

            if (time() - $lastSent < 60) {
                throw new InvalidArgumentException(
                    "Please wait before sending another message."
                );
            }

            $this->contactService->sendMessage($_POST);

            $_SESSION["contact_last_sent"] = time();
            $_SESSION["contact_success"] =
                "Your message has been sent successfully.";

            header(
                "Location: " . $this->basePath() . "/contact",
                true,
                303
            );
            exit;

        } catch (InvalidArgumentException $error) {
            $this->form($values, $error->getMessage());

        } catch (Throwable $error) {
            error_log($error->getMessage());

            $this->form(
                $values,
                "Your message could not be sent. Please try again later."
            );
        }
    }
}
