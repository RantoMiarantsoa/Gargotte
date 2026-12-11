DROP VIEW IF EXISTS vue_detail_commande;

CREATE VIEW vue_detail_commande AS
SELECT
    co.id,
    co.date_commande,
    co.statut,
    co.id_utilisateur,
    co.numero_table,
    co.mode,
    co.note,
    cl.id_client,
    cl.nom AS nom_client,
    cl.telephone,
    lc.id_plat,
    p.nom AS nom_plat,
    lc.quantite,
    lc.prix_unitaire
FROM commandes AS co
JOIN clients AS cl
    ON co.id_client = cl.id_client
LEFT JOIN commandes_ligne AS lc
    ON co.id = lc.id_commande
LEFT JOIN plat AS p
    ON lc.id_plat = p.id;

