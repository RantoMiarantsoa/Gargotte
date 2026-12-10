# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) |ARINAIVO ANDRIATSIHAFA Ranto Miarantsoa|
| ETU 1 (numéro étudiant du membre 1) | ETU003930 |
| Membre 2 (nom, prénom) | RAMANANDRAISOA Andrianina Anthony |
| ETU 2 (numéro étudiant du membre 2) | ETU004108 |
| Contexte choisi (gargote, papeterie, autre) | gargote|
| Nom du projet |Gargotte Tiana|
| Adresse du dépôt Git | https://github.com/RantoMiarantsoa/Gargotte.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé |08/12/2026|
| 2 | Environnement installé | Terminé|08/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 08/12/2026  |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé| 08/12/2026  |
| 5 | Modèle de données et base SQLite | Terminé |10/12/2026|
| 6 | Première entité de bout en bout (clients) | En cours | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** …
ETU003930 
**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : …)
- [x] Composer installé (version : …)
- [ ] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requête,le route recoit la requête et il verifie les envoie vers les controllers qui le traite,Le controller traite la requête et renvoie la réponse 

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| S'inscrire / se connecter | ✔ | ✔ | ✔ | ✔ |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité | Utilisation du session parce que ici c'est une page web dont le front et le back partagent le même domaine,Le serveur garde en serveur la liste des utilisateur connecté,le jeton  pour une API consommée par des applications mobiles, des partenaires ou d'autres services, ou pour une architecture de microservices qui doit vérifier l'identité sans base centrale.| https://www.anasmounchit.com/blog/authentification-jwt-ou-sessions |
|Que désigne une route ? Comment traiter une adresse inexistante ?| Une route désigne la correspondance entre une adresse URL spécifique et un écran ou un composant d'une application web,envoyer le visiteur vers une page 404,|https://blog.crea-troyes.fr/10444/page-inexistante-404-ou-redirection-quelle-solution/|
| Pagination côté client ou serveur ? Comment trier et filtrer sans tout charger ?|Pagination coté serveur pour une meilleur performance si les donnés sont nombreuse,On tri et filtre on utilise les requet sql WHERE ET ORDER BY |https://dev.mysql.com/doc/
|Où valider les données ? Comment éviter le double envoi ?|Validation des données: il faut faire coté client en javascript et coté serveur,our éviter un doublon:desactiver le doublon et faire une transaction PDO |https://cheatsheetseries.owasp.org/,https://www.php.net/manual/fr/pdo.transactions.php
|Quels indicateurs pour ce métier ? Quel graphique pour quelle donnée ? |` Chiffre affaires`:Combien l’établissement a encaissé sur une période,` Nombre de commandes `:Combien de commandes ont été passées, ` Panier moyen   :Montant moyen dépensé par commande,` Plats les plus vendus `:Quels plats attirent le plus de clients,`  Commandes en attente `:Combien de commandes doivent encore être traitées,graphique en courbe pour les chiffres d'affaire et en baton pour les plats les plus vendus|Chat GTP
|Que désigne un persona ? Que désigne un parcours utilisateur ?|` Un persona ` est une représentation fictive mais fondée sur des données réelles qui modélise un archétype comportemental d'un segment d'utilisateurs cible,définissant ses objectifs, ses frustrations et son contexte d'usage pour orienter les décisions de conception, ` Un parcours utilisateur ` est une visualisation chronologique des étapes qu'un utilisateur traverse pour atteindre un objectif, documentant ses actions, ses pensées, ses émotions et les points de friction rencontrés lors de son interaction avec un produit ou un service| - https://www.lafabriquedunet.fr/agences/tendances/comment-construire-de-meilleurs-user-personas , - https://lejournaldux.fr/wiki-ux/parcours-utilisateur 
|Comment organiser un menu ? Que montre un tri par cartes ?|Organiser un menu consiste à regrouper les fonctionnalités de l'application par catégories logiques afin que l'utilisateur puisse trouver rapidement ce qu'il recherche.Le tri par cartes est une méthode de recherche utilisateur qui consiste à demander aux participants de regrouper des éléments de contenu  en catégories logiques pour eux-mêmes.|https://www.smartgecko.academy/tools/toolbox-techniques/tri-de-cartes/
|Que contient une charte graphique ? |La charte graphique est un document qui définit et formalise toutes les règles d’utilisation des éléments visuels d’une même entreprise ou marque.Ces éléments comprennent :Le logo et ses déclinaisons,La palette de couleurs,Les polices d’écriture,Les règles de mise en page,Les symboles et icônes|https://www.adobe.com/fr/creativecloud/design/discover/graphic-charter.html
|Grille, échelle d'espacement, hiérarchie typographique : quelles pratiques courantes ?|Pour les espacement il suffit d'utiliser la base 8,Pour la grille pour un desktop on utilise 12 colonnes,Grand titre pour le nom de la page.Titres intermédiaires pour les sections.Texte normal pour les descriptions et informations.Texte en gras pour les prix, quantités et chiffres importants|CHAT GPT

| Authentification et autorisation : quelle difference ? | L'authentification (AuthN) vérifie qui vous êtes (prouver votre identité, par exemple via login/mot de passe). L'autorisation (AuthZ) vérifie ce que vous avez le droit de faire une fois identifié (accéder à une ressource, effectuer une action). L'authentification précède toujours l'autorisation. En PHP/Flight, on authentifie d'abord l'utilisateur, puis on contrôle ses permissions sur chaque route sensible| Microsoft Learn – « Notions de base des autorisations » ; W3C – « Terminology » (AuthN vs AuthZ) |

| Problème N+1 ? Comment réagir à un identifiant inexistant ? | Le probleme N+1 apparait lorsqu'on fait une requete demandant une liste puis une requete d'element. Pour reagir a un identifiant inexistant, on doit verififer la ressource et renvoyer une erreur 404 sans exposer l'identifiant | GitHub – « N+1 Prevention » (voku/agent-skills) ; Flight PHP – DeepWiki (exemple Flight::halt(404)) ; TYPO3 – « Error Responses » (404 Not Found) |

|Suppression logique ou définitive ? Que devient une donnée liée ?|Lors d'une suppression logique, la ligne est conserve mais elle est marque qu'elle a ete supprimer, une donnee liee peut toujours referencier sans casser la jointure, mais pour une suppression definitive la donnee devient orpheline ou supprimer en cascade |AppMaster – « Suppression logique vs suppression définitive » (cycle de vie des données, deleted_at, risques des cascades) ; TYPO3 – « Table properties (ctrl) » (mécanisme deleted pour le soft delete)|

|Quelles modifications demandent une vérification supplémentaire ?| Les modifications sensibles du profil exigent une verification supplementaire, tel que les chanegements d'email, de mot de passe, OWASP precise qu'une API est vulnerable si elle permet de changer l'email ou le mot de passe |OWASP API Security Top 10 – API2:2023 Broken Authentication ; OWASP Cheat Sheet Series – Authentication (Reauthentication for Sensitive Features)|

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [ ] Base SQLite créée à partir des scripts
- [ ] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

- Chaque table possède une clé primaire `id` auto-incrémentée. Les clés étrangères relient les commandes aux clients et aux utilisateurs, les plats aux catégories, et les lignes de commande aux commandes et aux plats.
- `utilisateur` stocke les rôles `utilisateur`, `gestionnaire` et `administrateur` (contrôlés par `CHECK`), un e-mail unique et le mot de passe sous forme de hash. Le visiteur n’est pas enregistré : il correspond à une personne non connectée.
- `client`, `plat` et `commande` utilisent `supprime_le` pour une suppression logique, afin de conserver l’historique. Le téléphone du client est facultatif. Les catégories ont un libellé unique ; le prix des plats est un entier en Ariary, positif ou nul, et leur disponibilité est contrôlée.
- Une commande référence obligatoirement un client et l’utilisateur qui l’a saisie. Son mode et son statut sont limités à des valeurs autorisées ; une commande sur place doit avoir un numéro de table, contrairement à une commande à emporter.
- Chaque ligne de commande impose une quantité strictement positive et un prix unitaire positif ou nul. Ce prix est copié depuis le plat à la création pour préserver le montant historique ; le total est calculé par la vue `v_commande_total` plutôt que stocké.
- La suppression définitive d’une commande supprime ses lignes en cascade. Les autres liens ne sont pas supprimés en cascade ; la suppression logique préserve donc les données liées

**Difficultés rencontrées :** …
Pour le choix de la suppression definitive et logique sur certains entite , la gestion des prix, le choix des rôles attribuer pour le visiteur et utilisateur
---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [] | |  |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [X] | 10/12/2026 |3930|
| Modification | [x] | 10/12/2026 | 3930 |
| Suppression avec confirmation | [x] | 10/12/2026 | 3930 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**
   - Repository : gère les interactions avec la base de données
- Controller : reçoit les requêtes, récupère les données, effectue les validations et appelle les méthodes du Repository.
- View : affiche les informations à l'utilisateur 
- Validation coté serveur car on peut modifier les données du front
- Exception PDO et requete HTTP pour mieux donner une reponse claire.
…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | … | … |
| Connexion avec mot de passe haché | [ ] | … | … |
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 10/12/2026 |30mn| Liste  | … | … |


---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Repartition des tâches,intialisation du projet |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :**Choix entite ,les recherche sur les pistes,

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …