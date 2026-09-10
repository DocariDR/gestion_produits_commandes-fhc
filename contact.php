<?php
require_once 'auth.php';
require_once 'config.php';
require_once 'layout.php';

$errors  = [];
$success = false;

$old = [
    'nom_complet' => '',
    'email'       => '',
    'objet'       => '',
    'message'     => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if(verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $nom_complet = trim($_POST['nom_complet'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $objet       = trim($_POST['objet'] ?? '');
        $message     = trim($_POST['message'] ?? '');

        $old = compact('nom_complet', 'email', 'objet', 'message');

        if ($nom_complet === '') {
            $errors['nom_complet'] = 'Le nom complet est obligatoire.';
        }

        if ($email === '') {
            $errors['email'] = "L'email est obligatoire.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Le format de l'email est invalide.";
        }

        if ($objet === '') {
            $errors['objet'] = "L'objet est obligatoire.";
        }

        if ($message === '') {
            $errors['message'] = 'Le message est obligatoire.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare(
                'INSERT INTO messages_contact (nom_complet, email, objet, message)
                VALUES (:nom_complet, :email, :objet, :message)'
            );
            $stmt->execute([
                ':nom_complet' => $nom_complet,
                ':email'       => $email,
                ':objet'       => $objet,
                ':message'     => $message,
            ]);

            $success = true;
            $old = ['nom_complet' => '', 'email' => '', 'objet' => '', 'message' => ''];
        }
    }else {
        $errors['csrf'] = 'Jeton de sécurité invalide, merci de réessayer.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - iTech</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php renderHeader('contact'); ?>

<main>
    <div class="content-wrapper">
        <div class="card">
            <h2>Contactez-nous</h2>
            <p class="intro">Une question, une remarque ? Envoyez-nous un message, nous vous répondrons rapidement.</p>
    
            <?php if ($success): ?>
                <div class="alert alert-success">Votre message a été envoyé avec succès. Merci de nous avoir contactés !</div>
            <?php endif; ?>
    
            <?php if (isset($errors['csrf'])): ?>
                <div class="alert alert-error"><?= htmlspecialchars($errors['csrf']) ?></div>
            <?php elseif (!empty($errors)): ?>
                <div class="alert alert-error">Merci de corriger les champs indiqués ci-dessous.</div>
            <?php endif; ?>

            <form method="POST" action="contact.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                <div class="form-grid">
    
                    <div class="form-group">
                        <label for="nom_complet">Nom complet</label>
                        <input type="text" id="nom_complet" name="nom_complet" value="<?= htmlspecialchars($old['nom_complet']) ?>">
                        <?php if (isset($errors['nom_complet'])): ?>
                            <span class="error-msg"><?= $errors['nom_complet'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group">
                        <label for="email">Adresse e-mail</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
                        <?php if (isset($errors['email'])): ?>
                            <span class="error-msg"><?= $errors['email'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group full">
                        <label for="objet">Objet</label>
                        <input type="text" id="objet" name="objet" value="<?= htmlspecialchars($old['objet']) ?>">
                        <?php if (isset($errors['objet'])): ?>
                            <span class="error-msg"><?= $errors['objet'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <div class="form-group full">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="6"><?= htmlspecialchars($old['message']) ?></textarea>
                        <?php if (isset($errors['message'])): ?>
                            <span class="error-msg"><?= $errors['message'] ?></span>
                        <?php endif; ?>
                    </div>
    
                    <button type="submit">Envoyer</button>
                </div>
            </form>
        </div>
    </div>
</main>

</body>
</html>