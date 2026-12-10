# Gargotte

Application web de gestion d'une gargote développée avec PHP, Flight PHP et SQLite.

## 1. Prérequis

Avant de commencer, installer :

- PHP 8 ou supérieur
- Composer
- SQLite 3
- L'extension PHP PDO SQLite

Vérifier les installations :

```bash
php -v
composer -V
sqlite3 --version
```

Vérifier que PDO SQLite est activé :

```bash
php -m | grep -i sqlite
```

## 2. Récupérer le projet

Cloner le dépôt Git :

```bash
git clone https://github.com/RantoMiarantsoa/Gargotte.git 
```

Entrer dans le dossier du projet :

```bash
cd Gargotte
```

## 3. Installer les dépendances

Exécuter :

```bash
composer install
```

Cette commande installe les dépendances PHP nécessaires au fonctionnement de l'application.

## 4. Initialiser la base de données

La base de données SQLite se trouve dans :

```text
app/database/gargote.sqlite
```

Créer le dossier s'il n'existe pas :

```bash
mkdir -p app/database
```

Créer la base et exécuter le fichier `schema.sql` :

```bash
sqlite3 app/database/gargote.sqlite < app/database/schema.sql
```

Insérer les données initiales :

```bash
sqlite3 app/database/gargote.sqlite < app/database/seed.sql
```

Les tables et les données initiales sont maintenant disponibles.

**Attention :** pour réinitialiser complètement la base, supprimer d'abord le fichier `gargote.sqlite`, puis reprendre les deux commandes précédentes. Cette opération efface les données existantes.

## 5. Lancer le projet

À la racine du projet, exécuter :

```bash
php -S localhost:8000 -t public
```

## 6. Accéder à l'application

Ouvrir le navigateur à l'adresse suivante :

http://localhost:8000


```
