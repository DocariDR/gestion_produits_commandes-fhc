
CREATE DATABASE IF NOT EXISTS gestion_commandes CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE gestion_commandes;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(100)        NOT NULL,
    prenom          VARCHAR(100)        NOT NULL,
    email           VARCHAR(150)        NOT NULL UNIQUE,
    date_naissance  DATE                NOT NULL,
    mot_de_passe    VARCHAR(255)        NOT NULL,
    role            ENUM('utilisateur','administrateur') NOT NULL DEFAULT 'utilisateur',
    date_inscription TIMESTAMP          NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des produits
CREATE TABLE IF NOT EXISTS produits (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    nom_produit      VARCHAR(150)   NOT NULL,
    quantite_stock   INT            NOT NULL DEFAULT 0,
    prix_unitaire    DECIMAL(12,2)  NOT NULL DEFAULT 0,
    nom_fournisseur  VARCHAR(150)   NOT NULL,
    image_url        VARCHAR(255)   NULL
) ENGINE=InnoDB;

-- Si la table produits existait déjà sans la colonne image_url :
-- ALTER TABLE produits ADD COLUMN IF NOT EXISTS image_url VARCHAR(255) NULL AFTER nom_fournisseur;

-- Table des commandes
CREATE TABLE IF NOT EXISTS commandes (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id       INT            NOT NULL,
    contact              VARCHAR(30)    NOT NULL,
    produit_id           INT            NOT NULL,
    quantite_commandee   INT            NOT NULL,
    montant_total         DECIMAL(12,2)  NOT NULL,
    date_commande         TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_commandes_utilisateur FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id),
    CONSTRAINT fk_commandes_produit     FOREIGN KEY (produit_id)     REFERENCES produits(id)
) ENGINE=InnoDB;

-- Nouvelle table pour les messages du formulaire de contact
CREATE TABLE IF NOT EXISTS messages_contact (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet  VARCHAR(150)  NOT NULL,
    email        VARCHAR(150)  NOT NULL,
    objet        VARCHAR(200)  NOT NULL,
    message      TEXT          NOT NULL,
    date_envoi   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;