<?php
// Get the base URL path of the application
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

// Helper function for safe HTML output
$h = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<main class="subpage">
    <div class="container contact-grid">

        <!-- CONTACT INFORMATION -->
        <section class="contact-information">
            <p class="eyebrow">Get in touch</p>
            <h1>Contact us</h1>

            <p class="lead">
                Questions about a screening, accessibility or your visit?
                We would be happy to help.
            </p>

            <!-- Display company contact details from the database -->
            <?php if ($company): ?>

                <!-- Company email -->
                <div class="contact-detail">
                    <p class="eyebrow">Email</p>
                    <a href="mailto:<?= $h($company->getEmail()) ?>">
                        <?= $h($company->getEmail()) ?>
                    </a>
                </div>

                <!-- Company phone number -->
                <?php if ($company->getPhone()): ?>
                    <div class="contact-detail">
                        <p class="eyebrow">Phone</p>
                        <a href="tel:<?= $h(preg_replace('/[^+0-9]/', '', $company->getPhone())) ?>">
                            <?= $h($company->getPhone()) ?>
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Company address -->
                <?php if ($company->getAddress()): ?>
                    <div class="contact-detail">
                        <p class="eyebrow">Address</p>
                        <p><?= $h($company->getAddress()) ?></p>
                    </div>
                <?php endif; ?>

            <?php else: ?>

                <!-- Fallback when company information is unavailable -->
                <div class="contact-detail">
                    <p class="eyebrow">Email</p>
                    <p>Send your message using the form.</p>
                </div>

            <?php endif; ?>
        </section>

        <!-- CONTACT FORM -->
        <section class="form-card" aria-label="Contact form">

            <!-- Display success message after sending -->
            <?php if (!empty($success)): ?>
                <p class="form-alert success" role="status">
                    <?= $h($success) ?>
                </p>
            <?php endif; ?>

            <!-- Display validation or sending errors -->
            <?php if (!empty($error)): ?>
                <p class="form-alert" role="alert">
                    <?= $h($error) ?>
                </p>
            <?php endif; ?>

            <!-- Send the contact form using POST -->
            <form action="<?= $h($basePath . '/contact') ?>" method="POST">

                <!-- CSRF token protects the form submission -->
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $h($csrfToken) ?>"
                >

                <!-- Full name -->
                <div class="form-field">
                    <label for="name">Full name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        placeholder="Your name"
                        maxlength="100"
                        required
                        value="<?= $h($values['name'] ?? '') ?>"
                    >
                </div>

                <!-- Email address -->
                <div class="form-field">
                    <label for="email">Email address</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        placeholder="you@email.com"
                        maxlength="190"
                        required
                        value="<?= $h($values['email'] ?? '') ?>"
                    >
                </div>

                <!-- Message subject -->
                <div class="form-field">
                    <label for="subject">Subject</label>
                    <input
                        id="subject"
                        name="subject"
                        type="text"
                        placeholder="What is your message about?"
                        maxlength="150"
                        required
                        value="<?= $h($values['subject'] ?? '') ?>"
                    >
                </div>

                <!-- Message content -->
                <div class="form-field">
                    <label for="message">Message</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="How can we help?"
                        maxlength="5000"
                        required
                    ><?= $h($values['message'] ?? '') ?></textarea>
                </div>

                <!-- Submit the contact form -->
                <button class="button button-primary" type="submit">
                    Send message
                </button>

            </form>
        </section>

    </div>
</main>
