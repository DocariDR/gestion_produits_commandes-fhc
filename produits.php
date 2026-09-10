<?php
require_once 'auth.php';
require_once 'config.php';
require_once 'layout.php';

requireAdmin();

$errors = [];
$success = false;

// Valeurs conservées en cas d'erreur (pour ne pas vider le formulaire)
$old = [
    'nom_produit'     => '',
    'quantite_stock'  => '',
    'prix_unitaire'   => '',
    'nom_fournisseur' => '',
    'image_url'       => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $nom_produit     = trim($_POST['nom_produit'] ?? '');
        $quantite_stock  = trim($_POST['quantite_stock'] ?? '');
        $prix_unitaire   = trim($_POST['prix_unitaire'] ?? '');
        $nom_fournisseur = trim($_POST['nom_fournisseur'] ?? '');
        $image_url       = trim($_POST['image_url'] ?? '');

        $old = compact('nom_produit', 'quantite_stock', 'prix_unitaire', 'nom_fournisseur', 'image_url');

        // Validation
        if ($nom_produit === '') {
            $errors['nom_produit'] = 'Le nom du produit est obligatoire.';
        }

        if ($quantite_stock === '') {
            $errors['quantite_stock'] = 'La quantité en stock est obligatoire.';
        } elseif (!ctype_digit($quantite_stock) || (int)$quantite_stock < 0) {
            $errors['quantite_stock'] = 'La quantité doit être un nombre entier positif.';
        }

        if ($prix_unitaire === '') {
            $errors['prix_unitaire'] = 'Le prix unitaire est obligatoire.';
        } elseif (!is_numeric($prix_unitaire) || (float)$prix_unitaire <= 0) {
            $errors['prix_unitaire'] = 'Le prix doit être un nombre décimal positif.';
        }

        if ($nom_fournisseur === '') {
            $errors['nom_fournisseur'] = 'Le nom du fournisseur est obligatoire.';
        }

        if ($image_url !== '' && !filter_var($image_url, FILTER_VALIDATE_URL)) {
            $errors['image_url'] = "L'URL de l'image est invalide.";
        }

        // Insertion si aucune erreur
        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO produits (nom_produit, quantite_stock, prix_unitaire, nom_fournisseur, image_url)
                VALUES (:nom_produit, :quantite_stock, :prix_unitaire, :nom_fournisseur, :image_url)'
            );
            $stmt->execute([
                ':nom_produit'     => $nom_produit,
                ':quantite_stock'  => (int)$quantite_stock,
                ':prix_unitaire'   => (float)$prix_unitaire,
                ':nom_fournisseur' => $nom_fournisseur,
                ':image_url'       => $image_url !== '' ? $image_url : null,
            ]);

            $success = true;
            // On réinitialise le formulaire après succès
            $old = ['nom_produit' => '', 'quantite_stock' => '', 'prix_unitaire' => '', 'nom_fournisseur' => '', 'image_url' => ''];
        }
    }else {
        $errors['csrf'] = 'Jeton de sécurité invalide, merci de réessayer.';
    }
}

// Récupération de la liste des produits
$parPage = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$totalProduits = (int)$pdo->query('SELECT COUNT(*) FROM produits')->fetchColumn();
$totalPages = (int)ceil($totalProduits / $parPage);
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $parPage;
$stmt = $pdo->prepare('SELECT * FROM produits ORDER BY id DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$produits = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion du stock de produits</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php renderHeader('produits'); ?>

<main>
    <div class="content-wrapper">
        <p class="intro">
            Cette page permet d'enregistrer les nouveaux produits en stock et de consulter
            la liste complète des produits déjà enregistrés.
        </p>
    
        <div class="card">
            <h2>Gestion du stock de produits</h2>
    
            <?php if ($success): ?>
                <div class="alert alert-success">Le produit a été enregistré avec succès !</div>
            <?php endif; ?>
    
            <?php if (isset($errors['csrf'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($errors['csrf']) ?></div>
            <?php elseif (!empty($errors)): ?>
                <div class="alert alert-error">Merci de corriger les champs indiqués ci-dessous.</div>
            <?php endif; ?>

            <form method="POST" action="produits.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <div class="form-grid">
    
                    <div class="form-group">
                        <label for="nom_produit">Nom du produit</label>
                        <input type="text" id="nom_produit" name="nom_produit"
                               value="<?= htmlspecialchars($old['nom_produit']) ?>">
                        <?php if (isset($errors['nom_produit'])): ?>
                            <span class="error-msg"><?= $errors['nom_produit'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group">
                        <label for="nom_fournisseur">Nom du fournisseur</label>
                        <input type="text" id="nom_fournisseur" name="nom_fournisseur"
                               value="<?= htmlspecialchars($old['nom_fournisseur']) ?>">
                        <?php if (isset($errors['nom_fournisseur'])): ?>
                            <span class="error-msg"><?= $errors['nom_fournisseur'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group">
                        <label for="quantite_stock">Quantité en stock</label>
                        <input type="number" id="quantite_stock" name="quantite_stock" min="0" step="1"
                               value="<?= htmlspecialchars($old['quantite_stock']) ?>">
                        <?php if (isset($errors['quantite_stock'])): ?>
                            <span class="error-msg"><?= $errors['quantite_stock'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group">
                        <label for="prix_unitaire">Prix unitaire (F CFA)</label>
                        <input type="number" id="prix_unitaire" name="prix_unitaire" min="0" step="0.01"
                               value="<?= htmlspecialchars($old['prix_unitaire']) ?>">
                        <?php if (isset($errors['prix_unitaire'])): ?>
                            <span class="error-msg"><?= $errors['prix_unitaire'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group full">
                        <label for="image_url">URL de l'image (optionnel)</label>
                        <input type="text" id="image_url" name="image_url" placeholder="https://exemple.com/image.jpg"
                               value="<?= htmlspecialchars($old['image_url']) ?>">
                        <?php if (isset($errors['image_url'])): ?>
                            <span class="error-msg"><?= $errors['image_url'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <button type="submit">Enregistrer</button>
                </div>
            </form>
        </div>
    
        <div class="card">
            <h2>Produits enregistrés</h2>
    
            <?php if (count($produits) === 0): ?>
                <p class="empty-state">Aucun produit enregistré pour le moment.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Nom du produit</th>
                            <th>Quantité en stock</th>
                            <th>Prix unitaire</th>
                            <th>Fournisseur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $p): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($p['image_url'])): ?>
                                        <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="" class="table-thumb">
                                    <?php else: ?>
                                        <span class="empty-state">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['nom_produit']) ?></td>
                                <td><?= (int)$p['quantite_stock'] ?></td>
                                <td><?= number_format((float)$p['prix_unitaire'], 0, ',', ' ') ?> F CFA</td>
                                <td><?= htmlspecialchars($p['nom_fournisseur']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Pagination des produits">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>" class="pagination-link">&laquo; Précédent</a>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>" class="pagination-link <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?= $page + 1 ?>" class="pagination-link">Suivant &raquo;</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</main>

</body>
</html>