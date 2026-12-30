<?php
    /** @var array $prets */
?>
<main class="container my-4">
    <h1 class="h2 mb-4">Prêts en retard</h1>
    <?php if ($prets === []): ?>
        <p>Aucun prêt en retard.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">Équipement</th>
                        <th scope="col">Emprunteur</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">Retour prévu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prets as $pret): ?>
                        <tr>
                            <td>
                                <a href="<?= e(url('/equipements/' . (int) $pret['equipement_id'])) ?>">
                                    <?= e($pret['reference'] . ' — ' . $pret['designation']) ?>
                                </a>
                            </td>
                            <td><?= e($pret['emprunteur']) ?></td>
                            <td><?= e($pret['email']) ?></td>
                            <td><?= e($pret['date_retour_prevue']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
