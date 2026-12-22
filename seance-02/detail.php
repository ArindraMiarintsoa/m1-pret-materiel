<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
</head>
<body>
    <header>
       <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Prêt de matériel</a>
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#monMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="monMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav> 
    </header>
    <main class="container my-4">
        <a class="btn" href="liste.php">← Retour a la liste</a>
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">VP-001 · Vidéoprojecteur</h5>
                    <span class="badge rounded-pill text-bg-success">
                        Disponible
                    </span>
                </div>
                <p>Salle B12 · acheté en 2023</p>
                <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
            </div>
        </div>
        <div class="mt-3">
            <h3>Historique des prêts</h3>
            <ul>
                <li>Rakoto · 12/11 → 14/11</li>
                <li>Rasoa · 03/11 → 05/11</li>
            </ul>
        </div>
    </main>
    <footer class="mt-4">
            <p class="text-body-secondary small text-center">© 2026 ITUniversity</p>
        </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
  </script>
</body>
</html>