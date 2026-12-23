<?php
require __DIR__ . '/inc/db.php';
session_start();
$equipement_id = $_GET['equipement_id'];
$historique_id = $_GET['historique_id'];
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(!empty($equipement_id) && !empty($historique_id)) {
        $pdo = connecter();
        $update_equipement = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
        $update_equipement->execute(['Disponible', $equipement_id]);

        $date_retour_effective = $_POST['date_retour_effective'] ?? date('Y-m-d');

        $update_pret = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $update_pret->execute([$date_retour_effective, $historique_id]);

        $_SESSION['success_message'] = 'Le retour du prêt a été enregistré avec succès.';
        header('Location: detail.php?id=' . $equipement_id);
        exit();
    } else {
        echo "<div class='alert alert-danger'>Erreur : ID d'équipement ou d'historique manquant.</div>";
    }
}

$pdo = connecter();



?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<?php include 'inc/header.php'; ?>
<body>
    <?php include 'inc/navbar.php'; ?>
    <main class="container my-4">
        <h1 class="h2 mb-4">Nouveau retour de prêt</h1>
        <?php if (!empty($erreurs)) :?>
        <?php foreach ($erreurs as $erreur): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endforeach; ?>
        <?php endif; ?>
        <form action="#" method="post">
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="date_retour_effective">Date de retour effective</label>
                    <input class="form-control" type="date" id="date_retour_effective" name="date_retour_effective" value="<?php if(!empty($date_retour_effective)) { echo ($date_retour_effective); } else { echo ''; } ?>" >
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Enregistrer le retour de prêt</button>
        </form>
    </main>

    <?php include 'inc/footer.php'; ?>
    <script src="js/theme.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
