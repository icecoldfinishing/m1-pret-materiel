<?php
    /**  @var int $code */
    /**  @var string $message */
?>
<main class="container my-4">
    <h1 class="h2">Erreur <?= (int) $code ?></h1>
    <p class="lead"><?= e($message) ?></p>
    <a class="btn btn-primary" href="<?= e(url('/')) ?>">Retour à l’accueil</a>
</main>
