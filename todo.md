# To-Do List Complète de Développement — Application « Gargote » (FlightPHP)

> **Contexte :** Gargote de quartier (sur place / à emporter) · **Membre A :** Miarantsoa · **Membre B :** À compléter.
> **Règle de travail :** Un membre **fait**, l'autre **relit et teste** (inversion des rôles à mi-parcours). Valider chaque niveau avant de passer au suivant.

---

## 0. Cadrage, Organisation & Préparation

- [ ] **Identité & Organisation du binôme**
  - [ ] Compléter les infos binôme (Membre A = Miarantsoa, Membre B, numéros ETU, user Git, nom du projet, dates de rendu et de démo).
  - [ ] Valider les libellés « gargote » (`User`, `Customer`, `Category`, `Product`, `Order`, `OrderLine`, `AuditLog`).
  - [ ] Valider et justifier le tableau des droits par rôle (`Visiteur`, `Utilisateur`, `Gestionnaire`, `Administrateur` — ex. principe du moindre privilège OWASP).
  - [ ] Répartir les 18 pistes de recherche (fonctionnalités + design) entre A et B avec binôme relecteur.
  - [ ] Lister et suivre les **points non résolus** (gérant non encore interrogé, client de passage, suppression logique vs définitive, modes de paiement Mvola/Orange Money/Airtel Money/espèces, gestion des tables, valeurs chiffrées sourcées, niveau 3).
- [ ] **Git & Environnement**
  - [ ] Créer le dépôt Git partagé (privé ou sans secrets) et inviter les deux membres.
  - [ ] Configurer `.gitignore` (`vendor/`, `config.php`, `*.sqlite`, etc.).
  - [ ] Écrire les règles Git : branches par fonctionnalité (`feature-auth`, `feature-clients`, `feature-commandes`…), `git pull` avant de coder, `git push` avant d'arrêter, fusion dans `main` après relecture.
  - [ ] Vérifier PHP, Composer et `pdo_sqlite` (`php -m`) sur les deux postes ; noter les versions dans `README.md`.
  - [ ] Installer FlightPHP (choisir minimal ou squelette et barrer la mention inutile dans le suivi), structurer les dossiers et vérifier une première route « Hello » dans le navigateur.
  - [ ] Rédiger l'explication en 3 lignes du chemin d'une requête (navigateur → route → réponse) et comprendre le rôle de chaque dossier/fichier.

---

## 1. Données & Base SQLite

- [ ] **Modélisation**
  - [ ] Définir attributs, types, clés primaires/étrangères et contraintes (`NOT NULL`, `UNIQUE`, `CHECK`, quantité > 0, prix ≥ 0) pour `User`, `Customer`, `Category`, `Product`, `Order`, `OrderLine` (+ `AuditLog` si niveau 3).
  - [ ] Gérer les 4 rôles dans la table utilisateurs et décider de la suppression logique (`deleted_at` / corbeille).
  - [ ] Documenter les choix clés : `unit_price` copié dans `OrderLine`, total calculé plutôt que stocké, plat désactivé plutôt que supprimé, statuts de commande (`En attente` → `En préparation` → `Prête` → `Servie` → `Payée`, + `Annulée`), client de passage.
  - [ ] Dessiner le schéma MCD/MLD et l'ajouter au dépôt.
- [ ] **Scripts & Connexion**
  - [ ] Écrire `database/schema.sql` et `database/seed.sql` (données réalistes : plats malgaches, prix en Ar, clients, 1 compte par rôle).
  - [ ] Générer la base SQLite via script et vérifier la connexion PDO.

---

## 2. Niveau 1 — Socle Fonctionnel

- [ ] **Authentification**
  - [ ] Inscription, connexion (mot de passe haché + vérification) et déconnexion.
- [ ] **Rôles & Autorisations**
  - [ ] Protéger les pages selon le rôle et contrôler les droits sur **chaque route** côté serveur.
  - [ ] Réaliser et documenter un test de sécurité (ex. modification d'ID dans l'URL ou accès non autorisé) et noter le résultat.
- [ ] **Entité Clients (CRUD)**
  - [x] Liste des clients avec pagination côté serveur et gestion de l'état « liste vide ».
  - [x] Fiche détail d'un client (avec données liées) et page `404` si l'identifiant est inexistant.
  - [ ] Formulaire de création avec validation côté serveur, modification et suppression avec confirmation.
- [ ] **Jalon Fin de Séance / Niveau 1**
  - [ ] Dépôt Git propre avec historique lisible, `README` à jour (installation et lancement), base créée par script, liste clients affichée depuis la base.
  - [ ] Relever l'adresse du dernier commit et vérifier les prérequis avant de passer au Niveau 2.

---

## 3. Niveau 2 — Cœur de Métier & Fonctionnalités Complètes

- [ ] **Catégories & Produits (plats / boissons)**
  - [ ] Tables/entités `Category` et `Product`, liste avec catégorie, détail produit, création/modification (prix, stock, catégorie).
  - [ ] Droits : lecture pour `Utilisateur`, écriture/désactivation pour `Gestionnaire` (et `Administrateur`).
- [ ] **Commandes & Lignes de commande**
  - [ ] Tables/entités `Order` et `OrderLine`, création d'une commande avec plusieurs lignes.
  - [ ] Copier le prix unitaire (`unit_price`) dans la ligne et recalculer le total à chaque modification des lignes (expliquer en 3 lignes).
  - [ ] Gérer les statuts (`draft`, `validated`, `delivered`, `cancelled` / cycle gargote), liste et détail avec client et lignes.
  - [ ] Appliquer la règle de propriété : un `Utilisateur` ne modifie que ses propres commandes ; annulation réservée au `Gestionnaire` (tester et noter le résultat).
- [ ] **Tri, Recherche & Filtres**
  - [ ] Tri par colonne côté serveur, recherche textuelle avec délai de déclenchement (*debounce*), filtres (statut, date, catégorie).
  - [ ] Conserver les paramètres dans l'URL, afficher un message clair si aucun résultat, expliquer en 3 lignes le chemin d'un filtre jusqu'à la requête SQL, et tester sur un grand volume de lignes (noter le volume et le temps).
- [ ] **Formulaires complets**
  - [ ] Erreur près du champ concerné, saisie conservée après erreur, protection contre le double envoi, validation côté serveur au moins aussi stricte que côté client.
  - [ ] Remplir le tableau récapitulatif des règles de validation et messages d'erreur par formulaire.
- [ ] **Suppression logique & Suppression définitive**
  - [ ] Champ `deleted_at`, suppression normale via `deleted_at`, exclusion des lignes supprimées dans listes/recherches, suppression définitive réservée à l'`Administrateur`.
  - [ ] Documenter et justifier la règle appliquée aux données liées.
- [ ] **Tableau de bord**
  - [ ] Commandes du jour, chiffre d'affaires, commandes en attente, choix de période, totaux identiques à ceux des listes.
  - [ ] Choisir et justifier le type de graphique, et coller la requête SQL principale.
- [ ] **Profil & Paramètres**
  - [ ] Modification nom et e-mail, changement de mot de passe avec saisie de l'ancien mot de passe.
  - [ ] Refuser tout champ `role` dans une requête de profil et documenter le résultat du test.

---

## 4. Design d'Interface, Navigation & Retours Utilisateur

- [ ] **Navigation & États d'écran**
  - [ ] Fil d'Ariane sur écrans de détail et formulaire, retour arrière et rafraîchissement sans perte de contexte (lister les écrans testés).
  - [ ] Messages de succès et d'erreur après chaque action, indicateur/retour visuel, état « liste vide » avec consigne.
  - [ ] Aucune trace technique exposée à l'utilisateur ; messages non basés uniquement sur la couleur (texte ou icône).
- [ ] **Maquettes, Charte & Test utilisateur**
  - [ ] Ajouter croquis/maquettes au dépôt et rédiger la charte d'une page (logo, couleur principale, couleur d'accent, ton des messages).
  - [ ] Harmoniser les composants (3 niveaux de boutons max, champs et tableaux homogènes), vérifier le contraste avec un outil (noter la valeur mesurée) et tester l'affichage mobile.
  - [ ] Faire tester le parcours « prendre une commande » par une personne extérieure au binôme ; noter les remarques et corrections.

---

## 5. Niveau 3 — Avancé *(Uniquement si Niveaux 1 & 2 validés)*

- [ ] Mot de passe oublié par e-mail.
- [ ] Historique / corbeille.
- [ ] Journal des actions (`AuditLog`).

---

## 6. Note de Recherche, Livrables, Suivi & Démonstration

- [ ] **Note de recherche & Suivi**
  - [ ] Rédiger chaque piste (fonctionnalités + design) en **3 à 5 lignes** avec **au moins une source fiable** et vérifier les valeurs chiffrées sourcées.
  - [ ] Mettre à jour le tableau de suivi des décisions, le **Journal de séance**, la **Répartition globale du travail**, le **Bilan du binôme**, et la section **Usage de l'IA** (tableau d'usage + exemple d'erreur/limite de l'IA repérée + notion expliquée avec les mots du binôme).
- [ ] **Livrables & Démonstration**
  - [ ] Vérifier dépôt Git propre, `README` complet (installation, lancement, comptes de démo), `schema.sql`, `seed.sql`, maquettes, charte et note de recherche.
  - [ ] Répéter les 8 étapes du scénario de démonstration (inscription/connexion, création client avec erreur volontaire puis correction, commande 2 lignes, filtre/tri/détail commande, action interdite refusée pour un utilisateur, suppression avec confirmation et données liées, tableau de bord cohérent, changement de mot de passe avec l'ancien).
  - [ ] Préparer comptes de démo, jeu de données réaliste, réponses aux questions possibles, tester sur la machine de démo, répéter avec **échange des rôles** de présentation, et noter l'adresse du dernier commit.