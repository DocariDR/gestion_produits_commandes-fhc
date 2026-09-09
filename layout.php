<?php
/**
 * Partiel de mise en page commun : en-tête + barre de navigation.
 *
 * @param string $active Identifiant de la page active
 */
function renderHeader(string $active = ''): void
{
    $loggedIn = isLoggedIn();
    $admin    = isAdmin();
    ?>
    <header>
        <div class="content-wrapper">
            <div class="site-title"><a href="index.php"><strong>iTech</strong></a></div>

            <button type="button" class="hamburger" id="hamburgerBtn" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="navWrapper">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="nav-wrapper" id="navWrapper">
                <nav>
                    <a href="index.php" class="<?= $active === 'accueil' ? 'active' : '' ?>">Accueil</a>
                    <a href="a-propos.php" class="<?= $active === 'apropos' ? 'active' : '' ?>">À propos</a>
                    <a href="contact.php" class="<?= $active === 'contact' ? 'active' : '' ?>">Contact</a>
                    <?php if ($admin): ?>
                        <a href="produits.php" class="<?= $active === 'produits' ? 'active' : '' ?>">Gestion produits</a>
                        <a href="commandes.php" class="<?= $active === 'commandes' ? 'active' : '' ?>">Gestion commandes</a>
                    <?php endif; ?>
                    <?php if ($loggedIn): ?>
                        <a href="profil.php" class="<?= $active === 'profil' ? 'active' : '' ?>">Mon profil</a>
                    <?php else: ?>
                        <a href="connexion.php" class="<?= $active === 'connexion' ? 'active' : '' ?>">Connexion</a>
                        <a href="inscription.php" class="<?= $active === 'inscription' ? 'active' : '' ?>">Inscription</a>
                    <?php endif; ?>
                </nav>
                <?php if ($loggedIn): ?>
                    <div class="user-info">
                        <span>Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?>
                            <span class="role-badge"><?= $admin ? 'Administrateur' : 'Utilisateur' ?></span>
                        </span>
                        <a href="deconnexion.php" class="logout-link">Déconnexion</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <?php
}