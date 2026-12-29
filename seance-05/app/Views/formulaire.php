<?php
    /**  @var array $equipements */
    /**  @var array $valeurs */
    /**  @var array $erreurs */
    //Après un prêt enregistré ou un retour, afficher un message (« Prêt enregistré ») une seule fois, grâce à la session PHP
?>
<main class="container my-4">
    <h1 class="h2 mb-4">Nouveau prêt</h1>
    <?php if ($erreurs !== []): ?>
        <div class="alert alert-danger" role="alert">
            <p>Le formulaire contient des erreurs :</p>
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/prets/nouveau')) ?>">
        <div class="mb-3">
            <label class="form-label" for="emprunteur">Nom de l’emprunteur</label>
            <input class="form-control" type="text" id="emprunteur" name="emprunteur"
                value="<?= e($valeurs['emprunteur']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email"
                value="<?= e($valeurs['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="equipement">Équipement disponible</label>
            <select class="form-select" id="equipement" name="equipement" required>
                <option value="">Choisir un équipement</option>
                <?php foreach ($equipements as $equipement): ?>
                    <option value="<?= (int) $equipement['id'] ?>"
                        <?= (string) $equipement['id'] === $valeurs['equipement'] ? 'selected' : '' ?>>
                        <?= e($equipement['reference'] . ' — ' . $equipement['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-6">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie"
                    value="<?= e($valeurs['date_sortie']) ?>" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="date_retour_prevue">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour_prevue" name="date_retour_prevue"
                    value="<?= e($valeurs['date_retour_prevue']) ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
        </div>
        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </form>
</main>
