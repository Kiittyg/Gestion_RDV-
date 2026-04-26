<?php
include '../monapp/connexion.php';

$id = intval($_GET['id'] ?? 0);

// Récupérer le patient
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    echo "Patient introuvable.";
    exit;
}

// Mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);

    $update = $pdo->prepare("UPDATE patients SET nom = ?, prenom = ?, email = ?, telephone = ? WHERE id = ?");
    $update->execute([$nom, $prenom, $email, $telephone, $id]);

    header('Location: dashboard.php'); // Redirige après modification
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Patient</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h2>Modifier Patient</h2>

  <form method="POST">
    <div class="mb-3">
      <label>Nom :</label>
      <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($patient['nom']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Prénom :</label>
      <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($patient['prenom']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Email :</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($patient['email']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Téléphone :</label>
      <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($patient['telephone']) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
  </form>
</body>
</html>
