## Gargotte
# ENTITE
    - ** Client **: id_client,nom,telephone,date_creation
    - ** Categorie **: id_cat,nom
    - ** Plat **:id,nom,id_categorie,prix_en_Ar,disponible
    - ** Commande **:id,id_client,mode,statut,num_table,statut,date_creation
    - ** Ligne_Commande **:id,id_commande,id_plat,qte,prix
    - ** Utilisateur **:id,nom,email,mdp,role
# Justification

Le prix dans ligne:Si le prix change on a une historique
Total non stocké: On calcul les total pour eviter les incohérence
Plat desactiver:pour eviter de casser les lignes de commande
