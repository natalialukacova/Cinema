<?php
// Get the base URL path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

// Helper function for safe HTML output
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<main class="subpage">
    <div class="container">

        <!-- Display booking progress (step 2) -->
        <div class="booking-stepper" aria-label="Booking progress">
            <div class="booking-step complete">
                <span class="step-number">✓</span> Tickets
            </div>
            <div class="booking-step active">
                <span class="step-number">2</span> Review &amp; reserve
            </div>
        </div>

        <!-- Allow the customer to change the number of tickets -->
        <a
            class="back-link"
            href="<?= $h($basePath . '/booking?showingID=' . (int) $showing['showingID']) ?>"
        >
            ← Change ticket quantity
        </a>

        <h1>Review your booking</h1>

        <div class="booking-layout">

            <!-- Explain the payment process -->
            <section class="booking-panel">
                <h2>Pay at the cinema</h2>

                <p>
                    No online payment will be collected.
                    Your seats will be reserved when you confirm,
                    and you can pay when you arrive.
                </p>

                <p class="meta">
                    Your reservation will appear in your account once confirmed.
                </p>
            </section>

            <!-- Display the booking summary -->
            <aside class="booking-panel booking-summary">
                <p class="eyebrow">Your booking</p>
                <h2><?= $h($showing['movieTitle']) ?></h2>

                <!-- Selected showing details -->
                <dl>
                    <div>
                        <dt>Date</dt>
                        <dd><?= $h(date('l, j F Y', strtotime($showing['startDateTime']))) ?></dd>
                    </div>

                    <div>
                        <dt>Time</dt>
                        <dd><?= $h(date('H:i', strtotime($showing['startDateTime']))) ?></dd>
                    </div>

                    <div>
                        <dt>Cinema</dt>
                        <dd><?= $h($showing['venueName']) ?></dd>
                    </div>

                    <div>
                        <dt>Tickets</dt>
                        <dd><?= (int) $ticketCount ?></dd>
                    </div>

                    <div>
                        <dt>Price per seat</dt>
                        <dd>DKK <?= number_format((float) $showing['basePrice'], 2) ?></dd>
                    </div>
                </dl>

                <!-- Display the total booking price -->
                <p class="eyebrow">Total</p>
                <p class="summary-total">DKK <?= $h($totalPrice) ?></p>

                <!-- Submit the reservation using POST -->
                <form
                    action="<?= $h($basePath . '/booking?showingID=' . (int) $showing['showingID']) ?>"
                    method="POST"
                >

                    <!-- CSRF token protects the reservation request -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= $h($csrfToken) ?>"
                    >

                    <!-- Send the selected showing and ticket count -->
                    <input
                        type="hidden"
                        name="showingID"
                        value="<?= (int) $showing['showingID'] ?>"
                    >

                    <input
                        type="hidden"
                        name="ticketCount"
                        value="<?= (int) $ticketCount ?>"
                    >

                    <!-- Confirm the reservation -->
                    <button class="button button-primary" type="submit">
                        Confirm reservation
                    </button>
                </form>

            </aside>
        </div>
    </div>
</main>
