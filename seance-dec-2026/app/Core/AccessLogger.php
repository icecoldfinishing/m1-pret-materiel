<?php

namespace App\Core;

use Flight;
use Throwable;

final class AccessLogger
{
    public static function access(): void
    {
        $request = Flight::request();
        $record = [
            'date' => date(DATE_ATOM),
            'methode' => $request->method,
            'chemin' => parse_url($request->url, PHP_URL_PATH) ?: '/',
            'code' => Flight::response()->status(),
        ];
        self::append('acces.log', $record);
    }

    public static function exception(Throwable $erreur): void
    {
        $record = [
            'date' => date(DATE_ATOM),
            'classe' => $erreur::class,
            'message' => $erreur->getMessage(),
            'fichier' => $erreur->getFile(),
            'ligne' => $erreur->getLine(),
        ];
        self::append('erreurs.log', $record);
    }

    private static function append(string $nom, array $record): void
    {
        $json = json_encode($record, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $chemin = RACINE . '/data/' . $nom;
        if (file_put_contents($chemin, $json . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            error_log('Impossible d’écrire le journal applicatif : ' . $chemin);
        }
    }
}
