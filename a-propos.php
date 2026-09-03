<?php
require_once 'auth.php';
require_once 'config.php';
require_once 'layout.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>À propos - iTech</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php renderHeader('apropos'); ?>

<main>
    <div class="content-wrapper">
        <div class="card">
            <h2>Qui sommes-nous ?</h2>
            <p>
                <strong>iTech</strong> est une plateforme de vente en ligne qui permet à ses clients
                de découvrir et de commander facilement des produits du quotidien, livrés dans les
                meilleurs délais.
            </p>
            <p>
                Notre mission est de simplifier l'expérience d'achat : un catalogue clair, des prix
                transparents, un suivi de commande simple depuis votre espace personnel, et un
                service client à votre écoute.
            </p>
            <p>
                Nous travaillons avec un réseau de fournisseurs sélectionnés afin de garantir la
                disponibilité et la qualité des produits proposés sur notre catalogue.
            </p>
        </div>

        <div class="card">
            <h2>Nos engagements</h2>
            <ul class="about-list">
                <li>Un catalogue mis à jour en temps réel avec les stocks disponibles.</li>
                <li>Un processus de commande rapide et sécurisé.</li>
                <li>Un espace « Profil » pour suivre l'historique de vos commandes.</li>
                <li>Une équipe joignable via notre page Contact pour toute question.</li>
            </ul>
        </div>
    </div>

</main>

</body>
</html>