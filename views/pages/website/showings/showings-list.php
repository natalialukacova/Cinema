<?php
// Get the base URL path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

// Helper function for safe HTML output
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<main class="subpage">
    <div class="container">

        <!-- Page heading -->
        <p class="eyebrow">Programme</p>
        <h1>Showtimes</h1>

        <!-- Display a message if no showings are available -->
        <?php if (!$showings): ?>

            <div class="empty-state">
                No upcoming showings available.
            </div>

        <?php else: ?>

            <!-- Display all upcoming showings -->
            <div class="showing-list">

                <?php foreach ($showings as $showing): ?>

                    <?php
                    // Check whether the showing is sold out
                    $availableSeats = $showing->getAvailableSeats();
                    $full = $availableSeats !== null && $availableSeats < 1;
                    ?>

                    <article class="showing-row">

                        <!-- Movie title and cinema -->
                        <div>
                            <h3><?= $h($showing->getMovieTitle()) ?></h3>
                            <p><?= $h($showing->getVenueName()) ?></p>
                        </div>

                        <!-- Showing date and time -->
                        <div>
                            <strong>
                                <?= $h(date('D, j M', strtotime($showing->getStartDateTime()))) ?>
                            </strong>
                            <p>
                                <?= $h(date('H:i', strtotime($showing->getStartDateTime()))) ?>
                            </p>
                        </div>

                        <!-- Ticket price and available seats -->
                        <div>
                            <strong>
                                DKK <?= number_format((float) $showing->getBasePrice(), 2) ?>
                            </strong>

                            <p>
                                <?= $availableSeats !== null
                                    ? (int) $availableSeats . ' seats available'
                                    : 'Tickets available' ?>
                            </p>
                        </div>

                        <!-- Show booking button or sold out message -->
                        <?php if ($full): ?>

                            <span class="muted">Sold out</span>

                        <?php else: ?>

                            <a
                                class="button button-primary"
                                href="<?= $h($basePath . '/booking?showingID=' . (int) $showing->getShowingID()) ?>"
                            >
                                Book tickets
                            </a>

                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</main>
