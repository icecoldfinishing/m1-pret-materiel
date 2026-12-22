# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003295 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 Famille, 64 bits |
| **Méthode d'installation** | PHP était déjà installé dans `C:\php`; la méthode d'installation d'origine n'a pas été vérifiée. Aucune nouvelle installation n'a été effectuée. |
| **Durée de l'installation** | Aucune installation nécessaire; environ 5 minutes de vérifications |

## Résultats des tests

**Test 1, `php -v` :**

```text
PHP 8.3.38 (cli) (built: Dec 15 2026 23:47:09) (ZTS Visual C++ 2019 x64)
```

**Test 2, extensions :**

```text
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```text
PHP 8.3.38 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : **Oui**, réponse HTTP 200 sur `http://127.0.0.1:18743`; le serveur a été arrêté après le test.

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucune erreur rencontrée | — | Aucune correction nécessaire |

## Usage de l'IA (si utilisée)

L'IA a aidé à organiser ce compte rendu. Les valeurs consignées ont été vérifiées localement avec PHP : version CLI, extensions, création et lecture d'une table SQLite en mémoire, et réponse du serveur intégré.