<?php

namespace App\Repositories;

use App\Models\Equipement;

final class SqliteEquipementRepository implements EquipementRepository
{
    public function tous(
        string $recherche = '',
        string $tri = 'reference',
        string $sens = 'ASC',
        int $page = 1,
        int $parPage = 10,
        string $etat = ''
    ): array {
        return Equipement::tous($recherche, $tri, $sens, $page, $parPage, $etat);
    }

    public function compte(string $recherche = '', string $etat = ''): int
    {
        return Equipement::compte($recherche, $etat);
    }

    public function trouver(int $id): array|false
    {
        return Equipement::trouver($id);
    }
}
