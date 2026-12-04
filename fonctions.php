<?php

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function argent(float $montant): string
{
    return number_format($montant, 2, ',', ' ') . ' TND';
}

function panier_count(): int
{
    $total = 0;
    foreach ($_SESSION['panier'] ?? [] as $qte) {
        $total += (int) $qte;
    }
    return $total;
}

function produit_par_id(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM produits WHERE id = ?');
    $stmt->execute([$id]);
    $produit = $stmt->fetch();
    return $produit ?: null;
}

function panier_lignes(PDO $pdo): array
{
    $lignes = [];
    foreach ($_SESSION['panier'] ?? [] as $id => $qte) {
        $produit = produit_par_id($pdo, (int) $id);
        if (!$produit || $qte < 1) {
            continue;
        }
        $lignes[] = [
            'produit' => $produit,
            'quantite' => (int) $qte,
            'sous_total' => (float) $produit['prix'] * (int) $qte,
        ];
    }
    return $lignes;
}

function panier_total(PDO $pdo): float
{
    $total = 0;
    foreach (panier_lignes($pdo) as $ligne) {
        $total += $ligne['sous_total'];
    }
    return $total;
}

function enregistrer_vente(PDO $pdo, array $lignes, string $client, string $source, string $paiement): int
{
    if (!$lignes) {
        throw new RuntimeException('Aucune ligne à encaisser.');
    }

    $total = 0;
    foreach ($lignes as $ligne) {
        $total += $ligne['prix'] * $ligne['quantite'];
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('
            INSERT INTO ventes (client, source, paiement, total)
            VALUES (?, ?, ?, ?)
        ');
        $stmt->execute([$client, $source, $paiement, $total]);
        $venteId = (int) $pdo->lastInsertId();

        $ligneStmt = $pdo->prepare('
            INSERT INTO vente_lignes (vente_id, produit_id, nom, quantite, prix)
            VALUES (?, ?, ?, ?, ?)
        ');
        $stockStmt = $pdo->prepare('UPDATE produits SET stock = GREATEST(stock - ?, 0) WHERE id = ?');

        foreach ($lignes as $ligne) {
            $ligneStmt->execute([
                $venteId,
                $ligne['produit_id'],
                $ligne['nom'],
                $ligne['quantite'],
                $ligne['prix'],
            ]);
            $stockStmt->execute([$ligne['quantite'], $ligne['produit_id']]);
        }

        $pdo->commit();
        return $venteId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function est_admin(): bool
{
    return ($_SESSION['user']['role'] ?? '') === 'admin';
}

function categorie_label(string $categorie): string
{
    return $categorie === 'chaussures' ? 'Chaussures' : 'Vêtements';
}
