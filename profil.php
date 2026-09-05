<?php
require_once 'auth.php';
require_once 'config.php';
require_once 'layout.php';

requireLogin();

$admin = isAdmin();

// Informations du compte connecté
$stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE id = :id');
$stmt->execute([':id' => $_SESSION['user_id']]);
$utilisateur = $stmt->fetch();

// Commandes
if ($admin) {
    $commandes = $pdo->query(
        'SELECT c.*, p.nom_produit, u.nom AS nom_utilisateur, u.prenom AS prenom_utilisateur, u.email AS email_utilisateur
         FROM commandes c
         JOIN produits p ON p.id = c.produit_id
         JOIN utilisateurs u ON u.id = c.utilisateur_id
         ORDER BY c.id DESC'
    )->fetchAll();
} else {
    $stmt = $pdo->prepare(
        'SELECT c.*, p.nom_produit
         FROM commandes c
         JOIN produits p ON p.id = c.produit_id
         WHERE c.utilisateur_id = :uid
         ORDER BY c.id DESC'
    );
    $stmt->execute([':uid' => $_SESSION['user_id']]);
    $commandes = $stmt->fetchAll();
}

$totalCumule = 0;
foreach ($commandes as $c) {
    $totalCumule += (float)$c['montant_total'];
}

// Messages de contact (administrateur uniquement)
$messages = [];
if ($admin) {
    $messages = $pdo->query('SELECT * FROM messages_contact ORDER BY id DESC')->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil - iTech</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php renderHeader('profil'); ?>

<main>
    <div class="content-wrapper">
        <div class="card">
            <h2>Mes informations</h2>
            <div class="profile-info">
                <p><strong>Nom :</strong> <?= htmlspecialchars($utilisateur['nom']) ?></p>
                <p><strong>Prénom :</strong> <?= htmlspecialchars($utilisateur['prenom']) ?></p>
                <p><strong>Email :</strong> <?= htmlspecialchars($utilisateur['email']) ?></p>
                <p><strong>Date de naissance :</strong> <?= htmlspecialchars(date('d/m/Y', strtotime($utilisateur['date_naissance']))) ?></p>
                <p><strong>Rôle :</strong> <span class="role-badge role-badge-dark"><?= $admin ? 'Administrateur' : 'Utilisateur' ?></span></p>
            </div>
        </div>

        <div class="card">
            <h2><?= $admin ? 'Toutes les commandes' : 'Mes commandes' ?></h2>

            <?php if (count($commandes) === 0): ?>
                <p class="empty-state">Aucune commande enregistrée pour le moment.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <?php if ($admin): ?>
                                <th>Client</th>
                            <?php endif; ?>
                            <th>Produit</th>
                            <th>Quantité</th>
                            <th>Téléphone</th>
                            <th>Montant</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $c): ?>
                            <tr>
                                <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($c['date_commande']))) ?></td>
                                <?php if ($admin): ?>
                                    <td>
                                        <?= htmlspecialchars($c['prenom_utilisateur'] . ' ' . $c['nom_utilisateur']) ?>
                                        <br><span class="client-email"><?= htmlspecialchars($c['email_utilisateur']) ?></span>
                                    </td>
                                <?php endif; ?>
                                <td><?= htmlspecialchars($c['nom_produit']) ?></td>
                                <td><?= (int)$c['quantite_commandee'] ?></td>
                                <td><?= htmlspecialchars($c['contact']) ?></td>
                                <td><?= number_format((float)$c['montant_total'], 0, ',', ' ') ?> F CFA</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="<?= $admin ? '5' : '4' ?>">Total cumulé</td>
                            <td><?= number_format($totalCumule, 0, ',', ' ') ?> F CFA</td>
                        </tr>
                    </tfoot>
                </table>
            <?php endif; ?>
        </div>

        <?php if ($admin): ?>
            <div class="card">
                <h2>Messages reçus via le formulaire de contact</h2>

                <?php if (count($messages) === 0): ?>
                    <p class="empty-state">Aucun message reçu pour le moment.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Nom complet</th>
                                <th>Email</th>
                                <th>Objet</th>
                                <th>Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $m): ?>
                                <tr>
                                    <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($m['date_envoi']))) ?></td>
                                    <td><?= htmlspecialchars($m['nom_complet']) ?></td>
                                    <td><?= htmlspecialchars($m['email']) ?></td>
                                    <td><?= htmlspecialchars($m['objet']) ?></td>
                                    <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

</body>
</html>