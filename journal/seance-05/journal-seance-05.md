# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003295 |
| **Nom et prénom** | RAJAONARIVELO Amboara Rohy Fifaliana |
| **Date** | 29/12/2026 |
| **Durée réelle** | 3 h 10 |
| **Dépôt public** | https://github.com/icecoldfinishing/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | 8477e5f |
| **Système et version de Composer et PHP** | Composer version 2.9.2 PHP version 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☒ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☒ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☒ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

À la fin de la séance 4, j'avais noté le routeur, l'objet `Request` et la classe de base `Controller` comme éléments écrits à la main.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:28–08:50 | 1 | Configuration de l’autoload PSR-4 et installation de Flight avec Composer. | `init.php` cherchait l’autoload dans le mauvais dossier. | Chemin corrigé vers `seance-05/vendor/autoload.php`. |
| 08:50–09:20 | 2 | Création des premières routes Flight et test des identifiants. | Flight transmet les paramètres d’URL comme chaînes. | Le contrôleur reçoit `string $id` puis convertit l’identifiant en entier. |
| 09:20–10:35 | 3 | Migration des contrôleurs, formulaires, vues et redirections. | Les contrôleurs héritaient encore du MVC de la séance 4. | Remplacement par des classes simples et les fonctions d’aide communes. |
| 10:35–10:55 | 4 | Comparaison des fonctions de la séance 4 et de Flight. | Difficile d’estimer les lignes remplacées. | Estimation faite fonction par fonction dans le tableau. |
| 10:55–11:25 | 5 | Lecture de `Route.php`, `Router.php` et `Engine.php`; tests du 405 et du 303. | Le 405 n’était pas dans le contrôleur. | Flight le détecte quand le chemin existe mais pas la méthode. |
| 11:25–11:28 | 6, défi A | Ajout des routes JSON pour la liste et le détail des équipements. | Docker est installé, mais son moteur ne répond pas. | J’ai vérifié les deux routes et noté qu’il faut démarrer Docker Desktop. |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> `composer.lock` conserve les versions exactes des dépendances installées. `composer install` les réinstalle depuis ce fichier; `composer update` cherche les dernières versions compatibles et met à jour le lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Flight crée l’objet contrôleur à partir de la classe donnée à la route et lui passe les paramètres d’URL sous forme de chaînes. Avec `int $id`, on obtient : `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given`. Le contrôleur accepte donc `string $id` puis le convertit.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes supprimées, estimation |
|---|---|---|---:|
| Lecture de la méthode et du chemin | `Request::methode()` et `chemin()` lisaient `$_SERVER` et normalisaient l’URL. | `Flight::request()` fournit la méthode et l’URL. | ≈ 12 |
| Correspondance des routes | `Router::repartir()` parcourait les routes et testait les motifs. | `Flight::route()` déclare les routes; Flight les distribue. | ≈ 25 |
| Paramètres d’URL | Le routeur capturait puis convertissait les identifiants. | `@id:[0-9]+`; le contrôleur reçoit la chaîne et la convertit. | ≈ 4 |
| Lecture de GET et POST | `Request::get()` et `post()` lisaient les tableaux globaux. | Flight expose les propriétés `query` et `data`. | ≈ 8 |
| Rendu des vues | `Controller::vue()` préparait les variables et incluait les fichiers. | `Flight::render()` rend les gabarits; `afficher()` assemble le contenu et le layout. | ≈ 8 |
| Réponses 404 et 405 | Le routeur choisissait le code et appelait le contrôleur d’erreur. | Flight traite 405; `Flight::map('notFound', ...)` affiche notre page 404. | ≈ 12 |
| Redirection | `Controller::rediriger()` construisait l’en-tête et arrêtait le script. | `Flight::redirect()` fait la redirection. | ≈ 5 |
| Chargement des classes | `app/autoload.php` traduisait le namespace en chemin. | Composer charge les classes avec PSR-4. | ≈ 10 |

> Flight prend en charge le routage, la requête, le rendu et les réponses HTTP courantes. Je garde les modèles, le SQL, la validation, les règles de prêt et les gabarits.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Au test, le résultat est le même qu'en séance 4 : 405 si la méthode ne convient pas, et 303 après la création d'un prêt. La différence est que Flight gère ces réponses lui-même. En lisant son code, j'ai retrouvé où il décide ces statuts.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | Oui |
| `GET /equipements/2` | 200 | Oui |
| `GET /equipements/abc` | 404 | Oui |
| `GET /equipements/999` | 404 | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, le formulaire réaffiche les erreurs | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303, redirection vers `/equipements/1` | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405 Method Not Allowed | Oui |
| `GET /api/equipements` | 200, tableau JSON de 4 équipements | Oui |
| `GET /api/equipements/1` | 200, équipement en JSON | Oui |
| `GET /api/equipements/999` | 404, message JSON « Équipement introuvable. » | Oui |
| `php tests/modeles.php` | 16 vérifications réussies | Oui |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php:151`; le paramètre nommé est transformé en groupe regex.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. `Router.php:283` repère le chemin avec une méthode différente; `Engine.php:702` appelle `methodNotFound()`, qui fixe 405 dans `Engine.php:912`.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 dans `Engine.php:928`; séance 4 utilisait aussi 303.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 5, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : Les tests HTTP précédents avaient déjà montré 405 pour le GET de retour et 303 après un prêt valide.
- **Prompt envoyé** : Vérifier le 405 de `GET /prets/3/retour` et retrouver dans Flight où il est décidé.
- **Réponse retenue (résumé)** : Le routeur garde la route correspondante; le moteur de Flight répond 405 si la méthode ne convient pas.
- **Réponse rejetée ou modifiée, avec la raison** : Pas de modification de code pour cette partie; j’ai vérifié le comportement dans les sources de Flight.
- **Vérification effectuée (documentation, test, relecture du code)** : Requête HTTP et lecture de `Router.php`, `Route.php` et `Engine.php`.
- **Apprentissage (une phrase, avec vos mots)** : Lire le code m’a permis de retrouver le point exact qui renvoie le statut.

### Échange n° 2

- **Partie / niveau** : Partie 6, défi A, niveau 3.
- **Essai seul avant le prompt (durée, résultat)** : J’ai lu les routes, le contrôleur et le modèle; je n’avais pas encore écrit les routes API.
- **Prompt envoyé** : Ajouter les deux routes JSON du défi A et répondre en JSON avec le code 404 pour un équipement absent.
- **Réponse retenue (résumé)** : Réutiliser `Equipement` et envoyer les réponses avec `Flight::json()`.
- **Réponse rejetée ou modifiée, avec la raison** : J’ai gardé la contrainte numérique sur l’identifiant et n’ai pas modifié le modèle.
- **Vérification effectuée (documentation, test, relecture du code)** : Tests HTTP : les deux routes répondent en 200 et l’identifiant absent en 404. Les tests des modèles passent.
- **Apprentissage (une phrase, avec vos mots)** : Le deuxième argument de `Flight::json()` permet de choisir le code HTTP.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Failed opening required 'C:\Users\Rohy\AppData\Local\Temp\m1-s05-p5-60e8786198824548b6b2d7bd426ff970/../vendor/autoload.php' (include_path='.;C:\php\pear')` | `init.php` cherchait `vendor/` dans le dossier parent. | Chemin corrigé vers `__DIR__ . '/vendor/autoload.php'`. | Vérifier les chemins relatifs depuis le fichier qui les utilise. |
| `docker: error during connect: Head "http://%2F%2F.%2Fpipe%2FdockerDesktopLinuxEngine/_ping": open //./pipe/dockerDesktopLinuxEngine: The system cannot find the file specified. See 'docker run --help'.` | Le moteur Docker Desktop n’est pas accessible. | Démarrer Docker Desktop puis relancer `docker run --rm hello-world`. | Attendre que Docker Desktop soit démarré avant d’utiliser Docker. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, API JSON.
- **Démarche suivie** : Ajout de `GET /api/equipements` et `GET /api/equipements/@id`, en réutilisant le modèle `Equipement`.
- **Résultat** (captures dans `journal/seance-05/captures/`) : La liste et le détail répondent en JSON avec 200; un identifiant absent répond en JSON avec 404.
- **Limites constatées** : L’API permet seulement de lire les équipements.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer installe les dépendances et charge automatiquement les classes du projet.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> Le lock fixe les versions pour retrouver le même environnement. `vendor/` peut être reconstruit avec `composer install`.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight compare la méthode HTTP et l’URL à la route, crée le contrôleur puis appelle la méthode avec les paramètres capturés.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight passe l’identifiant en chaîne; mon routeur de séance 4 le convertissait en entier avant l’appel.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les modèles et la validation des règles métier.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Il simplifie le routage sans imposer une grosse structure. Il faut toutefois écrire soi-même les règles métier et l’accès aux données.

---

## 9. Bilan

- **Une notion maintenant claire** : Flight fournit les paramètres d’URL en chaînes et `Flight::json()` permet de fixer le statut HTTP.
- **Une notion encore floue** : Le démarrage du moteur Docker sous Windows.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `vendor/flightphp/core/flight/net/Route.php:151`.
- **Part du travail assistée par l'IA** (estimation en %) : 70 %.
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker CLI installé : version 27.5.1.
  2. `docker run --rm hello-world` échoue car le moteur Docker Desktop n’est pas accessible.
  3. Démarrer Docker Desktop et relancer la commande.
- **Question à poser en début de séance 6** : Pourquoi le moteur Docker Desktop ne démarre-t-il pas ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☒ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☒ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☒ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Chargement des classes par Composer (PSR-4), plus de chargeur maison
- [x] Les six routes fonctionnent avec Flight
- [x] Aucun accès direct à `$_GET`, `$_POST`, `$_SERVER` dans les contrôleurs
- [x] Modèles de la séance 4 inchangés, tests réussis
- [x] Tableau de comparaison complété
- [x] Expérience de la partie 5 décrite dans le journal
- [x] Journal rempli : étapes, journal IA, erreurs, tests, auto-évaluation
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
