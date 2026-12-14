<?php
// Helper function for safe HTML output
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<main class="subpage">
    <div class="container">

        <!-- Page heading -->
        <p class="eyebrow">Journal</p>
        <h1>News</h1>

        <!-- Display a message if no news articles are available -->
        <?php if (!$news): ?>

            <div class="empty-state">
                No published news available yet.
            </div>

        <?php else: ?>

            <!-- Display all published news articles -->
            <?php foreach ($news as $index => $article): ?>
                <article class="news-list-article">

                    <!-- Article number -->
                    <span class="news-index">
                        <?= sprintf('%02d', $index + 1) ?>
                    </span>

                    <div>
                        <!-- Publication date -->
                        <p class="eyebrow">
                            <?= $article->getPublishedAt()
                                ? $h(date('d.m.Y', strtotime($article->getPublishedAt())))
                                : 'News' ?>
                        </p>

                        <!-- Article title -->
                        <h2><?= $h($article->getTitle()) ?></h2>

                        <!-- Article content with line breaks -->
                        <p>
                            <?= nl2br($h($article->getContent())) ?>
                        </p>
                    </div>

                </article>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>
</main>
