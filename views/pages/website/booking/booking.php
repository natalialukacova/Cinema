<?php
// Get the base URL path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

// Helper function for safe HTML output
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<main class="subpage">
    <div class="container">

        <!-- Display the current booking step -->
        <div class="booking-stepper" aria-label="Booking progress">
            <div class="booking-step active">
                <span class="step-number">1</span> Tickets
            </div>
            <div class="booking-step">
                <span class="step-number">2</span> Review &amp; reserve
            </div>
        </div>

        <!-- Display the selected movie -->
        <p class="eyebrow">Now showing</p>
        <h1><?= $h($showing['movieTitle']) ?></h1>

        <!-- Display an error message if something goes wrong -->
        <?php if (!empty($error)): ?>
            <p class="form-alert" role="alert">
                <?= $h($error) ?>
            </p>
        <?php endif; ?>

        <div class="booking-layout">

            <!-- Ticket selection form -->
            <section class="booking-panel">
                <h2>Choose your tickets</h2>

                <p>
                    Select the number of tickets. Seats are automatically
                    allocated by the cinema, according to availability.
                </p>

                <!-- Send the selected showing and ticket count to checkout -->
                <form action="<?= $h($basePath . '/checkout') ?>" method="GET">

                    <!-- Keep the selected showing ID -->
                    <input
                        type="hidden"
                        name="showingID"
                        value="<?= (int) $showing['showingID'] ?>"
                    >

                    <div class="form-field">
                        <label for="ticketCount">Number of tickets</label>

                        <!-- Allow the customer to select 1 to 5 tickets -->
                        <select id="ticketCount" name="ticketCount" required>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>">
                                    <?= $i ?>
                                    <?= $i === 1 ? 'ticket' : 'tickets' ?>
                                </option>
                            <?php endfor; ?>
                        </select>

                        <p class="meta">Maximum 5 tickets per booking.</p>
                    </div>

                    <button class="button button-primary" type="submit">
                        Continue to checkout
                    </button>
                </form>
            </section>

            <!-- Display the selected showing details -->
            <aside class="booking-panel booking-summary" aria-label="Your booking summary">
                <p class="eyebrow">Your booking</p>
                <h2><?= $h($showing['movieTitle']) ?></h2>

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
                        <dt>Price per seat</dt>
                        <dd>DKK <?= number_format((float) $showing['basePrice'], 2) ?></dd>
                    </div>
                </dl>

                <!-- Payment is completed at the cinema -->
                <p class="meta">
                    Pay at the cinema. No card payment is collected online.
                </p>
            </aside>

        </div>
    </div>
</main>
