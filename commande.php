<?php
require_once __DIR__ . '/includes/config.php';

$lignes = panier_lignes($pdo);
$total = panier_total($pdo);
$erreur = '';

if (!$lignes) {
    header('Location: panier.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $paiement = $_POST['paiement'] ?? 'espèces';

    if ($nom === '' || $telephone === '' || $adresse === '') {
        $erreur = 'Merci de remplir tous les champs.';
    } else {
        $venteLignes = [];
        foreach ($lignes as $ligne) {
            $venteLignes[] = [
                'produit_id' => (int) $ligne['produit']['id'],
                'nom' => $ligne['produit']['nom'],
                'quantite' => (int) $ligne['quantite'],
                'prix' => (float) $ligne['produit']['prix'],
            ];
        }
        $venteId = enregistrer_vente($pdo, $venteLignes, $nom, 'boutique', $paiement);
        unset($_SESSION['panier']);
        $pageTitle = 'Commande confirmée';
        require_once __DIR__ . '/includes/header.php';
        ?>
        <section class="container">
            <div class="alert success">
                Commande n°<?= $venteId ?> enregistrée. Merci <?= h($nom) ?> !
                Total : <?= argent($total) ?>.
            </div>
            <p>
                <a class="btn" href="caisse.php">Voir la caisse</a>
                <a class="btn btn-ghost" href="produits.php">Continuer les achats</a>
            </p>
        </section>
        <?php
        require_once __DIR__ . '/includes/footer.php';
        exit;
    }
}

$pageTitle = 'Commande';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <h1>Finaliser la commande</h1>
</section>

<section class="container checkout">
    <?php if ($erreur): ?>
        <p class="alert"><?= h($erreur) ?></p>
    <?php endif; ?>

    <div class="checkout-grid">
        <form method="post" class="form">
            <label>Nom complet
                <input type="text" name="nom" required value="<?= h($_POST['nom'] ?? ($_SESSION['user']['nom'] ?? '')) ?>">
            </label>
            <label>Téléphone
                <input type="text" name="telephone" required value="<?= h($_POST['telephone'] ?? '') ?>">
            </label>
            <label>Adresse
                <textarea name="adresse" required><?= h($_POST['adresse'] ?? '') ?></textarea>
            </label>
            <label>Paiement
                <select name="paiement">
                    <option value="espèces">Espèces</option>
                    <option value="carte">Carte</option>
                </select>
            </label>
            <button class="btn" type="submit">Confirmer la commande</button>
        </form>

        <aside class="summary">
            <h2>Récapitulatif</h2>
            <?php foreach ($lignes as $ligne): ?>
                <p><?= (int) $ligne['quantite'] ?> × <?= h($ligne['produit']['nom']) ?>
                    <span><?= argent($ligne['sous_total']) ?></span>
                </p>
            <?php endforeach; ?>
            <p class="summary-total">Total <span><?= argent($total) ?></span></p>
        </aside>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
