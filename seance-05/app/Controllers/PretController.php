<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    public function formulaire(): void
    {
        $selection = lire_requete(Flight::request()->query, 'equipement');
        afficher('formulaire', [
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
        $donnees = Flight::request()->data;
        $valeurs = [
            'emprunteur' => lire_requete($donnees, 'emprunteur'),
            'email' => lire_requete($donnees, 'email'),
            'equipement' => lire_requete($donnees, 'equipement'),
            'date_sortie' => lire_requete($donnees, 'date_sortie'),
            'date_retour_prevue' => lire_requete($donnees, 'date_retour_prevue'),
            'remarques' => lire_requete($donnees, 'remarques'),
        ];

        $erreurs = Pret::valider($valeurs);
        if ($erreurs === []) {
            if (!Pret::enregistrer($valeurs)) {
                $erreurs[] = 'L’équipement choisi n’est plus disponible.';
            } else {
                $_SESSION['success_message'] = 'Le prêt a été enregistré.';
                Flight::redirect('/equipements/' . (int) $valeurs['equipement']);
                return;
            }
        }

        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if ($pret === false) {
            erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            erreur(409, 'Ce prêt a déjà été retourné.');
        }

        if (!Pret::rendre($id)) {
            erreur(409, 'Ce prêt a déjà été retourné.');
        }

        $_SESSION['success_message'] = 'Le retour du prêt a été enregistré.';
        Flight::redirect('/equipements/' . (int) $pret['equipement_id']);
    }
}
