<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/inc/db.php';

$id = null;
if (isset($argv[1])) {
    $id = filter_var($argv[1], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        fwrite(STDERR, "L’identifiant du prêt doit être un entier positif.\n");
        exit(2);
    }
}

if (!is_file(DB_FILE)) {
    fwrite(STDERR, "La base SQLite des prêts est introuvable.\n");
    exit(2);
}

$pdo = connecter();
$sql = 'SELECT id, emprunteur, equipement_id, date_sortie FROM prets';

if ($id === null) {
    $requete = $pdo->query($sql . ' ORDER BY id DESC LIMIT 1');
} else {
    $requete = $pdo->prepare($sql . ' WHERE id = ?');
    $requete->execute([$id]);
}

$pret = $requete->fetch();
if ($pret === false) {
    echo $id === null ? "Aucun prêt enregistré.\n" : "Aucun prêt enregistré avec l’identifiant $id.\n";
    exit(1);
}

printf(
    "%s n° %d\nEmprunteur : %s\nÉquipement n° %d\nDate de sortie : %s\n",
    $id === null ? 'Dernier prêt enregistré' : 'Prêt trouvé',
    $pret['id'],
    $pret['emprunteur'],
    $pret['equipement_id'],
    $pret['date_sortie']
);
