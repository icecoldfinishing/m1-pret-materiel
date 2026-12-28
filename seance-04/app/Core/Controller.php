<?php
namespace App\Core;

class Controller
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
    {
        $fichier = RACINE . '/app/Views/' . $gabarit . '.php';
        if (!is_file($fichier)) {
            throw new \RuntimeException('Gabarit introuvable : ' . $gabarit);
        }

        extract($donnees, EXTR_SKIP);
        $cheminActuel = $this->request->chemin();

        ob_start();
        require $fichier;
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin, array $parametres = []): never
    {
        header('Location: ' . url($chemin, $parametres), true, 303);
        exit;
    }

    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }
}