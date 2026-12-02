<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * L'utilisateur a-t-il une session active ?
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * L'utilisateur connecté est-il administrateur ?
 */
function isAdmin(): bool
{
    return isLoggedIn() && ($_SESSION['role'] ?? '') === 'administrateur';
}

/**
 * Bloque l'accès à la page si l'utilisateur n'est pas connecté.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: connexion.php');
        exit;
    }
}

/**
 * Bloque l'accès à la page si l'utilisateur n'est pas administrateur.
 * (implique requireLogin)
 */
function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        header('Location: commandes.php');
        exit;
    }
}

/**
 * Génère (ou réutilise) un jeton CSRF pour la session en cours.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie le jeton CSRF reçu d'un formulaire.
 */
function verifyCsrfToken(?string $token): bool
{
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}