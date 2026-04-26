<?php
session_start();
include '../monapp/connexion.php';

// Autoriser patient OU secrétaire
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['patient', 'secretaire'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    die("ID du rendez-vous manquant.");
}

$rdv_id = intval($_GET['id']);

// Récupérer le rendez-vous
$sql = "SELECT * FROM rendezvous WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $rdv_id]);
$rdv = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rdv) {
    die("Rendez-vous non trouvé.");
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouvelle_date = $_POST['date'] ?? null;
    $nouvelle_heure = $_POST['heure'] ?? null;

    if (!$nouvelle_date || !$nouvelle_heure) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        // Si secrétaire modifie, on met le statut à 'confirmé' (validation par la secrétaire)
        $statut = ($_SESSION['role'] === 'secretaire') ? 'confirmé' : $rdv['statut'];

        $updateSql = "UPDATE rendezvous SET date = :date, heure = :heure, statut = :statut WHERE id = :id";
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute([
            'date' => $nouvelle_date,
            'heure' => $nouvelle_heure,
            'statut' => $statut,
            'id' => $rdv_id
        ]);

        // Rediriger vers l'historique ou dashboard selon le rôle
        if ($_SESSION['role'] === 'patient') {
            header('Location: historique.php?modifie=1');
        } else {
            header('Location: ../secretaires/dashboard.php?modifie=1');
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier le Rendez-vous</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>




<body class="container py-5">

<h2>Modifier le Rendez-vous</h2>

<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
  <div class="mb-3">
    <label for="date" class="form-label">Nouvelle Date :</label>
    <input type="date" name="date" id="date" class="form-control" value="<?= htmlspecialchars($rdv['date']) ?>" required>
  </div>
  <div class="mb-3">
    <label for="heure" class="form-label">Nouvelle Heure :</label>
    <input type="time" name="heure" id="heure" class="form-control" value="<?= htmlspecialchars($rdv['heure']) ?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Enregistrer</button>
  <?php if ($_SESSION['role'] === 'patient'): ?>
    <a href="historique.php" class="btn btn-secondary">Annuler</a>
  <?php else: ?>
    <a href="dashboard_secretaire.php" class="btn btn-secondary">Annuler</a>
  <?php endif; ?>
</form>

</body>
</html>
