<?php
    /**  @var string $titre */
    /**  @var string $cheminActuel */
    /**  @var string $contenu */
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/itu-theme.css')) ?>" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $cheminActuel === '/' ? 'active' : '' ?>"
                            href="<?= e(url('/')) ?>"
                            <?= $cheminActuel === '/' ? 'aria-current="page"' : '' ?>>Accueil</a>
                    </li>
                    <li class="nav-item">
                        <?php $listeActive = str_starts_with($cheminActuel, '/equipements'); ?>
                        <a class="nav-link <?= $listeActive ? 'active' : '' ?>"
                            href="<?= e(url('/equipements')) ?>"
                            <?= $listeActive ? 'aria-current="page"' : '' ?>>Équipements</a>
                    </li>
                    <li class="nav-item">
                        <?php $formulaireActif = $cheminActuel === '/prets/nouveau'; ?>
                        <a class="nav-link <?= $formulaireActif ? 'active' : '' ?>"
                            href="<?= e(url('/prets/nouveau')) ?>"
                            <?= $formulaireActif ? 'aria-current="page"' : '' ?>>Nouveau prêt</a>
                    </li>
                    <li class="nav-item">
                        <?php $retardsActif = $cheminActuel === '/prets/retards'; ?>
                        <a class="nav-link <?= $retardsActif ? 'active' : '' ?>"
                            href="<?= e(url('/prets/retards')) ?>"
                            <?= $retardsActif ? 'aria-current="page"' : '' ?>>Prêts en retard</a>
                    </li>
                </ul>
                <button class="btn btn-outline-secondary btn-sm ms-lg-3" id="themeToggle" type="button"
                    aria-label="Basculer entre le thème clair et sombre"
                    aria-pressed="false">Activer le thème sombre</button>
            </div>
        </div>
    </nav>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= e((string) $_SESSION['success_message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?= $contenu ?>

    <footer class="border-top mt-5 py-3 text-center">
        <p class="container mb-0 small text-body-secondary">© 2026 ITUniversity</p>
    </footer>
    <script src="<?= e(url('/js/theme.js')) ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
