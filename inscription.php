<?php
require_once __DIR__ . '/includes/config.php';

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($nom === '' || $email === '' || strlen($motDePasse) < 4) {
        $erreur = 'Nom, email et mot de passe (4 caractères min.) sont obligatoires.';
    } else {
        try {
            $stmt = $pdo->prepare('
                INSERT INTO utilisateurs (nom, email, mot_de_passe, role)
                VALUES (?, ?, ?, ?)
            ');
            $stmt->execute([$nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT), 'client']);
            $_SESSION['user'] = [
                'id' => (int) $pdo->lastInsertId(),
                'nom' => $nom,
                'email' => $email,
                'role' => 'client',
            ];
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $erreur = 'Cet email est déjà utilisé.';
        }
    }
}

$pageTitle = 'Inscription';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <h1>Créer un compte</h1>
</section>

<section class="container narrow">
    <?php if ($erreur): ?>
        <p class="alert"><?= h($erreur) ?></p>
    <?php endif; ?>
    <form method="post" class="form">
        <label>Nom
            <input type="text" name="nom" required>
        </label>
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Mot de passe
            <input type="password" name="mot_de_passe" required minlength="4">
        </label>
        <button class="btn" type="submit">S'inscrire</button>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
