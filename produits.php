<?php
$pageTitle = 'Nos Produits';
require_once __DIR__ . '/includes/header.php';

$filtre = $_GET['filtre'] ?? 'all';
$search = trim($_GET['search'] ?? '');

$sql = 'SELECT * FROM produits WHERE 1=1';
$params = [];

if ($filtre === 'sneakers') {
    $sql .= ' AND (nom LIKE ? OR categorie = ?)';
    $params[] = '%Sneakers%';
    $params[] = 'chaussures';
    $titre = 'Nos Sneakers';
} elseif ($filtre === 'robes') {
    $sql .= ' AND nom LIKE ?';
    $params[] = '%Robe%';
    $titre = 'Nos Robes';
} elseif ($filtre === 'tshirts') {
    $sql .= ' AND nom LIKE ?';
    $params[] = '%T-shirt%';
    $titre = 'Nos T-shirts';
} elseif ($filtre === 'vetements') {
    $sql .= ' AND categorie = ?';
    $params[] = 'vetements';
    $titre = 'Vêtements';
} elseif ($filtre === 'chaussures') {
    $sql .= ' AND categorie = ?';
    $params[] = 'chaussures';
    $titre = 'Chaussures';
} else {
    $titre = 'Tous les produits';
}

if ($search !== '') {
    $sql .= ' AND (nom LIKE ? OR description LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$sql .= ' ORDER BY nom ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produits = $stmt->fetchAll();
?>

<section class="page-banner">
    <h1><?= h($titre) ?></h1>
</section>

<section class="container">
    <div class="filters" style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 24px;">
        <a class="chip <?= $filtre === 'all' ? 'active' : '' ?>" href="produits.php">🌟 Tout</a>
        <a class="chip <?= $filtre === 'sneakers' ? 'active' : '' ?>" href="produits.php?filtre=sneakers">👟 Sneakers</a>
        <a class="chip <?= $filtre === 'robes' ? 'active' : '' ?>" href="produits.php?filtre=robes">👗 Robes</a>
        <a class="chip <?= $filtre === 'tshirts' ? 'active' : '' ?>" href="produits.php?filtre=tshirts">👕 T-Shirts</a>
        <a class="chip <?= $filtre === 'vetements' ? 'active' : '' ?>" href="produits.php?filtre=vetements">Vêtements</a>
        <a class="chip <?= $filtre === 'chaussures' ? 'active' : '' ?>" href="produits.php?filtre=chaussures">Chaussures</a>
    </div>

    <div class="products">
        <?php if (empty($produits)): ?>
            <p style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #666;">
                Aucun produit ne correspond à vos critères.
            </p>
        <?php else: ?>
            <?php foreach ($produits as $produit): ?>
                <div class="product">
                    <img src="<?= h($produit['image']) ?>" alt="<?= h($produit['nom']) ?>">
                    <div class="product-info">
                        <h3><?= h($produit['nom']) ?></h3>
                        <p><?= h($produit['description']) ?></p>
                        <div class="price"><?= argent((float) $produit['prix']) ?></div>
                        <a href="produit.php?id=<?= (int) $produit['id'] ?>" class="btn">Voir produit</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>