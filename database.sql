-- Base de données : gestion_commandes
CREATE DATABASE IF NOT EXISTS gestion_commandes
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_commandes;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    date_naissance DATE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('utilisateur', 'administrateur') NOT NULL DEFAULT 'utilisateur',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_produit VARCHAR(200) NOT NULL,
    quantite_stock INT UNSIGNED NOT NULL DEFAULT 0,
    prix_unitaire DECIMAL(10,2) UNSIGNED NOT NULL DEFAULT 0.00,
    nom_fournisseur VARCHAR(200) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    contact VARCHAR(50) NOT NULL,
    produit_id INT NOT NULL,
    quantite_commandee INT UNSIGNED NOT NULL,
    montant_total DECIMAL(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (produit_id) REFERENCES produits(id)
) ENGINE=InnoDB;