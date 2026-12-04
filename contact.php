<?php
require_once __DIR__ . '/includes/config.php';

$ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = trim($_POST['nom'] ?? '') !== '' && trim($_POST['message'] ?? '') !== '';
}

$pageTitle = 'Contact';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <h1>Contact</h1>
</section>

<section class="container narrow">
    <?php if ($ok): ?>
        <p class="alert success">Message envoyé. Nous vous répondrons bientôt.</p>
    <?php endif; ?>
    <form method="post" class="form">
        <label>Nom
            <input type="text" name="nom" required>
        </label>
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Message
            <textarea name="message" required></textarea>
        </label>
        <button class="btn" type="submit">Envoyer</button>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
