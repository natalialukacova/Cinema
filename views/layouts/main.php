<?php
// Get the current URL and base path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Check if the user is logged in and if they are an admin
$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = (int) ($_SESSION['user_rank'] ?? 0) === 2;

// Helper functions for safe HTML output, URLs and active navigation links
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$url = static fn (string $suffix) => $h($basePath . $suffix);
$isActive = static fn (string $suffix) => $path === $basePath . $suffix;

// Choose the admin or public layout
$isAdminArea = $isAdmin && (str_starts_with($path, $basePath . '/admin'));

// Prepare company information and opening hours for the footer
$footerCompany = $footerCompany ?? null;
$footerOpeningHours = $footerOpeningHours ?? [];

$footerDayNames = [
    1 => 'Monday',
    2 => 'Tuesday',
    3 => 'Wednesday',
    4 => 'Thursday',
    5 => 'Friday',
    6 => 'Saturday',
    7 => 'Sunday'
];

$footerAddress = $footerCompany && $footerCompany->getAddress()
    ? $footerCompany->getAddress()
    : null;

// Define navigation links for the admin sidebar
$adminLinks = [
    '/admin' => 'Overview',
    '/admin/bookings' => 'Bookings',
    '/admin/movies' => 'Movies',
    '/admin/showings' => 'Showings',
    '/admin/news' => 'News',
    '/admin/company' => 'Company information',
    '/admin/opening-hours' => 'Opening hours',
];

// Set the admin page title and load the cinema name from configuration
$adminPageTitle = $title ?? 'Administration';
$siteConfig = require dirname(__DIR__, 2) . '/config/site.php';
$siteBrand = trim((string) ($siteConfig['brand'] ?? 'CINEMA'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#07090d">

    <title><?= $h($title ?? 'Home') ?> | <?= $h($siteBrand) ?></title>

    <!-- Load the main stylesheet -->
    <link rel="stylesheet" href="<?= $url('/assets/css/cinema.css') ?>">
</head>

<body class="<?= $isAdminArea ? 'is-admin' : 'is-public' ?>">

<!-- Accessibility link to skip navigation -->
<a class="skip-link" href="#main-content">Skip to content</a>

<?php if ($isAdminArea): ?>

    <!-- ADMIN LAYOUT -->
    <div class="admin-shell">

        <!-- Admin sidebar with navigation links -->
        <aside class="admin-sidebar" aria-label="Administration">

            <div class="admin-brand">
                <span class="admin-brand-mark">NF</span>
                <strong><?= $h($siteBrand) ?></strong>
                <small>ADMIN</small>
            </div>

            <nav class="admin-navigation" aria-label="Admin navigation">
                <?php foreach ($adminLinks as $suffix => $label): ?>
                    <a
                        class="<?= $isActive($suffix) ||
                            ($suffix === '/admin/movies' && str_starts_with($path, $basePath . '/admin/movies/')) ||
                            ($suffix === '/admin/showings' && str_starts_with($path, $basePath . '/admin/showings/')) ||
                            ($suffix === '/admin/news' && str_starts_with($path, $basePath . '/admin/news/'))
                            ? 'active' : '' ?>"
                        href="<?= $url($suffix) ?>"
                    >
                        <?= $h($label) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <!-- Admin logout form with CSRF protection -->
            <form action="<?= $url('/logout') ?>" method="post" class="admin-signout">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $h($_SESSION['csrf_token'] ?? '') ?>"
                >
                <button type="submit">Sign out</button>
            </form>

        </aside>

        <!-- Main admin content -->
        <div class="admin-main" id="main-content">

            <header class="admin-heading">
                <div>
                    <p class="eyebrow">Content management</p>
                    <h1><?= $h($adminPageTitle) ?></h1>
                </div>
                <span class="admin-label">Administrator</span>
            </header>

            <!-- Display the content of the current admin page -->
            <div class="admin-content">
                <?= $content ?>
            </div>

        </div>
    </div>

<?php else: ?>

    <!-- PUBLIC WEBSITE LAYOUT -->

    <!-- Main website header and navigation -->
    <header class="site-header">
        <div class="container header-inner">

            <!-- Cinema logo and name -->
            <a
                class="site-brand"
                href="<?= $url('/') ?>"
                aria-label="<?= $h($siteBrand) ?> home"
            >
                <span class="brand-symbol">NF</span>
                <span class="brand-word"><?= $h($siteBrand) ?></span>
            </a>

            <!-- Desktop navigation -->
            <nav class="site-nav" aria-label="Main navigation">
                <a class="<?= $isActive('/') ? 'active' : '' ?>" href="<?= $url('/') ?>">Home</a>
                <a class="<?= $isActive('/movies') ? 'active' : '' ?>" href="<?= $url('/movies') ?>">Movies</a>
                <a class="<?= $isActive('/showings') ? 'active' : '' ?>" href="<?= $url('/showings') ?>">Showtimes</a>
                <a class="<?= $isActive('/venues') ? 'active' : '' ?>" href="<?= $url('/venues') ?>">Venues</a>
                <a class="<?= $isActive('/news') ? 'active' : '' ?>" href="<?= $url('/news') ?>">News</a>
                <a class="<?= $isActive('/contact') ? 'active' : '' ?>" href="<?= $url('/contact') ?>">Contact</a>
            </nav>

            <!-- Show profile links if logged in, otherwise show login -->
            <div class="header-utility">
                <?php if ($isLoggedIn): ?>
                    <a href="<?= $url('/my-bookings') ?>">My bookings</a>
                    <a href="<?= $url('/profile') ?>">Profile</a>
                <?php else: ?>
                    <a href="<?= $url('/login') ?>">Login</a>
                <?php endif; ?>
            </div>

            <!-- Booking button -->
            <a class="button button-primary header-cta" href="<?= $url('/showings') ?>">
                Book tickets
            </a>

            <!-- Navigation menu for mobile devices -->
            <details class="mobile-nav">
                <summary>Menu ☰</summary>

                <nav aria-label="Mobile navigation">
                    <?php foreach ([
                        '/' => 'Home',
                        '/movies' => 'Movies',
                        '/showings' => 'Showtimes',
                        '/venues' => 'Venues',
                        '/news' => 'News',
                        '/contact' => 'Contact'
                    ] as $suffix => $label): ?>
                        <a href="<?= $url($suffix) ?>">
                            <?= $h($label) ?>
                        </a>
                    <?php endforeach; ?>

                    <a href="<?= $url($isLoggedIn ? '/my-bookings' : '/login') ?>">
                        <?= $isLoggedIn ? 'My bookings' : 'Login' ?>
                    </a>
                </nav>
            </details>

        </div>
    </header>

    <!-- Display the content of the current public page -->
    <div id="main-content">
        <?= $content ?>
    </div>

    <!-- WEBSITE FOOTER -->
    <footer class="site-footer">
        <div class="container">

            <div class="footer-grid">

                <!-- Cinema name -->
                <a class="footer-brand" href="<?= $url('/') ?>">
                    <?= $h($siteBrand) ?>
                </a>

                <!-- Cinema address -->
                <div class="footer-col">
                    <p class="eyebrow eyebrow-muted">VISIT US</p>

                    <?php if ($footerAddress): ?>
                        <p><?= $h($footerAddress) ?></p>
                    <?php else: ?>
                        <a href="<?= $url('/venues') ?>">Our venues</a>
                    <?php endif; ?>
                </div>

                <!-- Company contact information -->
                <div class="footer-col">
                    <p class="eyebrow eyebrow-muted">CONTACT</p>

                    <?php if ($footerCompany && $footerCompany->getEmail()): ?>
                        <a href="mailto:<?= $h($footerCompany->getEmail()) ?>">
                            <?= $h($footerCompany->getEmail()) ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($footerCompany && $footerCompany->getPhone()): ?>
                        <a href="tel:<?= $h(preg_replace('/[^+0-9]/', '', $footerCompany->getPhone())) ?>">
                            <?= $h($footerCompany->getPhone()) ?>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Display opening hours from the database -->
                <div class="footer-col">
                    <p class="eyebrow eyebrow-muted">OPENING HOURS</p>

                    <?php if ($footerOpeningHours): ?>
                        <ul class="footer-hours">

                            <?php foreach ($footerOpeningHours as $hour): ?>
                                <li>
                                    <span>
                                        <?= $h($footerDayNames[$hour->getDayOfWeek()] ?? '') ?>
                                    </span>
                                    <span>
                                        <?= $hour->getIsClosed()
                                            ? 'Closed'
                                            : $h(
                                                substr((string) $hour->getOpensAt(), 0, 5)
                                                . '–' .
                                                substr((string) $hour->getClosesAt(), 0, 5)
                                            )
                                        ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>

                        </ul>
                    <?php else: ?>
                        <p>Opening hours will be announced soon.</p>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Copyright and logout -->
            <div class="footer-bottom">
                <span>
                    &copy; <?= date('Y') ?> <?= $h($siteBrand) ?>
                </span>

                <?php if ($isLoggedIn): ?>
                    <form action="<?= $url('/logout') ?>" method="post">
                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= $h($_SESSION['csrf_token'] ?? '') ?>"
                        >
                        <button class="text-button" type="submit">Sign out</button>
                    </form>
                <?php endif; ?>
            </div>

        </div>
    </footer>

<?php endif; ?>

</body>
</html>