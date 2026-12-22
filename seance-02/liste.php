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
        <h2 class="mb-3">Équipements</h2>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>État</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                    <td>VP-001</td>
                    <td>Vidéoprojecteur</td>
                    <td><span class="badge rounded-pill text-bg-success">
                        Disponible
                    </span>
                    </td>
                    <td><a class="btn btn-primary" href="detail.php" role="button">Voir</a>
                    </tr>
                    <tr>
                    <td>VP-002</td>
                    <td>Imprimante</td>
                    <td><span class="badge text-bg-warning">En panne </span> </td>
                    <td><a class="btn btn-primary" href="detail.php" role="button">Voir</a></td>
                    </tr>
                    <tr>
                    <td>VP-003</td>
                    <td>Microphone</td>
                    <td> <span class="badge text-bg-danger">Prêté</span></td>
                    <td><a class="btn btn-primary" href="detail.php" role="button">Voir</a></td>
                    </tr>
                    <!-- à ajouter : 3 autres équipements -->
                </tbody>
            </table>
    </main>

        <footer class="mt-4">
            <p class="text-body-secondary small text-center">© 2026 ITUniversity</p>
        </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
  </script>

</body>
</html>
