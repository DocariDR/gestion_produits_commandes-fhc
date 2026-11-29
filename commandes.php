<?php
require_once 'auth.php';
require_once 'config.php';
require_once 'layout.php';

requireLogin();

$errors = [];
$success = false;

$old = [
    'contact'            => '',
    'produit_id'         => '',
    'quantite_commandee' => '',
];

// Liste des produits pour le <select>
$produits = $pdo->query('SELECT id, nom_produit, prix_unitaire, quantite_stock FROM produits ORDER BY nom_produit')->fetchAll();
$produitsById = [];
foreach ($produits as $p) {
    $produitsById[$p['id']] = $p;
}

class StockInsuffisantException extends Exception {}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $contact             = trim($_POST['contact'] ?? '');
        $produit_id          = trim($_POST['produit_id'] ?? '');
        $quantite_commandee  = trim($_POST['quantite_commandee'] ?? '');

        $old = compact('contact', 'produit_id', 'quantite_commandee');

        // Validation 
        if ($contact === '') {
            $errors['contact'] = 'Le contact est obligatoire.';
        } elseif (!ctype_digit($contact)) {
            $errors['contact'] = 'Le contact ne doit contenir que des chiffres.';
        }

        $produitSelectionne = null;
        if ($produit_id === '' || !isset($produitsById[$produit_id])) {
            $errors['produit_id'] = 'Veuillez sélectionner un produit valide.';
        } else {
            $produitSelectionne = $produitsById[$produit_id];
        }

        if ($quantite_commandee === '') {
            $errors['quantite_commandee'] = 'La quantité est obligatoire.';
        } elseif (!ctype_digit($quantite_commandee) || (int)$quantite_commandee <= 0) {
            $errors['quantite_commandee'] = 'La quantité doit être un nombre entier positif.';
        } elseif ($produitSelectionne !== null && (int)$quantite_commandee > (int)$produitSelectionne['quantite_stock']) {
            $errors['quantite_commandee'] = 'La quantité demandée dépasse le stock disponible (' . $produitSelectionne['quantite_stock'] . ').';
        }

        // Insertion si aucune erreur 
        if (empty($errors)) {
            $montant_total = (float)$produitSelectionne['prix_unitaire'] * (int)$quantite_commandee;

            $pdo->beginTransaction();
            try {
                // Verrou sur la ligne du produit : relecture du stock après verrouillage
                $stmtVerrou = $pdo->prepare('SELECT quantite_stock FROM produits WHERE id = :id FOR UPDATE');
                $stmtVerrou->execute([':id' => (int)$produit_id]);
                $stockActuel = (int)$stmtVerrou->fetchColumn();

                if ((int)$quantite_commandee > $stockActuel) {
                    throw new StockInsuffisantException('stock');
                }

                $stmt = $pdo->prepare(
                    'INSERT INTO commandes (utilisateur_id, contact, produit_id, quantite_commandee, montant_total)
                    VALUES (:utilisateur_id, :contact, :produit_id, :quantite_commandee, :montant_total)'
                );
                $stmt->execute([
                    ':utilisateur_id'     => (int)$_SESSION['user_id'],
                    ':contact'            => $contact,
                    ':produit_id'         => (int)$produit_id,
                    ':quantite_commandee' => (int)$quantite_commandee,
                    ':montant_total'      => $montant_total
                ]);

                // décrémenter le stock du produit
                $stmtStock = $pdo->prepare(
                    'UPDATE produits SET quantite_stock = quantite_stock - :qte WHERE id = :id'
                );
                $stmtStock->execute([
                    ':qte' => (int)$quantite_commandee,
                    ':id'  => (int)$produit_id,
                ]);

                $pdo->commit();
                $success = true;

                // Rafraîchir la liste des produits (stock mis à jour)
                $produits = $pdo->query('SELECT id, nom_produit, prix_unitaire, quantite_stock FROM produits ORDER BY nom_produit')->fetchAll();
                $produitsById = [];
                
                foreach ($produits as $p) {
                    $produitsById[$p['id']] = $p;
                }

                $old = [
                    'contact'            => '',
                    'produit_id'         => '',
                    'quantite_commandee' => '',
                ];
            } catch (StockInsuffisantException $e) {
                $pdo->rollBack();
                $errors['quantite_commandee'] = 'La quantité demandée dépasse le stock disponible (' . $stockActuel . ').';
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors['general'] = "Une erreur est survenue lors de l'enregistrement de la commande.";
            }
        }
    }else {
        $errors['csrf'] = 'Jeton de sécurité invalide, merci de réessayer.';
    }
}

// Filtres (réservés à l'administrateur) 
$filtreMois       = trim($_GET['mois'] ?? '');
$filtreDateDebut  = trim($_GET['date_debut'] ?? '');
$filtreDateFin    = trim($_GET['date_fin'] ?? '');

$whereClauses = [];
$params = [];

if (!isAdmin()) {
    // Un utilisateur ne voit que ses propres commandes
    $whereClauses[] = 'c.utilisateur_id = :utilisateur_id';
    $params[':utilisateur_id'] = (int)$_SESSION['user_id'];
} else {
    if ($filtreMois !== '' && preg_match('/^\d{4}-\d{2}$/', $filtreMois)) {
        $whereClauses[] = "DATE_FORMAT(c.date_commande, '%Y-%m') = :mois";
        $params[':mois'] = $filtreMois;
    } elseif ($filtreDateDebut !== '' && $filtreDateFin !== '') {
        $whereClauses[] = 'DATE(c.date_commande) BETWEEN :date_debut AND :date_fin';
        $params[':date_debut'] = $filtreDateDebut;
        $params[':date_fin']   = $filtreDateFin;
    }
}

$parPage = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

// Total filtré (pour le nombre de pages) et somme cumulée sur TOUT le filtré, pas juste la page affichée
$sqlCount = 'SELECT COUNT(*), COALESCE(SUM(montant_total), 0) FROM commandes c';
if (!empty($whereClauses)) {
    $sqlCount .= ' WHERE ' . implode(' AND ', $whereClauses);
}
$stmtCount = $pdo->prepare($sqlCount);
$stmtCount->execute($params);
[$totalCommandes, $totalCumule] = $stmtCount->fetch(PDO::FETCH_NUM);
$totalCommandes = (int)$totalCommandes;
$totalCumule = (float)$totalCumule;

$totalPages = (int)ceil($totalCommandes / $parPage);
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}
$sql = 'SELECT c.*, p.nom_produit, u.nom AS nom_utilisateur, u.prenom AS prenom_utilisateur, u.email AS email_utilisateur
        FROM commandes c
        JOIN produits p ON p.id = c.produit_id
        JOIN utilisateurs u ON u.id = c.utilisateur_id';

if (!empty($whereClauses)) {
    $sql .= ' WHERE ' . implode(' AND ', $whereClauses);
}

$sql .= ' ORDER BY c.id DESC LIMIT :limit OFFSET :offset';

$offset = ($page - 1) * $parPage;
$stmtCommandes = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmtCommandes->bindValue($key, $value);
}
$stmtCommandes->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmtCommandes->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtCommandes->execute();
$commandes = $stmtCommandes->fetchAll();

// Liste des mois disponibles pour le filtre admin
$moisDisponibles = [];
if (isAdmin()) {
    $moisDisponibles = $pdo->query(
        "SELECT DISTINCT DATE_FORMAT(date_commande, '%Y-%m') AS mois FROM commandes ORDER BY mois DESC"
    )->fetchAll(PDO::FETCH_COLUMN);
}

// Données produits envoyées au JS pour le calcul dynamique du prix
$produitsJson = json_encode(array_map(function ($p) {
    return [
        'id'    => (int)$p['id'],
        'prix'  => (float)$p['prix_unitaire'],
        'stock' => (int)$p['quantite_stock'],
    ];
}, $produits));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des commandes</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php renderHeader('commandes'); ?>

<main>
    <div class="content-wrapper">
        <!-- <p class="intro">
            Passez une nouvelle commande pour un client. Le prix total se calcule
            automatiquement en fonction du produit et de la quantité choisis.
        </p> -->
    
        <div class="card">
            <h2><?= isAdmin() ? 'Toutes les commandes' : 'Mes commandes' ?></h2>
    
            <?php if (isAdmin()): ?>
                <form method="GET" action="commandes.php" class="filter-bar">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                    <div class="form-group">
                        <label for="mois">Filtrer par mois</label>
                        <select id="mois" name="mois" onchange="this.form.date_debut.value='';this.form.date_fin.value='';this.form.submit()">
                            <option value="">Tous les mois</option>
                            <?php foreach ($moisDisponibles as $m): ?>
                                <option value="<?= htmlspecialchars($m) ?>" <?= $filtreMois === $m ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="date_debut">Du</label>
                        <input type="date" id="date_debut" name="date_debut" value="<?= htmlspecialchars($filtreDateDebut) ?>">
                    </div>
                    <div class="form-group">
                        <label for="date_fin">Au</label>
                        <input type="date" id="date_fin" name="date_fin" value="<?= htmlspecialchars($filtreDateFin) ?>">
                    </div>
                    <button type="submit" class="btn-filter">Filtrer</button>
                    <?php if ($filtreMois !== '' || $filtreDateDebut !== '' || $filtreDateFin !== ''): ?>
                        <a href="commandes.php" class="btn-reset">Réinitialiser</a>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
    
            <?php if (count($commandes) === 0): ?>
                <p class="empty-state">Aucune commande enregistrée pour le moment.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <?php if (isAdmin()): ?>
                                <th>Client</th>
                            <?php endif; ?>
                            <th>Produit commandé</th>
                            <th>Quantité</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($c['date_commande']))) ?></td>
                                <?php if (isAdmin()): ?>
                                    <td>
                                        <?= htmlspecialchars($c['prenom_utilisateur'] . ' ' . $c['nom_utilisateur']) ?>
                                        <br><span class="client-email"><?= htmlspecialchars($c['email_utilisateur']) ?></span>
                                    </td>
                                <?php endif; ?>
                                <td><?= htmlspecialchars($c['nom_produit']) ?></td>
                                <td><?= (int)$c['quantite_commandee'] ?></td>
                                <td><?= number_format((float)$c['montant_total'], 2, ',', ' ') ?> F CFA</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="<?= isAdmin() ? '4' : '3' ?>">Total cumulé</td>
                            <td><?= number_format($totalCumule, 2, ',', ' ') ?> F CFA</td>
                        </tr>
                    </tfoot>
                </table>
            <?php endif; ?>
            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Pagination des commandes">
                    <?php
                    $filtreParams = array_filter([
                        'mois'       => $filtreMois,
                        'date_debut' => $filtreDateDebut,
                        'date_fin'   => $filtreDateFin,
                    ]);
                    ?>
                    <?php if ($page > 1): ?>
                        <a href="?<?= http_build_query(array_merge($filtreParams, ['page' => $page - 1])) ?>" class="pagination-link">&laquo; Précédent</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?<?= http_build_query(array_merge($filtreParams, ['page' => $i])) ?>" class="pagination-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?<?= http_build_query(array_merge($filtreParams, ['page' => $page + 1])) ?>" class="pagination-link">Suivant &raquo;</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </div>
    
        <div class="card">
            <h2>Enregistrement d'une commande</h2>
    
            <?php if (isset($errors['csrf'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($errors['csrf']) ?></div>
            <?php elseif (isset($errors['general'])): ?>
                <div class="alert alert-error"><?= $errors['general'] ?></div>
            <?php elseif (!empty($errors)): ?>
                <div class="alert alert-error">Merci de corriger les champs indiqués ci-dessous.</div>
            <?php endif; ?>
    
            <?php if (count($produits) === 0): ?>
                <div class="alert alert-error">
                    Aucun produit disponible.
                    <?php if (isAdmin()): ?>
                        Veuillez d'abord enregistrer des produits dans la <a href="produits.php">page Produits</a>.
                    <?php else: ?>
                        Merci de revenir plus tard.
                    <?php endif; ?>
                </div>
            <?php else: ?>
    
            <form method="POST" action="commandes.php" id="formCommande" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <div class="form-grid">
    
                    <div class="form-group full">
                        <label for="produit_id">Produit</label>
                        <select id="produit_id" name="produit_id">
                            <option value="">Sélectionnez un produit</option>
                            <?php foreach ($produits as $p): ?>
                                <option value="<?= (int)$p['id'] ?>"
                                    <?= ((string)$old['produit_id'] === (string)$p['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['nom_produit']) ?>
                                    (<?= 'PU: ' . number_format((float)$p['prix_unitaire'], 0, ',', ' ') ?> F CFA & stock: <?= (int)$p['quantite_stock'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['produit_id'])): ?>
                            <span class="error-msg"><?= $errors['produit_id'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group">
                        <label for="quantite_commandee">Quantité à commander</label>
                        <input type="number" id="quantite_commandee" name="quantite_commandee" min="1" step="1"
                               value="<?= htmlspecialchars($old['quantite_commandee']) ?>" required>
                        <?php if (isset($errors['quantite_commandee'])): ?>
                            <span class="error-msg"><?= $errors['quantite_commandee'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group">
                        <label for="contact">Contact (numérique uniquement)</label>
                        <input type="text" id="contact" name="contact" inputmode="numeric"
                               value="<?= htmlspecialchars($old['contact']) ?>" required>
                        <?php if (isset($errors['contact'])): ?>
                            <span class="error-msg"><?= $errors['contact'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="price-preview" id="pricePreview">
                        Prix total estimé : <span id="priceValue">0 F CFA</span>
                    </div>
    
                    <button type="submit">Commander</button>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- Modale de confirmation -->
<div class="modal-overlay <?= $success ? 'show' : '' ?>" id="modalConfirmation">
    <div class="modal-box">
        <div class="icon">&#10003;</div>
        <p>Votre commande a été enregistrée avec succès !</p>
        <button onclick="document.getElementById('modalConfirmation').classList.remove('show')">Fermer</button>
    </div>
</div>
<script>
    // Données produits transmises par PHP pour le calcul dynamique
    const produits = <?= $produitsJson ?: '[]' ?>;
</script>
</body>
</html>