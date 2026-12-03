USE gestion_commandes;

-- ------------------------------------------------------------
-- 1. Table : utilisateurs (avec dates d'inscription variées) password!123456
-- ------------------------------------------------------------
INSERT INTO utilisateurs (nom, prenom, email, date_naissance, mot_de_passe, role, date_inscription) VALUES
('Dupont', 'Jean', 'jean.dupont@email.fr', '1985-04-12', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'administrateur', '2024-01-15 09:30:00'),
('Martin', 'Sophie', 'sophie.m@email.fr', '1990-08-25', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur',    '2024-03-22 14:15:00'),
('Bernard', 'Luc', 'luc.bernard@email.fr', '1992-11-03', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur',    '2024-06-10 11:45:00'),
('Petit', 'Claire', 'claire.petit@email.fr', '1998-01-30', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur',   '2024-09-01 16:20:00'),
('Robert', 'Paul', 'paul.robert@email.fr', '1975-06-15', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur',    '2024-11-18 08:05:00'),
('Richard', 'Marie', 'marie.richard@email.fr', '1988-12-05', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur',  '2025-01-05 19:12:00'),
('Durand', 'Alain', 'alain.durand@email.fr', '1995-09-18', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur',   '2025-02-14 10:00:00'),
('Dubois', 'Julie', 'julie.dubois@email.fr', '2001-02-22', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur',   '2025-03-30 15:50:00'),
('Moreau', 'Thomas', 'thomas.moreau@email.fr', '1982-07-14', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur', '2025-05-12 17:35:00'),
('Laurent', 'Céline', 'celine.laurent@email.fr', '1993-03-08', '$2y$10$vEeFv1zPcLHMxkwfViC0mupqqnX35NxNH5buc0xL.2.ZMjx6q54aa', 'utilisateur','2025-06-01 12:00:00');

-- ------------------------------------------------------------
-- 2. Table : produits
-- ------------------------------------------------------------
INSERT INTO produits (nom_produit, description, quantite_stock, prix_unitaire, nom_fournisseur, image_url) VALUES
('Apple MacBook Air M4 13 pouces (2025) Minuit 16Go/256 Go (MW123FN/A)', 'Ordinateur portable Apple MacBook Air M4 13 pouces (2025) Minuit 16Go/256 Go', 4, 635086, 'Fnac', 'https://media.ldlc.com/r150/ld/products/00/06/22/20/LD0006222055.jpg'),
('Apple MacBook Air M4 13 pouces (2025) Argent 16Go/256 Go (MW0W3FN/A)', 'Ordinateur portable Apple MacBook Air M4 13 pouces (2025) Argent 16Go/256 Go', 18, 635086, 'Amazon', 'https://media.ldlc.com/r150/ld/products/00/06/22/20/LD0006222037.jpg'),
('Apple MacBook Air M4 13 pouces (2025) Minuit 16Go/512 Go (MW133FN/A)', 'Ordinateur portable Apple MacBook Air M4 13 pouces (2025) Minuit 16Go/512 Go', 11, 718046, 'Darty', 'https://media.ldlc.com/r150/ld/products/00/06/22/20/LD0006222084.jpg'),
('Apple MacBook Pro M5 14" Noir sidéral 16 Go/512 Go (MDE04FN/A)', 'Ordinateur portable Apple MacBook Pro M5 14" Noir sidéral 16 Go/512 Go', 37, 1051926, 'Fnac', 'https://media.ldlc.com/r150/ld/products/00/06/28/83/LD0006288327_0006288337.jpg'),
('Apple MacBook Neo avec Touch ID (2026) Indigo 8 Go/512 Go (MHFG4FN/A)', 'Ordinateur portable Apple MacBook Neo avec Touch ID (2026) Indigo 8 Go/512 Go', 40, 497726, 'Fnac', 'https://media.ldlc.com/r150/ld/products/00/06/32/64/LD0006326447.jpg'),
('Apple MacBook Neo avec Touch ID (2026) Rose poudré 8 Go/512 Go (MHFJ4FN/A)', 'Ordinateur portable Apple MacBook Neo avec Touch ID (2026) Rose poudré 8 Go/512 Go', 5, 497726, 'Cdiscount', 'https://media.ldlc.com/r150/ld/products/00/06/32/64/LD0006326452.jpg'),
('Apple MacBook Air M4 13 pouces (2025) Bleu ciel 16Go/256 Go (MC6T4FN/A)', 'Ordinateur portable Apple MacBook Air M4 13 pouces (2025) Bleu ciel 16Go/256 Go', 8, 635086, 'LDLC', 'https://media.ldlc.com/r150/ld/products/00/06/22/20/LD0006222020.jpg'),
('Apple MacBook Pro M5 14" Noir sidéral 24 Go/1 To (MDE34FN/A)', 'Ordinateur portable Apple MacBook Pro M5 14" Noir sidéral 24 Go/1 To', 17, 1337526, 'Darty', 'https://media.ldlc.com/r150/ld/products/00/06/28/83/LD0006288327_0006288332.jpg'),
('Apple MacBook Neo (2026) Argent 8 Go/256 Go (MHFA4FN/A)', 'Ordinateur portable Apple MacBook Neo (2026) Argent 8 Go/256 Go', 38, 441966, 'LDLC', 'https://media.ldlc.com/r150/ld/products/00/06/32/64/LD0006326416.jpg'),
('Apple MacBook Air M4 13 pouces (2025) Lumière stellaire 16Go/256 Go (MW0Y3FN/A)', 'Ordinateur portable Apple MacBook Air M4 13 pouces (2025) Lumière stellaire 16Go/256 Go', 44, 635086, 'Darty', 'https://media.ldlc.com/r150/ld/products/00/06/22/20/LD0006222043.jpg'),
('Apple MacBook Neo (2026) Rose poudré 8 Go/256 Go (MHFH4FN/A)', 'Ordinateur portable Apple MacBook Neo (2026) Rose poudré 8 Go/256 Go', 17, 441966, 'Cdiscount', 'https://media.ldlc.com/r150/ld/products/00/06/32/64/LD0006326427.jpg'),
('Apple MacBook Air M4 13 pouces (2025) Bleu ciel 16Go/512 Go (MC6U4FN/A)', 'Ordinateur portable Apple MacBook Air M4 13 pouces (2025) Bleu ciel 16Go/512 Go', 40, 718046, 'Apple Store', 'https://media.ldlc.com/r150/ld/products/00/06/22/20/LD0006222089.jpg'),
('Apple MacBook Air M5 15 pouces (2026) Minuit 16 Go/512 Go (MDVH4FN/A)', 'Ordinateur portable Apple MacBook Air M5 15 pouces (2026) Minuit 16 Go/512 Go', 3, 941086, 'Amazon', 'https://media.ldlc.com/r150/ld/products/00/06/32/60/LD0006326020_0006326048.jpg'),
('Apple MacBook Neo (2026) Jaune agrume 8 Go/256 Go (MHFD4FN/A)', 'Ordinateur portable Apple MacBook Neo (2026) Jaune agrume 8 Go/256 Go', 30, 441966, 'Boulanger', 'https://media.ldlc.com/r150/ld/products/00/06/32/64/LD0006326432.jpg'),
('Apple MacBook Air M4 15 pouces (2025) Bleu ciel 16Go/512 Go (MC7C4FN/A)', 'Ordinateur portable Apple MacBook Air M4 15 pouces (2025) Bleu ciel 16Go/512 Go', 20, 856086, 'Rue du Commerce', 'https://media.ldlc.com/r150/ld/products/00/06/22/22/LD0006222203_0006222222.jpg'),
('Apple MacBook Pro M5 14" Argent 24 Go/1 To (MDE64FN/A)', 'Ordinateur portable Apple MacBook Pro M5 14" Argent 24 Go/1 To', 16, 1337526, 'Boulanger', 'https://media.ldlc.com/r150/ld/products/00/06/28/82/LD0006288284_0006288305.jpg'),
('Apple MacBook Air M5 13 pouces (2026) Minuit 24 Go/1 To (MDHG4FN/A)', 'Ordinateur portable Apple MacBook Air M5 13 pouces (2026) Minuit 24 Go/1 To', 9, 1079126, 'Rue du Commerce', 'https://media.ldlc.com/r150/ld/products/00/06/32/58/LD0006325890_0006325936.jpg'),
('Apple MacBook Air M5 13 pouces (2026) Minuit 16 Go/512 Go (MDHE4FN/A)', 'Ordinateur portable Apple MacBook Air M5 13 pouces (2026) Minuit 16 Go/512 Go', 27, 775166, 'Fnac', 'https://media.ldlc.com/r150/ld/products/00/06/32/58/LD0006325890_0006325979.jpg'),
('Apple MacBook Air M5 15 pouces (2026) Minuit 24 Go/1 To (MDVN4FN/A)', 'Ordinateur portable Apple MacBook Air M5 15 pouces (2026) Minuit 24 Go/1 To', 25, 1245726, 'Fnac', 'https://media.ldlc.com/r150/ld/products/00/06/32/60/LD0006326020_0006326082.jpg'),
('Apple MacBook Neo avec Touch ID (2026) Argent 8 Go/512 Go (MHFC4FN/A)', 'Ordinateur portable Apple MacBook Neo avec Touch ID (2026) Argent 8 Go/512 Go', 41, 497726, 'Rue du Commerce', 'https://media.ldlc.com/r150/ld/products/00/06/32/64/LD0006326437.jpg'),
('Apple MacBook Air M4 13 pouces (2025) Lumière stellaire 16Go/512 Go (MW103FN/A)', 'Ordinateur portable Apple MacBook Air M4 13 pouces (2025) Lumière stellaire 16Go/512 Go', 5, 718046, 'Amazon', 'https://media.ldlc.com/r150/ld/products/00/06/22/20/LD0006222079.jpg');


-- ------------------------------------------------------------
-- 3. Table : commandes (avec dates de commande postérieures à l'inscription)
-- ------------------------------------------------------------
INSERT INTO commandes (utilisateur_id, contact, produit_id, quantite_commandee, montant_total, date_commande) VALUES
(2, '0601020304', 1, 1, 635086.00, '2024-04-02 10:15:00'),
(3, '0611223344', 3, 2, 1436092.00, '2024-07-15 16:40:00'),
(4, '0622334455', 5, 1, 497726.00, '2024-10-10 09:05:00'),
(5, '0633445566', 8, 3, 4012578.00, '2024-12-01 14:22:00'),
(6, '0644556677', 2, 1, 635086.00, '2025-01-20 18:30:00'),
(7, '0655667788', 9, 2, 883932.00, '2025-02-28 11:10:00'),
(8, '0666778899', 4, 1, 1051926.00, '2025-04-05 13:45:00'),
(9, '0677889900', 7, 2, 1270172.00, '2025-05-20 08:50:00'),
(10, '0688990011', 6, 1, 497726.00, '2025-06-10 15:15:00'),
(2, '0601020304', 10, 1, 635086.00, '2025-07-01 17:05:00');

-- ------------------------------------------------------------
-- 4. Table : messages_contact (avec dates d'envoi variées)
-- ------------------------------------------------------------
INSERT INTO messages_contact (nom_complet, email, objet, message, date_envoi) VALUES
('Jean Dupont', 'jean.dupont@email.fr', 'Problème de connexion', 'Bonjour, je n\'arrive pas à me connecter à mon compte administrateur. Pouvez-vous m\'aider ?', '2024-02-01 08:30:00'),
('Sophie Martin', 'sophie.m@email.fr', 'Question sur un produit', 'Bonjour, le MacBook Air M4 13 pouces Minuit 16 Go/256 Go est-il livré avec un chargeur USB-C ?', '2024-04-05 11:20:00'),
('Visiteur Inconnu', 'visiteur123@test.com', 'Partenariat commercial', 'Nous sommes une agence web et souhaiterions vous proposer nos services de référencement.', '2024-08-12 15:45:00'),
('Luc Bernard', 'luc.bernard@email.fr', 'Retard de livraison', 'Ma commande de deux MacBook Air M4 13 pouces Minuit 16 Go/512 Go n\'est toujours pas arrivée. Est-ce normal ?', '2024-07-20 09:10:00'),
('Claire Petit', 'claire.petit@email.fr', 'Remboursement', 'Je souhaite exercer mon droit de rétractation pour le MacBook Neo Indigo acheté la semaine dernière.', '2024-10-25 14:00:00'),
('Céline Laurent', 'celine.laurent@email.fr', 'Bug d\'affichage', 'La photo du MacBook Pro M5 14 pouces ne s\'affiche pas correctement sur mobile.', '2025-06-15 16:30:00'),
('Paul Robert', 'paul.robert@email.fr', 'Modification adresse', 'Comment puis-je modifier mon adresse de livraison par défaut ?', '2024-12-10 10:15:00'),
('Julie Dubois', 'julie.dubois@email.fr', 'Mot de passe oublié', 'Je n\'ai pas reçu l\'email de réinitialisation de mon mot de passe dans ma boîte mail.', '2025-04-02 18:00:00'),
('TechCorp Partenaires', 'contact@techcorp.com', 'Nouveau catalogue 2026', 'Veuillez trouver en pièce jointe notre nouvelle grille tarifaire pour les ordinateurs portables.', '2025-08-01 09:00:00'),
('Alain Durand', 'alain.durand@email.fr', 'Remerciement', 'Colis reçu très rapidement et parfaitement emballé. Super service, merci beaucoup !', '2025-03-05 12:40:00');