<?php
    /**  @var array $equipements */
    /**  @var string $recherche */
    /**  @var string $tri */
    /**  @var string $sens */
    /**  @var int $page */
    /**  @var int $pages */
    /**  @var int $total */
?>
<main class="container my-4">
    <h1 class="h2 mb-4">Équipements</h1>
    <form method="get" action="<?= e(url('/equipements')) ?>" class="mb-3">
        <div class="input-group">
            <input class="form-control" type="search" name="q" value="<?= e($recherche) ?>"
                placeholder="Rechercher par référence, désignation ou état">
            <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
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
                                href="<?= e(url('/equipements', ['tri' => $colonne, 'sens' => $prochainSens, 'q' => $recherche])) ?>">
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
                            'page' => $page + 1,
                        ])) ?>">Suivant</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
    <p class="small text-body-secondary"><?= $total ?> équipement<?= $total === 1 ? '' : 's' ?> au total</p>
</main>
