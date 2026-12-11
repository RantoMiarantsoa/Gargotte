# To-do de suivi — Niveau 2 (Gargote)

> Ce fichier est un **outil de travail**. Le fichier officiel à rendre reste `suivi-niveau2.md` (structure inchangée).
> Règle : on coche ici dès qu'une tâche est finie, et on **reporte le jour même** dans le suivi officiel (case, date, « réalisé par »).
> Qui = **A** (membre 1) ou **B** (membre 2). Relit = l'autre. Chacun doit pouvoir expliquer toute tâche.
> La répartition ci-dessous est une **proposition équilibrée** : échangez A et B si l'un est plus à l'aise ailleurs, et inversez les rôles à mi-parcours.

---

## 0. Avant de coder : décisions à prendre ensemble

Le suivi du niveau 2 utilise des noms et des règles qui ne correspondent pas exactement à notre schéma actuel. À trancher **maintenant**, et à noter avec la raison.

- [ ] **Noms anglais ou français ?** Le suivi parle de `Category`, `Product`, `Order`, `OrderLine`, `unit_price`, `deleted_at`, `schema.sql`, `seed.sql`. Notre schéma est en français (`categorie`, `plat`, `commande`, `commande_ligne`, `prix_unitaire`, `supprime_le`). Choisir une langue et **renommer partout** (schéma, seed, code, README) ou justifier le français.
- [ ] **Statuts de commande.** Le suivi demande `draft, validated, delivered, cancelled`. Notre schéma en a six (`en_attente, en_preparation, prete, servie, payee, annulee`). Choisir : adopter les 4 du sujet, ou garder les nôtres en expliquant la correspondance. **À confirmer avec l'enseignant.**
- [ ] **Stock.** Le suivi mentionne « prix, stock, catégorie » pour un produit. Notre `plat` n'a que `disponible` (oui/non). Ajouter une colonne `stock` (avec contrainte `>= 0`) ou justifier le choix « disponible / indisponible » pour une gargote.
- [ ] **Noms de fichiers.** Le suivi demande `schema.sql` et `seed.sql` : renommer `schema_sqlite.sql` et `seed_sqlite.sql`.
- [ ] **Suppression définitive** réservée à l'administrateur : confirmer le comportement vis-à-vis des clés étrangères (blocage ou cascade) et le noter.
- [ ] **Période du tableau de bord** : quelles périodes proposées (jour, semaine, mois, intervalle libre) ?
- [ ] **Client de passage** : option 1 (ligne partagée) retenue ? La noter.
- [ ] **Usage de l'IA** : décider comment le déclarer (voir section 11).

---

## 1. Prérequis : niveau 1 validé

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| P1 | Inscription, connexion, déconnexion (mot de passe haché) | A | B | x |
| P2 | Rôles et protection des routes (test avec chaque rôle) | B | A | x |
| P3 | Clients : liste, détail, création, modification, suppression avec confirmation | A | B | x |
| P4 | La base se recrée à partir de `schema.sql` et `seed.sql` (tester sur une machine vierge) | B | A | x |
| P5 | `README` : un camarade lance le projet en suivant seulement le texte | A | B | ☐ |
| P6 | Lister les points fragiles du niveau 1 et les corriger | B | A | ☐ |

**À remplir dans le suivi :** « Points du niveau 1 encore fragiles… ».

---

## 2. Étape 1 : Produits et catégories

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 1.1 | Tables `Category` et `Product` dans le schéma (clés étrangères, `CHECK` prix et stock) | A | B | ☐ |
| 1.2 | Données de démonstration (catégories, 8 à 10 produits) dans `seed.sql` | A | B | ☐ |
| 1.3 | Liste des produits avec leur catégorie (une seule requête avec jointure) | A | B | ☐ |
| 1.4 | Détail d'un produit (404 si identifiant inexistant) | A | B | ☐ |
| 1.5 | Création et modification (prix, stock, catégorie) avec validation serveur | B | A | ☐ |
| 1.6 | Droits : lecture pour l'utilisateur, écriture pour le gestionnaire (vérifié côté serveur) | B | A | ☐ |
| 1.7 | Test : un compte utilisateur tente de modifier un produit → refus | B | A | ☐ |

**À remplir dans le suivi :** les 5 lignes du tableau + « choix de modélisation justifiés ».

---

## 3. Étape 2 : Commandes et lignes de commande

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 2.1 | Tables `Order` et `OrderLine` (déjà conçues : à adapter aux noms décidés) | B | A | [x] |
| 2.2 | Création d'une commande avec plusieurs lignes (dans **une transaction** : tout ou rien) | B | A | [x] |
| 2.3 | `unit_price` copié depuis le produit au moment de l'ajout de la ligne | B | A | [x] |
| 2.4 | Total recalculé à chaque ajout, modification ou suppression de ligne | B | A | [x] |
| 2.5 | Statuts et changements autorisés (règles de transition dans le code) | B | A | ☐ |
| 2.6 | Liste des commandes et détail (client + lignes, sans requête par ligne : éviter le N+1) | A | B | ☐ |
| 2.7 | Un utilisateur ne modifie que **ses** commandes (vérifier `id_utilisateur` côté serveur) | A | B | ☐ |
| 2.8 | Annulation par le gestionnaire uniquement | A | B | ☐ |
| 2.9 | Test des droits : un utilisateur ouvre la commande d'un autre → résultat noté | A | B | ☐ |
| 2.10 | Test : changer le prix d'un produit, l'ancienne commande garde son prix | A | B | ☐ |

**À rédiger pour le suivi :**
- [ ] Explication en 3 lignes : calcul du total et raison de la copie du prix.
- [ ] Description du test de droits (2.9) et son résultat.

---

## 4. Étape 3 : Tri, recherche et filtres

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 3.1 | Tri par colonne **côté serveur**, colonnes autorisées par liste blanche | A | B | ☐ |
| 3.2 | Pagination côté serveur compatible avec le tri et les filtres | A | B | ☐ |
| 3.3 | Recherche textuelle avec délai de déclenchement (*debounce*) côté navigateur | A | B | ☐ |
| 3.4 | Filtres : statut, date, catégorie (requêtes préparées) | A | B | ☐ |
| 3.5 | Tri, recherche, filtre et page conservés **dans l'adresse** (paramètres GET) | B | A | ☐ |
| 3.6 | Message clair quand aucun résultat ne correspond | B | A | ☐ |
| 3.7 | Index vérifiés sur les colonnes filtrées | B | A | ☐ |
| 3.8 | Test avec beaucoup de lignes : script d'insertion, nombre utilisé et temps relevés | B | A | ☐ |

**À rédiger pour le suivi :**
- [ ] Explication en 3 lignes : chemin d'un filtre (formulaire → adresse → contrôleur → SQL → affichage).
- [ ] Nombre de lignes du test et temps constaté.

---

## 5. Étape 4 : Formulaires complets

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 4.1 | Message d'erreur près du champ concerné | B | A | ☐ |
| 4.2 | Saisie conservée après une erreur | B | A | ☐ |
| 4.3 | Protection contre le double envoi (bouton désactivé **et** redirection après succès) | B | A | ☐ |
| 4.4 | Validation serveur au moins aussi stricte que côté navigateur | A | B | ☐ |
| 4.5 | Tableau des règles de validation de **chaque** formulaire (client, produit, commande, profil, connexion, inscription) | A | B | ☐ |

> Astuce : construisez chaque formulaire avec ces règles **dès le départ**, plutôt que de les ajouter à la fin. Ça évite de tout reprendre.

---

## 6. Étape 5 : Suppression logique et définitive

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 5.1 | Colonne `deleted_at` sur les entités concernées (clients, produits, commandes) | A | B | ☐ |
| 5.2 | La suppression normale remplit `deleted_at` (date et heure) | A | B | ☐ |
| 5.3 | Listes, recherches et détails ignorent les lignes supprimées (`deleted_at IS NULL`) | A | B | ☐ |
| 5.4 | Suppression définitive réservée à l'administrateur, avec confirmation | B | A | ☐ |
| 5.5 | Règle pour les données liées documentée et testée (blocage, cascade ou autre) | B | A | ☐ |
| 5.6 | Vérifier que `PRAGMA foreign_keys = ON` est exécuté à chaque connexion | B | A | ☐ |
| 5.7 | Test : supprimer un produit déjà commandé → comportement observé et noté | B | A | ☐ |

**À rédiger pour le suivi :** règle choisie pour les données liées et sa justification.

---

## 7. Étape 6 : Tableau de bord

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 6.1 | Commandes du jour | B | A | ☐ |
| 6.2 | Chiffre d'affaires (définir quels statuts comptent ; exclure les commandes annulées) | B | A | ☐ |
| 6.3 | Commandes en attente | B | A | ☐ |
| 6.4 | Choix de la période | B | A | ☐ |
| 6.5 | Graphique d'évolution adapté à la donnée (courbe ou barres par jour) | A | B | ☐ |
| 6.6 | Totaux identiques à ceux des listes : même requête ou même règle de calcul | A | B | ☐ |
| 6.7 | Test : comparer un total du tableau de bord avec la somme de la liste filtrée | A | B | ☐ |

**À rédiger pour le suivi :**
- [ ] Type de graphique et justification (avec une source).
- [ ] Requête SQL principale, collée dans le bloc prévu.

---

## 8. Étape 7 : Profil et paramètres

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 7.1 | Modification du nom et de l'e-mail (e-mail unique, validation) | A | B | ☐ |
| 7.2 | Changement de mot de passe avec saisie de l'ancien | A | B | ☐ |
| 7.3 | Après changement de mot de passe : renouveler l'identifiant de session | A | B | ☐ |
| 7.4 | Le formulaire n'accepte **jamais** un champ `role` (ignorer toute valeur envoyée) | B | A | ☐ |
| 7.5 | Test : envoyer à la main un champ `role` dans la requête de profil → le rôle ne change pas | B | A | ☐ |

**À rédiger pour le suivi :** résultat du test 7.5.

---

## 9. Étape 8 : Navigation et retours à l'utilisateur

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 8.1 | Fil d'Ariane sur les écrans de détail et de formulaire | B | A | ☐ |
| 8.2 | Retour arrière et rafraîchissement sans perte de contexte (tester chaque écran) | B | A | ☐ |
| 8.3 | Message de succès et d'erreur après **chaque** action | B | A | ☐ |
| 8.4 | Indicateur de chargement ou retour visuel après une action | B | A | ☐ |
| 8.5 | État « liste vide » avec consigne (ex. « Ajoutez le premier produit ») | A | B | ☐ |
| 8.6 | Aucune trace technique visible (erreurs PHP désactivées à l'affichage, journal côté serveur) | A | B | ☐ |
| 8.7 | Messages avec texte ou icône, pas seulement la couleur | A | B | ☐ |
| 8.8 | Page 404 personnalisée testée avec une adresse et un identifiant inexistants | A | B | ☐ |

**À rédiger pour le suivi :** liste des écrans testés avec le bouton « retour » et le rafraîchissement.

---

## 10. Étape 9 : Design finalisé

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 9.1 | Charte d'une page : logo, couleur principale, couleur d'accent, ton des messages | A | B | ☐ |
| 9.2 | Composants cohérents : trois niveaux de boutons au maximum, champs et tableaux homogènes | A | B | ☐ |
| 9.3 | Contraste vérifié avec un outil ; valeur mesurée notée | A | B | ☐ |
| 9.4 | Zones tactiles et lisibilité vérifiées sur téléphone | B | A | ☐ |
| 9.5 | Affichage correct sur téléphone (tester une vraie taille d'écran) | B | A | ☐ |
| 9.6 | Test du parcours « prendre une commande » avec une personne extérieure au binôme | B | A | ☐ |
| 9.7 | Corrections apportées d'après ses remarques | B | A | ☐ |

> Valeurs chiffrées : contraste et taille des zones tactiles viennent des critères d'accessibilité du W3C (WCAG 2.2, critères 1.4.3 et 2.5.8). **Relisez la page officielle** https://www.w3.org/TR/WCAG22/ et citez-la avant d'écrire une valeur.

**À rédiger pour le suivi :** remarques de la personne testeuse et corrections.

---

## 11. Usage de l'IA : à tenir à jour **tout au long du projet**

Le suivi exige de déclarer chaque usage significatif. Ne pas attendre la fin.

| # | Tâche | Qui | Fait |
|---|---|---|---|
| I1 | Ajouter une ligne dans le tableau à **chaque** usage (étape, outil, demande, vérification, modification apportée) | A + B | ☐ |
| I2 | Pour tout code généré : le lire, le tester, et être capable de l'expliquer sans le support | A + B | ☐ |
| I3 | Noter un exemple où la réponse de l'IA était fausse ou inadaptée, et comment c'était repérable | A + B | ☐ |
| I4 | Rédiger avec ses propres mots une notion comprise grâce à l'IA | A + B | ☐ |

---

## 12. Étape 10 : Jalon final et démonstration

| # | Tâche | Qui | Relit | Fait |
|---|---|---|---|---|
| 10.1 | Dépôt Git propre, historique de commits lisible, pas de fichier inutile ni de secret | A | B | ☐ |
| 10.2 | `README` à jour : installation, lancement, comptes de démonstration | A | B | ☐ |
| 10.3 | `schema.sql` et `seed.sql` à jour (recréer la base une dernière fois) | A | B | ☐ |
| 10.4 | Maquettes et charte ajoutées au dépôt | B | A | ☐ |
| 10.5 | Note de recherche complète avec sources | B | A | ☐ |
| 10.6 | Répétition du scénario de démonstration **sans erreur** (voir cases du suivi) | A + B | ☐ |
| 10.7 | Répétition avec **échange des rôles** : chacun présente la partie de l'autre | A + B | ☐ |
| 10.8 | Noter l'adresse du dernier commit dans le suivi | | ☐ |

**Scénario de démonstration à répéter :**
- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, ouvrir un détail
- [ ] Action interdite avec un compte utilisateur → refus clair
- [ ] Supprimer un élément avec confirmation, vérifier les données liées
- [ ] Tableau de bord : totaux cohérents avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

---

## 13. Routine de suivi

**Au début de chaque séance (5 à 10 min)**
- [ ] `git pull`
- [ ] Choisir 2 ou 3 tâches de ce fichier pour la séance, et se répartir qui fait / qui relit
- [ ] Relire les blocages de la séance précédente

**À la fin de chaque séance (5 à 10 min)**
- [ ] `git push`
- [ ] Cocher ici et **reporter dans le suivi officiel** (case, date, « réalisé par »)
- [ ] Ajouter une ligne au **journal de séance** (date, durée, réalisé, reste à faire, blocages)
- [ ] Ajouter les usages de l'IA de la séance

**Une tâche est « Terminée » seulement si :**
1. elle fonctionne ;
2. elle a été **testée** (y compris avec une mauvaise saisie) ;
3. l'autre membre l'a **relue** ;
4. les deux savent l'expliquer ;
5. c'est **commité** et reporté dans le suivi.

**Statuts à utiliser** (comme dans le suivi) : `À faire` · `En cours` · `Terminé` · `Bloqué`. Un point `Bloqué` sans nouvelle depuis deux séances se règle avec l'enseignant.

---

## 14. Ordre conseillé

1. Décisions (section 0) et prérequis niveau 1.
2. Étape 1 (produits), puis étape 2 (commandes).
3. Étape 5 (suppression logique) dès que les tables existent : la colonne et le filtre se prévoient dès l'étape 1, pas à la fin.
4. Étapes 3 (tri, filtres) puis 6 (tableau de bord).
5. Étape 4 (formulaires) et étape 8 (retours) se construisent **pendant** les autres étapes, puis se vérifient à part.
6. Étapes 7 (profil), 9 (design) et 10 (jalon final).

> Prévoir une marge avant la date de rendu pour les bugs d'intégration et la répétition de la démonstration.

## 15. Bilan à préparer en fin de projet

- [ ] Points réussis
- [ ] Difficultés principales
- [ ] Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base)
- [ ] Points à reprendre avec l'enseignant
- [ ] Répartition globale du travail (contributions de chaque membre)
