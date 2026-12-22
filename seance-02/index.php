<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$comptageParEtat = $pdo->query(
    'SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat ORDER BY etat'
)->fetchAll();
$etats = [
    'Disponible' => 0,
    'Prêté' => 0,
    'En panne' => 0,
];

foreach ($comptageParEtat as $comptage) {
    if (array_key_exists($comptage['etat'], $etats)) {
        $etats[$comptage['etat']] = (int) $comptage['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<?php include 'inc/header.php'; ?>

<body>
    <?php include 'inc/navbar.php'; ?>
    <main class="container my-4">
        <h1 class="h2 mb-4">Tableau de bord</h1>
        <div class="row g-3">
            <?php foreach ($etats as $etat => $nombre): ?>
                <?php
                $couleur = match ($etat) {
                    'Disponible' => 'success',
                    'Prêté' => 'warning',
                    'En panne' => 'danger',
                };
                ?>
                <div class="col-12 col-md-4">
                    <section class="card h-100" aria-label="<?= e($etat) ?>">
                        <div class="card-body">
                            <h2 class="h5 card-title">
                                <span class="badge text-bg-<?= e($couleur) ?>"><?= e($etat) ?></span>
                            </h2>
                            <p class="display-6 mb-0"><?= $nombre ?></p>
                            <p class="text-body-secondary mb-0">équipement<?= $nombre === 1 ? '' : 's' ?></p>
                        </div>
                    </section>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-4"><a class="btn btn-primary" href="liste.php">Voir les équipements</a></p>
    </main>

    <?php include 'inc/footer.php'; ?>
    <script src="js/theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
