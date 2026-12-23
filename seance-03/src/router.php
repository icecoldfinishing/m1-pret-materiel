<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $cheminConnu = false;

    foreach ($routes as [$methodeRoute, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }

        $cheminConnu = true;
        if ($methodeRoute !== $methode) {
            continue;
        }

        array_shift($trouve);
        $parametres = array_map('intval', $trouve);
        $action(...$parametres);
        return;
    }

    if ($cheminConnu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }

    erreur(404, 'Page introuvable.');
}
