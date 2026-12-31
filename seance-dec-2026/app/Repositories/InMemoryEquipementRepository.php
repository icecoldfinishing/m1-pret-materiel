<?php

namespace App\Repositories;

final class InMemoryEquipementRepository implements EquipementRepository
{
    public function __construct(private array $equipements)
    {
    }

    public function tous(
        string $recherche = '',
        string $tri = 'reference',
        string $sens = 'ASC',
        int $page = 1,
        int $parPage = 10,
        string $etat = ''
    ): array {
        $colonnes = ['reference', 'designation', 'etat'];
        $colonne = in_array($tri, $colonnes, true) ? $tri : 'reference';
        $sens = strtoupper($sens) === 'DESC' ? -1 : 1;
        $filtrees = array_values(array_filter(
            $this->equipements,
            static function (array $equipement) use ($recherche, $etat): bool {
                if ($etat !== '' && ($equipement['etat'] ?? null) !== $etat) {
                    return false;
                }
                if ($recherche !== '') {
                    foreach (['reference', 'designation', 'etat'] as $champ) {
                        if (stripos((string) ($equipement[$champ] ?? ''), $recherche) !== false) {
                            return true;
                        }
                    }

                    return false;
                }

                return true;
            }
        ));

        usort(
            $filtrees,
            static fn (array $gauche, array $droite): int =>
                strnatcasecmp((string) $gauche[$colonne], (string) $droite[$colonne]) * $sens
        );

        return array_slice(
            $filtrees,
            (max(1, $page) - 1) * max(1, $parPage),
            max(1, $parPage)
        );
    }

    public function compte(string $recherche = '', string $etat = ''): int
    {
        return count($this->tous($recherche, 'reference', 'ASC', 1, PHP_INT_MAX, $etat));
    }

    public function trouver(int $id): array|false
    {
        foreach ($this->equipements as $equipement) {
            if ((int) ($equipement['id'] ?? 0) === $id) {
                return $equipement;
            }
        }

        return false;
    }
}
