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
      <h1>Prêt de matériel</h1>
      <nav class="nav nav-tabs">
        <a class="nav-link" href="index.html">Accueil</a>
        <a class="nav-link" href="liste.html">Équipements</a>
        <a class="nav-link active" aria-current="page" href="formulaire.html"
          >Nouveau prêt</a
        >
        <button
          class="nav-link d-md-none"
          data-bs-toggle="collapse"
          data-bs-target="#menu-pret"
          href="#"
          role="button"
          aria-expanded="true"
        >
          Menu
        </button>
        <div class="menu collapse d-md-none" id="menu-pret">
          <a class="menu-item" href="index.html">Accueil</a>
          <a class="menu-item" href="liste.html">Équipements</a>
          <a class="menu-item active" href="formulaire.html">Nouveau prêt</a>
        </div>
      </nav>

      <h2>Nouveau prêt</h2>
      <form action="#" method="post">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input
          class="form-control"
          type="text"
          id="emprunteur"
          name="emprunteur"
          required
        />

        <label class="form-label" for="email">E-mail</label>
        <input
          class="form-control"
          type="email"
          id="email"
          name="email"
          required
        />

        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
          <option value="VP-001">Vidéoprojecteur</option>
          <option value="VP-002">Cable HDMI to HDMI</option>
          <option value="VP-003">Cable VGA to VGA</option>
          <option value="VP-004">Commande projecteur</option>
        </select>

        <div class="row">
          <div class="col-12 col-md-6">
            <label class="form-label" for="date_sortie">Date de sortie</label>
            <input
              class="form-control"
              type="date"
              id="date_sortie"
              name="date_sortie"
              required
            />
          </div>

          <div class="col-12 col-md-6">
            <label class="form-label" for="date_retour">Retour prévu</label>
            <input
              class="form-control"
              type="date"
              id="date_retour"
              name="date_retour"
              required
            />
          </div>
        </div>

        <label class="form-label" for="remarques">Remarques</label>
        <textarea
          class="form-control"
          id="remarques"
          name="remarques"
          rows="3"
        ></textarea>

        <button class="btn btn-primary w-100" type="submit">
          Enregistrer le prêt
        </button>
      </form>
    </main>

    <footer class="mt-4 text-center text-body-secondary small">
      <p>© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
