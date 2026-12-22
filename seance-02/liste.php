<?php
session_start();
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $q = $_GET['q'];
    $equipements_stmt = $pdo->prepare("SELECT * FROM equipements WHERE  designation LIKE :q ORDER BY reference");
    $equipements_stmt->execute(['q' => "%$q%"]);
    $equipements = $equipements_stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<?php include 'inc/header.php'; ?>

<body>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>
    <?php include 'inc/navbar.php'; ?>
    <main class="container my-4">
        <h1 class="h2 mb-4">Équipements</h1>
        <form method="GET" action="liste.php" class="mt-3">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Rechercher par référence ou désignation">
                <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
            </div>
        </form>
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
                            <td colspan="5" class="text-center">Aucun équipement disponible.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($equipements as $eq): ?>
                            <tr>
                                <td><?= htmlspecialchars($eq['id']) ?></td>
                                <td><?= htmlspecialchars($eq['reference']) ?></td>
                                <td><?= htmlspecialchars($eq['designation']) ?></td>
                                <?php if ($eq['etat'] === 'Disponible'): ?>
                                    <td><span class="badge bg-success"><?= htmlspecialchars($eq['etat']) ?></span></td>
                                <?php elseif ($eq['etat'] === 'Prêté'): ?>
                                    <td><span class="badge bg-warning"><?= htmlspecialchars($eq['etat']) ?></span></td>
                                <?php elseif ($eq['etat'] === 'En panne'): ?>
                                    <td><span class="badge bg-danger"><?= htmlspecialchars($eq['etat']) ?></span></td>
                                <?php else: ?>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($eq['etat']) ?></span></td>
                                <?php endif; ?>
                                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= htmlspecialchars((int) $eq['id']) ?>">Voir</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <?php include 'inc/footer.php'; ?>
    <script src="theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>