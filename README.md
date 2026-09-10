# Gestion de Produits et Commandes

![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat&logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/status-en%20cours-yellow)
![License](https://img.shields.io/badge/license-MIT-green)

Site marchand PHP (« iTech ») avec catalogue de produits, prise de commande, authentification et gestion des rôles (utilisateur / administrateur).

## Fonctionnalités

- Authentification complète (inscription, connexion, déconnexion)
- Gestion des sessions avec régénération d'ID à la connexion
- Page d'accueil avec catalogue de produits paginé et commande directe (modale AJAX)
- Page « À propos » et formulaire de contact (messages enregistrés en base)
- Espace « Mon profil » : informations du compte, historique des commandes, et pour l'administrateur, les messages de contact reçus - chaque liste dispose de sa propre pagination indépendante
- Gestion des produits (réservée à l'administrateur) : ajout, consultation du stock, liste paginée
- Gestion des commandes :
  - Commande via le catalogue (AJAX) ou via un formulaire dédié
  - Calcul automatique du prix total (JavaScript)
  - Décrémentation du stock à la commande
  - Filtrage par mois ou par plage de dates (administrateur), combiné à la pagination
  - Un utilisateur ne voit que ses propres commandes
- Menu de navigation responsive avec menu hamburger sur petits écrans
- Protection CSRF sur l'ensemble des formulaires (jeton en session, vérifié à chaque soumission)
- Protection contre les injections SQL (requêtes préparées PDO)
- Protection contre les failles XSS (échappement systématique des sorties)
- Mots de passe hashés (`password_hash` / `password_verify`)

## Stack technique

- **Backend** : PHP (PDO)
- **Base de données** : MySQL
- **Frontend** : HTML5, CSS3, JavaScript vanilla

## Structure du projet

```
gestion_produits_commandes/
├── auth.php           # Session, contrôle d'accès, jeton CSRF
├── config.php         # Connexion PDO à la base de données
├── layout.php         # En-tête, navigation et menu hamburger communs
├── index.php          # Accueil : catalogue paginé et commande directe
├── a-propos.php       # Page « À propos »
├── contact.php        # Formulaire de contact
├── connexion.php      # Page de connexion
├── inscription.php    # Page d'inscription
├── deconnexion.php    # Déconnexion / destruction de session
├── profil.php         # Espace personnel : infos, commandes, messages (admin)
├── produits.php       # Gestion des produits (admin), liste paginée
├── commandes.php      # Formulaire de commande, historique filtré et paginé
├── commander.php      # Endpoint AJAX pour la commande depuis le catalogue
├── style.css
├── script.js           # Calcul du prix, modales, menu hamburger
├── database.sql        # Script de création de la base de données
└── README.md
```

## Prérequis

- PHP 8.0 ou supérieur
- MySQL / MariaDB
- Extension PDO MySQL activée

## Installation

1. Cloner le dépôt :
   ```bash
   git clone https://github.com/DocariDR/gestion_produits_commandes-fhc.git
   ```
2. Importer la base de données :
   ```bash
   mysql -u root -p < database.sql
   ```
3. Adapter les identifiants de connexion dans `config.php` si nécessaire.
4. Lancer le serveur PHP intégré depuis le dossier du projet :
   ```bash
   php -S localhost:8000
   ```
5. Ouvrir `http://localhost:8000` dans le navigateur.

> Ce projet nécessite un environnement PHP/MySQL local - il n'est pas hébergeable sur GitHub Pages.

## Roadmap

- [ ] Revérifier le stock disponible au moment de la décrémentation (éviter une condition de concurrence), sur `commandes.php` et `commander.php`
- [ ] Ajouter des tests automatisés
- [ ] Étendre la gestion des produits (modification, suppression)

## Auteur

**Ricardo Dovonou**

[![GitHub](https://img.shields.io/badge/GitHub-DocariDR-181717?style=flat&logo=github&logoColor=white)](https://github.com/DocariDR)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-Ricardo%20Dovonou-0A66C2?style=flat&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/ricardo-dovonou)
[![X](https://img.shields.io/badge/X-DocariRD-000000?style=flat&logo=x&logoColor=white)](https://x.com/DocariRD)
[![Bluesky](https://img.shields.io/badge/Bluesky-docaridr-0285FF?style=flat&logo=bluesky&logoColor=white)](https://bsky.app/profile/docaridr.bsky.social)

## Licence

Ce projet est sous licence MIT - voir le fichier [LICENSE](LICENSE) pour plus de détails.
