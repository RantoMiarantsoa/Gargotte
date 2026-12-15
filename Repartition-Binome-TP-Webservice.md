# Répartition du travail en binôme — TP Webservices REST (FlightPHP)

**Durée totale** : 3 h
**Binôme** : Étudiant A et Étudiant B (à remplacer par vos noms)

## 1. Principe de répartition

Les deux étudiants travaillent **en parallèle** sur des fichiers différents pour éviter les conflits Git, avec des **points de synchronisation** où l'on fusionne et où l'on teste ensemble.

| Rôle | Étudiant A : « Cœur backend » | Étudiant B : « API, qualité et documentation » |
|------|-------------------------------|------------------------------------------------|
| Domaine | Modèle, contrôleurs CRUD v1, contrôleur v2 | Réponses JSON, erreurs, tests, présentateurs, dépréciation, doc |
| Fichiers principaux | `models/CommandeModel.php`, `api/v1/CommandeControllerV1.php`, `api/v2/CommandeControllerV2.php` | `api/Reponse.php`, `api/routes.php`, `api/*/CommandePresenter*.php`, `api/DeprecationMiddleware.php`, `tests/`, `docs/API.md` |
| Parties du TP | 1, 2, 4, 5 + partie du 7 | 3, 6, 8, 9 + partie du 7 |

> Les deux rôles sont équilibrés. Échangez-vous les rôles sur la partie 10 (facultative) si vous avez le temps.

---

## 2. Planning détaillé

| Horaire | Étudiant A | Étudiant B | Sync |
|---------|-----------|-----------|------|
| **0 h 00 – 0 h 15** | **Ensemble : Partie 0** (branche, tag `v0`, vérification de l'application et de `curl`). Création du fichier `Suivi-TP-Webservice.md`. Accord sur les conventions (voir section 4). | | Oui |
| **0 h 15 – 0 h 45** | **Partie 1** : `CommandeModel` (`lister`, `trouver`, `creer`, `modifier`, `supprimer`), puis adaptation des routes web | **Partie 3** : `api/Reponse.php`, gestionnaire `notFound` en JSON pour `/api` | |
| **0 h 45 – 1 h 00** | **Partie 2** : `api/routes.php` (groupe `/api/v1`), `CommandeControllerV1::lister` et `lire` | **Partie 6** : exercice de classification compatible/cassant (6 cas) dans le fichier de suivi. Début du squelette de `tests/v1.sh` | |
| **1 h 00 – 1 h 05** | **Point de synchronisation n° 1** : fusion des branches, test de `GET /api/v1/commandes` et du 404 | | Oui |
| **1 h 05 – 1 h 30** | **Partie 4** : `POST`, `PUT`, `DELETE`, en-tête `Location`, lecture du corps JSON | **Tests v1** : compléter `tests/v1.sh` (liste, une commande, 404, création, modification, suppression). Relire le code de A. | |
| **1 h 30 – 1 h 45** | **Partie 5** : `CommandeModel::valider()` appelée dans POST/PUT **et** dans le formulaire web | Préparer `CommandePresenterV1` et `CommandePresenterV2` (fichiers seuls, sans toucher aux contrôleurs) | |
| **1 h 45 – 1 h 55** | **Point de synchronisation n° 2 (critique)** : fusion, puis **enregistrement des réponses de référence de la v1** (`tests/v1.sh`). Pose d'un tag provisoire. **Aucune modification du modèle avant cette étape.** | | Oui |
| **1 h 55 – 2 h 30** | **Partie 7 (modèle + contrôleur v2)** : `lister($statut, $limite, $decalage)`, `compter($statut)`, puis `CommandeControllerV2` (pagination, filtre, `meta`) | **Partie 7 (présentation + routes)** : appliquer `CommandePresenterV1` dans le contrôleur v1 (`array_map`), groupe `/api/v2` dans `routes.php`, format d'erreur v2 (`code`, `message`, `champs`) | |
| **2 h 30 – 2 h 40** | Relance de `tests/v1.sh` et `diff` avec les références : la v1 doit être identique | Écriture de `tests/v2.sh` (liste paginée, filtre, 404, validation, création) | |
| **2 h 40 – 2 h 50** | **Partie 8** : *revue croisée* du `DeprecationMiddleware` écrit par B, test des en-têtes avec `curl -i` | **Partie 8** : `DeprecationMiddleware`, application au groupe v1 uniquement, test de `/api/v9/commandes` | |
| **2 h 50 – 3 h 00** | **Partie 9 (moitié A)** : routes et exemples `curl` de la v1 et de la v2 dans `docs/API.md` | **Partie 9 (moitié B)** : tableau des différences v1/v2, calendrier (dépréciation, `Sunset`), conseil de migration | |
| **3 h 00 (fin)** | **Ensemble** : relecture finale, tag `v1.0-api`, remplissage du suivi IA | | Oui |

> Si vous manquez de temps : la partie 10 est facultative et la rédaction de `API.md` peut être répartie plus tôt (B peut commencer le squelette dès 2 h 30).

---

## 3. Répartition des questions du TP (à répondre dans le fichier de suivi)

| Question | Responsable | Relecteur |
|----------|-------------|-----------|
| Partie 2, Q1 (table vide → JSON valide ?) | A | B |
| Partie 2, Q2 (page HTML vs JSON) | A | B |
| Partie 6, exercice (6 classements) | B | A |
| Partie 7, Q1 (pourquoi pas de SQL dupliqué ?) | A | B |
| Partie 7, Q2 (où modifier une règle de validation ?) | B | A |
| Partie 7, Q3 (changement ajoutable à la v1 sans casse) | A et B ensemble | |

---

## 4. Conventions Git du binôme

1. Branche commune : `etape-1-webservice` (fixée par le TP).
2. Chacun travaille sur une **sous-branche** : `etape-1-webservice-A` et `etape-1-webservice-B`.
3. On fusionne dans `etape-1-webservice` **uniquement aux points de synchronisation**, après avoir testé avec `curl`.
4. **Un commit par partie**, avec le message prescrit par le TP (ex. `feat(api): GET /api/v1/commandes`). Le commit est fait par la personne responsable de la partie.
5. Avant de commencer un bloc : `git pull` ; avant de fusionner : relancer l'application et `tests/v1.sh`.
6. En cas de conflit : celui qui fusionne le résout, l'autre valide.
7. Tags : `v0` (début, partie 0) puis `v1.0-api` (fin du TP, posé ensemble).

### Fichiers à ne pas modifier à deux en même temps

| Fichier | Propriétaire pendant le TP | Remarque |
|---------|----------------------------|----------|
| `models/CommandeModel.php` | A | B propose ses besoins à A plutôt que d'éditer le fichier |
| `api/routes.php` | B (A ajoute ses routes v1 jusqu'au point n° 1, puis B reprend) | Ajouter une route à la fois, commit rapide |
| `api/v1/CommandeControllerV1.php` | A (B ne touche que l'appel au présentateur à l'étape 7) | |
| `api/v2/*` | A pour le contrôleur, B pour le présentateur | Fichiers séparés, pas de conflit |
| `tests/`, `docs/`, `api/Reponse.php`, `DeprecationMiddleware.php` | B | A relit |
| `Suivi-TP-Webservice.md` | Les deux | Chacun écrit sa section, commit séparé |

---

## 5. Points de contrôle communs

### Point n° 1 (1 h 00)
- [ ] `GET /api/v1/commandes` renvoie 200 et du JSON valide.
- [ ] `GET /api/v1/commandes/99999` renvoie 404 en JSON.
- [ ] `GET /api/v1/inconnu` renvoie 404 en JSON.
- [ ] Les pages web fonctionnent toujours.

### Point n° 2 (1 h 55) — avant la version 2
- [ ] POST (201 + `Location`), PUT (200), DELETE (204) fonctionnent.
- [ ] La validation renvoie 400 avec `{ "erreur": "..." }`.
- [ ] Les réponses de référence de la v1 sont enregistrées.
- [ ] Aucun SQL dans les routes ni dans les contrôleurs.

### Fin du TP (3 h 00)
- [ ] `diff` de la v1 : identique (hors en-têtes de dépréciation).
- [ ] v2 conforme aux 6 changements du cahier.
- [ ] En-têtes `Deprecation`, `Sunset`, `Link` sur la v1 **uniquement**.
- [ ] `docs/API.md` complet, `tests/v1.sh` et `tests/v2.sh` fournis.
- [ ] Un commit par partie, tag `v1.0-api` posé.
- [ ] `Suivi-TP-Webservice.md` rempli, avec **l'usage de l'IA noté** par chacun.

---

## 6. Suivi de l'usage de l'IA (à copier dans `Suivi-TP-Webservice.md`)

| Date/heure | Qui | Partie | Outil utilisé | Demande faite | Ce qui a été retenu / modifié |
|------------|-----|--------|---------------|---------------|-------------------------------|
| | | | | | |

---

## 7. Risques et parades

| Risque | Parade |
|--------|--------|
| Un étudiant attend l'autre | B travaille sur des parties indépendantes du modèle (3, 6, tests, présentateurs) pendant que A écrit le modèle |
| La v1 est modifiée par erreur pendant la v2 | Références v1 enregistrées au point n° 2 ; tout changement de format passe par le **présentateur**, jamais par le modèle |
| Conflits Git sur `routes.php` | Un seul propriétaire à la fois, commits courts et fréquents |
| Retard sur la v2 | Priorité : changements 1, 2, 3 puis 6 du cahier ; pagination et filtre ensuite |
| Documentation bâclée | Rédaction répartie dès 2 h 50 ; relecture croisée : « un tiers extérieur peut-il utiliser l'API avec `API.md` seul ? » |

---

## 8. Récapitulatif de la charge

| | Étudiant A | Étudiant B |
|---|-----------|-----------|
| Parties principales | 1, 2, 4, 5, 7 (modèle + contrôleur v2) | 3, 6, 7 (présentateurs, routes, erreurs v2), 8, 9 |
| Livrables | `CommandeModel`, contrôleurs v1/v2, `tests/v2.sh` (revue) | `Reponse`, présentateurs, middleware, `tests/v1.sh`, `tests/v2.sh`, `API.md` |
| Revue de code | Parties 3, 8 | Parties 1, 2, 4, 5 |
