<?php
    /**  @var array $equipements */
    /**  @var string $recherche */
    /**  @var string $tri */
    /**  @var string $sens */
    /**  @var int $page */
    /**  @var int $pages */
    /**  @var int $total */
    /**  @var string $etat */
?>
<main class="container my-4">
    <h1 class="h2 mb-4">Équipements</h1>
    <form method="get" action="<?= e(url('/equipements')) ?>" class="mb-3">
        <div class="row g-2">
            <div class="col-12 col-md-8">
                <label class="visually-hidden" for="recherche-equipement">Rechercher un équipement</label>
                <input class="form-control" id="recherche-equipement" type="search" name="q" value="<?= e($recherche) ?>"
                    placeholder="Référence, désignation ou état">
            </div>
            <div class="col-12 col-md-3">
                <label class="visually-hidden" for="filtre-etat">Filtrer par état</label>
                <select class="form-select" id="filtre-etat" name="etat">
                    <option value="">Tous les états</option>
                    <?php foreach (['Disponible', 'Prêté', 'En panne'] as $etatOption): ?>
                        <option value="<?= e($etatOption) ?>" <?= $etat === $etatOption ? 'selected' : '' ?>>
                            <?= e($etatOption) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-1 d-grid">
                <button class="btn btn-outline-secondary" type="submit">OK</button>
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <?php foreach (['reference' => 'Référence', 'designation' => 'Désignation', 'etat' => 'État'] as $colonne => $libelle): ?>
                        <?php
                        $prochainSens = $tri === $colonne && $sens === 'ASC' ? 'desc' : 'asc';
                        $ariaSort = $tri === $colonne
                            ? ($sens === 'ASC' ? 'ascending' : 'descending')
                            : 'none';
                        ?>
                        <th scope="col" aria-sort="<?= e($ariaSort) ?>">
                            <a class="link-body-emphasis text-decoration-none"
                                href="<?= e(url('/equipements', ['tri' => $colonne, 'sens' => $prochainSens, 'q' => $recherche, 'etat' => $etat])) ?>">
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
                <?php if ($equipements === []): ?>
                    <tr><td colspan="4" class="text-center">Aucun équipement trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($equipements as $equipement): ?>
                        <tr>
                            <td><?= e($equipement['reference']) ?></td>
                            <td><?= e($equipement['designation']) ?></td>
                            <td>
                                <span class="badge text-bg-<?= e(classe_etat($equipement['etat'])) ?>">
                                    <?= e($equipement['etat']) ?>
                                </span>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-outline-primary"
                                    href="<?= e(url('/equipements/' . (int) $equipement['id'])) ?>">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pages > 1): ?>
        <nav aria-label="Pagination des équipements">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <?php if ($page <= 1): ?>
                        <span class="page-link">Précédent</span>
                    <?php else: ?>
                        <a class="page-link" href="<?= e(url('/equipements', [
                            'tri' => $tri,
                            'sens' => strtolower($sens),
                            'q' => $recherche,
                            'etat' => $etat,
                            'page' => $page - 1,
                        ])) ?>">Précédent</a>
                    <?php endif; ?>
                </li>
                <li class="page-item disabled" aria-current="page">
                    <span class="page-link">Page <?= $page ?> sur <?= $pages ?></span>
                </li>
                <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
                    <?php if ($page >= $pages): ?>
                        <span class="page-link">Suivant</span>
                    <?php else: ?>
                        <a class="page-link" href="<?= e(url('/equipements', [
                            'tri' => $tri,
                            'sens' => strtolower($sens),
                            'q' => $recherche,
                            'etat' => $etat,
                            'page' => $page + 1,
                        ])) ?>">Suivant</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
    <p class="small text-body-secondary"><?= $total ?> équipement<?= $total === 1 ? '' : 's' ?> au total</p>
</main>
