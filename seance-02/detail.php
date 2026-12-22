<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="liste.html">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="liste.html" aria-current="location">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                    </li>
                </ul>
                <button class="btn btn-outline-secondary btn-sm ms-lg-3" id="themeToggle" type="button"
                    aria-pressed="false">Activer le thème sombre</button>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <h1 class="h2 mb-4">Détails de l'équipement</h1>
        <div class="card">
            <div class="card-body">
                <h2 class="h4 card-title">VP-001 · Vidéoprojecteur</h2>
                <p class="card-text"><strong>Référence :</strong> VP-001</p>
                <p class="card-text"><strong>État :</strong> <span class="badge text-bg-success">Disponible</span></p>
                <p class="card-text"><strong>Description :</strong> Un vidéoprojecteur haute définition pour vos présentations.</p>
                <p class="card-text">Salle B12 · acheté en 2023</p>
                <a href="formulaire.html" class="btn btn-primary me-2">Emprunter</a>
                <a href="liste.html" class="btn btn-primary">Retour à la liste</a>
            </div>
        </div>
        <section class="mt-4" aria-labelledby="historique-title">
            <h2 class="h3" id="historique-title">Historique des prêts</h2>
            <ul class="list-group">
                <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
                <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
            </ul>
        </section>
    </main>

    <footer class="border-top mt-5 py-3 text-center">
        <p class="container mb-0 small text-body-secondary">© 2026 ITUniversity</p>
    </footer>
    <script src="theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
