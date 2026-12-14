<?php
// Get the base URL path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

// Helper function for safe HTML output
$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

// Load the cinema name from configuration
$siteConfig = require dirname(__DIR__, 3) . '/config/site.php';
$siteBrand = trim((string) ($siteConfig['brand'] ?? 'CINEMA'));

// Organize movies by their ID for easier access
$movieById = [];

foreach ($movies as $movie) {
    $movieById[(int) $movie->getMovieID()] = $movie;
}

// Generate the next 7 days, starting from today
$today = new DateTimeImmutable('today');
$days = [];

for ($i = 0; $i < 7; $i++) {
    $days[] = $today->modify('+' . $i . ' days');
}

// Get the selected date from the URL
$selectedDay = $_GET['date'] ?? $today->format('Y-m-d');

// Use today's date if the selected date is invalid
if (
    !is_string($selectedDay) ||
    !in_array(
        $selectedDay,
        array_map(
            static fn ($date) => $date->format('Y-m-d'),
            $days
        ),
        true
    )
) {
    $selectedDay = $today->format('Y-m-d');
}

// Group showings by movie for the selected date
$showingsOnDate = [];

foreach ($upcomingShowings as $showing) {
    if (substr($showing->getStartDateTime(), 0, 10) === $selectedDay) {
        $showingsOnDate[(int) $showing->getMovieID()][] = $showing;
    }
}

// Choose a featured movie for the homepage hero
$featuredMovie = $movies[0] ?? null;

// Prefer a movie that has an upcoming showing
foreach ($upcomingShowings as $showing) {
    if (isset($movieById[(int) $showing->getMovieID()])) {
        $featuredMovie = $movieById[(int) $showing->getMovieID()];
        break;
    }
}

// Short day names for the date navigation
$dayNames = [
    1 => 'Mon',
    2 => 'Tue',
    3 => 'Wed',
    4 => 'Thu',
    5 => 'Fri',
    6 => 'Sat',
    7 => 'Sun'
];
?>

<main class="home-page">

    <!-- HERO SECTION: FEATURED MOVIE -->
    <section class="hero" aria-labelledby="hero-title">
        <div class="container hero-content">

            <p class="eyebrow">Stories worth the big screen</p>

            <!-- Featured movie title or cinema name -->
            <h1 id="hero-title">
                <?= $featuredMovie
                    ? $escape($featuredMovie->getTitle())
                    : $escape($siteBrand) ?>
            </h1>

            <!-- Featured movie description -->
            <p class="hero-description">
                <?= $featuredMovie && $featuredMovie->getDescription()
                    ? $escape($featuredMovie->getDescription())
                    : 'Discover the stories worth watching on the big screen.' ?>
            </p>

            <!-- Movie age rating and duration -->
            <?php if ($featuredMovie): ?>
                <p class="hero-meta">
                    <?= $escape($featuredMovie->getAgeRating()) ?>
                    &nbsp; · &nbsp;
                    <?= (int) $featuredMovie->getDurationMinutes() ?> min
                </p>
            <?php endif; ?>

            <!-- Link to all available showings -->
            <a
                class="button button-primary"
                href="<?= $escape($basePath . '/showings') ?>"
            >
                Book tickets
            </a>

            <span class="hero-decoration" aria-hidden="true">
                FILM / EXPERIENCE / COMMUNITY
            </span>

        </div>
    </section>

    <!-- PROGRAMME SECTION: UPCOMING SHOWINGS -->
    <section class="section" id="programme" aria-labelledby="programme-title">
        <div class="container">

            <p class="eyebrow">Programme</p>

            <!-- Programme heading and selected date -->
            <div class="section-intro">
                <h2 id="programme-title">
                    <?= $selectedDay === $today->format('Y-m-d')
                        ? "What's on today"
                        : 'Upcoming showings' ?>
                </h2>

                <p class="muted">
                    <?= $escape(
                        (new DateTimeImmutable($selectedDay))->format('l, j F Y')
                    ) ?>
                </p>
            </div>

            <!-- Date navigation for the next 7 days -->
            <nav class="date-strip" aria-label="Choose showing date">

                <?php foreach ($days as $index => $day): ?>
                    <?php $dayString = $day->format('Y-m-d'); ?>

                    <a
                        class="date-tab <?= $selectedDay === $dayString ? 'active' : '' ?>"
                        href="<?= $escape($basePath . '/?date=' . $dayString . '#programme') ?>"
                        <?= $selectedDay === $dayString ? 'aria-current="date"' : '' ?>
                    >
                        <small>
                            <?= $index === 0
                                ? 'TODAY'
                                : $escape(strtoupper($dayNames[(int) $day->format('N')])) ?>
                        </small>

                        <strong><?= $escape($day->format('j')) ?></strong>
                    </a>

                <?php endforeach; ?>
            </nav>

            <!-- Display a message if no showings are available -->
            <?php if (!$showingsOnDate): ?>

                <div class="empty-state">
                    No scheduled showings for this date.
                    Choose another day or browse the full programme.
                </div>

            <?php else: ?>

                <!-- Display movie cards with showtimes -->
                <div class="programme-grid">

                    <?php foreach ($showingsOnDate as $movieID => $movieShowings): ?>
                        <?php $movie = $movieById[$movieID] ?? null; ?>

                        <article class="programme-card">
                            <div class="programme-body">

                                <span class="programme-tag">
                                    ON THE BIG SCREEN
                                </span>

                                <!-- Movie title -->
                                <h3>
                                    <?= $escape($movieShowings[0]->getMovieTitle()) ?>
                                </h3>

                                <!-- Movie age rating and duration -->
                                <?php if ($movie): ?>
                                    <p class="programme-meta">
                                        <?= $escape($movie->getAgeRating()) ?> ·
                                        <?= (int) $movie->getDurationMinutes() ?> min
                                    </p>
                                <?php endif; ?>

                                <p class="programme-availability">
                                    Choose a showtime
                                </p>

                                <!-- Available showtimes for this movie -->
                                <div class="time-links">

                                    <?php foreach ($movieShowings as $showing): ?>

                                        <?php
                                        // Check whether the showing has available seats
                                        $availableSeats = $showing->getAvailableSeats();
                                        $fullyBooked = $availableSeats !== null && $availableSeats < 1;
                                        ?>

                                        <?php if ($fullyBooked): ?>

                                            <!-- Sold out showing -->
                                            <span class="sold-out-time" aria-label="Sold out">
                                                <?= $escape(date(
                                                    'H:i',
                                                    strtotime($showing->getStartDateTime())
                                                )) ?>
                                                · Sold out
                                            </span>

                                        <?php else: ?>

                                            <!-- Link to booking for the selected showing -->
                                            <a
                                                href="<?= $escape(
                                                    $basePath . '/booking?showingID=' .
                                                    (int) $showing->getShowingID()
                                                ) ?>"
                                                title="<?= $escape($showing->getVenueName()) ?>, <?= number_format((float) $showing->getBasePrice(), 2) ?> DKK"
                                            >
                                                <?= $escape(date(
                                                    'H:i',
                                                    strtotime($showing->getStartDateTime())
                                                )) ?>
                                            </a>

                                        <?php endif; ?>

                                    <?php endforeach; ?>
                                </div>

                            </div>
                        </article>

                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

            <!-- Link to the full showing programme -->
            <a
                class="button button-outline more-link"
                href="<?= $escape($basePath . '/showings') ?>"
            >
                See all showings
            </a>

        </div>
    </section>

    <!-- LATEST NEWS SECTION -->
    <section class="section section-muted" aria-labelledby="news-title">
        <div class="container">

            <p class="eyebrow">Journal</p>

            <div class="section-intro">
                <h2 id="news-title">Latest news</h2>
            </div>

            <!-- Display a message if no news articles are available -->
            <?php if (!$news): ?>

                <p class="muted">
                    No news has been published yet.
                </p>

            <?php else: ?>

                <!-- Display the latest published news articles -->
                <div class="news-grid">

                    <?php foreach ($news as $article): ?>
                        <article class="news-card">

                            <!-- Publication date -->
                            <span class="eyebrow">
                                <?= $escape(
                                    $article->getPublishedAt()
                                        ? date(
                                            'd.m.Y',
                                            strtotime($article->getPublishedAt())
                                        )
                                        : 'News'
                                ) ?>
                            </span>

                            <!-- Article title -->
                            <h3><?= $escape($article->getTitle()) ?></h3>

                            <!-- Article content -->
                            <p><?= $escape($article->getContent()) ?></p>

                            <!-- Link to the news page -->
                            <a
                                class="button button-outline"
                                href="<?= $escape($basePath . '/news') ?>"
                            >
                                Read stories
                                <span aria-hidden="true">→</span>
                            </a>

                        </article>
                    <?php endforeach; ?>

                </div>

            <?php endif; ?>
        </div>
    </section>

    <!-- ABOUT THE CINEMA SECTION -->
    <section class="about-section" aria-labelledby="about-title">
        <div class="container">

            <p class="eyebrow">Our story</p>

            <h2 id="about-title">
                A place for stories<br>worth sharing.
            </h2>

            <!-- Company description from the database -->
            <p>
                <?= $company && $company->getDescription()
                    ? nl2br($escape($company->getDescription()))
                    : 'Discover films, new perspectives and memorable moments together.' ?>
            </p>

            <!-- Display cinema address if available -->
            <?php if ($company && $company->getAddress()): ?>
                <p>
                    <strong>Visit us:</strong>
                    <?= $escape($company->getAddress()) ?>
                </p>
            <?php endif; ?>

            <!-- Link to the cinema venues -->
            <a
                class="button button-outline"
                href="<?= $escape($basePath . '/venues') ?>"
            >
                Discover our venues
            </a>

        </div>
    </section>

</main>
