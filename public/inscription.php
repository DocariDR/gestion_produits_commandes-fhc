<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/database.php';

// Si déjà connecté, pas besoin de se réinscrire
if (isLoggedIn()) {
    header('Location: index.php');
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

    if(verifyCsrfToken($_POST['csrf_token'] ?? null)) {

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

        if ($email === '') {
            $errors['email'] = "L'email est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Le format de l'email est invalide.";
        }

        if ($date_naissance === '') {
            $errors['date_naissance'] = 'La date de naissance est obligatoire.';
        } else {
            $d = DateTime::createFromFormat('Y-m-d', $date_naissance);
            if (!$d || $d->format('Y-m-d') !== $date_naissance) {
                $errors['date_naissance'] = 'La date de naissance est invalide.';
            } elseif ($d > new DateTime()) {
                $errors['date_naissance'] = 'La date de naissance ne peut pas être dans le futur.';
            }
        }

        if ($mot_de_passe === '') {
            $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
        } elseif (strlen($mot_de_passe) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        if ($confirmation === '') {
            $errors['confirmation'] = 'La confirmation du mot de passe est obligatoire.';
        } elseif ($mot_de_passe !== '' && $confirmation !== $mot_de_passe) {
            $errors['confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        if (!in_array($role, ['utilisateur', 'administrateur'], true)) {
            $errors['role'] = 'Veuillez sélectionner un rôle valide.';
        }

        // Vérifier l'unicité de l'email seulement si le format est déjà valide
        if (!isset($errors['email'])) {
            $stmt = $pdo->prepare('SELECT id FROM utilisateurs WHERE email = :email');
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                $errors['email'] = 'Un compte existe déjà avec cet email.';
            }
        }

        // Insertion
        if (empty($errors)) {
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                'INSERT INTO utilisateurs (nom, prenom, email, date_naissance, mot_de_passe, role)
                VALUES (:nom, :prenom, :email, :date_naissance, :mot_de_passe, :role)'
            );
            $stmt->execute([
                ':nom'            => $nom,
                ':prenom'         => $prenom,
                ':email'          => $email,
                ':date_naissance' => $date_naissance,
                ':mot_de_passe'   => $hash,
                ':role'           => $role,
            ]);

            header('Location: connexion.php?inscription=1');
            exit;
        }
    }else {
        $errors['csrf'] = 'Jeton de sécurité invalide, merci de réessayer.';
    }
}

$pageTitle  = 'Inscription';
$active     = '';
$bodyClass  = 'auth-body';
$withNav    = false;
$withScript = false;
require __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <a href="/" class="auth-back">&larr; Retour à l'accueil</a>
    <div class="auth-card">
        <h1 class="auth-title">Créer un compte</h1>
        <p class="auth-subtitle">Inscrivez-vous pour passer et suivre vos commandes.</p>

        <?php if (isset($errors['csrf'])): ?>
            <div class="alert alert-error"><?= htmlspecialchars($errors['csrf']) ?></div>
        <?php elseif (!empty($errors)): ?>
            <div class="alert alert-error">Merci de corriger les champs indiqués ci-dessous.</div>
        <?php endif; ?>

        <form method="POST" action="inscription.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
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

<?php require __DIR__ . '/../includes/footer.php'; ?>