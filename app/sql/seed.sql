-- Données fictives de démonstration. Exécuter après schema.sql sur une base neuve.
-- Les trois comptes utilisent le mot de passe de démonstration : Demo-Gargotte-2026!
-- Aucun rôle Visiteur n'est stocké en base : c'est un état non connecté.

PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

INSERT INTO utilisateur (id, nom, email, mot_de_passe_hash, role) VALUES
    (1, 'Administrateur Démo', 'admin@gargotte.test', 'admin123', 'administrateur'),
    (2, 'Utilisateur Démo', 'utilisateur@gargotte.test', 'user123', 'utilisateur'),
    (3, 'Gestionnaire Démo', 'gestionnaire@gargotte.test', 'gestion123', 'gestionnaire');

INSERT INTO client (id, nom, telephone) VALUES
    (1, 'Soa Rakoto', '034 12 345 67'),
    (2, 'Fara Randria', '032 23 456 78'),
    (3, 'Tiana Andry', NULL),
    (4, 'Mamy Raveloson', '033 45 678 90');

INSERT INTO categorie (id, libelle) VALUES
    (1, 'Plats'),
    (2, 'Boissons'),
    (3, 'Desserts');

INSERT INTO plat (id, nom, prix, id_categorie) VALUES
    (1, 'Romazava', 8000, 1),
    (2, 'Ravitoto sy henakisoa', 9000, 1),
    (3, 'Akoho sy voanio', 8500, 1),
    (4, 'Ranon''ampango', 2000, 2),
    (5, 'Jus de tamarin', 3000, 2),
    (6, 'Mofo gasy', 1500, 3),
    (7, 'Koba', 2000, 3);

INSERT INTO commande
    (id, date_commande, numero_table, id_client, id_utilisateur, mode, statut, note)
VALUES
    (1, datetime('now', '-3 hours'), 2, 1, 2, 'sur_place', 'payee', NULL),
    (2, datetime('now', '-1 day'), NULL, 2, 3, 'emporter', 'prete', 'À emporter'),
    (3, datetime('now', '-30 minutes'), 4, 3, 2, 'sur_place', 'en_preparation', NULL),
    (4, datetime('now'), NULL, 4, 3, 'emporter', 'en_attente', NULL);

INSERT INTO commande_ligne (id_commande, id_plat, quantite, prix_unitaire) VALUES
    (1, 1, 2, 8000),
    (1, 4, 2, 2000),
    (1, 6, 1, 1500),
    (2, 2, 1, 9000),
    (2, 5, 1, 3000),
    (3, 3, 2, 8500),
    (3, 7, 2, 2000),
    (4, 1, 1, 8000),
    (4, 4, 1, 2000);

COMMIT;
