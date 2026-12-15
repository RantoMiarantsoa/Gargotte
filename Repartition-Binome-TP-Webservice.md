# Répartition du travail en binôme — TP Webservices REST (FlightPHP)

**Contexte** : on reprend l'ancien projet. Le back (pages HTML FlightPHP + SQLite) existe déjà. La partie 1 devient donc un **audit et une mise en conformité**, pas une écriture depuis zéro.
**Durée totale** : 3 h
**Binôme** : Étudiant A et Étudiant B (à remplacer par vos noms)

---

## 1. Principe de répartition

Les deux étudiants travaillent **en parallèle** sur des fichiers différents (moins de conflits Git), avec **3 points de synchronisation**.

| | Étudiant A : « Modèle et contrôleurs » | Étudiant B : « API, qualité et documentation » |
|---|---|---|
| Domaine | Mise en conformité du modèle, contrôleurs CRUD v1, contrôleur v2 | Réponses JSON, erreurs, tests, présentateurs, dépréciation, doc |
| Fichiers principaux | `models/CommandeModel.php`, `api/v1/CommandeControllerV1.php`, `api/v2/CommandeControllerV2.php` | `api/Reponse.php`, `api/routes.php`, `api/*/CommandePresenter*.php`, `api/DeprecationMiddleware.php`, `tests/`, `docs/API.md` |
| Parties du TP | 1 (modèle), 2, 4, 5, 7 (partie modèle + contrôleur v2) | 1 (audit routes web), 3, 6, 7 (présentateurs, routes, erreurs), 8, 9 |

---

## 2. Étape 0 : audit du back existant (en commun, 15 min)

À faire **ensemble** avant de se séparer. Notez le résultat dans `Suivi-TP-Webservice.md`.

- [ ] Branche `etape-1-webservice` créée, tag `v0` posé, l'application démarre.
- [ ] `curl -i http://localhost:8000/<ressource>` fonctionne.
- [ ] Existe-t-il déjà une classe de modèle ? Quelles méthodes (`lister`, `trouver`, `creer`, `modifier`, `supprimer`) manquent ?
- [ ] Reste-t-il du **SQL dans les routes ou les vues** ? (rechercher `SELECT`, `INSERT`, `UPDATE`, `DELETE`, `->query(`, `->prepare(`)
- [ ] Reste-t-il du **HTML dans le modèle** ?
- [ ] Les requêtes sont-elles **préparées** (pas de concaténation) ?
- [ ] La ressource principale est-elle bien `commandes` ? Sinon, choisir le nom définitif et l'appliquer partout.

**Résultat de l'audit → décide la charge de la partie 1 :**

| Constat | Action |
|---------|--------|
| Modèle complet, aucun SQL dans les routes | Partie 1 faite, on la coche et on gagne 30 min |
| Modèle partiel | A complète les méthodes manquantes |
| SQL dans les routes web | B extrait ce SQL vers le modèle avec A (A garde la propriété du fichier modèle) |

---

## 3. Planning détaillé

| Horaire | Étudiant A | Étudiant B | Sync |
|---------|-----------|-----------|------|
| **0 h 00 – 0 h 15** | **Ensemble : partie 0 + audit** (section 2) | | Oui |
| **0 h 15 – 0 h 35** | **Partie 1 (modèle)** : compléter `CommandeModel` selon l'audit, requêtes préparées | **Partie 1 (routes web)** : retirer tout SQL restant des routes et vues, les faire appeler le modèle. Créer l'arborescence `api/` | |
| **0 h 35 – 1 h 00** | **Partie 2** : `api/routes.php` (groupe `/api/v1`), `CommandeControllerV1::lister` et `lire` | **Partie 3** : `api/Reponse.php`, gestionnaire `notFound` en JSON pour `/api`. Puis **partie 6** (exercice compatible/cassant) | |
| **1 h 00 – 1 h 05** | **Point de synchronisation n° 1** : fusion, test de la liste et des 404 | | Oui |
| **1 h 05 – 1 h 30** | **Partie 4** : `POST`, `PUT`, `DELETE`, en-tête `Location`, lecture du corps JSON | **`tests/v1.sh`** : au moins 6 appels (liste, une commande, 404, création, modification, suppression). Relecture du code de A | |
| **1 h 30 – 1 h 45** | **Partie 5** : `CommandeModel::valider()`, appelée dans POST/PUT **et** dans le formulaire web | Écrire `CommandePresenterV1` et `CommandePresenterV2` (fichiers seuls, sans toucher aux contrôleurs) | |
| **1 h 45 – 1 h 55** | **Point de synchronisation n° 2 (critique)** : fusion, puis **enregistrement des réponses de référence de la v1**. **Aucune modification du modèle avant cette étape.** | | Oui |
| **1 h 55 – 2 h 30** | **Partie 7 (modèle + contrôleur v2)** : `lister($statut, $limite, $decalage)`, `compter($statut)`, `CommandeControllerV2` (pagination, filtre, `meta`) | **Partie 7 (présentation + routes)** : présentateur v1 appliqué via `array_map` dans le contrôleur v1, groupe `/api/v2`, format d'erreur v2 (`code`, `message`, `champs`) | |
| **2 h 30 – 2 h 40** | Relancer `tests/v1.sh` et `diff` avec les références : la v1 doit être identique | Écrire `tests/v2.sh` (liste paginée, filtre, 404, validation, création) | |
| **2 h 40 – 2 h 50** | Revue croisée du middleware, test des en-têtes avec `curl -i` | **Partie 8** : `DeprecationMiddleware` sur le groupe v1 uniquement, test de `/api/v9/commandes` | |
| **2 h 50 – 3 h 00** | **Partie 9 (moitié A)** : routes et exemples `curl` v1 et v2 dans `docs/API.md` | **Partie 9 (moitié B)** : tableau v1/v2, calendrier (`Deprecation`, `Sunset`), conseil de migration | |
| **Fin** | **Ensemble** : relecture finale, tag `v1.0-api`, suivi IA rempli | | Oui |

> **Si l'audit montre que le modèle est déjà propre** (partie 1 terminée en 5 min) : A démarre la partie 2 dès 0 h 20 et B avance sur les tests. Le temps gagné sert à la **partie 10** (facultative) : `GET /api` listant les versions et en-tête `X-API-Version`, à se répartir (A : `X-API-Version`, B : `GET /api`).

---

## 4. Répartition des questions du TP (fichier de suivi)

| Question | Responsable | Relecteur |
|----------|-------------|-----------|
| Partie 2, Q1 (table vide → JSON valide ?) | A | B |
| Partie 2, Q2 (page HTML vs JSON) | A | B |
| Partie 6, exercice (6 classements) | B | A |
| Partie 7, Q1 (pourquoi pas de SQL dupliqué ?) | A | B |
| Partie 7, Q2 (où modifier une règle de validation ?) | B | A |
| Partie 7, Q3 (changement ajoutable à la v1) | A et B ensemble | |

---

## 5. Conventions Git

1. Branche commune : `etape-1-webservice`. Chacun a sa sous-branche : `etape-1-webservice-A` et `etape-1-webservice-B`.
2. Fusion dans `etape-1-webservice` **uniquement aux points de synchronisation**, après test avec `curl`.
3. **Un commit par partie**, avec le message prescrit par le TP (ex. `refactor: extraction du modèle Commande`). Le responsable de la partie fait le commit.
4. `git pull` avant de commencer un bloc ; relancer l'application et `tests/v1.sh` avant de fusionner.
5. En cas de conflit : celui qui fusionne résout, l'autre valide.
6. Tags : `v0` au début, `v1.0-api` à la fin (posé ensemble).

### Propriété des fichiers

| Fichier | Propriétaire | Remarque |
|---------|--------------|----------|
| `models/CommandeModel.php` | A | B transmet ses besoins à A, n'édite pas le fichier |
| Routes web et vues existantes | B | Seulement pour retirer le SQL (partie 1) |
| `api/routes.php` | A jusqu'au point n° 1, puis B | Une route à la fois, commits courts |
| `api/v1/CommandeControllerV1.php` | A | B n'ajoute que l'appel au présentateur à l'étape 7 |
| `api/v2/*` | A (contrôleur), B (présentateur) | Fichiers séparés |
| `tests/`, `docs/`, `Reponse.php`, `DeprecationMiddleware.php` | B | A relit |
| `Suivi-TP-Webservice.md` | Les deux | Chacun sa section, commits séparés |

---

## 6. Points de contrôle communs

### Point n° 1 (1 h 00)
- [ ] `GET /api/v1/commandes` : 200 et JSON valide.
- [ ] `GET /api/v1/commandes/99999` et `/api/v1/inconnu` : 404 en JSON.
- [ ] Les pages web existantes fonctionnent toujours (rien n'a régressé avec le refactor).

### Point n° 2 (1 h 55) — avant la version 2
- [ ] POST (201 + `Location`), PUT (200), DELETE (204) fonctionnent.
- [ ] La validation renvoie 400 avec `{ "erreur": "..." }`.
- [ ] Les réponses de référence de la v1 sont enregistrées.
- [ ] Aucun SQL dans les routes ni dans les contrôleurs.

### Fin du TP
- [ ] `diff` de la v1 : identique (hors en-têtes de dépréciation).
- [ ] v2 conforme aux 6 changements du cahier.
- [ ] En-têtes `Deprecation`, `Sunset`, `Link` sur la v1 **uniquement**.
- [ ] `docs/API.md`, `tests/v1.sh` et `tests/v2.sh` fournis.
- [ ] Un commit par partie, tag `v1.0-api`.
- [ ] `Suivi-TP-Webservice.md` rempli, **usage de l'IA noté**.

---

## 7. Suivi de l'usage de l'IA (à copier dans `Suivi-TP-Webservice.md`)

| Date/heure | Qui | Partie | Outil | Demande faite | Retenu / modifié |
|------------|-----|--------|-------|---------------|------------------|
| | | | | | |

---

## 8. Risques et parades (spécifiques à la reprise du projet)

| Risque | Parade |
|--------|--------|
| Le refactor du modèle casse les pages web existantes | Vérifier les pages après chaque modification, tag `v0` pour comparer |
| Le modèle existant mélange HTML et données | Le nettoyer en partie 1 : le modèle ne doit renvoyer que des données brutes |
| Noms de champs de l'ancienne base différents de l'exemple du TP | Adapter le TP à votre schéma (`date_cmd`, `montant`...) et le noter dans `API.md` |
| Un étudiant attend l'autre | B travaille sur les parties indépendantes du modèle (3, 6, tests, présentateurs) |
| La v1 est modifiée par erreur pendant la v2 | Références v1 enregistrées au point n° 2 ; tout changement de format passe par le **présentateur**, jamais par le modèle |
| Conflits Git sur `routes.php` | Un seul propriétaire à la fois, commits courts |
| Retard sur la v2 | Priorité aux changements 1, 2, 3 et 6 du cahier ; pagination et filtre ensuite |

---

## 9. Récapitulatif de la charge

| | Étudiant A | Étudiant B |
|---|-----------|-----------|
| Parties | 1 (modèle), 2, 4, 5, 7 (modèle + contrôleur v2) | 1 (routes web), 3, 6, 7 (présentateurs, routes, erreurs), 8, 9 |
| Livrables | `CommandeModel`, contrôleurs v1/v2 | `Reponse`, présentateurs, middleware, `tests/v1.sh`, `tests/v2.sh`, `API.md` |
| Revue de code | Parties 3 et 8 | Parties 1, 2, 4 et 5 |