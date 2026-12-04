<?php
require_once __DIR__ . '/includes/config.php';

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($motDePasse, $user['mot_de_passe'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        header('Location: ' . ($user['role'] === 'admin' ? 'caisse.php' : 'index.php'));
        exit;
    }
    $erreur = 'Email ou mot de passe incorrect.';
}

$pageTitle = 'Connexion';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <h1>Connexion</h1>
</section>

<section class="container narrow">
    <?php if ($erreur): ?>
        <p class="alert"><?= h($erreur) ?></p>
    <?php endif; ?>
    <form method="post" class="form">
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Mot de passe
            <input type="password" name="mot_de_passe" required>
        </label>
        <button class="btn" type="submit">Se connecter</button>
    </form>
    <p class="hint">Compte admin : admin@boutique.tn / admin123</p>
    <p>Pas encore de compte ? <a href="inscription.php">Inscription</a></p>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
