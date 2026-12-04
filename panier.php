<?php
require_once __DIR__ . '/includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'retirer') {
        unset($_SESSION['panier'][$id]);
    } elseif ($action === 'maj') {
        $qte = (int) ($_POST['quantite'] ?? 0);
        if ($qte < 1) {
            unset($_SESSION['panier'][$id]);
        } else {
            $_SESSION['panier'][$id] = $qte;
        }
    } elseif ($action === 'vider') {
        unset($_SESSION['panier']);
    }

    header('Location: panier.php');
    exit;
}

$pageTitle = 'Panier';
require_once __DIR__ . '/includes/header.php';
$lignes = panier_lignes($pdo);
$total = panier_total($pdo);
?>

<section class="page-banner">
    <h1>Votre panier</h1>
</section>

<section class="container">
    <?php if (!$lignes): ?>
        <p class="alert">Le panier est vide. <a href="produits.php">Voir les produits</a></p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td><?= h($ligne['produit']['nom']) ?></td>
                        <td><?= argent((float) $ligne['produit']['prix']) ?></td>
                        <td>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="action" value="maj">
                                <input type="hidden" name="id" value="<?= (int) $ligne['produit']['id'] ?>">
                                <input type="number" name="quantite" min="1" value="<?= (int) $ligne['quantite'] ?>">
                                <button class="btn btn-small" type="submit">OK</button>
                            </form>
                        </td>
                        <td><?= argent($ligne['sous_total']) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="action" value="retirer">
                                <input type="hidden" name="id" value="<?= (int) $ligne['produit']['id'] ?>">
                                <button class="link-btn" type="submit">Retirer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="cart-footer">
            <strong>Total : <?= argent($total) ?></strong>
            <div>
                <form method="post" class="inline-form">
                    <input type="hidden" name="action" value="vider">
                    <button class="btn btn-ghost" type="submit">Vider</button>
                </form>
                <a class="btn" href="commande.php">Passer commande</a>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
