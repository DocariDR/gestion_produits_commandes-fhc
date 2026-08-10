<?php
require_once 'auth.php';
require_once 'config.php';

// Si déjà connecté, on redirige directement
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'produits.php' : 'commandes.php'));
    exit;
}

 $errors = [];
 $old = ['email' => ''];
 $inscriptionOk = isset($_GET['inscription']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email        = trim($_POST['email'] ?? '');
    $mot_de_passe = (string)($_POST['mot_de_passe'] ?? '');

    $old = compact('email');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

    <div class="auth-wrapper">
        <div class="auth-card">
            <h1 class="auth-title">Connexion</h1>
            <p class="auth-subtitle">Accédez à votre espace pour gérer vos commandes.</p>
        </div>
    </div>

</body>
</html>