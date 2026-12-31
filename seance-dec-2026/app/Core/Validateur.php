<?php

namespace App\Core;

final class Validateur
{
    private array $erreurs = [];

    public function obligatoire(string $valeur, string $libelle): void
    {
        if (trim($valeur) === '') {
            $this->erreurs[] = $libelle . ' est obligatoire.';
        }
    }

    public function email(string $valeur): void
    {
        if (filter_var($valeur, FILTER_VALIDATE_EMAIL) === false) {
            $this->erreurs[] = 'L’adresse e-mail est invalide.';
        }
    }

    public function date(string $valeur, string $libelle): bool
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeur);
        $valide = $valeur !== ''
            && $date !== false
            && $date->format('Y-m-d') === $valeur;

        if (!$valide) {
            $this->erreurs[] = 'La ' . $libelle . ' est invalide.';
        }

        return $valide;
    }

    public function erreurs(): array
    {
        return $this->erreurs;
    }
}
