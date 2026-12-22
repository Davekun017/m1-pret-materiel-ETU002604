<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Équipements | Prêt de matériel</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link href="css/style.css" rel="stylesheet" />
  </head>
  <body>
    <main class="container">
      <div>
        <h1>Prêt de matériel</h1>
        <nav class="nav nav-tabs">
          <a class="nav-link" href="index.html">Accueil</a>
          <a class="nav-link active" aria-current="page" href="liste.html"
            >Équipements</a
          >
          <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
          <button
            class="nav-link d-md-none"
            data-bs-toggle="collapse"
            data-bs-target="#menu-pret"
            href="#"
            role="button"
            aria-expanded="false"
          >
            Menu
          </button>
          <div class="menu collapse d-md-none" id="menu-pret">
            <a class="menu-item" href="index.html">Accueil</a>
            <a class="menu-item active" href="liste.html">Équipements</a>
            <a class="menu-item" href="formulaire.html">Nouveau prêt</a>
          </div>
        </nav>
      </div>

      <div>
        <h2>Équipements</h2>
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
            <?php foreach ($equipements as $eq): ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><?= e($eq['etat']) ?></td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>

        </table>
      </div>
    </main>

    <footer class="mt-4 text-center text-body-secondary small">
      <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
