# Organisation du binôme — Application de gestion « Gargote »

> Cahier des charges ITUniversity, décembre 2026.
> Document à remplir au fil de l'eau. Les champs `[...]` sont à compléter par le binôme.

## 1. Informations générales

| Élément | Valeur |
|---|---|
| Membre A |Miarantsoa|
| Membre B | [Nom, prénom] |
| Contexte choisi | Gargote de quartier (repas sur place et à emporter) |
| Date de rendu | [à compléter] |
| Date de démonstration | [à compléter] |
| Dépôt Git | [lien] |


## 2. Règles du sujet à respecter

- [ ] Les deux membres participent à la recherche, à la conception et à la démonstration.
- [ ] Chacun sait présenter **l'ensemble** du projet.
- [ ] Chaque piste est traitée en **3 à 5 lignes**, avec **au moins une source fiable**.
- [ ] Chaque choix technique (outil, méthode, bibliothèque) est **justifié**.
- [ ] Toute valeur chiffrée (taille, contraste, durée) est **appuyée sur une source citée**.
- [ ] Les points ouverts ou non résolus sont **signalés clairement**.

Principe de travail : pour chaque bloc, une personne **fait**, l'autre **relit et teste**. On inverse les rôles à mi-parcours.

## 3. Adaptation des libellés au contexte « gargote »

| Entité du sujet | Libellé gargote | Remarque |
|---|---|---|
| User | Utilisateur (compte de connexion) | Avec un rôle parmi les quatre |
| Customer | Client | Habitué ou client de passage (voir point ouvert) |
| Category | Catégorie | Plats, Boissons, Desserts… |
| Product | Plat / boisson | Prix en Ar, disponible oui/non |
| Order | Commande (ticket) | Mode sur place / à emporter, statut |
| OrderLine | Ligne de commande | Quantité + prix unitaire figé |
| AuditLog (avancé) | Journal des actions | Niveau 3 seulement |

## 4. Rôles et droits (tableau à définir et justifier)

Rôles du sujet : **Visiteur** (non connecté), **Utilisateur** (employé qui saisit les commandes), **Gestionnaire** (responsable de l'activité), **Administrateur** (comptes et droits).

> Ci-dessous une **proposition de départ**. Le sujet demande de la décider et de la justifier : à discuter et à corriger ensemble.

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|:---:|:---:|:---:|:---:|
| S'inscrire / se connecter | ✔ | ✔ | ✔ | ✔ |
| Voir les plats disponibles | ✔ | ✔ | ✔ | ✔ |
| Voir la liste des clients | ✖ | ✖ | ✔ | ✔ |
| Créer / modifier son propre client | ✖ | ✔ | ✔ | ✔ |
| Supprimer un client | ✖ | ✖ | ✔ | ✔ |
| Créer une commande | ✖ | ✔ | ✔ | ✔ |
| Changer le statut d'une commande | ✖ | ✖ | ✔ | ✔ |
| Annuler sa propre commande | ✖ | ✔ | ✔ | ✔ |
| Annuler une commande d'un client | ✖ | ✖ | ✔ | ✔ |
| Créer / modifier / désactiver un plat | ✖ | ✖ | ✔ | ✔ |
| Voir le tableau de bord | ✖ | ✖ | ✔ | ✔ |
| Gérer les comptes et les rôles | ✖ | ✖ | ✖ | ✔ |
| Modifier son propre profil et mot de passe | ✖ | ✔ | ✔ | ✔ |

Justification : [à rédiger, avec source, ex. principe du moindre privilège de l'OWASP]

## 5. Répartition des pistes de recherche

Chaque piste est rédigée en 3 à 5 lignes avec une source fiable. Le responsable rédige, le relecteur **vérifie la source et la formulation**.

### 5.1 Fonctionnalités

| Besoin | Pistes du sujet | Responsable | Relecteur |
|---|---|---|---|
| Authentification | Comment stocker un mot de passe en sécurité ? Session ou jeton : quelle différence ? | A | B |
| Autorisation | Authentification et autorisation : quelle différence ? Où vérifier les droits ? | B | A |
| Navigation | Que désigne une route ? Comment traiter une adresse inexistante ? | A | B |
| Liste | Pagination côté client ou serveur ? Comment trier et filtrer sans tout charger ? | A | B |
| Détail | Problème N+1 ? Comment réagir à un identifiant inexistant ? | B | A |
| Formulaire | Où valider les données ? Comment éviter le double envoi ? | A | B |
| Suppression | Suppression logique ou définitive ? Que devient une donnée liée ? | B | A |
| Tableau de bord | Quels indicateurs pour ce métier ? Quel graphique pour quelle donnée ? | A | B |
| Profil et paramètres | Quelles modifications demandent une vérification supplémentaire ? | B | A |
| Retour utilisateur | Quels états prévoir pour chaque écran ? Comment présenter une erreur sans détail technique ? | B | A |

### 5.2 Design d'interface

| Besoin de design | Pistes du sujet | Responsable | Relecteur |
|---|---|---|---|
| Comprendre l'utilisateur | Persona ? Parcours utilisateur ? | A | B |
| Structurer l'information | Comment organiser un menu ? Que montre un tri par cartes ? | A | B |
| Identité visuelle | Que contient une charte graphique ? | A | B |
| Mise en forme | Grille, échelle d'espacement, hiérarchie typographique | A | B |
| Couleur et accessibilité | Contraste minimal recommandé ? Taille d'une zone tactile ? | B | A |
| Composants cohérents | Qu'est-ce qu'un design system ? | B | A |
| Retour visuel et états | Quels états dessiner pour un composant ? | B | A |
| Prototyper et tester | Outils de maquette ? Test avec peu d'utilisateurs ? | B | A |

> Répartition équilibrée : 9 pistes chacun. Si l'un est plus à l'aise sur le design ou la sécurité, échangez-les, mais **chacun doit pouvoir expliquer toutes les pistes**.

### 5.3 Modèle de description d'une piste

```
**Piste :** [intitulé]
**Décision :** [1 ligne]
**Pourquoi :** [2 à 3 lignes, dans le contexte de la gargote]
**Source :** [lien ou référence fiable : OWASP, MDN, W3C/WCAG, doc officielle…]
**Point ouvert :** [oui/non, lequel]
```

## 6. Données à produire

Entités : User, Customer, Category, Product, Order, OrderLine (+ AuditLog en niveau avancé).
Relations : un client passe plusieurs commandes ; une commande contient plusieurs lignes ; chaque ligne concerne un produit.

| Livrable | Responsable | Relecteur | Fait |
|---|---|---|---|
| Attributs et types de chaque entité | A | B | ☐ |
| Clés primaires et étrangères | A | B | ☐ |
| Contraintes (unicité, non nul, valeurs autorisées, quantité > 0, prix ≥ 0) | B | A | ☐ |
| Schéma du modèle de données (MCD/MLD) | A + B | A + B | ☐ |
| Script SQL de création et jeu de données | B | A | ☐ |

Points de conception déjà discutés à reprendre et justifier : prix copié dans la ligne de commande, total calculé plutôt que stocké, plat désactivé plutôt que supprimé, statuts de commande (En attente → En préparation → Prête → Servie → Payée, + Annulée), client de passage.

> **À mettre à jour** par rapport à la conception précédente : la table `utilisateurs` doit gérer les **quatre rôles** du sujet (et non seulement gérant/serveur), et la décision sur la **suppression logique** (champ de suppression / corbeille) doit être prise.

## 7. Niveaux de réalisation et planning

Objectif : finir **chaque niveau avant de passer au suivant**.

| Niveau | Contenu | Responsable principal | Relecteur | Date prévue | Fait |
|---|---|---|---|---|---|
| **0. Cadrage** | Contexte, rôles, modèle de données, choix techniques | A + B | A + B | [ ] | ☐ |
| **0bis. Mise en place** | Skeleton, base, config, Git, README | A | B | [ ] | ☐ |
| **1. Socle** | Inscription, connexion, rôles, clients (liste, détail, formulaire, suppression) | A (auth) / B (rôles) | l'autre | [ ] | ☐ |
| **2. Complet** | Produits, commandes, tri, recherche, filtres, tableau de bord, profil | A (produits, liste, tableau de bord) / B (commandes, profil) | l'autre | [ ] | ☐ |
| **3. Avancé** *(si le temps le permet)* | Mot de passe oublié par e-mail, historique, corbeille, journal des actions | à décider | l'autre | [ ] | ☐ |
| **Tests** | Saisies invalides, droits par rôle, adresse inexistante, double envoi | A + B | A + B | [ ] | ☐ |
| **Rapport et démo** | Pistes finalisées, tableau de décisions, points non résolus, répétition | A + B | A + B | [ ] | ☐ |
| **Marge de sécurité** | Bugs d'intégration de dernière minute | A + B | A + B | [ ] | ☐ |

> Le niveau 3 est en dernier : mieux vaut un niveau 2 solide et bien justifié qu'un niveau 3 incomplet.

## 8. Travailler avec Git

- Dépôt commun, **privé** ou avec `config.php` dans le `.gitignore` (aucun identifiant dans le dépôt).
- Une branche par fonctionnalité : `feature-auth`, `feature-clients`, `feature-commandes`…
- Fusion dans `main` **après relecture** par l'autre membre.
- Messages de commit courts et clairs.
- Avant de coder : `git pull`. Avant d'arrêter : `git push`.
- Les premières fusions se font ensemble, écran partagé.

## 9. Tableau de suivi des décisions

À remplir au fil du travail : il sert de suivi, de base du rendu et d'aide-mémoire pour la démo.

| Piste / tâche | Responsable | Relecteur | Décision | Justification | Source | Rédigé (3-5 lignes) | Point ouvert |
|---|---|---|---|---|---|---|---|
| Authentification (mots de passe) | | | | | | ☐ | |
| Session ou jeton | | | | | | ☐ | |
| Autorisation et vérification des droits | | | | | | ☐ | |
| Routes et page introuvable | | | | | | ☐ | |
| Pagination, tri, filtres | | | | | | ☐ | |
| Problème N+1 et identifiant inexistant | | | | | | ☐ | |
| Validation et double envoi | | | | | | ☐ | |
| Suppression logique ou définitive | | | | | | ☐ | |
| Indicateurs et graphique | | | | | | ☐ | |
| Vérification supplémentaire (profil) | | | | | | ☐ | |
| États et messages d'erreur | | | | | | ☐ | |
| Persona et parcours | | | | | | ☐ | |
| Menu et organisation | | | | | | ☐ | |
| Charte graphique | | | | | | ☐ | |
| Grille, espacement, typographie | | | | | | ☐ | |
| Contraste et zone tactile | | | | | | ☐ | |
| Design system | | | | | | ☐ | |
| États des composants | | | | | | ☐ | |
| Maquettes et test utilisateur | | | | | | ☐ | |
| Choix techniques (FlightPHP, base, bibliothèques) | | | | | | ☐ | |

## 10. Rythme de communication

- Un **point court à chaque séance** : ce qui est fait, ce qui bloque, qui fait quoi ensuite.
- Un canal unique pour discuter, et ce fichier pour garder les décisions.
- Toute décision est écrite **avec sa raison** le jour même.

## 11. Préparation de la démonstration

### Scénario type

1. Visiteur : essayer d'ouvrir une page réservée (refus attendu), puis s'inscrire et se connecter.
2. Utilisateur : créer un client de passage, créer une commande de trois plats, faire avancer les statuts.
3. Montrer qu'une action interdite au rôle Utilisateur est refusée (ex. supprimer un client).
4. Gestionnaire : modifier le prix d'un plat, montrer que les anciennes commandes gardent leur prix, consulter le tableau de bord.
5. Administrateur : gérer un compte et changer un rôle.
6. Montrer la validation d'un formulaire (champ vide, quantité nulle), une adresse inexistante, un état vide.
7. Montrer la suppression avec confirmation et son effet sur les données liées.

### Préparation

- [ ] Un compte de démonstration par rôle.
- [ ] Jeu de données réaliste (plats malgaches, prix en Ar, quelques clients).
- [ ] Répétition complète avec **échange des rôles** : chacun présente la partie de l'autre.
- [ ] Questions possibles de l'enseignant préparées, réponses à tour de rôle.
- [ ] Projet testé sur la machine qui servira à la démonstration.

## 12. Risques et parades

| Risque | Parade |
|---|---|
| L'un fait tout le code, l'autre tout le texte | Rôles Fait / Relit alternés, explication mutuelle à chaque phase |
| Le projet marche sur un PC mais pas sur l'autre | Noter les versions dans le `README`, tester le clonage tôt |
| Base de données non versionnée | Script SQL et jeu de données dans le dépôt |
| Pistes rédigées au dernier moment | Rédiger chaque piste à la fin de la fonctionnalité concernée |
| Droits vérifiés seulement dans le menu | Vérifier les droits aussi côté serveur, sur chaque route (à sourcer, ex. OWASP) |
| Niveau 3 commencé trop tôt | Ne l'entamer que quand le niveau 2 est testé |
| Retard cumulé | Marge de sécurité prévue avant la date de rendu |

## 13. Points non résolus

> Section à garder à jour. Être honnête sur les limites est valorisé.

- [ ] Aucun vrai gérant de gargote n'a encore été interrogé (persona, parcours et indicateurs reposent sur des hypothèses).
- [ ] Droits précis de chaque rôle : proposition à valider et justifier.
- [ ] Client de passage : option choisie à confirmer.
- [ ] Suppression logique ou définitive : à trancher.
- [ ] Mode de paiement (espèces, Mvola, Orange Money, Airtel Money) : à décider.
- [ ] Gestion des tables : simplifiée dans une note, à confirmer.
- [ ] Niveau 3 (e-mail, journal des actions) : réalisé ou non, selon le temps.
- [ ] Valeurs chiffrées (contraste, zone tactile, longueur de mot de passe, durée de session) : à choisir et à sourcer.
- [ ] Date de rendu et nombre de séances : à fixer.
- [ ] [autre point à ajouter]
