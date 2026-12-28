<?php
    /**  @var array $equipement */
    /**  @var array $prets */
?>
<main class="container my-4">
    <p class="mb-3"><a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a></p>
    <section class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h1 class="h2 card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                <span class="badge text-bg-<?= e(classe_etat($equipement['etat'])) ?>">
                    <?= e($equipement['etat']) ?>
                </span>
            </div>
            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a class="btn btn-primary mt-2"
                    href="<?= e(url('/prets/nouveau', ['equipement' => (int) $equipement['id']])) ?>">Emprunter</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="mt-4" aria-labelledby="historique-title">
        <h2 class="h3" id="historique-title">Historique des prêts</h2>
        <?php if ($prets === []): ?>
            <p>Aucun prêt enregistré pour cet équipement.</p>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($prets as $pret): ?>
                    <li class="list-group-item">
                        <p class="mb-1">
                            <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?>
                            → <?= e($pret['date_retour_prevue']) ?>
                        </p>
                        <p class="mb-1">
                            Retour effectif :
                            <?= $pret['date_retour_effective'] === null ? 'En cours' : e($pret['date_retour_effective']) ?>
                        </p>
                        <p class="mb-2"><?= nl2br(e($pret['remarques'] ?? 'Aucune remarque')) ?></p>
                        <?php if ($pret['date_retour_effective'] === null): ?>
                            <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>">
                                <button class="btn btn-outline-primary btn-sm" type="submit">Enregistrer le retour</button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</main>
