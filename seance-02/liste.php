<?php
session_start();
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$colonnesTri = [
    'id' => 'id',
    'reference' => 'reference',
    'designation' => 'designation',
    'etat' => 'etat',
];
$triDemande = $_GET['tri'] ?? '';
$tri = is_string($triDemande) && isset($colonnesTri[$triDemande]) ? $triDemande : 'reference';
$sensDemande = $_GET['sens'] ?? '';
$sens = is_string($sensDemande) && strtoupper($sensDemande) === 'DESC' ? 'DESC' : 'ASC';
$qDemande = $_GET['q'] ?? '';
$q = is_string($qDemande) ? trim($qDemande) : '';
$conditions = [];
$parametresRecherche = [];

if ($q !== '') {
    $conditions[] = '(reference LIKE :reference OR designation LIKE :designation OR etat LIKE :etat)';
    $motif = '%' . $q . '%';
    $parametresRecherche = [
        ':reference' => $motif,
        ':designation' => $motif,
        ':etat' => $motif,
    ];
}

$where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
$totalStmt = $pdo->prepare('SELECT COUNT(*) FROM equipements' . $where);
foreach ($parametresRecherche as $parametre => $valeur) {
    $totalStmt->bindValue($parametre, $valeur, PDO::PARAM_STR);
}
$totalStmt->execute();
$totalEquipements = (int) $totalStmt->fetchColumn();

$parPage = 10;
$totalPages = max(1, (int) ceil($totalEquipements / $parPage));
$pageDemandee = $_GET['page'] ?? 1;
$page = max(1, is_scalar($pageDemandee) ? (int) $pageDemandee : 1);
$page = min($page, $totalPages);
$decalage = ($page - 1) * $parPage;

$equipementsStmt = $pdo->prepare(
    'SELECT * FROM equipements' . $where .
    ' ORDER BY ' . $colonnesTri[$tri] . ' ' . $sens .
    ' LIMIT :limite OFFSET :decalage'
);
foreach ($parametresRecherche as $parametre => $valeur) {
    $equipementsStmt->bindValue($parametre, $valeur, PDO::PARAM_STR);
}
$equipementsStmt->bindValue(':limite', $parPage, PDO::PARAM_INT);
$equipementsStmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
$equipementsStmt->execute();
$equipements = $equipementsStmt->fetchAll();

$parametresUrl = ['tri' => $tri, 'sens' => strtolower($sens)];
if ($q !== '') {
    $parametresUrl['q'] = $q;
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
                <input type="search" name="q" class="form-control" value="<?= e($q) ?>" placeholder="Rechercher par référence, désignation ou état">
                <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <?php foreach (['id' => 'Id', 'reference' => 'Référence', 'designation' => 'Désignation', 'etat' => 'État'] as $colonne => $libelle): ?>
                            <?php
                            $prochainSens = $tri === $colonne && $sens === 'ASC' ? 'desc' : 'asc';
                            $urlTri = 'liste.php?' . http_build_query(array_merge($parametresUrl, [
                                'tri' => $colonne,
                                'sens' => $prochainSens,
                                'page' => 1,
                            ]));
                            $ariaSort = $tri === $colonne
                                ? ($sens === 'ASC' ? 'ascending' : 'descending')
                                : 'none';
                            ?>
                            <th scope="col" aria-sort="<?= e($ariaSort) ?>">
                                <a class="link-body-emphasis text-decoration-none" href="<?= e($urlTri) ?>">
                                    <?= e($libelle) ?>
                                    <?php if ($tri === $colonne): ?>
                                        <span aria-hidden="true"><?= $sens === 'ASC' ? '↑' : '↓' ?></span>
                                    <?php endif; ?>
                                </a>
                            </th>
                        <?php endforeach; ?>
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
        <?php if ($totalEquipements > $parPage): ?>
            <nav aria-label="Pagination des équipements">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <?php if ($page <= 1): ?>
                            <span class="page-link">Précédent</span>
                        <?php else: ?>
                            <?php $urlPrecedente = 'liste.php?' . http_build_query(array_merge($parametresUrl, ['page' => $page - 1])); ?>
                            <a class="page-link" href="<?= e($urlPrecedente) ?>">Précédent</a>
                        <?php endif; ?>
                    </li>
                    <li class="page-item disabled" aria-current="page">
                        <span class="page-link">Page <?= $page ?> sur <?= $totalPages ?></span>
                    </li>
                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                        <?php if ($page >= $totalPages): ?>
                            <span class="page-link">Suivant</span>
                        <?php else: ?>
                            <?php $urlSuivante = 'liste.php?' . http_build_query(array_merge($parametresUrl, ['page' => $page + 1])); ?>
                            <a class="page-link" href="<?= e($urlSuivante) ?>">Suivant</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </main>

    <?php include 'inc/footer.php'; ?>
    <script src="js/theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>