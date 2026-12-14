<?php
// Get the base URL path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

// Define the management links displayed on the admin dashboard
$adminShortcuts = [
    ['Bookings', '/admin/bookings', 'Review customer bookings and invoices'],
    ['Movies', '/admin/movies', 'Manage the movie catalogue'],
    ['Showings', '/admin/showings', 'Schedule movie screenings'],
    ['News', '/admin/news', 'Publish cinema news'],
    ['Company information', '/admin/company', 'Update cinema contact details'],
    ['Opening hours', '/admin/opening-hours', 'Edit the hours shown in the public footer'],
];
?>

<section class="admin-dashboard" aria-label="Administration dashboard">

    <!-- Display booking statistics -->
    <div class="admin-stat-grid">
        <?php foreach ([
            'Total bookings' => 'totalBookings',
            'Confirmed' => 'confirmedBookings',
            'Pending' => 'pendingBookings',
            'Cancelled' => 'cancelledBookings'
        ] as $name => $key): ?>

            <div class="admin-stat">
                <p><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></p>
                <strong><?= (int) ($stats[$key] ?? 0) ?></strong>
            </div>

        <?php endforeach; ?>
    </div>

    <!-- Display management shortcuts -->
    <h2>Management</h2>

    <div class="admin-link-grid">
        <?php foreach ($adminShortcuts as [$label, $href, $description]): ?>

            <a class="admin-link-card"
               href="<?= htmlspecialchars($basePath . $href, ENT_QUOTES, 'UTF-8') ?>">

                <h3><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></p>
                <span>Open →</span>

            </a>

        <?php endforeach; ?>
    </div>

</section>
