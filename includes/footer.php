<?php
/**
 * Pied de page commun.
 * Masqué sur les pages sans navigation (connexion, inscription).
 */
$withNav = $withNav ?? true;
?>
<?php if ($withNav): ?>
<footer class="site-footer">
    <div class="content-wrapper">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="site-title">
                    <a href="index.php">
                        <img class="site-logo" src="assets/img/logo.svg" alt="" width="32" height="32">
                        <span class="site-name">iTech</span>
                    </a>
                </div>
                <p class="footer-tagline">Votre destination pour des produits informatiques de qualité, au meilleur prix.</p>
            </div>

            <div>
                <p class="footer-heading">Navigation</p>
                <ul class="footer-links">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="index.php#catalogue">Catalogue</a></li>
                    <li><a href="a-propos.php">À propos</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <div>
                <p class="footer-heading">Mon compte</p>
                <ul class="footer-links">
                    <?php if (isLoggedIn()): ?>
                        <li><a href="profil.php">Mon profil</a></li>
                        <li><a href="deconnexion.php">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="connexion.php">Connexion</a></li>
                        <li><a href="inscription.php">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> iTech. Tous droits réservés.</p>
        </div>
    </div>
</footer>
<?php endif; ?>

</body>
</html>