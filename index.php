<?php
require_once 'auth.php';
require_once 'config.php';
require_once 'layout.php';

$produits = $pdo->query('SELECT * FROM produits ORDER BY id DESC limit 8 offset 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accueil - iTech</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php renderHeader('accueil'); ?>

<main>
    <section class="hero">
        <div class="content-wrapper">
            <h1>Bienvenue sur iTech</h1>
            <p>Votre destination pour des produits de qualité.</p>
        </div>
        <div></div>
    </section>
    
    <section class="catalogue-section">
        <div class="content-wrapper">
            <h2>Catalogue de produits</h2>
            <?php if (count($produits) === 0): ?>
            <div class="card">
                <p class="empty-state">Nous ne disposons pas de produit pour le moment.</p>
            </div>
            <?php else: ?>
            <p class="intro">
                Découvrez notre catalogue de produits. Cliquez sur « Commander » pour passer commande
                (connexion requise).
            </p>
            <div class="catalogue-grid">
                <?php foreach ($produits as $p):
                    $rupture = (int)$p['quantite_stock'] <= 0;
                    ?>
                    <article class="product-card" data-product-id="<?= (int)$p['id'] ?>">
                        <div class="product-image">
                            <?php if (!empty($p['image_url'])): ?>
                                <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['nom_produit']) ?>">
                            <?php else: ?>
                                <div class="product-image-placeholder" aria-hidden="true">
                                    <span><?= htmlspecialchars(mb_strtoupper(mb_substr($p['nom_produit'], 0, 2))) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <h3 class="product-name"><?= htmlspecialchars($p['nom_produit']) ?></h3>
                            <p class="product-price"><?= number_format((float)$p['prix_unitaire'], 0, ',', ' ') ?> F CFA</p>
                            <p class="product-stock <?= $rupture ? 'stock-out' : '' ?>">
                                <?= $rupture ? 'Rupture de stock' : ((int)$p['quantite_stock'] . ' en stock') ?>
                            </p>
    
                            <?php if ($rupture): ?>
                                <button class="btn-commander" disabled>Indisponible</button>
                            <?php elseif (isLoggedIn()): ?>
                                <button class="btn-commander"
                                        data-id="<?= (int)$p['id'] ?>"
                                        data-nom="<?= htmlspecialchars($p['nom_produit']) ?>"
                                        data-prix="<?= (float)$p['prix_unitaire'] ?>"
                                        data-stock="<?= (int)$p['quantite_stock'] ?>">
                                    Commander
                                </button>
                            <?php else: ?>
                                <a href="connexion.php" class="btn-commander btn-commander-link">Commander</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<!-- Modale de commande (utilisateur connecté) -->
<div class="modal-overlay" id="modalCommande">
    <div class="modal-box modal-box-form">
        <h3 id="modalProductName">Commander un produit</h3>
        <form id="formCommandeModal" novalidate>
            <input type="hidden" id="modalProduitId" name="produit_id">

            <div class="form-group">
                <label for="modalQuantite">Quantité</label>
                <input type="number" id="modalQuantite" name="quantite" min="1" step="1" value="1">
            </div>

            <div class="form-group">
                <label for="modalTelephone">Numéro de téléphone</label>
                <input type="text" id="modalTelephone" name="telephone" inputmode="numeric" placeholder="Ex: 0197000000">
            </div>

            <div class="price-preview" id="modalPricePreview">
                Montant total : <span id="modalPriceValue">0 F CFA</span>
            </div>

            <p class="error-msg" id="modalErrorMsg" style="display:none;"></p>

            <div class="modal-actions">
                <button type="button" class="btn-secondary" id="btnAnnulerCommande">Annuler</button>
                <button type="submit" id="btnLancerCommande">Lancer la commande</button>
            </div>
        </form>
    </div>
</div>

<!-- Modale de confirmation -->
<div class="modal-overlay" id="modalConfirmationCommande">
    <div class="modal-box">
        <div class="icon">&#10003;</div>
        <p id="confirmationMessage">Votre commande a été enregistrée avec succès !</p>
        <button id="btnFermerConfirmation">Fermer</button>
    </div>
</div>

</body>
</html>