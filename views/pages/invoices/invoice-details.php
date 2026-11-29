<?php
$basePath = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\");

$escape = fn($value): string => htmlspecialchars(
    (string) ($value ?? ""),
    ENT_QUOTES,
    "UTF-8"
);
?>

<main>
    <h1>Invoice #<?= $invoice->getInvoiceNumber() ?></h1>

    <h2>Cinema</h2>
    <p><strong><?= $escape($booking["companyName"]) ?></strong></p>
    <p><?= $escape($booking["companyAddress"]) ?></p>
    <p><?= $escape($booking["companyEmail"]) ?></p>
    <p><?= $escape($booking["companyPhone"]) ?></p>

    <h2>Customer</h2>
    <p>
        <?= $escape(
            $booking["firstName"] . " " . $booking["lastName"]
        ) ?>
    </p>
    <p><?= $escape($booking["customerEmail"]) ?></p>

    <h2>Invoice Details</h2>

    <p><strong>Invoice Number:</strong>
        <?= $invoice->getInvoiceNumber() ?>
    </p>

    <p><strong>Issued At:</strong>
        <?= $escape($invoice->getIssuedAt()) ?>
    </p>

    <p><strong>Status:</strong>
        <?= $escape($invoice->getStatus()) ?>
    </p>

    <h2>Booking Details</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>Booking ID</th>
            <td><?= (int) $booking["bookingID"] ?></td>
        </tr>
        <tr>
            <th>Movie</th>
            <td><?= $escape($booking["movieTitle"]) ?></td>
        </tr>
        <tr>
            <th>Venue</th>
            <td><?= $escape($booking["venueName"]) ?></td>
        </tr>
        <tr>
            <th>Showing</th>
            <td><?= $escape($booking["startDateTime"]) ?></td>
        </tr>
        <tr>
            <th>Tickets</th>
            <td><?= (int) $booking["ticketCount"] ?></td>
        </tr>
        <tr>
            <th>Total</th>
            <td>
                <strong>
                    <?= number_format(
                        (float) $invoice->getTotalAmount(),
                        2
                    ) ?> DKK
                </strong>
            </td>
        </tr>
    </table>

    <p>Payment is not confirmed unless recorded separately.</p>

    <div class="invoice-actions">
        <button type="button" onclick="window.print()">
            Print / Save as PDF
        </button>

        <a href="<?= $escape($basePath . $backPath) ?>">
            <?= $escape($backLabel) ?>
        </a>
    </div>
</main>
