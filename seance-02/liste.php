<?php
session_start();
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="liste.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Basculer la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="liste.php" aria-current="page">Équipements</a>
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
        <h1 class="h2 mb-4">Équipements</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Référence</th>
                        <th scope="col">Désignation</th>
                        <th scope="col">État</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($equipements)): ?>
                    <tr>
                        <td colspan="4" class="text-center">Aucun équipement disponible.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= ($eq['id']) ?></td>
                            <td><?= ($eq['reference']) ?></td>
                            <td><?= ($eq['designation']) ?></td>
                            <?php if ($eq['etat'] === 'Disponible'): ?>
                                <td><span class="badge bg-success"><?= ($eq['etat']) ?></span></td>
                            <?php elseif ($eq['etat'] === 'Prêté'): ?>
                                <td><span class="badge bg-warning"><?= ($eq['etat']) ?></span></td>
                            <?php elseif ($eq['etat'] === 'En panne'): ?>
                                <td><span class="badge bg-danger"><?= ($eq['etat']) ?></span></td>
                            <?php else: ?>
                                <td><span class="badge bg-secondary"><?= ($eq['etat']) ?></span></td>
                            <?php endif; ?>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="border-top mt-5 py-3 text-center">
        <p class="container mb-0 small text-body-secondary">© 2026 ITUniversity</p>
    </footer>
    <script src="theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>