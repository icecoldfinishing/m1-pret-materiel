<?php
namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $request): void
    {
        $chemin = $request->chemin();
        $methode = $request->methode();
        $cheminConnu = false;

        foreach ($this->routes as [$methodeRoute, $motifRoute, $cible]) {
            $motif = '#^' . str_replace(['{id}', '/'], ['(\d+)', '\\/'], $motifRoute) . '$#';
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $cheminConnu = true;
            if ($methode !== $methodeRoute) {
                continue;
            }

            array_shift($trouve);
            [$classe, $methodeAction] = $cible;
            $controleur = new $classe($request);
            $controleur->$methodeAction(...array_map('intval', $trouve));
            return;
        }

        $controleur = new \App\Controllers\AccueilController($request);
        if ($cheminConnu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}