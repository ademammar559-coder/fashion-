p<?php
require_once __DIR__ . '/includes/config.php';

$id = (int) ($_GET['id'] ?? 0);
$produit = produit_par_id($pdo, $id);
if (!$produit) {
    http_response_code(404);
    $pageTitle = 'Produit introuvable';
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="container"><p class="alert">Produit introuvable.</p></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qte = max(1, (int) ($_POST['quantite'] ?? 1));
    $_SESSION['panier'][$produit['id']] = ($_SESSION['panier'][$produit['id']] ?? 0) + $qte;
    header('Location: panier.php');
    exit;
}

$pageTitle = $produit['nom'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="container product-detail">
    <img src="<?= h($produit['image']) ?>" alt="<?= h($produit['nom']) ?>">
    <div>
        <p class="badge"><?= h(categorie_label($produit['categorie'])) ?></p>
        <h1><?= h($produit['nom']) ?></h1>
        <p><?= h($produit['description']) ?></p>
        <div class="price"><?= argent((float) $produit['prix']) ?></div>
        <p>Stock : <?= (int) $produit['stock'] ?></p>
        <form method="post" class="add-form">
            <label>
                Quantité
                <input type="number" name="quantite" value="1" min="1" max="<?= max(1, (int) $produit['stock']) ?>">
            </label>
            <button type="submit" class="btn">Ajouter au panier</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
