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
    </div>
</div>

</body>
</html>