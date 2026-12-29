<?php
namespace App\Core;

class Request
{
    public function methode(): string
    {
        return (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string
    {
        $valeur = $_GET[$cle] ?? '';
        return is_scalar($valeur) ? trim((string) $valeur) : '';
    }

    public function post(string $cle): string
    {
        $valeur = $_POST[$cle] ?? '';
        return is_scalar($valeur) ? trim((string) $valeur) : '';
    }
}
