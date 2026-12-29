<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void
    {
        $this->vue('accueil', ['etats' => Equipement::decompte()], 'Accueil');
    }
}
