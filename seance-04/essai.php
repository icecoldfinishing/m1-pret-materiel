<?php
    require_once __DIR__ . '/config/config.php';
    require_once __DIR__ . '/app/Models/Equipement.php';
    require_once __DIR__ . '/app/Core/Database.php';

    use App\Models\Equipement;

    $equipements = Equipement::tous();
    print_r($equipements);
?>