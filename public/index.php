<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

$parPage = 8;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$totalProduits = (int)$pdo->query('SELECT COUNT(*) FROM produits')->fetchColumn();
$totalPages = (int)ceil($totalProduits / $parPage);
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages; // évite un ?page=999 qui renverrait une page vide
}
$offset = ($page - 1) * $parPage;
$stmt = $pdo->prepare('SELECT * FROM produits ORDER BY id DESC LIMIT :limit OFFSET :offset');
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$produits = $stmt->fetchAll();

$pageTitle  = 'Accueil - iTech';
$active     = 'accueil';
$bodyClass  = '';
$withNav    = true;
$withScript = true;

require __DIR__ . '/../includes/header.php';
?>

<main>
    <section class="hero">
        <div class="content-wrapper hero-content">
            <h1>Bienvenue sur iTech</h1>
            <p>Votre destination pour des produits informatiques de qualité, au meilleur prix.</p>
            <a href="#catalogue" class="btn-commander hero-cta">Découvrir le catalogue</a>
        </div>
    </section>

    <section class="reassurance-bar">
        <div class="content-wrapper reassurance-grid">
            <div class="reassurance-item">
                <span class="reassurance-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
                </span>
                <div>
                    <p class="reassurance-title">Livraison rapide</p>
                    <p class="reassurance-text">Partout au pays</p>
                </div>
            </div>
            <div class="reassurance-item">
                <span class="reassurance-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                </span>
                <div>
                    <p class="reassurance-title">Paiement sécurisé</p>
                    <p class="reassurance-text">Transactions protégées</p>
                </div>
            </div>
            <div class="reassurance-item">
                <span class="reassurance-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                </span>
                <div>
                    <p class="reassurance-title">Garantie constructeur</p>
                    <p class="reassurance-text">Sur tous les produits</p>
                </div>
            </div>
            <div class="reassurance-item">
                <span class="reassurance-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>
                </span>
                <div>
                    <p class="reassurance-title">Service client 7j/7</p>
                    <p class="reassurance-text">Une équipe à votre écoute</p>
                </div>
            </div>
        </div>
    </section>

    <section class="promo-banner">
        <div class="content-wrapper promo-banner-inner">
            <div>
                <p class="promo-tag">Offre limitée</p>
                <h2 class="promo-title">Jusqu'à -20% sur une sélection d'ordinateurs portables</h2>
                <p class="promo-text">Profitez de nos prix réduits tant que les stocks durent.</p>
            </div>
            <a href="#catalogue" class="btn-commander promo-cta">Voir les offres</a>
        </div>
    </section>

    <section class="catalogue-section" id="catalogue">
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
                            <?php if ($rupture): ?>
                                <span class="product-badge">Rupture</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <p class="product-supplier"><?= htmlspecialchars($p['nom_fournisseur']) ?></p>
                            <h3 class="product-name"><?= htmlspecialchars($p['nom_produit']) ?></h3>
                            <p class="product-price"><?= number_format((float)$p['prix_unitaire'], 0, ',', ' ') ?> <span class="product-currency">F CFA</span></p>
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
                                <a href="connexion.php?raison=commande" class="btn-commander btn-commander-link">Commander</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="Pagination du catalogue">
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
    </section>

    <section class="testimonials-section">
        <div class="content-wrapper">
            <h2 class="testimonials-title">Ce que disent nos clients</h2>
            <div class="testimonials-grid">
                <article class="testimonial-card">
                    <div class="testimonial-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-text">« Commande livrée en 48h, l'ordinateur portable correspond exactement à la description. Je recommande ! »</p>
                    <p class="testimonial-author">Awa K., cliente vérifiée</p>
                </article>
                <article class="testimonial-card">
                    <div class="testimonial-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-text">« Très bon rapport qualité-prix et service client réactif quand j'ai eu une question sur ma commande. »</p>
                    <p class="testimonial-author">Moussa D., client vérifié</p>
                </article>
                <article class="testimonial-card">
                    <div class="testimonial-stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9734;</div>
                    <p class="testimonial-text">« Site simple à utiliser, commande passée en quelques clics. Le suivi de commande pourrait être ajouté. »</p>
                    <p class="testimonial-author">Fatou S., cliente vérifiée</p>
                </article>
            </div>
        </div>
    </section>
</main>

<!-- Modale de commande (utilisateur connecté) -->
<div class="modal-overlay" id="modalCommande">
    <div class="modal-box modal-box-form">
        <h3 id="modalProductName">Commander un produit</h3>
        <form id="formCommandeModal" novalidate>
            <input type="hidden" id="modalProduitId" name="produit_id">
            <input type="hidden" id="modalCsrfToken" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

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

<?php require __DIR__ . '/../includes/footer.php'; ?>