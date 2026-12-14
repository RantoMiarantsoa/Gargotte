
--  Exécution : sqlite3 gargote.sqlite < schema.sql
--  Puis      : sqlite3 gargote.sqlite < seed.sql


-- Les clés étrangères sont DÉSACTIVÉES par défaut en SQLite :
-- cette ligne doit aussi être exécutée à CHAQUE connexion (voir db.php).
PRAGMA foreign_keys = ON;

DROP VIEW IF EXISTS v_commandes_total;
DROP TABLE IF EXISTS journal_action;
DROP TABLE IF EXISTS commandes_ligne;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS plat;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS clients;
DROP TABLE IF EXISTS utilisateur;

CREATE TABLE clients (
    id_client INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    telephone TEXT NOT NULL UNIQUE,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    supprime_le TEXT
);



-- Visiteur = personne non connectée : ce n'est pas un rôle stocké en base.
CREATE TABLE utilisateur (
    id                 INTEGER PRIMARY KEY AUTOINCREMENT,
    nom                TEXT    NOT NULL,
    email              TEXT    NOT NULL UNIQUE,
    mot_de_passe_hash  TEXT    NOT NULL,            
    role               TEXT    NOT NULL DEFAULT 'utilisateur'
                       CHECK (role IN ('utilisateur','gestionnaire','administrateur')),
    actif              INTEGER NOT NULL DEFAULT 1 CHECK (actif IN (0,1)),
    cree_le            TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP
);


-- Catégories du menu : Plat, Boisson, Dessert...
CREATE TABLE categorie (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle  TEXT NOT NULL UNIQUE
);

-- Plats proposés à la carte (prix en Ariary, entier)
CREATE TABLE plat (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    nom           TEXT    NOT NULL,
    prix          INTEGER NOT NULL CHECK (prix >= 0),
    id_categorie  INTEGER NOT NULL REFERENCES categorie(id),
    disponible    INTEGER NOT NULL DEFAULT 1 CHECK (disponible IN (0,1)),
    cree_le       TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    supprime_le   TEXT
);

-- Une commande = un ticket (sur place avec numéro de table, ou à emporter)
CREATE TABLE commandes (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    date_commande   TEXT    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    numero_table    INTEGER,                        -- facultatif si à emporter
    id_client       INTEGER NOT NULL REFERENCES clients(id_client),
    id_utilisateur  INTEGER REFERENCES utilisateur(id),  -- employé qui a saisi
    mode            TEXT    NOT NULL DEFAULT 'sur_place'
                    CHECK (mode IN ('sur_place','emporter')),
    statut          TEXT    NOT NULL DEFAULT 'en_attente'
                    CHECK (statut IN ('en_attente','en_preparation','prete',
                                      'servie','payee','annulee')),
    note            TEXT,
    supprime_le     TEXT,
    date_creation TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT commandes_table_si_sur_place
        CHECK (mode = 'emporter' OR numero_table IS NOT NULL)
);   

-- Les plats commandés.
-- prix_unitaire est COPIÉ depuis plat.prix au moment de la commande :
-- si le prix du plat change demain, les anciennes commandes restent justes.
CREATE TABLE commandes_ligne (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande    INTEGER NOT NULL REFERENCES commandes(id) ON DELETE CASCADE,
    id_plat        INTEGER NOT NULL REFERENCES plat(id),
    quantite       INTEGER NOT NULL CHECK (quantite > 0),
    prix_unitaire  INTEGER NOT NULL CHECK (prix_unitaire >= 0)
);


CREATE VIEW v_commandes_total AS
SELECT
    c.id AS id_commande,
    COALESCE(SUM(l.quantite * l.prix_unitaire), 0) AS total
FROM commandes c
LEFT JOIN commandes_ligne l ON l.id_commande = c.id
GROUP BY c.id;


CREATE TABLE journal_action (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    id_utilisateur  INTEGER REFERENCES utilisateur(id),
    action          TEXT NOT NULL,                  -- ex. 'commande.statut_modifie'
    entite          TEXT NOT NULL,                  -- ex. 'commande'
    id_entite       INTEGER,
    details         TEXT,
    cree_le         TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Index utiles pour listes, tris et filtres
CREATE INDEX idx_commande_client  ON commandes(id_client);
CREATE INDEX idx_commande_statut  ON commandes(statut);
CREATE INDEX idx_commande_date    ON commandes(date_commande);
CREATE INDEX idx_ligne_commande   ON commandes_ligne(id_commande);
CREATE INDEX idx_plat_categorie   ON plat(id_categorie);


