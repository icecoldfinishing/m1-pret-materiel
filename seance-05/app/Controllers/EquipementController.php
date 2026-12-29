<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $requete = Flight::request()->query;
        $recherche = lire_requete($requete, 'q');
        $triDemande = lire_requete($requete, 'tri');
        $colonnes = ['reference', 'designation', 'etat'];
        $tri = \in_array($triDemande, $colonnes, true) ? $triDemande : 'reference';
        $sensDemande = lire_requete($requete, 'sens');
        $sens = strtoupper($sensDemande) === 'DESC' ? 'DESC' : 'ASC';
        $pageDemandee = lire_requete($requete, 'page') ?: '1';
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
            erreur(404, 'Équipement introuvable.');
        }
        afficher('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id),
        ], $equipement['designation']);
    }
}
