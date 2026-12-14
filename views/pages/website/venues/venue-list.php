<?php
// Helper function for safe HTML output
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<main class="subpage">
    <div class="container">

        <!-- Page heading and introduction -->
        <p class="eyebrow">Our spaces</p>
        <h1>Venues</h1>

        <p class="lead">
            Our screening rooms, each designed around the simple
            pleasure of watching a great film together.
        </p>

        <!-- Display a message if no active venues are available -->
        <?php if (!$venues): ?>

            <div class="empty-state">
                There are no active venues available yet.
            </div>

        <?php else: ?>

            <!-- Display all active cinema venues -->
            <div class="venue-list">

                <?php foreach ($venues as $index => $venue): ?>
                    <article class="venue-row">

                        <!-- Venue number (01, 02, 03...) -->
                        <span class="venue-number">
                            <?= sprintf('%02d', $index + 1) ?>
                        </span>

                        <!-- Venue name -->
                        <h2><?= $h($venue->getName()) ?></h2>

                        <!-- Venue description and seat capacity -->
                        <p>
                            <?= $h($venue->getDescription() ?: 'Discover our screening room.') ?>

                            <span class="muted">
                                · <?= (int) $venue->getSeatCount() ?> seats
                            </span>
                        </p>

                    </article>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</main>
