<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

// Si déjà connecté, on redirige directement
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$old = ['email' => ''];
$inscriptionOk = isset($_GET['inscription']);
$raisonCommande = ($_GET['raison'] ?? '') === 'commande';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $email        = trim($_POST['email'] ?? '');
        $mot_de_passe = (string)($_POST['mot_de_passe'] ?? '');

        $old = compact('email');

        if ($email === '') {
            $errors['email'] = "L'email est obligatoire.";
        }

        if ($mot_de_passe === '') {
            $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = :email');
            $stmt->execute([':email' => $email]);
            $utilisateur = $stmt->fetch();

            if (!$utilisateur || !password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
                $errors['general'] = 'Email ou mot de passe incorrect.';
            } else {
                // Régénérer l'ID de session pour éviter la fixation de session
                session_regenerate_id(true);

                $_SESSION['user_id'] = $utilisateur['id'];
                $_SESSION['nom']     = $utilisateur['nom'];
                $_SESSION['prenom']  = $utilisateur['prenom'];
                $_SESSION['email']   = $utilisateur['email'];
                $_SESSION['role']    = $utilisateur['role'];

                header('Location: index.php');
                exit;
            }
        }
    }else {
        $errors['csrf'] = 'Jeton de sécurité invalide, merci de réessayer.';
    }
}
?>
<?php
$pageTitle  = 'Connexion';
$active     = '';
$bodyClass  = 'auth-body';
$withNav    = false;
$withScript = false;
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <a href="index.php" class="auth-back">&larr; Retour à l'accueil</a>
    <div class="auth-card">
        <h1 class="auth-title">Connexion</h1>
        <p class="auth-subtitle">Accédez à votre espace pour gérer vos commandes.</p>

        <?php if ($raisonCommande): ?>
            <div class="alert alert-info">Vous devez être connecté pour passer une commande. Connectez-vous ou créez un compte pour continuer.</div>
        <?php endif; ?>

        <?php if ($inscriptionOk): ?>
            <div class="alert alert-success">Votre compte a été créé avec succès. Vous pouvez vous connecter.</div>
        <?php endif; ?>
                
        <?php if (isset($errors['csrf'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($errors['csrf']) ?></div>
        <?php elseif (isset($errors['general'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($errors['general']) ?></div>
        <?php endif; ?>

        <form method="POST" action="connexion.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
            <div class="form-grid form-grid-single">

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
                    <?php if (isset($errors['email'])): ?>
                        <span class="error-msg"><?= $errors['email'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe">
                    <?php if (isset($errors['mot_de_passe'])): ?>
                        <span class="error-msg"><?= $errors['mot_de_passe'] ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit">Se connecter</button>
            </div>
        </form>

        <p class="auth-switch">Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>