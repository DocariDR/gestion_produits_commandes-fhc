<?php
require_once 'auth.php';
require_once 'config.php';

// Si déjà connecté, pas besoin de se réinscrire
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'produits.php' : 'commandes.php'));
    exit;
}

 $errors = [];

 $old = [
    'nom'            => '',
    'prenom'         => '',
    'email'          => '',
    'date_naissance' => '',
    'role'           => 'utilisateur',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom             = trim($_POST['nom'] ?? '');
    $prenom          = trim($_POST['prenom'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $date_naissance  = trim($_POST['date_naissance'] ?? '');
    $mot_de_passe    = (string)($_POST['mot_de_passe'] ?? '');
    $confirmation    = (string)($_POST['confirmation'] ?? '');
    $role            = trim($_POST['role'] ?? '');

    $old = compact('nom', 'prenom', 'email', 'date_naissance', 'role');

    // Validation
    if ($nom === '') {
        $errors['nom'] = 'Le nom est obligatoire.';
    }

    if ($prenom === '') {
        $errors['prenom'] = 'Le prénom est obligatoire.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <div class="auth-card">
        <h1 class="auth-title">Créer un compte</h1>
        <p class="auth-subtitle">Inscrivez-vous pour passer et suivre vos commandes.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">Merci de corriger les champs indiqués ci-dessous.</div>
        <?php endif; ?>

        <form method="POST" action="inscription.php" novalidate>
            <div class="form-grid">

                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($old['nom']) ?>">
                    <?php if (isset($errors['nom'])): ?>
                        <span class="error-msg"><?= $errors['nom'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($old['prenom']) ?>">
                    <?php if (isset($errors['prenom'])): ?>
                        <span class="error-msg"><?= $errors['prenom'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
                    <?php if (isset($errors['email'])): ?>
                        <span class="error-msg"><?= $errors['email'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="date_naissance">Date de naissance</label>
                    <input type="date" id="date_naissance" name="date_naissance" value="<?= htmlspecialchars($old['date_naissance']) ?>">
                    <?php if (isset($errors['date_naissance'])): ?>
                        <span class="error-msg"><?= $errors['date_naissance'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe">
                    <?php if (isset($errors['mot_de_passe'])): ?>
                        <span class="error-msg"><?= $errors['mot_de_passe'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="confirmation">Confirmation du mot de passe</label>
                    <input type="password" id="confirmation" name="confirmation">
                    <?php if (isset($errors['confirmation'])): ?>
                        <span class="error-msg"><?= $errors['confirmation'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group full">
                    <label for="role">Rôle</label>
                    <select id="role" name="role">
                        <option value="utilisateur" <?= $old['role'] === 'utilisateur' ? 'selected' : '' ?>>Utilisateur</option>
                        <option value="administrateur" <?= $old['role'] === 'administrateur' ? 'selected' : '' ?>>Administrateur</option>
                    </select>
                    <?php if (isset($errors['role'])): ?>
                        <span class="error-msg"><?= $errors['role'] ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit">S'inscrire</button>
            </div>
        </form>

        <p class="auth-switch">Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
    </div>
</div>

</body>
</html>