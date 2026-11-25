<?php

namespace App\Services;

use DomainException;
use InvalidArgumentException;

class ContactService
{
    public function __construct(
        private CompanyService $companyService,
        private EmailService $emailService
    ) {
    }

    // Validate contact form and send the message
    public function sendMessage(array $data): void
    {
        foreach ([
            "name",
            "email",
            "subject",
            "message"
        ] as $field) {
            if (
                !isset($data[$field]) ||
                !is_string($data[$field])
            ) {
                throw new InvalidArgumentException(
                    "Invalid form data."
                );
            }
        }

        $name = trim($data["name"]);
        $email = trim($data["email"]);
        $subject = trim($data["subject"]);
        $message = trim($data["message"]);

        if (
            $name === "" ||
            strlen($name) > 100 ||
            preg_match("/[\r\n]/", $name)
        ) {
            throw new InvalidArgumentException(
                "Enter a valid name (max 100 bytes)."
            );
        }

        if (
            strlen($email) > 190 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new InvalidArgumentException(
                "Enter a valid email address."
            );
        }

        if (
            $subject === "" ||
            strlen($subject) > 150 ||
            preg_match("/[\r\n]/", $subject)
        ) {
            throw new InvalidArgumentException(
                "Enter a valid subject (max 150 bytes)."
            );
        }

        if (
            $message === "" ||
            strlen($message) > 5000
        ) {
            throw new InvalidArgumentException(
                "Message is required (max 5000 bytes)."
            );
        }

        // Get the recipient email from company information
        $company = $this->companyService->getCompany();

        if ($company === null) {
            throw new DomainException(
                "Cinema contact information is unavailable."
            );
        }

        $this->emailService->sendContact(
            $company->getEmail(),
            $name,
            $email,
            $subject,
            $message
        );
    }
}
