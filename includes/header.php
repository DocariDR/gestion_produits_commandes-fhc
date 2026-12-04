<?php
/**
 * En-tête commun : <head>, ouverture de <body> et navigation.
 *
 * Variables attendues depuis la page (toutes optionnelles sauf $pageTitle) :
 *   $pageTitle  string  titre de la page
 *   $active     string  identifiant de la page active dans la navigation
 *   $bodyClass  string  classe CSS du <body>
 *   $withNav    bool    affiche la navigation (défaut : true)
 *   $withScript bool    charge assets/script.js (défaut : true)
 */
$pageTitle  = $pageTitle  ?? 'iTech';
$active     = $active     ?? '';
$bodyClass  = $bodyClass  ?? '';
$withNav    = $withNav    ?? true;
$withScript = $withScript ?? true;

$loggedIn = isLoggedIn();
$admin    = isAdmin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
    <link rel="icon" href="assets/img/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="icon" href="assets/img/favicon.ico" sizes="48x48">
    <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
    <meta name="theme-color" content="#18181b">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="assets/style.css">
    <?php if ($withScript): ?>
    <script src="assets/script.js" defer></script>
    <?php endif; ?>
</head>
<body<?= $bodyClass !== '' ? ' class="' . htmlspecialchars($bodyClass) . '"' : '' ?>>

<?php if ($withNav): ?>
<header>
    <div class="content-wrapper">
        <div class="site-title">
            <a href="index.php">
                <img class="site-logo" src="assets/img/logo.svg" alt="" width="32" height="32">
                <span class="site-name">iTech</span>
            </a>
        </div>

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
                <?php if (!$loggedIn): ?>
                    <a href="connexion.php" class="<?= $active === 'connexion' ? 'active' : '' ?>">Connexion</a>
                    <a href="inscription.php" class="nav-cta <?= $active === 'inscription' ? 'active' : '' ?>">Inscription</a>
                <?php endif; ?>
            </nav>

            <?php if ($loggedIn): ?>
            <div class="account-menu" id="accountMenu">
                <button type="button" class="account-trigger" id="accountTrigger" aria-haspopup="true" aria-expanded="false">
                    Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?>
                    <span class="role-badge account-role-badge">
                        <?= $admin ? 'Administrateur' : 'Utilisateur' ?>
                        <span class="account-caret">&#9662;</span>
                    </span>
                </button>
                <div class="account-dropdown" id="accountDropdown">
                    <a href="profil.php" class="<?= $active === 'profil' ? 'active' : '' ?>">Mon profil</a>
                    <?php if ($admin): ?>
                        <a href="produits.php" class="<?= $active === 'produits' ? 'active' : '' ?>">Gestion produits</a>
                        <a href="commandes.php" class="<?= $active === 'commandes' ? 'active' : '' ?>">Gestion commandes</a>
                    <?php endif; ?>
                    <a href="deconnexion.php" class="logout-link">Déconnexion</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</header>
<?php endif; ?>