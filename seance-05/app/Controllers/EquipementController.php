<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $triDemande = trim((string) (Flight::request()->query->tri ?? ''));
        $colonnes = ['reference', 'designation', 'etat'];
        $tri = in_array($triDemande, $colonnes, true) ? $triDemande : 'reference';
        $sensDemande = trim((string) (Flight::request()->query->sens ?? ''));
        $sens = strtoupper($sensDemande) === 'DESC' ? 'DESC' : 'ASC';
        $pageDemandee = trim((string) (Flight::request()->query->page ?? '1'));
        $page = max(1, (int) $pageDemandee);
        $parPage = 10;

        $total = Equipement::compte($recherche);
        $pages = max(1, (int) ceil($total / $parPage));
        $page = min($page, $pages);

        afficher('liste', [
            'equipements' => Equipement::tous($recherche, $tri, $sens, $page, $parPage),
            'recherche' => $recherche,
            'tri' => $tri,
            'sens' => $sens,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
            'parPage' => $parPage,
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            http_response_code(404);
            afficher('erreur', ['code' => 404, 'message' => 'Équipement introuvable.'], 'Erreur 404');
            return;
        }
        afficher('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id),
        ], $equipement['designation']);
    }
}
