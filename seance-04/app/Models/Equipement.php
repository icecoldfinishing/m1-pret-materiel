<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    /**
     * @param int $id
     * @return array|false
     */
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(): array
    {
        $stmt = Database::connexion()->query('SELECT * FROM equipements');
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->query('SELECT * FROM equipements WHERE disponible = 1');
        return $stmt->fetchAll();
    }
    
    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare('SELECT disponible FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result && (bool)$result['disponible'];
    }

    
    public static function decompte(): int
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(*) as total FROM equipements group by etat');
        $result = $stmt->fetch();
        return (int)$result['total'];
    }
}