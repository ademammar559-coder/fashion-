<?php
require_once __DIR__ . '/includes/config.php';

$_SESSION['ticket'] = $_SESSION['ticket'] ?? [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'ajouter') {
        $id = (int) ($_POST['produit_id'] ?? 0);
        $produit = produit_par_id($pdo, $id);
        if ($produit) {
            $_SESSION['ticket'][$id] = ($_SESSION['ticket'][$id] ?? 0) + 1;
        }
    } elseif ($action === 'retirer') {
        $id = (int) ($_POST['produit_id'] ?? 0);
        unset($_SESSION['ticket'][$id]);
    } elseif ($action === 'vider') {
        $_SESSION['ticket'] = [];
    } elseif ($action === 'encaisser') {
        $lignes = [];
        foreach ($_SESSION['ticket'] as $id => $qte) {
            $produit = produit_par_id($pdo, (int) $id);
            if (!$produit || $qte < 1) {
                continue;
            }
            $lignes[] = [
                'produit_id' => (int) $produit['id'],
                'nom' => $produit['nom'],
                'quantite' => (int) $qte,
                'prix' => (float) $produit['prix'],
            ];
        }
        if ($lignes) {
            $client = trim($_POST['client'] ?? '') ?: 'Client caisse';
            $paiement = $_POST['paiement'] ?? 'espèces';
            $venteId = enregistrer_vente($pdo, $lignes, $client, 'caisse', $paiement);
            $_SESSION['ticket'] = [];
            $message = 'Vente n°' . $venteId . ' encaissée.';
        } else {
            $message = 'Ajoutez au moins un produit au ticket.';
        }
    }
}

$produits = $pdo->query('SELECT * FROM produits ORDER BY nom')->fetchAll();

$ticket = [];
$ticketTotal = 0;
foreach ($_SESSION['ticket'] as $id => $qte) {
    $produit = produit_par_id($pdo, (int) $id);
    if (!$produit) {
        continue;
    }
    $sousTotal = (float) $produit['prix'] * (int) $qte;
    $ticketTotal += $sousTotal;
    $ticket[] = ['produit' => $produit, 'quantite' => (int) $qte, 'sous_total' => $sousTotal];
}

$caJour = (float) $pdo->query("SELECT COALESCE(SUM(total), 0) FROM ventes WHERE DATE(date_vente) = CURDATE()")->fetchColumn();
$nbJour = (int) $pdo->query("SELECT COUNT(*) FROM ventes WHERE DATE(date_vente) = CURDATE()")->fetchColumn();
$caTotal = (float) $pdo->query('SELECT COALESCE(SUM(total), 0) FROM ventes')->fetchColumn();
$nbTotal = (int) $pdo->query('SELECT COUNT(*) FROM ventes')->fetchColumn();

$ventes = $pdo->query('
    SELECT * FROM ventes
    ORDER BY date_vente DESC
    LIMIT 40
')->fetchAll();

$lignesParVente = [];
if ($ventes) {
    $ids = implode(',', array_map('intval', array_column($ventes, 'id')));
    $details = $pdo->query("SELECT * FROM vente_lignes WHERE vente_id IN ($ids)")->fetchAll();
    foreach ($details as $ligne) {
        $lignesParVente[$ligne['vente_id']][] = $ligne;
    }
}

$pageTitle = 'Caisse';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <h1>Caisse</h1>
    <p>Encaisser et suivre les ventes</p>
</section>

<section class="container">
    <div class="stats">
        <div class="stat-card">
            <span>Ventes aujourd'hui</span>
            <strong><?= $nbJour ?></strong>
        </div>
        <div class="stat-card">
            <span>Chiffre du jour</span>
            <strong><?= argent($caJour) ?></strong>
        </div>
        <div class="stat-card">
            <span>Total des ventes</span>
            <strong><?= argent($caTotal) ?></strong>
            <small><?= $nbTotal ?> ticket(s)</small>
        </div>
    </div>

    <?php if ($message): ?>
        <p class="alert success"><?= h($message) ?></p>
    <?php endif; ?>

    <div class="caisse-layout">
        <div>
            <h2>Produits</h2>
            <div class="caisse-products">
                <?php foreach ($produits as $produit): ?>
                    <form method="post" class="caisse-item">
                        <input type="hidden" name="action" value="ajouter">
                        <input type="hidden" name="produit_id" value="<?= (int) $produit['id'] ?>">
                        <img src="<?= h($produit['image']) ?>" alt="<?= h($produit['nom']) ?>">
                        <div>
                            <strong><?= h($produit['nom']) ?></strong>
                            <span><?= argent((float) $produit['prix']) ?></span>
                            <button class="btn btn-small" type="submit">Ajouter</button>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>

        <aside class="ticket">
            <h2>Ticket en cours</h2>
            <?php if (!$ticket): ?>
                <p>Aucun article.</p>
            <?php else: ?>
                <?php foreach ($ticket as $ligne): ?>
                    <div class="ticket-line">
                        <span><?= (int) $ligne['quantite'] ?> × <?= h($ligne['produit']['nom']) ?></span>
                        <span><?= argent($ligne['sous_total']) ?></span>
                        <form method="post">
                            <input type="hidden" name="action" value="retirer">
                            <input type="hidden" name="produit_id" value="<?= (int) $ligne['produit']['id'] ?>">
                            <button class="link-btn" type="submit">×</button>
                        </form>
                    </div>
                <?php endforeach; ?>
                <p class="summary-total">Total <span><?= argent($ticketTotal) ?></span></p>
                <form method="post" class="form">
                    <input type="hidden" name="action" value="encaisser">
                    <label>Client
                        <input type="text" name="client" placeholder="Nom du client">
                    </label>
                    <label>Paiement
                        <select name="paiement">
                            <option value="espèces">Espèces</option>
                            <option value="carte">Carte</option>
                        </select>
                    </label>
                    <button class="btn" type="submit">Encaisser</button>
                </form>
                <form method="post">
                    <input type="hidden" name="action" value="vider">
                    <button class="btn btn-ghost" type="submit">Annuler le ticket</button>
                </form>
            <?php endif; ?>
        </aside>
    </div>

    <h2 class="section-title">Historique des ventes</h2>
    <?php if (!$ventes): ?>
        <p class="alert">Aucune vente pour le moment. Encaisssez un ticket ou passez une commande.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Source</th>
                    <th>Paiement</th>
                    <th>Détail</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventes as $vente): ?>
                    <tr>
                        <td><?= (int) $vente['id'] ?></td>
                        <td><?= h(date('d/m/Y H:i', strtotime($vente['date_vente']))) ?></td>
                        <td><?= h($vente['client']) ?></td>
                        <td><?= h($vente['source']) ?></td>
                        <td><?= h($vente['paiement']) ?></td>
                        <td>
                            <?php foreach ($lignesParVente[$vente['id']] ?? [] as $ligne): ?>
                                <?= (int) $ligne['quantite'] ?> × <?= h($ligne['nom']) ?><br>
                            <?php endforeach; ?>
                        </td>
                        <td><?= argent((float) $vente['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
