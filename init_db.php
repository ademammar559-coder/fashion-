<?php

function initialiser_base(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS produits (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(120) NOT NULL,
            description TEXT NOT NULL,
            prix DECIMAL(10,2) NOT NULL,
            image VARCHAR(255) NOT NULL,
            categorie VARCHAR(40) NOT NULL,
            stock INT NOT NULL DEFAULT 20
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS utilisateurs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL UNIQUE,
            mot_de_passe VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'client'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS ventes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            date_vente DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            client VARCHAR(160) NOT NULL,
            source VARCHAR(20) NOT NULL,
            paiement VARCHAR(30) NOT NULL,
            total DECIMAL(10,2) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS vente_lignes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            vente_id INT NOT NULL,
            produit_id INT NOT NULL,
            nom VARCHAR(120) NOT NULL,
            quantite INT NOT NULL,
            prix DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (vente_id) REFERENCES ventes(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // Liste des modèles complets : Sneakers, Robes, T-shirts et classiques
    $tousLesProduits = [
        // Sneakers
        ['Sneakers Classic', 'Sneakers confortables pour tous les jours.', 159.90, 'images/produits/sneakers4.jpg', 'chaussures', 18],
        ['Sneakers Urban Velocity X', 'Baskets de running urbain, mesh respirant et semelle amortissante.', 129.90, 'images/produits/sneakers1.jpg', 'chaussures', 20],
        ['Sneakers Retro Chunky Pastel', 'Inspiration années 90, daim pastel et grand confort de marche.', 114.50, 'images/produits/sneakers2.jpg', 'chaussures', 15],
        ['Sneakers Street High-Top Pro', 'Basket montante streetwear, cheville renforcée et semelle cousue.', 145.00, 'images/produits/sneakers3.jpg', 'chaussures', 12],
        
        // Robes
        ['Robe Élégante', 'Robe élégante et moderne pour vos sorties et soirées.', 129.90, 'images/produits/robe1.jpg', 'vetements', 12],
        ['Robe Bohème d\'Été à Fleurs', 'Robe légère fluide aux motifs floraux délicats, col en V.', 69.90, 'images/produits/robe.jpg', 'vetements', 20],
        ['Robe de Soirée Satinée', 'Robe cocktail en satin soyeux avec fente latérale élégante.', 119.00, 'images/produits/robe3.jpg', 'vetements', 10],
        ['Robe Chemise Lin & Coton', 'Coupe décontractée et chic en lin naturel avec boutons nacrés.', 79.50, 'images/produits/robe4.jpg', 'vetements', 15],

        // T-shirts
        ['T-shirt Premium', 'T-shirt moderne en coton, coupe confortable.', 49.90, 'images/produits/tshirt1.jpg', 'vetements', 30],
        ['T-shirt Essentiel Coton Bio', '100% coton biologique peigné 220 g/m², col rond indéformable.', 29.90, 'images/produits/tshirt2.jpg', 'vetements', 40],
        ['T-shirt Noir Minimaliste', 'Design épuré et silhouette structurée en coton dense anti-décoloration.', 34.00, 'images/produits/tshirt3.jpg', 'vetements', 35],
        ['T-shirt Streetwear Vintage', 'Sérigraphie rétro style californien délavé.', 39.90, 'images/produits/tshirt4.jpg', 'vetements', 22],
        ['T-shirt Oversize Boxy Fit', 'Coupe large boxy à épaules tombantes, jersey lourd 280 g/m².', 44.50, 'images/produits/tshirt5.jpg', 'vetements', 18],

        // Autres
        ['Jean Slim', 'Jean moderne et confortable, denim stretch.', 89.90, 'images/produits/jean.jpg', 'vetements', 25],
    ];

    $insert = $pdo->prepare('
        INSERT INTO produits (nom, description, prix, image, categorie, stock)
        VALUES (?, ?, ?, ?, ?, ?)
    ');

    $check = $pdo->prepare('SELECT COUNT(*) FROM produits WHERE nom = ?');

    foreach ($tousLesProduits as $p) {
        $check->execute([$p[0]]);
        if ((int) $check->fetchColumn() === 0) {
            $insert->execute($p);
        }
    }

    $users = (int) $pdo->query('SELECT COUNT(*) FROM utilisateurs')->fetchColumn();
    if ($users === 0) {
        $insertUser = $pdo->prepare('
            INSERT INTO utilisateurs (nom, email, mot_de_passe, role)
            VALUES (?, ?, ?, ?)
        ');
        $insertUser->execute([
            'Administrateur',
            'admin@boutique.tn',
            password_hash('admin123', PASSWORD_DEFAULT),
            'admin',
        ]);
        $insertUser->execute([
            'Client Demo',
            'client@boutique.tn',
            password_hash('client123', PASSWORD_DEFAULT),
            'client',
        ]);
    }
}