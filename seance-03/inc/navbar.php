<?php $pageCourante = basename($_SERVER['PHP_SELF']); ?>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="index.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($pageCourante, ['liste.php', 'detail.php'], true) ? 'active' : '' ?>"
                            href="liste.php"
                            <?= in_array($pageCourante, ['liste.php', 'detail.php'], true) ? 'aria-current="page"' : '' ?>>Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $pageCourante === 'formulaire.php' ? 'active' : '' ?>"
                            href="formulaire.php"
                            <?= $pageCourante === 'formulaire.php' ? 'aria-current="page"' : '' ?>>Nouveau prêt</a>
                    </li>
                </ul>
                <button class="btn btn-outline-secondary btn-sm ms-lg-3" id="themeToggle" type="button"
                    aria-pressed="false">Activer le thème sombre</button>
            </div>
        </div>
    </nav>