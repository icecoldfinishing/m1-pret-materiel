<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(
        string $recherche = '',
        string $tri = 'reference',
        string $sens = 'ASC',
        int $page = 1,
        int $parPage = 10,
        string $etat = ''
    ): array
    {
        $colonnes = [
            'reference' => 'reference',
            'designation' => 'designation',
            'etat' => 'etat',
        ];
        $colonneSql = $colonnes[$tri] ?? 'reference';
        $sensSql = strtoupper($sens) === 'DESC' ? 'DESC' : 'ASC';
        $conditions = [];
        $parametres = [];

        if ($recherche !== '') {
            $conditions[] = '(reference LIKE :reference OR designation LIKE :designation OR etat LIKE :recherche_etat)';
            $motif = '%' . $recherche . '%';
            $parametres = [
                ':reference' => $motif,
                ':designation' => $motif,
                ':recherche_etat' => $motif,
            ];
        }

        if (in_array($etat, ['Disponible', 'Prêté', 'En panne'], true)) {
            $conditions[] = 'etat = :filtre_etat';
            $parametres[':filtre_etat'] = $etat;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
        $sql = 'SELECT * FROM equipements' . $where
            . ' ORDER BY ' . $colonneSql . ' ' . $sensSql
            . ' LIMIT :limite OFFSET :decalage';
        $stmt = Database::connexion()->prepare($sql);
        foreach ($parametres as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, \PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', $parPage, \PDO::PARAM_INT);
        $stmt->bindValue(':decalage', ($page - 1) * $parPage, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function compte(string $recherche = '', string $etat = ''): int
    {
        $conditions = [];
        $parametres = [];
        if ($recherche !== '') {
            $conditions[] = '(reference LIKE :reference OR designation LIKE :designation OR etat LIKE :recherche_etat)';
            $motif = '%' . $recherche . '%';
            $parametres = [
                ':reference' => $motif,
                ':designation' => $motif,
                ':recherche_etat' => $motif,
            ];
        }
        if (in_array($etat, ['Disponible', 'Prêté', 'En panne'], true)) {
            $conditions[] = 'etat = :filtre_etat';
            $parametres[':filtre_etat'] = $etat;
        }
        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
        $stmt = Database::connexion()->prepare('SELECT COUNT(*) FROM equipements' . $where);
        foreach ($parametres as $nom => $valeur) {
            $stmt->bindValue($nom, $valeur, \PDO::PARAM_STR);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->query(
            "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
        );
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "SELECT id FROM equipements WHERE id = :id AND etat = 'Disponible'"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() !== false;
    }

    public static function decompte(): array
    {
        $comptages = Database::connexion()->query(
            'SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat'
        )->fetchAll();
        $etats = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
        foreach ($comptages as $comptage) {
            if (array_key_exists($comptage['etat'], $etats)) {
                $etats[$comptage['etat']] = (int) $comptage['total'];
            }
        }
        return $etats;
    }
}