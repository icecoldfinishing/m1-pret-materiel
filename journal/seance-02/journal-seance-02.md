# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003295 |
| **Nom et prénom** | RAJAONARIVELO Amboara Rohy Fifaliana |
| **Date** | 22/12/2026 |
| **Durée réelle** | 3h30 |
| **Dépôt public** | https://github.com/icecoldfinishing/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 22/12/2026 |
| **Système et version de PHP** | 8.3.38 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☒ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☒ | ☐ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:05 | 1 | Création des tables et connexion à SQLite avec PDO. | Bien séparer la structure et les données. | Schéma dans `schema.sql`, connexion dans `inc/db.php`. |
| 13:25 | 2 | Affichage des équipements depuis la base. | Éviter d’afficher le texte brut. | Utiliser `htmlspecialchars` ou `e()`. |
| 13:40 | 3 | Formulaire de prêt et conservation des champs saisis. | Reprendre les valeurs selon le type de champ. | `value` pour les champs, contenu du `textarea` pour les remarques, `selected` pour la liste. |
| 14:25 | 4 | Affichage d’un équipement avec son historique. | Gérer un identifiant manquant ou incorrect. | Lire l’identifiant avec `$_GET` et faire une requête préparée. |
| 14:40 | 5 | Factorisation de l’en-tête, de la navigation et du pied de page. | Le lien actif change selon la page. | Tester le nom du fichier dans la navigation commune. |
| 15:00 | 6 | Recherche et tests SQL/XSS. | Protéger la requête et l’affichage. | Requête préparée et échappement HTML. |
| 16:15 | 7 | Tri, pagination et tableau de bord. | Le nom de colonne ne se lie pas comme une valeur SQL. | Autoriser seulement certaines colonnes; afficher 10 lignes par page; compter les états avec `GROUP BY`. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> `init.php` recrée les tables et remet les données de départ. `PDO::ERRMODE_EXCEPTION` signale les erreurs SQL. Le fichier SQLite contient les données locales; on partage plutôt le schéma et le script d’initialisation.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> `<?= ... ?>` est la forme courte de `<?php echo ... ?>`. `(int)` convertit l’identifiant en nombre avant de le mettre dans l’URL.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Après l’enregistrement, le code redirige vers la page de détail. F5 recharge cette page au lieu de renvoyer le formulaire. Le message en session s’affiche dans `liste.php`, pas sur la page de détail.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Environ vingt lignes étaient communes. `include` avertit si le fichier manque; `require` arrête le script. Un fichier inclus dépend aussi des variables de la page.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Non. La requête préparée protège SQL; `htmlspecialchars` protège l’affichage HTML. Il faut les deux.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | L’alerte « Veuillez remplir tous les champs correctement » apparaît. | Oui; les remarques sont aussi rendues obligatoires. |
| E-mail invalide | Le serveur n'accepte pas `pas-une-adresse` et enregistre le prêt. | Oui; la validation d’e-mail est côté serveur. |
| Retour antérieur à la sortie | Le serveur n'accepte pas les dates inversées. | Oui; ya la comparaison des dates . |
| Prêt valide : prêt enregistré, état de l’équipement modifié | Le prêt est ajouté et l’équipement passe à « Prêté ». | Oui; les deux opérations devraient être dans une transaction. |
| Actualisation (F5) après enregistrement | La redirection mène à la page de détail. | Oui; F5 recharge la page en GET. |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le serveur refuse l’équipement et affiche une alerte. | Oui. |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** : `SELECT * FROM equipements WHERE designation LIKE '%$q%'`
- **Recherche normale** : `VP-001` affiche le vidéoprojecteur.
- **Recherche `' OR '1'='1`** : aucun équipement n’est affiché; la saisie est traitée comme du texte.
- **Correction appliquée** : paramètres PDO préparés pour la recherche.
- **Résultat après correction** : l’entrée ne modifie pas la requête SQL.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `nl2br($historique['remarques'])`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé** : le nom est échappé; le script dans les remarques est renvoyé sans échappement.
- **Explication** : le navigateur interprète le script présent dans les remarques.
- **Correction** : échapper avec `htmlspecialchars`, puis appliquer `nl2br`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 7, niveau 3, défis C et D.
- **Essai seul avant le prompt** : j’ai commencé les deux défis avant de demander de l’aide.
- **Prompt envoyé** : Réaliser les deux défis proposés pour la partie 7.
- **Réponse retenue** : tri autorisé, pagination de 10 lignes et tableau de bord par état.
- **Réponse rejetée ou modifiée** : j’ai fait les deux défis.
- **Vérification effectuée** : tests sur une copie : tri, pagination de 10 lignes et comptage par état.
- **Apprentissage** : limiter les colonnes de tri; utiliser `GROUP BY` pour compter par état.

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucun message d’erreur bloquant. | — | — | — |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C et D.
- **Démarche suivie** : liste blanche pour le tri, `LIMIT`/`OFFSET` pour 10 lignes, `GROUP BY` pour les états.
- **Résultat** : tri, pagination et tableau de bord fonctionnent sur la base de test.
- **Limites constatées** : la liste de tri est limitée aux colonnes prévues.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET sert à lire ou chercher; POST sert à envoyer le formulaire de prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Elle sépare la requête des valeurs saisies et empêche celles-ci de modifier le SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Il affiche les caractères spéciaux comme du texte et évite l’exécution de code injecté dans la page.

**4. Pourquoi rediriger après un POST réussi ?**

> La redirection évite de renvoyer le formulaire si j’actualise la page.

**5. Différence entre `include` et `require`**

> `include` avertit si le fichier manque; `require` arrête le script.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le SQL et le HTML sont mélangés. Certaines validations manquent et les écritures du prêt ne sont pas dans une transaction.

---

## 9. Bilan

- **Une notion maintenant claire** : GET sert à chercher; POST sert à envoyer le formulaire.
- **Une notion encore floue** : les transactions PDO.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : le `ORDER BY` avec liste blanche dans `seance-02/liste.php`.
- **Part du travail assistée par l'IA** (estimation en %) : 30 %; l’IA m’a aidé pour les défis et le journal.
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le SQL et le HTML sont mélangés.
  2. L’e-mail et l’ordre des dates ne sont pas vérifiés côté serveur.
  3. Les remarques doivent être échappées avant `nl2br`.
- **Question à poser en début de séance 3** : comment mieux séparer le SQL, la validation et l’affichage ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur (vérifié sur une copie temporaire)
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal publié dans `journal/seance-02/` sur le dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
