<?php
$basePath = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\");
?>

<main>
    <h1>Contact Us</h1>

    <p>Have a question? Send us a message.</p>

    <?php if (!empty($success)): ?>
        <p role="status">
            <?= htmlspecialchars($success, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p role="alert">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </p>
    <?php endif; ?>

    <form
        action="<?= htmlspecialchars(
            $basePath . "/contact",
            ENT_QUOTES,
            "UTF-8"
        ) ?>"
        method="POST"
    >
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(
                $csrfToken,
                ENT_QUOTES,
                "UTF-8"
            ) ?>"
        >

        <div>
            <label for="name">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                required
                value="<?= htmlspecialchars(
                    $values["name"] ?? "",
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>"
            >
        </div>

        <div>
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="190"
                required
                value="<?= htmlspecialchars(
                    $values["email"] ?? "",
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>"
            >
        </div>

        <div>
            <label for="subject">Subject</label>
            <input
                type="text"
                id="subject"
                name="subject"
                maxlength="150"
                required
                value="<?= htmlspecialchars(
                    $values["subject"] ?? "",
                    ENT_QUOTES,
                    "UTF-8"
                ) ?>"
            >
        </div>

        <div>
            <label for="message">Message</label>
            <textarea
                id="message"
                name="message"
                rows="6"
                maxlength="5000"
                required
            ><?= htmlspecialchars(
                $values["message"] ?? "",
                ENT_QUOTES,
                "UTF-8"
            ) ?></textarea>
        </div>

        <button type="submit">
            Send Message
        </button>
    </form>
</main>
