<?php
session_start();
include '../monapp/connexion.php';

// Vérifie que le médecin est connecté
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'medecin') {
    header('Location: ../login.php');
    exit;
}

$medecin_id = $_SESSION['user']['id'];

// Mise à jour de la disponibilité
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $disponibilite = trim($_POST['disponibilite']);
    $stmt = $pdo->prepare("UPDATE medecins SET disponibilite = :disp WHERE id = :id");
    $stmt->execute([
        'disp' => $disponibilite,
        'id' => $medecin_id
    ]);
    $message = "Disponibilité mise à jour avec succès.";
}

// Infos médecin
$stmt = $pdo->prepare("SELECT nom, prenom, specialites, disponibilite FROM medecins WHERE id = ?");
$stmt->execute([$medecin_id]);
$medecin = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupération des rendez-vous du médecin
$sql = "SELECT r.date, r.heure, r.statut, p.nom AS patient_nom, p.prenom AS patient_prenom
        FROM rendezvous r
        JOIN patients p ON r.patients_id = p.id
        WHERE r.medecins_id = ?
        ORDER BY r.date DESC, r.heure DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$medecin_id]);
$rdvs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Médecin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card-header {
      background-color: #007bff;
      color: white;
    }
    .navbar-brand {
      font-weight: bold;
    }
  </style>
</head>
<body>

<!-- Barre de navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-4">
  <a class="navbar-brand" href="#">🩺 Médecin</a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav me-auto">
      <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
      <li class="nav-item"><a class="nav-link" href="#dispo">Disponibilité</a></li>
      <li class="nav-item"><a class="nav-link" href="#rdvs">Rendez-vous</a></li>
    </ul>
    <a href="../administrateur/logout.php" class="btn btn-light"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>
</nav>

<div class="container py-4">

  <h1 class="mb-4 text-center text-primary"><i class="fas fa-user-md"></i> Tableau de Bord du Médecin</h1>

  <!-- Profil -->
  <div id="profil" class="card mb-4 shadow-sm">
    <div class="card-header"><i class="fas fa-user"></i> Profil</div>
    <div class="card-body">
      <p><strong>Nom :</strong> <?= htmlspecialchars($medecin['prenom']) . ' ' . htmlspecialchars($medecin['nom']) ?></p>
      <p><strong>Spécialité :</strong> <?= htmlspecialchars($medecin['specialites']) ?></p>
    </div>
  </div>

  <!-- Disponibilité -->
  <div id="dispo" class="card mb-4 shadow-sm">
    <div class="card-header"><i class="fas fa-calendar-alt"></i> Ma Disponibilité</div>
    <div class="card-body">
      <?php if (isset($message)): ?>
        <div class="alert alert-success"><?= $message ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label for="disponibilite" class="form-label">Disponibilité (ex : Lundi à Vendredi 8h-15h)</label>
          <textarea name="disponibilite" id="disponibilite" class="form-control" rows="3" required><?= htmlspecialchars($medecin['disponibilite']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
      </form>
    </div>
  </div>

  <!-- Liste des rendez-vous -->
  <div id="rdvs" class="card shadow-sm">
    <div class="card-header"><i class="fas fa-calendar-check"></i> Mes Rendez-vous</div>
    <div class="card-body">
      <?php if (count($rdvs) === 0): ?>
        <p>Aucun rendez-vous pour le moment.</p>
      <?php else: ?>
        <table class="table table-striped">
          <thead class="table-primary">
            <tr>
              <th>Patient</th>
              <th>Date</th>
              <th>Heure</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rdvs as $rdv): ?>
              <tr>
                <td><?= htmlspecialchars($rdv['patient_nom']) . ' ' . htmlspecialchars($rdv['patient_prenom']) ?></td>
                <td><?= htmlspecialchars($rdv['date']) ?></td>
                <td><?= htmlspecialchars($rdv['heure']) ?></td>
                <td><?= htmlspecialchars($rdv['statut']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>

</div>
</body>
</html>
