# Séance de consolidation — décembre 2026

Cette application rassemble les travaux des TP 01 à 06 et complète les défis qui n'avaient pas encore de réalisation dans les séances précédentes.

## Démarrage

Depuis ce dossier :

```powershell
composer install
php init.php
php tests/modeles.php
php -S localhost:8000 -t public tests/server-router.php
```

Le test modèle utilise une base SQLite temporaire. Pour Docker, exécuter `docker compose up --build`; l'application publie le port 8080 et inclut un contrôle de santé. Le mode de développement avec montage du code est dans `docker-compose.override.yml`.

## Fonctionnalités consolidées

| TP | Défis A–D consolidés |
|---|---|
| 01 | A thème sombre mémorisé; B couleurs ITU Bootstrap; C page Tailwind de comparaison; D audit Lighthouse accessibilité |
| 02 | A retours transactionnels; B recherche et état combinables; C tri contrôlé et pagination; D tableau de bord par état |
| 03 | A motifs `{id}` convertis en paramètres nommés Flight; B messages flash; C journal d'accès avec code; D redirections 301 des anciennes URL |
| 04 | A `Validateur` réutilisable; B retards; C API JSON; D dépôts SQLite et en mémoire |
| 05 | A API JSON; B groupe de routes et filtre de journalisation; C page 500 générique avec détails dans le journal; D injection via le conteneur Flight |
| 06 | A image multi-stage; B healthcheck; C processus non privilégié; D override Compose de développement |

Les fonctionnalités d'API JSON, de retards, de tableau de bord, de retours, de thèmes, de tri/pagination et de journalisation déjà réalisées dans les séances antérieures sont réutilisées ici.

## Vérifications rapides

- `php tests/modeles.php` couvre la validation, les recherches combinées, le dépôt en mémoire, la persistance des modèles et les prêts en retard.
- `/tailwind-comparison.html` présente la version Tailwind du tableau.
- `/liste.php` et `/detail.php?id=2` redirigent en 301 vers les routes actuelles.
- `/api/equipements` et `/api/equipements/999` renvoient du JSON.
- `docker compose config` affiche la configuration de base; l'override de développement est fusionné automatiquement par Compose.
- Lighthouse accessibilité a obtenu 100/100 sur l'accueil, la liste, le détail, le formulaire, les retards et la démonstration Tailwind; aucun problème d'accessibilité à corriger n'a été signalé par l'audit.
- Comparaison Tailwind/Bootstrap mesurée sur le tableau : 57 jetons de classes utilitaires contre 30 classes de composants. Les fichiers CDN bruts téléchargés étaient de 407 279 octets (moteur Tailwind navigateur) et 232 803 octets (CSS Bootstrap); ce n'est pas une comparaison de bundles de production équivalents.

Le défi Lighthouse ne signalant aucun échec sur ces pages, aucune correction artificielle de problèmes non détectés n'a été ajoutée.
