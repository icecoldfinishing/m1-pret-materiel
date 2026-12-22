<?php
session_start();
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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

    <?php include 'inc/footer.php'; ?>
    <script src="theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>