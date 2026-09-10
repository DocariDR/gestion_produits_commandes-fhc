<?php
    $db_host = 'localhost';
    $db_name = 'gestion_commandes';
    $db_user = 'root';
    $db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('Erreur DB : ' . $e->getMessage());
    die('Une erreur est survenue. Merci de réessayer plus tard.');
}