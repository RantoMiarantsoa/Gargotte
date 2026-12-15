DROP VIEW IF EXISTS vue_detail_commande;
DROP VIEW IF EXISTS vue_evolution_chiffre_affaires;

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

CREATE VIEW IF NOT EXISTS vue_evolution_chiffre_affaires AS
SELECT
    date(c.date_commande, 'localtime') AS date,
    COALESCE(SUM(cl.quantite * cl.prix_unitaire), 0) AS total
FROM commandes c
LEFT JOIN commandes_ligne cl
    ON cl.id_commande = c.id
WHERE c.statut = 'payee'
  AND c.supprime_le IS NULL
  AND date(c.date_commande, 'localtime')
      >= date('now', 'localtime', '-6 days')
  AND date(c.date_commande, 'localtime')
      <= date('now', 'localtime')
GROUP BY date(c.date_commande, 'localtime')
ORDER BY date ASC;