<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = $this->request->get('q');
        $triDemande = $this->request->get('tri');
        $colonnes = ['reference', 'designation', 'etat'];
        $tri = in_array($triDemande, $colonnes, true) ? $triDemande : 'reference';
        $sens = strtoupper($this->request->get('sens')) === 'DESC' ? 'DESC' : 'ASC';
        $page = max(1, (int) ($this->request->get('page') ?: 1));
        $parPage = 10;

        $total = Equipement::compte($recherche);
        $pages = max(1, (int) ceil($total / $parPage));
        $page = min($page, $pages);

        $this->vue('liste', [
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

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
        }
        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id),
        ], $equipement['designation']);
    }
}
