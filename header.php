<?php
require_once __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? 'Fashion Store';
$comptePanier = panier_count();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php">FASHION STORE</a>
    <nav class="nav-links">
        <a href="index.php">Accueil</a>
        <a href="produits.php?categorie=vetements">Vêtements</a>
        <a href="produits.php?categorie=chaussures">Chaussures</a>
        <a href="contact.php">Contact</a>
        <a href="caisse.php">Caisse</a>
        <a href="panier.php">🛒 Panier (<?= $comptePanier ?>)</a>
        <?php if (!empty($_SESSION['user'])): ?>
            <a href="deconnexion.php"><?= h($_SESSION['user']['nom']) ?> · Sortir</a>
        <?php else: ?>
            <a href="connexion.php">Connexion</a>
        <?php endif; ?>
    </nav>
</header>
