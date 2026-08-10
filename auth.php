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