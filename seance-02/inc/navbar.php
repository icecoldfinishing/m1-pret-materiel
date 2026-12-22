<?php
    $titre = "Prêt de matériel";
    if(basename($_SERVER['PHP_SELF']) === 'detail.php') {
        $titre = "Détails de l'équipement";
    } elseif(basename($_SERVER['PHP_SELF']) === 'formulaire.php') {
        $titre = "Nouveau prêt";
    } elseif(basename($_SERVER['PHP_SELF']) === 'liste.php') {
        $titre = "Équipements";
    }else {
        $titre = "Prêt de matériel";
    }
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="liste.php"><?= $titre; ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="liste.php" aria-current="location">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
                <button class="btn btn-outline-secondary btn-sm ms-lg-3" id="themeToggle" type="button"
                    aria-pressed="false">Activer le thème sombre</button>
            </div>
        </div>
    </nav>