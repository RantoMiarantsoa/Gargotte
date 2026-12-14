
-- ==========================================
-- 1. UTILISATEURS
-- Mot de passe de test pour les 3 comptes : password
-- Hash bcrypt compatible avec password_verify()
-- ==========================================

INSERT INTO utilisateur (nom, email, mot_de_passe_hash, role) VALUES
('Jean Rakoto', 'jean@gargotte.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Marie Rabe', 'marie@gargotte.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gestionnaire'),
('Admin Gargotte', 'admin@gargotte.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrateur');


-- ==========================================
-- 2. CATÉGORIES
-- ==========================================

INSERT INTO categorie (libelle) VALUES
('Plats'),
('Boissons'),
('Desserts');


-- ==========================================
-- 3. PLATS
-- Prix en Ariary
-- ==========================================

INSERT INTO plat (nom, prix, id_categorie, disponible) VALUES
('Burger maison', 15000, 1, 1),
('Poulet grille', 18000, 1, 1),
('Riz au poulet', 12000, 1, 1),
('Jus naturel', 5000, 2, 1),
('Eau minerale', 2000, 2, 1),
('Salade de fruits', 7000, 3, 1),
('Crepe au chocolat', 8000, 3, 0);


-- ==========================================
-- 4. CLIENTS
-- ==========================================
-- 123456 mdp
INSERT INTO clients (nom, telephone, email, mot_de_passe_hash) VALUES
('Rakoto Jean', '0341234567', 'jean.rakoto@gmail.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'),
('Rabe Marie', '0321234567', 'marie.rabe@gmail.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'),
('Ranaivo Paul', '0331234567', 'paul.ranaivo@gmail.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'),
('Andry Solo', '0349876543', 'solo.andry@gmail.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'),
('Rasolofoniaina Hery', '0324567890', 'hery.rasolo@gmail.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'),
('Rakotomalala Fara', '0334567890', 'fara.rakoto@gmail.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy');

-- ==========================================
-- 5. COMMANDES
-- NULL = commande passée directement par le client
-- ==========================================

INSERT INTO commandes
(id_client, id_utilisateur, mode, statut, numero_table, note)
VALUES
(1, NULL, 'sur_place', 'en_attente', 4, 'Sans piment'),
(2, 1, 'emporter', 'en_preparation', NULL, NULL),
(3, 2, 'sur_place', 'prete', 2, NULL),
(4, NULL, 'emporter', 'payee', NULL, NULL);


-- ==========================================
-- 6. LIGNES DE COMMANDES
-- ==========================================

INSERT INTO commandes_ligne
(id_commande, id_plat, quantite, prix_unitaire)
VALUES
(1, 1, 2, 15000),
(1, 4, 1, 5000),
(2, 2, 1, 18000),
(2, 5, 2, 2000),
(3, 3, 2, 12000),
(3, 4, 2, 5000),
(4, 6, 1, 7000);


-- ==========================================
-- 7. JOURNAL DES ACTIONS
-- ==========================================

INSERT INTO journal_action
(id_utilisateur, action, entite, id_entite, details)
VALUES
(1, 'commande.creation', 'commande', 2, 'Commande enregistrée par Jean'),
(2, 'commande.statut_modifie', 'commande', 3, 'Commande marquée comme prête');
