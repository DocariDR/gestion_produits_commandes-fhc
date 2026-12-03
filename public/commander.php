<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode([
        'success'  => false,
        'redirect' => 'connexion.php',
        'message'  => 'Vous devez être connecté pour passer une commande.',
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Jeton de sécurité invalide, merci de recharger la page.']);
    exit;
}

$produit_id = (int)($_POST['produit_id'] ?? 0);
$quantite   = (int)($_POST['quantite'] ?? 0);
$telephone  = trim($_POST['telephone'] ?? '');

$errors = [];

if ($produit_id <= 0) {
    $errors[] = 'Produit invalide.';
}

if ($quantite <= 0) {
    $errors[] = 'La quantité doit être un nombre entier positif.';
}

if ($telephone === '') {
    $errors[] = 'Le numéro de téléphone est obligatoire.';
} elseif (!preg_match('/^[0-9+\s]{6,20}$/', $telephone)) {
    $errors[] = 'Le numéro de téléphone est invalide.';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM produits WHERE id = :id');
$stmt->execute([':id' => $produit_id]);
$produit = $stmt->fetch();

if (!$produit) {
    echo json_encode(['success' => false, 'message' => 'Produit introuvable.']);
    exit;
}

if ($quantite > (int)$produit['quantite_stock']) {
    echo json_encode([
        'success' => false,
        'message' => 'La quantité demandée dépasse le stock disponible (' . $produit['quantite_stock'] . ').',
    ]);
    exit;
}

$montant_total = $quantite * (float)$produit['prix_unitaire'];

try {
    $pdo->beginTransaction();

    // Verrou sur la ligne du produit : une commande simultanée attend ici,
    // puis le stock est relu après verrouillage (évite la survente).
    $stmtVerrou = $pdo->prepare('SELECT quantite_stock FROM produits WHERE id = :id FOR UPDATE');
    $stmtVerrou->execute([':id' => $produit_id]);
    $stockActuel = (int)$stmtVerrou->fetchColumn();

    if ($quantite > $stockActuel) {
        $pdo->rollBack();
        echo json_encode([
            'success' => false,
            'message' => 'La quantité demandée dépasse le stock disponible (' . $stockActuel . ').',
        ]);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO commandes (utilisateur_id, contact, produit_id, quantite_commandee, montant_total)
         VALUES (:utilisateur_id, :contact, :produit_id, :quantite_commandee, :montant_total)'
    );
    $stmt->execute([
        ':utilisateur_id'     => (int)$_SESSION['user_id'],
        ':contact'            => $telephone,
        ':produit_id'         => $produit_id,
        ':quantite_commandee' => $quantite,
        ':montant_total'      => $montant_total,
    ]);

    $stmtStock = $pdo->prepare('UPDATE produits SET quantite_stock = quantite_stock - :qte WHERE id = :id');
    $stmtStock->execute([':qte' => $quantite, ':id' => $produit_id]);

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => "Une erreur est survenue lors de l'enregistrement de la commande."]);
    exit;
}

echo json_encode([
    'success'       => true,
    'message'       => 'Votre commande a été enregistrée avec succès !',
    'nouveau_stock' => $stockActuel - $quantite,
]);