<?php
session_start();
include '../monapp/connexion.php';

// Vérification que secrétaire est connecté
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'secretaire') {
    header('Location: login.php');
    exit;
}

$secretaire_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT structuresanitaires_id FROM secretaires WHERE id = ?");
$stmt->execute([$secretaire_id]);
$structure = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$structure) {
    die("Structure introuvable pour cette secrétaire.");
}
$structure_id = $structure['structuresanitaires_id'];

$stmt = $pdo->prepare("SELECT id, nom, prenom, specialites, disponibilite FROM medecins WHERE structuresanitaires_id = ?");
$stmt->execute([$structure_id]);
$medecins = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT r.id AS rdv_id, r.date, r.heure, r.statut,
               p.id AS patient_id, p.nom AS patient_nom, p.prenom AS patient_prenom,
               m.id AS medecin_id, m.nom AS medecin_nom, m.prenom AS medecin_prenom
        FROM rendezvous r
        JOIN patients p ON r.patients_id = p.id
        JOIN medecins m ON r.medecins_id = m.id
        WHERE m.structuresanitaires_id = ?
        ORDER BY r.date DESC, r.heure DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$structure_id]);
$rdvs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Secrétaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body, html {
      height: 100%;
      margin: 0;
    }
    .sidebar {
      height: 100vh;
      width: 220px;
      position: fixed;
      top: 0;
      left: 0;
      background-color: #335cd6;
      color: white;
      padding-top: 1.5rem;
    }
    .sidebar a {
      display: block;
      color: white;
      padding: 12px 20px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #2244aa;
      text-decoration: none;
    }
    main {
      margin-left: 220px;
      padding: 2rem;
      background: #f0f4ff;
      min-height: 100vh;
    }
    .header {
      padding: 0 20px;
      background-color: #335cd6;
      height: 60px;
      color: white;
      display: flex;
      align-items: center;
      justify-content: flex-end;
      position: fixed;
      top: 0;
      left: 220px;
      right: 0;
      z-index: 1000;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .header form button {
      background: transparent;
      border: none;
      color: white;
      font-weight: 600;
      cursor: pointer;
    }
    .content-section {
      display: none;
    }
    .content-section.active {
      display: block;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3 class="text-center mb-4">Secrétaire</h3>
  <a href="#" class="menu-link active" data-target="medecins"><i class="fa fa-user-doctor me-2"></i>Liste Médecins</a>
  <a href="#" class="menu-link" data-target="rdvs"><i class="fa fa-calendar-check me-2"></i>Rendez-vous à gérer</a>
  <a href="../administrateur/logout.php" class="mt-auto d-block text-center" style="position:absolute; bottom: 20px; width: 100%; color:#ff5555;">
    <i class="fa fa-sign-out-alt me-2"></i>Déconnexion
  </a>
</div>

<div class="header">
  <div>Bienvenue, <?= htmlspecialchars($_SESSION['user']['nom']) ?></div>
</div>

<main style="margin-top: 60px;">
  <section id="medecins" class="content-section active">
    <h1>Liste des Médecins</h1>
    <table class="table table-bordered table-striped">
      <thead class="table-primary">
        <tr>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Spécialités</th>
          <th>Disponibilité</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($medecins as $m): ?>
        <tr>
          <td><?= htmlspecialchars($m['nom']) ?></td>
          <td><?= htmlspecialchars($m['prenom']) ?></td>
          <td><?= htmlspecialchars($m['specialites']) ?></td>
          <td><?= htmlspecialchars($m['disponibilite']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>

  <section id="rdvs" class="content-section">
    <h1>Rendez-vous à gérer</h1>
    <table class="table table-bordered table-hover">
      <thead class="table-info">
        <tr>
          <th>Patient</th>
          <th>Médecin</th>
          <th>Date</th>
          <th>Heure</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rdvs as $rdv): ?>
        <tr>
          <td><?= htmlspecialchars($rdv['patient_nom']) . ' ' . htmlspecialchars($rdv['patient_prenom']) ?></td>
          <td><?= htmlspecialchars($rdv['medecin_nom']) . ' ' . htmlspecialchars($rdv['medecin_prenom']) ?></td>
          <td><?= htmlspecialchars($rdv['date']) ?></td>
          <td><?= htmlspecialchars($rdv['heure']) ?></td>
          <td><?= htmlspecialchars($rdv['statut']) ?></td>
          <td>
            <a href="../rendezvous/modifer_rdv.php?id=<?= $rdv['rdv_id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
            <a href="../rendezvous/annuler_rdv.php?id=<?= $rdv['rdv_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer l\'annulation ?')">Annuler</a>
            <a href="validerrv.php?id=<?= $rdv['rdv_id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Confirmer ce rendez-vous ?')">Valider</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</main>

<script>
  //Naviguer entre différentes sections de contenu sans recharger la page
  // Gestion simple des onglets
  document.querySelectorAll('.menu-link').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();

      //  je Retire active dans sidebar
      document.querySelectorAll('.sidebar a.menu-link').forEach(a => a.classList.remove('active'));
      link.classList.add('active');

      // je Cache toutes les sections
      document.querySelectorAll('.content-section').forEach(section => section.classList.remove('active'));

      // j'ffiche la section ciblée
      const target = link.getAttribute('data-target');
      const section = document.getElementById(target);
      if (section) section.classList.add('active');
    });
  });
</script>

</body>
</html>
