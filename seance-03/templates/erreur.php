<main class="container my-4">
    <h2>Erreur <?= (int) $code ?></h2>
    <p><?= e($message) ?></p>
    <a href="<?= e(url('/')) ?>" class="btn btn-primary">Retour à l'accueil</a>
</main>