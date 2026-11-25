<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use InvalidArgumentException;

class EmailService
{
    public function __construct(
        private array $config
    ) {
    }

    // Send a contact message to the cinema
    public function sendContact(
        string $recipient,
        string $name,
        string $email,
        string $subject,
        string $message
    ): void {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $this->config["host"];
        $mail->SMTPAuth = true;
        $mail->Username = $this->config["username"];
        $mail->Password = $this->config["password"];
        $mail->Port = (int) $this->config["port"];

        // Use encrypted SMTP connection
        $encryption = $this->config["encryption"];

        if ($encryption === "tls") {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif ($encryption === "ssl") {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            throw new InvalidArgumentException(
                "Invalid SMTP encryption configuration."
            );
        }

        $mail->CharSet = "UTF-8";

        // Sender must be an authorized email account
        $mail->setFrom(
            $this->config["from_email"],
            $this->config["from_name"]
        );

        $mail->addAddress($recipient);
        $mail->addReplyTo($email, $name);

        $mail->Subject = "Cinema contact: " . $subject;

        // Send the message as plain text
        $mail->isHTML(false);

        $mail->Body =
            "Name: " . $name . "\n" .
            "Email: " . $email . "\n\n" .
            "Message:\n" . $message;

        $mail->send();
    }
}
