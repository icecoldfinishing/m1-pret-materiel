<?php

namespace App\Repositories;

interface EquipementRepository
{
    public function tous(
        string $recherche = '',
        string $tri = 'reference',
        string $sens = 'ASC',
        int $page = 1,
        int $parPage = 10,
        string $etat = ''
    ): array;

    public function compte(string $recherche = '', string $etat = ''): int;

    public function trouver(int $id): array|false;
}
