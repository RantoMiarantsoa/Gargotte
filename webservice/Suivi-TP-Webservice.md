# Suivi — TP Webservices REST avec versions

**Binôme** : Miarantsoa 3930 /
**Classe / promotion** : S5 P18
**Dépôt Git** : ………………………………………………

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Terminé | 1h| |
| 1 | Isoler le modèle | À faire | | |
| 2 | Première route API v1 | À faire | | |
| 3 | Codes HTTP et erreurs JSON | À faire | | |
| 4 | POST, PUT, DELETE | À faire | | |
| 5 | Validation et format d'erreur v1 | À faire | | |
| 6 | Pourquoi versionner (exercice) | À faire | | |
| 7 | Version 2 | À faire | | |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
curl -i http://localhost:8000/api/v1/commandes
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 09:30:44 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=18952a46466f9531148d49f62a460822; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=be04d1845c; expires=Wed, 15 Dec 2027 15:30:44 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json


{"id":4,"date_commande":"2026-12-13 18:22:04","id_client":4,"nom_client":"Andry Solo","telephone":"0349876543","statut":"payee","id_utilisateur":null}
```

### Partie 3 — 404 JSON

```
curl -i http://localhost:8000/api/v1/commandes/99999 
miarantsoa@miarantsoa-Latitude-5501:~/S5/Gargotte/app/api$ curl -i http://localhost:8000/api/v1/commandes/99999 
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 10:32:31 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=602dd26565a25b143b40c92a8df4e982; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=441383284c; expires=Wed, 15 Dec 2027 16:32:31 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json

{"erreur":"Commande introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{
    "id_client": 1,
    "numero_table": 5,
    "mode": "sur_place",
    "statut": "en_attente"
  }'
HTTP/1.1 201 Created
Host: localhost:8000
Date: Thu, 17 Dec 2026 17:39:32 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=fe32b2afd25911176f8aedb176ca95af; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=9108761d5e; expires=Fri, 17 Dec 2027 23:39:32 GMT; Max-Age=31557600; path=/; HttpOnly
Location: /api/v1/commandes/5
Content-Type: application/json


{"id":5}

  curl -i -X PUT http://localhost:8000/api/v1/commandes/1 \
  -H "Content-Type: application/json" \
  -d '{"id_client":1,"numero_table":5,"mode":"sur_place","statut":"payee","date_commande":"2026-12-15","note":"Commande réglée"}'
  HTTP/1.1 200 OK
Host: localhost:8000
Date: Thu, 17 Dec 2026 17:42:21 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=96247e2dd83cb36402f2532b0d2cb942; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=2f2da5ae51; expires=Fri, 17 Dec 2027 23:42:21 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json


{"message":"Commande modifi\u00e9e"}

curl -i -X DELETE http://localhost:8000/api/v1/commandes/1

HTTP/1.1 204 No Content
Host: localhost:8000
Date: Thu, 17 Dec 2026 17:42:53 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=4866b6f77edac7dbbcee008772f0460e; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=437d9e0934; expires=Fri, 17 Dec 2027 23:42:53 GMT; Max-Age=31557600; path=/; HttpOnly
Content-type: text/html; charset=UTF-8
  
```

### Partie 5 — Validation (400)

```
 curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{
    "id_client": 1,
    "numero_table": 5,
    "mode": "sur_place",
    "statut": "en_attente"
  }'
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Thu, 17 Dec 2026 17:48:53 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=f9a26137823ee8f16dff260ab28f5650; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=bfe9483861; expires=Fri, 17 Dec 2027 23:48:53 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json


"erreurs":{"client":"obligatoire","montant":"entier positif attendu","date_cmd":"date au format AAAA-MM-JJ attendue"}

miarantsoa@miarantsoa-Latitude-5501:~/S5/Gargotte$   curl -i -X PUT http://localhost:8000/api/v1/commandes/1 \
  -H "Content-Type: application/json" \
  -d '{"id_client":1,"numero_table":5,"mode":"sur_place","statut":"payee","date_commande":"2026-12-15","note":"Commande réglée"}'
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Thu, 17 Dec 2026 17:50:48 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: PHPSESSID=5351d835b9eba4aceae17f0a35b5d70d; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=e132af31a0; expires=Fri, 17 Dec 2027 23:50:48 GMT; Max-Age=31557600; path=/; HttpOnly
Content-Type: application/json


"erreurs":{"client":"obligatoire","montant":"entier positif attendu","date_cmd":"date au format AAAA-MM-JJ attendue"}
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | | |
| 2 | Renommer `date_cmd` en `date_commande` | | |
| 3 | Passer `montant` à un objet `{valeur, devise}` | | |
| 4 | Ajouter le paramètre facultatif `?statut=` | | |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | | |
| 6 | Renvoyer 404 au lieu d'une liste vide | | |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| | | | | |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


