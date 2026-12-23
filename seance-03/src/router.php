<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $cheminConnu = false;

    foreach ($routes as [$methodeRoute, $motifRoute, $action]) {
        $motif ='#^' . str_replace(['{id}', '/'], ['(\d+)', '\/'], $motifRoute) . '$#';
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $cheminConnu = true;

        if ($methode !== $methodeRoute) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }
    if ($cheminConnu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}