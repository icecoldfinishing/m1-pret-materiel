# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003295 |
| **Nom et prénom** | RAJAONARIVELO Amboara Rohy Fifaliana |
| **Date** | 21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/icecoldfinishing/harmonisation_competences |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 09:45 | 1 | Création du page list.html , form.html et detail.html | Je ne me souviens pas de l'architecture de base du code html | utilisation de l'outil EMMET via "!" et construction rapide du template html |
| 10:15 | 2 | Design responsive via balise meta viewport pour les base d'affichage du responsive design | Aucune difficulté n'a été consignée dans le journal initial | Aucune solution particulière n'a été consignée |
| 10:20 | 3 | Implementation du bootstrap v4.4.1, gestion des grilles | difficultée sur la mise en page rapide | mise en simple gerer par la class container |
| 10h35 | 4 | Style de la page via css | besoin de plusieurs propriétés pour une bonne style des composants | Utilisation des class utilitaires |
| 09:37, 22/12/2026 | 3 | Relecture du cahier des charges et repérage des composants Bootstrap à appliquer aux pages liste et formulaire | La feuille `css/style.css` est référencée mais le fichier se trouve ailleurs; la consigne interdit le CSS personnalisé pour cette partie | Utiliser les classes Bootstrap et retirer la référence à cette feuille; vérifier le rendu après les changements |



### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule.   La difference entre thead et tbody c'est que thead est utilisé pour les en-têtes d'une table tandis que le tbody c'est pour le corps du table 

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id cest pour identifier un élément unique dans une vue tandis que name cets pour identifier les nom des données envoyés coté serveur

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : elle se replie sur la largeur de l'ecran grace aux balise meta viewport et la classe qui gère ce seuil est navbar-expand 

---

## 3. Journal IA

| Date | Prompt (résumé) | Réponse retenue ou rejetée | Vérification | Apprentissage |
|---|---|---|---|---|
| 22/12/2026 | Mettre en œuvre le cahier des charges de la partie 3 et compléter le point d'étape du journal avant de poursuivre. | Piste retenue : utiliser les composants et utilitaires Bootstrap (navbar responsive, conteneur, tableau, badges, boutons, contrôles de formulaire, grille `md` et espacements), sans règle CSS personnalisée. | Vérifié dans le navigateur : menu mobile dépliable, lien actif, dates côte à côte à 768 px, pastilles et bouton stylés; aucun débordement horizontal à 360 px. | Bootstrap couvre les besoins de présentation demandés; il n'est pas nécessaire d'ajouter une règle dans `style.css`. |
---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Utilisations de 2 ou + de class sur un meme comosant class="A" class="B" | les autres que la class initial n'ont pas d'effet de style | un seul propriete class utilise et espacé les noms des class par des espaces au lieu de réecrire class  | il faux utiliser qu'un seul propriété par composant |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> Balise header pour les en-têtes
> Balise main pour le contenu principal
> Balise nav pour la barre de navigation
> Balise aside pour la barre latéral 
> Balise footer pour les pieds du pages

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> On associe label avec le champ for et id pour savoir quel est le titre de cette input, cliquer sur le text label permet de placer le curseur automatiquement dans le champ correspondant

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> Effet de col-md-6 sur 500 px cest 1 seule colonne
> Effet de col-md-6 sur 900 px cest 2 colonnes


**4. Différence entre `container` et `container-fluid`**

> La difference c'est que container possède une largeur maximale fixe tandis que container-fluid occupe la totalité 100% de la largeur de l'écran


**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> La priorité depend de l'ordre de chargement des fichiers dans lavue

**6. Intérêt et coût d'un framework CSS**

> Les intérêts :gain de temps, responsive design simplifié, le coût cest le poids et la performance, et le surcharge surles propriétes

---

## 7. Bilan

- **Une notion maintenant claire** : la grille sur les bootstrap , l'utilisationdes class personnalisé et utilitaire sur css
- **Une notion encore floue** : les class utilitaires bootstrap my-4 mg-4
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : <header class="mb-4 titre">
- **Part du travail assistée par l'IA** (estimation en %) : 0%
- **Question à poser en début de séance 2** : Comment se passe lintegration coté logique d'une bloc php dans une contenu html

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
