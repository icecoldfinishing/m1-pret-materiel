# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003295 |
| **Nom et prénom** | RAJAONARIVELO Amboara Rohy Fifaliana |
| **Date** | 28/12/2026 |
| **Durée réelle** | 2 h 45 |
| **Dépôt public** | https://github.com/icecoldfinishing/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | `abe1008` |
| **Système et version de PHP** | 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☒ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☒ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

En séance 3, j’avais noté les actions globales, le SQL dans les actions et la validation mélangée au traitement. En séance 4, les contrôleurs coordonnent les appels, les modèles gardent le SQL et `Pret::valider()` porte les règles du formulaire.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 09:08 | 1 | Création des modèles et de la connexion PDO statique. | Les équipements utilisent un état texte, pas un booléen. | Les requêtes suivent les valeurs de `schema.sql`. |
| 09:35 | 2 | Ajout du chargeur automatique et du nouveau point d’entrée. | Faire correspondre namespace et dossier. | Le chargeur remplace les `\` du nom de classe par des séparateurs de chemin. |
| 10:32 | 3 | Mise en place de `Request`, `Router` et des trois contrôleurs. | Garder les URL et les erreurs HTTP cohérentes. | Les routes appellent les méthodes des contrôleurs et le routeur renvoie 404 ou 405. |
| 10:59 | 4 | Tests des modèles avec une base SQLite temporaire. | Le fichier restait ouvert au moment du nettoyage. | J’ai libéré les références PDO avant de supprimer la base temporaire. |
| 11:21 | 5 | Limite de 14 jours et vérification des dépendances entre couches. | Vérifier le cas de 14 jours pile. | La limite est acceptée; un prêt de 15 jours est refusé. |
| 11:51 | 6 | Ajout de la liste des prêts en retard. | Exclure les prêts rendus et ceux à échéance future. | La requête filtre la date prévue et l’absence de date de retour effective. |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> `static` permet d’appeler une méthode sur la classe sans créer d’objet. La propriété statique garde une seule connexion PDO. `self::` vise la classe; `$this->` vise l’objet courant.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> PHP appelle le chargeur quand une classe utilisée n’est pas encore chargée. Il transforme `App\Models\Pret` en chemin `app/Models/Pret.php`; si le fichier manque, la classe reste introuvable.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> `Router` doit pouvoir appeler `erreur()` pour afficher les erreurs 404 et 405. Mettre la validation dans `Pret` évite de la recopier et permet de tester les règles sans passer par le contrôleur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Les routes, les réponses HTTP et le rendu des vues ne sont pas testés ici. Le script appelle les modèles directement, sans requête HTTP ni navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Deux fichiers dans `seance-04` : `app/Models/Pret.php` pour la règle et `tests/modeles.php` pour les cas limites. En séance 2, j’aurais ajouté le contrôle dans `formulaire.php`, où le traitement POST était déjà écrit.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 16 vérifications, 16 réussies (`php tests/modeles.php`) | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucun résultat | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | Aucun résultat | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | Aucun résultat | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 200, 404, 405 et redirection 303; les redirections du projet répondent 303, pas 302 | Oui, avec le code de l’application |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : maximum 14 jours dans `app/Models/Pret.php`; tests de la limite dans `tests/modeles.php`.
- **Même modification dans la séance 2 : fichiers concernés** : `formulaire.php`, qui traitait déjà la validation du POST.
- **Conclusion sur la séparation des responsabilités** : la règle est dans le modèle; le contrôleur n’a pas eu besoin de changer.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Parties 4 et 5, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : j’ai relu les méthodes du modèle et le schéma SQLite.
- **Prompt envoyé** : « Fais la partie 4 puis commit sur la branche actuelle `feature/mvc_fait_maison`; fais ensuite la partie 5 sans commit. »
- **Réponse retenue (résumé)** : les tests utilisent une base temporaire; la règle des 14 jours est dans `Pret::valider()`.
- **Réponse rejetée ou modifiée, avec la raison** : le premier nettoyage ne supprimait pas la base car une référence PDO restait ouverte; j’ai vérifié la correction avant de continuer.
- **Vérification effectuée (documentation, test, relecture du code)** : 14 tests réussis après la partie 5 et aucun résultat aux trois recherches d’audit.
- **Apprentissage (une phrase, avec vos mots)** : un test modèle doit utiliser sa propre base et la fermer avant de la supprimer.

### Échange n° 2

- **Partie / niveau** : Partie 6, défi B.
- **Essai seul avant le prompt (durée, résultat)** : j’ai choisi le défi sur les prêts dont la date de retour est dépassée.
- **Prompt envoyé** : « Fais la partie suivante sans commit et complète le journal. » J’ai choisi le défi B.
- **Réponse retenue (résumé)** : `Pret::enRetard()` filtre les prêts non rendus avec une échéance passée; une route, un contrôleur et une vue affichent le résultat.
- **Réponse rejetée ou modifiée, avec la raison** : je n’inclus pas les prêts déjà rendus ni ceux qui doivent être rendus plus tard.
- **Vérification effectuée (documentation, test, relecture du code)** : 16 tests réussis; `/prets/retards` répond 200, un POST sur cette adresse répond 405 et une adresse inconnue répond 404.
- **Apprentissage (une phrase, avec vos mots)** : une date prévue passée ne suffit pas; il faut aussi vérifier que le prêt n’a pas déjà été rendu.

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Warning: unlink(C:\Users\Rohy\AppData\Local\Temp\pret-materiel-887eac08c404873c.sqlite): Resource temporarily unavailable in D:\M1\Projets\m1-pret-materiel\seance-04\tests\modeles.php on line 113` | Une référence PDOStatement gardait la connexion à la base temporaire. | Libérer la requête préparée, le PDO local et la connexion statique avant `unlink()`. | Fermer toutes les références à la base avant de supprimer le fichier. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B.
- **Démarche suivie** : `Pret::enRetard()` joint les prêts aux équipements et garde les échéances passées sans retour effectif. La route `/prets/retards` affiche la liste et apparaît dans la navigation.
- **Résultat** (captures dans `journal/seance-04/captures/`) : la page répond 200 et affiche le prêt de Hery pour `PC-014`; un POST sur la route répond 405.
- **Limites constatées** : la liste n’est pas paginée. La date de référence vient de la date du serveur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle lit et écrit les données, la vue affiche le HTML et le contrôleur appelle le modèle puis transmet les données à la vue.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le modèle ne lit pas les requêtes HTTP et ne produit pas de HTML. La vue n’accède pas à la base; le contrôleur fait le lien entre la requête, le modèle et la vue.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur se lance quand PHP rencontre une classe non chargée. Il transforme par exemple `App\Models\Pret` en `app/Models/Pret.php`.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Ça permet de vérifier rapidement les règles et les requêtes du modèle sans lancer le serveur ni manipuler une page.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode `static`, comme `Pret::enRetard()`, s’appelle sur la classe. Une méthode d’instance, comme `Router::repartir()`, s’appelle sur un objet créé avec `new`.

**6. Deux limites de ce MVC fait maison**

> Le routeur et les fonctions d’aide sont faits maison. Les méthodes statiques des modèles rendent aussi le remplacement des dépendances plus difficile.

---

## 9. Bilan

- **Une notion maintenant claire** : tester les modèles avec une base temporaire.
- **Une notion encore floue** : comment structurer les tests des contrôleurs et des réponses HTTP.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : la conversion du motif de route dans `app/Core/Router.php:20`.
- **Part du travail assistée par l'IA** (estimation en %) : 80 %.
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routage des URL.
  2. La lecture et la normalisation des requêtes.
  3. Le rendu des vues et la mise en page commune.
- **Question à poser en début de séance 5** : comment remplacer ces outils maison par ceux d’un framework ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
