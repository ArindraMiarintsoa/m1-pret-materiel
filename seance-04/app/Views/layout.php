<?php $chemin = chemin_courant(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
    <body>
        <header>
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
                    <button class="navbar-toggler" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#Menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="Menu">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link <?= ($chemin === '/equipements' || str_starts_with($chemin, '/equipements/')) ? 'active' : '' ?>"
                                    href="<?= e(url('/equipements')) ?>">Équipements
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>"
                                    href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $chemin === '/prets/retards' ? 'active' : '' ?>"
                                    href="<?= e(url('/prets/retards')) ?>">Retards
                                </a>
                            </li>

                        </ul>
                    </div>
                </div>
            </nav>
        </header>

<?= $contenu ?>
<?php if (isset($_SESSION['message'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success" role="alert">
            <?= e($_SESSION['message']) ?>
        </div>
    </div>

    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<footer class="mt-4">
            <p class="text-body-secondary small text-center">© 2026 ITUniversity</p>
        </footer>
          <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
  </script>
</body>
</html>