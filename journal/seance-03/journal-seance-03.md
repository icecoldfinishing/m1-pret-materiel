# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003295 |
| **Nom et prénom** | RAJAONARIVELO Amboara Rohy Fifaliana |
| **Date** | 23/12/2026 |
| **Durée réelle** | 3 h 30 |
| **Dépôt public** | https://github.com/icecoldfinishing/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows · PHP 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☒ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Trois défauts repérés à la séance 2 :

1. Le SQL et le HTML étaient mélangés.
2. Certaines validations, notamment l’e-mail et l’ordre des dates, manquaient côté serveur.
3. Les remarques devaient être échappées avant `nl2br`.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:00 | 1 | Lecture de la méthode et du chemin, puis normalisation des URL. | `/equipements/` ne donnait pas le même chemin. | `chemin_courant()` enlève la barre finale avec `rtrim`. |
| 13:25 | 2 | Mise en place des routes et des expressions régulières. | Distinguer une mauvaise URL d’une mauvaise méthode. | Le routeur renvoie 404 ou 405 selon le cas et convertit l’identifiant en entier. |
| 13:50 | 3 | Migration des actions et des gabarits vers `src/` et `templates/`. | Éviter de garder du SQL dans les pages HTML. | Les requêtes sont dans `actions.php`; `vue()` rassemble le gabarit et la mise en page. Après un prêt valide, la redirection renvoie 303. |
| 15:30 | 4 | Tests des routes avec différentes méthodes et identifiants. | Les anciennes URL avec `.php` renvoient 404. | J’ai vérifié les nouvelles routes et noté la limite des redirections anciennes. |
| 15:45 | 5 | Vérification des accès au dossier public et aux fichiers privés. | La base est téléchargeable si elle est dans `public/`. | La base reste dans `data/`; le serveur est lancé avec `public/` comme racine. |
| 16:00 | 6 | Ajout du journal d’accès et vérification des messages flash. | Les erreurs quittent le routeur avant l’écriture du journal. | Les requêtes qui terminent normalement sont ajoutées dans `data/acces.log`. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Avant `rtrim`, `/equipements/` ne correspondait pas à la route terminée par `/equipements`. Après normalisation, les deux adresses donnent le même chemin. `public/` est la racine pour ne pas exposer directement les sources, les gabarits et la base.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> `...` transmet les valeurs capturées comme arguments de la fonction appelée. Une adresse inconnue donne 404; une adresse connue avec une méthode refusée donne 405. `intval` transforme l’identifiant capturé en nombre avant de l’envoyer à l’action.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Un seul fichier PHP est exposé : `public/index.php`. Les anciennes pages mélangeaient les requêtes, le traitement des formulaires et l’affichage. Les actions sont maintenant dans `src/actions.php`, les fonctions communes dans `src/helpers.php` et le HTML dans `templates/`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Seul `public/` doit être exposé. La base, la configuration et les gabarits restent hors de ce dossier pour éviter qu’un visiteur puisse les télécharger.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | Oui |
| `GET /equipements/` | 200 | Oui |
| `GET /equipements/3?q=x` | 200 | Oui |
| `GET /equipements/999` | 404 | Oui |
| `GET /equipements/abc` | 404 | Oui |
| `POST /equipements` | 405 | Oui |
| `GET /prets/3/retour` | 405 | Oui |
| `POST /prets/3/retour` (après un premier retour) | 409 | Oui |
| `GET /index.php` | 404 | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `GET /pret.sqlite` renvoie 200.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois adresses.
- **Explication du risque** : une base placée dans `public/` peut être téléchargée avec les données qu’elle contient.
- **Règle d'architecture retenue** : exposer seulement le point d’entrée et les ressources publiques; garder les sources et les données hors de `public/`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : 10 min de lecture du TP et de repérage des six routes à migrer.
- **Prompt envoyé** : « Fais la partie 3 du TP dans `seance-03`. »
- **Réponse retenue (résumé)** : organiser l’application autour de `public/index.php`, du routeur, des actions et des gabarits.
- **Réponse rejetée ou modifiée, avec la raison** : je n’ai pas considéré les anciennes URL `.php` comme redirigées, car les tests renvoient 404.
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sur les 14 fichiers PHP; un prêt valide et un retour renvoient 303.
- **Apprentissage (une phrase, avec vos mots)** : le routeur choisit une action avec le chemin et la méthode de la requête.

### Échange n° 2

- **Partie / niveau** : Parties 4 et 5, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : tests des adresses et lecture des réponses du serveur.
- **Prompt envoyé** : « Analyse le code de `seance-03` et remplis le journal à partir du TP. »
- **Réponse retenue (résumé)** : noter les réponses 404, 405 et 409, les redirections 301 prévues et les fichiers accessibles.
- **Réponse rejetée ou modifiée, avec la raison** : je n’ai pas indiqué que les redirections vers les anciennes URL fonctionnaient, car `/liste.php` et `/detail.php?id=3` répondent 404.
- **Vérification effectuée (documentation, test, relecture du code)** : essais HTTP sur les routes et sur `/pret.sqlite`, `/src/db.php`, `/templates/layout.php` et `/data/pret.sqlite`.
- **Apprentissage (une phrase, avec vos mots)** : `chemin_courant()` enlève la query string; une route qui contient `?id=...` ne correspond donc pas au chemin reçu.

---

## 6. Erreurs et corrections

Réponses HTTP relevées pendant les tests.

| Réponse HTTP observée | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `GET /liste.php` et `GET /detail.php?id=3` : HTTP 404. | Le serveur intégré ne transmet pas ces anciennes URL au routeur; la route de détail contient aussi la query string alors que le routeur ne reçoit que le chemin. | Les actions prévoient une redirection 301, mais les anciennes URL n’y arrivent pas. Utiliser `/equipements` et `/equipements/3` en attendant. | Tester aussi les URL avec une extension et séparer chemin et paramètres de requête. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C.
- **Démarche suivie** : `public/index.php` ajoute la date, la méthode, le chemin et le code HTTP dans `data/acces.log`.
- **Résultat** (captures dans `journal/seance-03/captures/`) : le fichier contient les accès aux pages, par exemple `GET /equipements - 200`.
- **Limites constatées** : les erreurs et les redirections quittent le script avant l’écriture du journal. Le défi D est incomplet : les actions prévoient 301, mais les anciennes URL répondent 404; l’action de détail redirige aussi vers `/formulaires`.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d’entrée unique est `public/index.php`. Il reçoit les requêtes et les envoie au routeur; cela évite de répéter la connexion et les inclusions dans chaque page.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Le serveur ne donne accès qu’à `public/`. Les fichiers de configuration, la base et les gabarits ne sont donc pas servis directement.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Elle contient l’adresse demandée, chemin et paramètres compris. `parse_url(..., PHP_URL_PATH)` garde le chemin, puis `rtrim` enlève la barre finale.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 signifie que le chemin n’existe pas; 405 signifie que le chemin existe mais n’accepte pas cette méthode HTTP.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` garde le HTML du gabarit en mémoire; `ob_get_clean()` le récupère dans `$contenu` pour l’insérer dans `layout.php`.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les actions sont des fonctions globales et contiennent directement les requêtes SQL. La validation du formulaire est également dans `actions.php`.

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre 404 et 405.
- **Une notion encore floue** : construire automatiquement les motifs des routes.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : la conversion du motif dans `src/router.php:6`.
- **Part du travail assistée par l'IA** (estimation en %) : 60 %.
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les actions sont des fonctions globales.
  2. Les requêtes SQL sont directement dans les actions.
  3. La validation du formulaire est mélangée au traitement de la base.
- **Question à poser en début de séance 4** : comment séparer les requêtes et la validation sans compliquer les transactions ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
