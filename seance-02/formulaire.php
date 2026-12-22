<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreur = null;

function validerDate(string $date): bool
{
    $parties = explode('-', $date);
    if (count($parties) !== 3) {
        return false;
    }

    [$annee, $mois, $jour] = $parties;
    if (strlen($annee) !== 4 || strlen($mois) !== 2 || strlen($jour) !== 2) {
        return false;
    }
    if (!ctype_digit($annee . $mois . $jour)) {
        return false;
    }

    return checkdate((int) $mois, (int) $jour, (int) $annee);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = $_POST['emprunteur'] ?? null;
    $email = $_POST['email'] ?? null;
    $equipement = $_POST['equipement'] ?? null;
    $dateSortie = $_POST['date_sortie'] ?? null;
    $dateRetour = $_POST['date_retour'] ?? null;
    $remarques = $_POST['remarques'] ?? '';
    $equipementId = filter_var($equipement, FILTER_VALIDATE_INT);

    if (!isset($emprunteur, $email, $equipement, $dateSortie, $dateRetour)) {
        $erreur = 'Il manque un champ obligatoire dans le formulaire.';
    } elseif (!is_string($emprunteur) || trim($emprunteur) === '') {
        $erreur = 'Le nom de l\'emprunteur est invalide ou absent.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Veuillez saisir une adresse e-mail valide.';
    } elseif ($dateSortie === '' || $dateRetour === '') {
        $erreur = 'Les deux dates sont obligatoires.';
    } elseif (!is_string($dateSortie) || !is_string($dateRetour) || !validerDate($dateSortie) || !validerDate($dateRetour)) {
        $erreur = 'Veuillez saisir deux dates valides.';
    } elseif ($dateRetour < $dateSortie) {
        $erreur = 'La date de retour prévue doit être le jour de la sortie ou après.';
    } elseif ($equipementId === false) {
        $erreur = 'Veuillez sélectionner un équipement.';
    } elseif (!is_string($remarques)) {
        $erreur = 'Veuillez saisir des remarques valides.';
    } else {
        try {
            $pdo->beginTransaction();
            $requete = $pdo->prepare(
                'UPDATE equipements SET etat = ? WHERE id = ? AND etat = ?'
            );
            $requete->execute(['Prêté', $equipementId, 'Disponible']);

            if ($requete->rowCount() !== 1) {
                $pdo->rollBack();
                $erreur = 'L\'équipement sélectionné n\'est pas disponible.';
            } else {
                $requete = $pdo->prepare(
                    'INSERT INTO prets
                        (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques)
                      VALUES (?, ?, ?, ?, ?, ?)'
                );
                $requete->execute([$emprunteur, $email, $equipementId, $dateSortie, $dateRetour, $remarques]);

                $pdo->commit();
                header('Location: liste.php', true, 303);
                exit;
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($exception->getMessage());
            $erreur = 'Echec de l\'enregistrement de prêt.';
        }
    }
}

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
      <?php if ($erreur !== null): ?>
        <p class="alert alert-danger" role="alert"><?= e($erreur) ?></p>
      <?php endif; ?>
      <form action="formulaire.php" method="post">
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
          <?php foreach ($equipements as $eq): ?>
          <option value="<?= (int) $eq['id'] ?>"><?= e($eq['designation']) ?></option>
          <?php endforeach; ?>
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
