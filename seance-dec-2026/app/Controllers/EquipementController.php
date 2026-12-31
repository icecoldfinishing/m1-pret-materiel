<?php

namespace App\Controllers;

use App\Models\Pret;
use App\Repositories\EquipementRepository;
use Flight;

class EquipementController
{
    public function __construct(private EquipementRepository $equipementRepository)
    {
    }

    public function liste(): void
    {
        $requete = Flight::request()->query;
        $recherche = lire_requete($requete, 'q');
        $triDemande = lire_requete($requete, 'tri');
        $colonnes = ['reference', 'designation', 'etat'];
        $tri = \in_array($triDemande, $colonnes, true) ? $triDemande : 'reference';
        $sensDemande = lire_requete($requete, 'sens');
        $sens = strtoupper($sensDemande) === 'DESC' ? 'DESC' : 'ASC';
        $etatDemande = lire_requete($requete, 'etat');
        $etatsAutorises = ['Disponible', 'Prêté', 'En panne'];
        $etat = in_array($etatDemande, $etatsAutorises, true) ? $etatDemande : '';
        $pageDemandee = lire_requete($requete, 'page') ?: '1';
        $page = max(1, (int) $pageDemandee);
        $parPage = 10;

        $total = $this->equipementRepository->compte($recherche, $etat);
        $pages = max(1, (int) ceil($total / $parPage));
        $page = min($page, $pages);

        afficher('liste', [
            'equipements' => $this->equipementRepository->tous($recherche, $tri, $sens, $page, $parPage, $etat),
            'recherche' => $recherche,
            'etat' => $etat,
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
        $equipement = $this->equipementRepository->trouver($id);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }
        afficher('detail', [
            'equipement' => $equipement,
            'prets' => Pret::deEquipement($id),
        ], $equipement['designation']);
    }

    public function apiListe(): void
    {
        Flight::json($this->equipementRepository->tous());
    }

    public function apiDetail(string $id): void
    {
        $equipement = $this->equipementRepository->trouver((int) $id);
        if ($equipement === false) {
            Flight::json(['message' => 'Équipement introuvable.'], 404);
            return;
        }

        Flight::json($equipement);
    }
}
