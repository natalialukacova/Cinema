<?php
// Get the base URL path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

// Helper function for safe HTML output
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<main class="subpage">
    <div class="container movie-detail-grid movie-detail-text-only">
        <div>

            <!-- Display movie information -->
            <p class="eyebrow">Now showing</p>
            <h1><?= $h($movie->getTitle()) ?></h1>

            <!-- Age rating, duration and release date -->
            <p class="meta">
                <?= $h($movie->getAgeRating()) ?> ·
                <?= (int) $movie->getDurationMinutes() ?> min ·
                Released <?= $h($movie->getReleaseDate()) ?>
            </p>

            <!-- Display the movie description if available -->
            <?php if ($movie->getDescription()): ?>
                <p class="lead">
                    <?= nl2br($h($movie->getDescription())) ?>
                </p>
            <?php endif; ?>

            <!-- Upcoming movie showings -->
            <h2 style="font-size:30px;margin-top:55px">
                Upcoming showings
            </h2>

            <?php if (!$showings): ?>

                <!-- Message when no showings are available -->
                <p class="muted">
                    No upcoming showings for this film.
                </p>

            <?php else: ?>

                <!-- Display all available showings -->
                <div class="showing-list">
                    <?php foreach ($showings as $showing): ?>

                        <article
                            class="showing-row"
                            style="grid-template-columns:1fr 1fr auto"
                        >

                            <!-- Showing date and time -->
                            <div>
                                <strong>
                                    <?= $h(date('D, j M Y · H:i', strtotime($showing->getStartDateTime()))) ?>
                                </strong>
                            </div>

                            <!-- Cinema venue -->
                            <p><?= $h($showing->getVenueName()) ?></p>

                            <!-- Link to the ticket booking page -->
                            <a
                                class="button button-primary"
                                href="<?= $h($basePath . '/booking?showingID=' . (int) $showing->getShowingID()) ?>"
                            >
                                Book tickets
                            </a>

                        </article>

                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

        </div>
    </div>
</main>
