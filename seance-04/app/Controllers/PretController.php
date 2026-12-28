<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pret;
use App\Models\Equipement;

class PretController extends Controller
{
    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    public function formulaire(): void
    {
        $selection = $this->request->get('equipement');
        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => [
                'emprunteur' => '',
                'email' => '',
                'equipement' => $selection,
                'date_sortie' => '',
                'date_retour_prevue' => '',
                'remarques' => '',
            ],
            'erreurs' => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->request->post('emprunteur'),
            'email' => $this->request->post('email'),
            'equipement' => $this->request->post('equipement'),
            'date_sortie' => $this->request->post('date_sortie'),
            'date_retour_prevue' => $this->request->post('date_retour_prevue'),
            'remarques' => $this->request->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);
        if ($erreurs === []) {
            if (!Pret::enregistrer($valeurs)) {
                $erreurs[] = 'L’équipement choisi n’est plus disponible.';
            } else {
                $_SESSION['success_message'] = 'Le prêt a été enregistré.';
                $this->rediriger('/equipements/' . (int) $valeurs['equipement']);
            }
        }

        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if ($pret === false) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt a déjà été retourné.');
        }

        if (!Pret::rendre($id)) {
            $this->erreur(409, 'Ce prêt a déjà été retourné.');
        }

        $_SESSION['success_message'] = 'Le retour du prêt a été enregistré.';
        $this->rediriger('/equipements/' . (int) $pret['equipement_id']);
    }
}
