# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003295 |
| **Nom et prénom** | RAJAONARIVELO Amboara Rohy Fifaliana |
| **Date** | 30/12/2026 |
| **Durée réelle** | 3 h 5 |
| **Dépôt public** | https://github.com/icecoldfinishing/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | 06c3629 |
| **Système et version de Docker** | Windows, Docker CLI 27.5.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☒ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☒ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

> `docker --version` : Docker version 27.5.1, build 9f9e405.  
> `docker run hello-world` : affiche « Hello from Docker! » après le démarrage de Docker Desktop.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 09:00–09:25 | 1 | Lancement de `hello-world`, inspection des images et conteneurs, puis installation Composer et tests dans les images PHP. | Docker Desktop répondait d’abord avec une erreur interne; le premier test échouait aussi car `vendor/` manquait. | J’ai lancé Docker Desktop, relancé Composer dans son conteneur puis les tests. |
| 09:25–10:05 | 2 | Création des fichiers Docker, construction de `pret-materiel` et test de l’application. | Le script d’entrée avait des fins de ligne Windows et le port 8080 était déjà pris. | Passage du script en fins de ligne Linux; test sur le port 8081. Les pages testées répondent en 200. |
| 10:05–10:55 | 3 | Ajout de `DB_FILE` et du volume Compose; création d’un prêt puis vérification après redémarrage. | Le port 8080 est déjà utilisé par Apache sur la machine. | J’ai vérifié le service Compose sur 8081; le prêt est resté présent dans le volume nommé après `docker compose down`. |
| 11:00–11:25 | 4 | Comparaison de la base avec volume, après `down -v`, puis sans volume. | Je voulais éviter d’effacer les données du volume de la partie 3. | Essais dans un projet Compose temporaire; le volume de la partie 3 est resté intact. |
| 11:25–11:40 | 5 | Reconstruction de l’image sans changement, puis après modification d’une vue et de `composer.json`. | Les fichiers de mesure dans le contexte Docker faussaient d’abord le cache. | Relance dans une copie temporaire, avec les journaux de build hors du contexte Docker. |
| 11:40–12:05 | 6, défi C | Configuration d’Apache et du conteneur pour fonctionner avec l’utilisateur `www-data`; test de la lecture et de l’écriture en base. | Un utilisateur sans privilège ne peut pas écouter sur le port 80. | Apache écoute sur le port 8080 du conteneur; les dossiers de données et d’exécution sont accessibles à `www-data`. |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> `--rm` supprime le conteneur à sa fermeture. `-v` monte un dossier de la machine dans le conteneur. Le conteneur utilise son propre PHP; cela permet de lancer les commandes dans un environnement isolé sans remplacer le PHP installé sur Windows.

Résultats : `hello-world` affiche « Hello from Docker! ». L’image `php:8.3-cli` utilise PHP 8.3.38 et inclut `pdo_sqlite`. `composer install` installe Flight 3.19.6 et les 16 vérifications de `tests/modeles.php` réussissent. `docker images` affiche les images disponibles et `docker ps -a` montre les conteneurs arrêtés.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> `composer.json` et `composer.lock` sont copiés avant le code pour garder en cache l’installation des dépendances quand seul le code change. Sans changement, Docker réutilise les couches déjà construites. Apache sert `public/` pour exposer le point d’entrée de l’application plutôt que les fichiers du projet.
>
> Explication des fichiers fournis et adaptés :
> - Dans `apache.conf`, `PidFile` et `Mutex` mettent les fichiers d’exécution dans `/tmp`, accessible à `www-data`. La section `Directory` vise `public/`; `AllowOverride None` désactive les règles `.htaccess`, `Require all granted` autorise les requêtes et `FallbackResource` renvoie les routes vers `index.php`.
> - Dans `entrypoint.sh`, `#!/bin/sh` choisit l’interpréteur, `set -e` arrête le script en cas d’erreur et `cd` choisit le dossier du projet. Le test vérifie si le chemin donné par `DB_FILE` (ou sa valeur par défaut) existe; si la base manque, `php init.php` l’initialise. `exec "$@"` remplace le script par la commande Apache.
> - Dans le `Dockerfile`, `FROM` choisit l’image PHP 8.3 avec Apache. `ENV` définit la racine publique; les commandes `sed` configurent Apache pour cette racine et le port 8080. `COPY` installe `apache.conf`, puis `a2enconf` active cette configuration. `apt-get` installe Git et unzip et supprime les listes de paquets; Composer est copié depuis son image officielle.
> - `WORKDIR` fixe le dossier de travail. Les fichiers Composer sont copiés puis `composer install` installe les dépendances sans scripts ni autoloader avant que le code soit copié, ce qui aide le cache. `composer dump-autoload --optimize` génère l’autoloader optimisé. Les commandes suivantes créent les dossiers requis et en donnent l’accès à `www-data`. Le script est copié puis rendu exécutable. `USER` lance le service sans privilèges, `EXPOSE` documente le port interne 8080, `ENTRYPOINT` exécute le script d’initialisation et `CMD` fournit la commande Apache par défaut.
> - `.dockerignore` exclut Git, `vendor/`, les bases SQLite locales, le Dockerfile et les fichiers Compose du contexte de construction.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> `DB_FILE` vient de l’environnement pour pouvoir choisir le chemin sans modifier le code. `docker compose down` enlève les conteneurs et le réseau; `docker compose down -v` supprime aussi les volumes nommés et leurs données.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> `docker volume inspect` indique `/var/lib/docker/volumes/seance-06_donnees/_data`. La base SQLite doit rester dans un volume pour conserver les prêts et l’état des équipements.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Chaque changement de code invaliderait aussi la copie des fichiers Composer et relancerait `composer install`. La construction serait plus lente même si les dépendances n’ont pas changé.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | Démarrage avec la configuration par défaut; `/`, `/equipements` et `/api/equipements` répondent 200. | Oui |
| Logs du premier démarrage : création de la base | « Première exécution : création de la base » puis 4 équipements créés | Oui |
| Logs d'un second démarrage : pas de recréation | Le message de création n’apparaît plus | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Le prêt est toujours présent après `docker compose down` et le lancement d’un nouveau conteneur Compose | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | La base est recréée avec 4 équipements; l’équipement 1 est de nouveau disponible. | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | `/` et `/api/equipements` répondent 200 | Oui |
| `php tests/modeles.php` sur la machine hôte | 16 vérifications réussies | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : Avec volume, le prêt reste après `down` puis un nouveau conteneur. Après `down -v`, la base repart avec les 4 équipements initiaux. Sans volume, le prêt disparaît après suppression et recréation du conteneur.
- **Expérience B : durée de la 2e construction sans modification** : 1,28 s; toutes les couches du projet étaient en cache.
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : Après la vue, `COPY . .` et les couches suivantes sont reconstruites; `composer install` reste en cache. Après `composer.json`, les copies Composer, `composer install`, la copie du code et les couches suivantes sont relancées.
- **Expérience B : taille de l'image et couche la plus lourde** : Environ 546 MB. `docker history` indique une couche d’environ 347 MB dans l’image PHP de base comme la plus lourde.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 5, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : J’ai regardé l’ordre des instructions dans le `Dockerfile` et les étapes du build.
- **Prompt envoyé** : Comment mesurer les couches réutilisées après un build sans changement, une modification de vue et une modification de `composer.json` ?
- **Réponse retenue (résumé)** : Comparer la sortie de builds successifs et vérifier les couches avec `docker history`.
- **Réponse rejetée ou modifiée, avec la raison** : J’ai déplacé les journaux de build hors du contexte Docker, car ils faussaient la mesure du cache.
- **Vérification effectuée (documentation, test, relecture du code)** : Build inchangé répété, puis builds après les deux modifications dans une copie temporaire.
- **Apprentissage (une phrase, avec vos mots)** : Mettre les fichiers Composer avant le code évite de réinstaller les dépendances quand une vue change.

### Échange n° 2

- **Partie / niveau** : Partie 6, défi C, niveau 3.
- **Essai seul avant le prompt (durée, résultat)** : J’ai vérifié que l’image Apache démarrait comme `root` et que le conteneur écoutait sur le port 80.
- **Prompt envoyé** : Faire fonctionner l’application dans le conteneur avec un utilisateur sans privilèges et relever les limites.
- **Réponse retenue (résumé)** : Lancer Apache sous `www-data`, utiliser un port supérieur à 1024 et rendre les dossiers nécessaires accessibles à cet utilisateur.
- **Réponse rejetée ou modifiée, avec la raison** : J’ai remplacé `runuser` dans le script d’entrée; le conteneur étant déjà `www-data`, il n’a pas besoin de changer d’utilisateur.
- **Vérification effectuée (documentation, test, relecture du code)** : L’image indique `www-data`; les requêtes donnent 200 et 303, et `www-data` peut écrire dans le volume SQLite.
- **Apprentissage (une phrase, avec vos mots)** : Un conteneur non root demande aussi de vérifier les ports et les droits des dossiers.

### Échange n° 3

- **Partie / niveau** : Partie 1, niveau 1.
- **Essai seul avant le prompt (durée, résultat)** : J’ai lancé les premières commandes; les tests ne pouvaient pas trouver les dépendances avant l’installation.
- **Prompt envoyé** : Exécuter les tests du projet dans des conteneurs Composer et PHP.
- **Réponse retenue (résumé)** : Installer les dépendances dans un conteneur Composer, puis lancer les tests dans `php:8.3-cli`.
- **Réponse rejetée ou modifiée, avec la raison** : J’ai relancé les tests après l’installation plutôt que de modifier les modèles.
- **Vérification effectuée (documentation, test, relecture du code)** : `hello-world` a fonctionné et les 16 vérifications des modèles ont réussi dans le conteneur.
- **Apprentissage (une phrase, avec vos mots)** : Le conteneur fournit un environnement PHP isolé de celui de Windows.

### Échange n° 4

- **Partie / niveau** : Parties 2 et 3, niveaux 1 et 2.
- **Essai seul avant le prompt (durée, résultat)** : J’ai préparé les fichiers Docker et essayé de construire puis démarrer l’application.
- **Prompt envoyé** : Construire l’image Apache/PHP et brancher le chemin de base sur `DB_FILE` et un volume Compose.
- **Réponse retenue (résumé)** : Séparer les dépendances du code dans le Dockerfile et garder la base dans un volume nommé.
- **Réponse rejetée ou modifiée, avec la raison** : J’ai corrigé les fins de ligne du script pour Linux et conservé la valeur par défaut de `DB_FILE` pour le lancement hors Docker.
- **Vérification effectuée (documentation, test, relecture du code)** : L’image répond sur les routes testées; les tests passent et le prêt est conservé après `down` puis redémarrage.
- **Apprentissage (une phrase, avec vos mots)** : Le volume conserve la base même si le conteneur est remplacé.

### Échange n° 5

- **Partie / niveau** : Partie 4, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : J’ai comparé le comportement attendu du volume avec le fichier Compose.
- **Prompt envoyé** : Vérifier la persistance avec volume, après `down -v` et sans volume sans effacer les données existantes.
- **Réponse retenue (résumé)** : Faire les essais dans des projets Compose temporaires distincts.
- **Réponse rejetée ou modifiée, avec la raison** : Je n’ai pas supprimé le volume utilisé par l’application principale.
- **Vérification effectuée (documentation, test, relecture du code)** : Le prêt reste avec le volume, la base est réinitialisée après `down -v` et le prêt disparaît sans volume.
- **Apprentissage (une phrase, avec vos mots)** : `down` arrête les conteneurs, tandis que `down -v` supprime aussi les données du volume.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `request returned Internal Server Error for API route and version http://%2F%2F.%2Fpipe%2FdockerDesktopLinuxEngine/v1.47/version, check if the server supports the requested API version` | Docker Desktop venait de démarrer et son moteur n’était pas encore prêt. | J’ai attendu le démarrage du moteur puis relancé les commandes. | Vérifier que Docker Desktop est prêt avant d’utiliser Docker. |
| `exec /usr/local/bin/entrypoint.sh: no such file or directory` | Le script avait des fins de ligne Windows, donc le shebang n’était pas lu correctement par Linux. | Conversion du script en fins de ligne LF puis reconstruction de l’image. | Garder les scripts shell en fins de ligne LF. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, utilisateur sans privilège.
- **Démarche suivie** : L’image utilise `USER www-data`. Apache écoute sur le port 8080 et les dossiers de données, journaux et exécution sont accessibles à cet utilisateur.
- **Résultat** (captures dans `journal/seance-06/captures/`) : `id` confirme `uid=33(www-data)`; la liste API répond 200, l’enregistrement d’un prêt répond 303 et le fichier SQLite est inscriptible. Captures de l’application : `captures/accueil.png`, `captures/equipements.png`, `captures/detail.png`, `captures/formulaire.png` et `captures/retards.png`.
- **Limites constatées** : Un processus non root ne peut pas ouvrir les ports inférieurs à 1024 sans capacité supplémentaire. Le volume monté doit aussi avoir les bons droits. Le port 8080 de l’hôte étant déjà occupé, le test a utilisé le port 8082.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> Une image est le modèle qui contient l’environnement et le code. Un conteneur est une instance de cette image qui s’exécute.

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume conserve les données indépendamment du conteneur. Ici, la base SQLite des prêts et des équipements est stockée dans le volume nommé `donnees`.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Docker peut réutiliser les couches inchangées. Copier les dépendances avant le code évite de relancer Composer pour une simple modification de vue.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Les variables d’environnement séparent la configuration du code et permettent d’utiliser des valeurs différentes, comme le chemin de base, sans modifier l’application.

**5. À quoi sert un fichier `.dockerignore` ?**

> `.dockerignore` exclut du contexte de construction les fichiers inutiles ou locaux, notamment `vendor/` et les bases SQLite, ce qui évite de les envoyer dans l’image.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage : le même environnement PHP/Apache peut être recréé facilement. Limite : Docker consomme des ressources et il faut comprendre les ports, les volumes et les permissions.

---

## 9. Bilan

- **Une notion maintenant claire** : La différence entre un conteneur et un volume; le volume survit au remplacement du conteneur.
- **Une notion encore floue** : La gestion des permissions d’un volume selon le système hôte.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Aucune après la relecture des fichiers Docker de cette séance.
- **Part du travail assistée par l'IA** (estimation en %) : Environ 35 %; les vérifications, choix et validations ont été faits sur le projet.
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite stocke les données dans un fichier; un serveur utilise un processus séparé.
  2. Un serveur peut accepter plusieurs connexions réseau; SQLite se lit directement depuis le fichier.
  3. Un serveur demande une configuration de connexion et des identifiants; SQLite a surtout besoin du chemin du fichier.
- **Question à poser en début de séance 7** : Comment choisir entre SQLite et PostgreSQL pour une application utilisée par plusieurs personnes ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☒ | ☒ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ☒ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☒ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ☒ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé

