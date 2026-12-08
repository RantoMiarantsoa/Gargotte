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
| 3 | Premier « Hello » avec Flight | À faire | … |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | … |
| 5 | Modèle de données et base SQLite | À faire | … |
| 6 | Première entité de bout en bout (clients) | À faire | … |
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
- [ ] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| S'inscrire / se connecter | ✔ | ✔ | ✔ | ✔ |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité | Utilisation du session parce que ici c'est une page web dont le front et le back partagent le même domaine,Le serveur garde en serveur la liste des utilisateur connecté,le jeton  pour une API consommée par des applications mobiles, des partenaires ou d'autres services, ou pour une architecture de microservices qui doit vérifier l'identité sans base centrale.| https://www.anasmounchit.com/blog/authentification-jwt-ou-sessions |

| Authentification et autorisation : quelle difference ? | L'authentification (AuthN) vérifie qui vous êtes (prouver votre identité, par exemple via login/mot de passe). L'autorisation (AuthZ) vérifie ce que vous avez le droit de faire une fois identifié (accéder à une ressource, effectuer une action). L'authentification précède toujours l'autorisation. En PHP/Flight, on authentifie d'abord l'utilisateur, puis on contrôle ses permissions sur chaque route sensible| Microsoft Learn – « Notions de base des autorisations » ; W3C – « Terminology » (AuthN vs AuthZ) |

| Problème N+1 ? Comment réagir à un identifiant inexistant ? | Le probleme N+1 apparait lorsqu'on fait une requete demandant une liste puis une requete d'element. Pour reagir a un identifiant inexistant, on doit verififer la ressource et renvoyer une erreur 404 sans exposer l'identifiant | GitHub – « N+1 Prevention » (voku/agent-skills) ; Flight PHP – DeepWiki (exemple Flight::halt(404)) ; TYPO3 – « Error Responses » (404 Not Found) |

|Suppression logique ou définitive ? Que devient une donnée liée ?|Lors d'une suppression logique, la ligne est conserve mais elle est marque qu'elle a ete supprimer, une donnee liee peut toujours referencier sans casser la jointure, mais pour une suppression definitive la donnee devient orpheline ou supprimer en cascade |AppMaster – « Suppression logique vs suppression définitive » (cycle de vie des données, deleted_at, risques des cascades) ; TYPO3 – « Table properties (ctrl) » (mécanisme deleted pour le soft delete)|

|Quelles modifications demandent une vérification supplémentaire ?| Les modifications sensibles du profil exigent une verification supplementaire, tel que les chanegements d'email, de mot de passe, OWASP precise qu'une API est vulnerable si elle permet de changer l'email ou le mot de passe |OWASP API Security Top 10 – API2:2023 Broken Authentication ; OWASP Cheat Sheet Series – Authentication (Reauthentication for Sensitive Features)|

---

## Étape 5 : Modèle de données et base SQLite

- [ ] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ ] Fichier `schema.sql` écrit
- [ ] Fichier `seed.sql` avec des données de démonstration
- [ ] Base SQLite créée à partir des scripts
- [ ] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ ] | … | … |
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
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …