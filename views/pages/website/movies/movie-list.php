<?php
// Get the base URL path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

// Helper function for safe HTML output
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<main class="subpage">
    <div class="container">

        <!-- Page heading -->
        <p class="eyebrow">On screen</p>
        <h1>Movies</h1>

        <!-- Display a message if no movies are available -->
        <?php if (!$movies): ?>

            <div class="empty-state">
                There are no movies available yet.
            </div>

        <?php else: ?>

            <!-- Display all movies -->
            <div class="movie-grid">
                <?php foreach ($movies as $movie): ?>

                    <article class="movie-tile">
                        <div class="movie-tile-body">

                            <span class="movie-tile-tag">
                                FEATURE FILM
                            </span>

                            <p class="meta">
                                <?= $h($movie->getAgeRating()) ?> ·
                                <?= (int) $movie->getDurationMinutes() ?> min
                            </p>

                            <!-- Movie title -->
                            <h3><?= $h($movie->getTitle()) ?></h3>

                            <!-- Movie description -->
                            <p>
                                <?= $h($movie->getDescription()
                                    ?: 'Discover this film and explore available showtimes.') ?>
                            </p>

                            <!-- Link to movie details -->
                            <a
                                class="button button-primary"
                                href="<?= $h($basePath . '/movie?id=' . (int) $movie->getMovieID()) ?>"
                            >
                                View showings
                            </a>

                        </div>
                    </article>

                <?php endforeach; ?>
            </div>

        <?php endif; ?>

    </div>
</main>
