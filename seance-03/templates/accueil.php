<?php
    /**  @var array $etats */
    /**  @var array $nombre */
?>
<main class="container my-4">
    <h1 class="h2 mb-4">Tableau de bord</h1>
    <div class="row g-3">
        <?php foreach ($etats as $etat => $nombre): ?>
            <div class="col-12 col-md-4">
                <section class="card h-100" aria-label="<?= e($etat) ?>">
                    <div class="card-body">
                        <h2 class="h5 card-title">
                            <span class="badge text-bg-<?= e(classe_etat($etat)) ?>"><?= e($etat) ?></span>
                        </h2>
                        <p class="display-6 mb-0"><?= $nombre ?></p>
                        <p class="text-body-secondary mb-0">équipement<?= $nombre === 1 ? '' : 's' ?></p>
                    </div>
                </section>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="mt-4"><a class="btn btn-primary" href="<?= e(url('/equipements')) ?>">Voir les équipements</a></p>
</main>
