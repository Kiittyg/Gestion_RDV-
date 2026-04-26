

<?php
session_start();
// Vérification admin connecté
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}
include '../monapp/connexion.php';

// Compter les demandes en attente (exemples)
$nbDemandesMedecins = $pdo->query("SELECT COUNT(*) FROM demandes_medecins")->fetchColumn();
$nbDemandesSecretaires = $pdo->query("SELECT COUNT(*) FROM demandes_secretaires")->fetchColumn();
$nbDemandesStructures = $pdo->query("SELECT COUNT(*) FROM demandes_structure WHERE statut='en_attente'")->fetchColumn();
$demandesMed = $pdo->query("SELECT * FROM demandes_medecins ORDER BY datedemande DESC")->fetchAll(PDO::FETCH_ASSOC);
$demandesSec = $pdo->query("SELECT * FROM demandes_secretaires ORDER BY datedemande DESC")->fetchAll(PDO::FETCH_ASSOC);
// Récupérer liste patients (exemple)
$patients = $pdo->query("SELECT id, nom, prenom, email, telephone FROM patients ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Admin - Gestion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    .sidebar {
      height: 100vh;
      width: 240px;
      position: fixed;
      background-color: #335cd6;
      color: white;
      padding-top: 1rem;
      overflow-y: auto;
    }
    .sidebar a {
      color: white;
      padding: 12px 20px;
      display: block;
      text-decoration: none;
      font-weight: 600;
      cursor: pointer;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #2244aa;
      text-decoration: none;
    }
    main {
      margin-left: 240px;
      padding: 2rem;
      flex-grow: 1;
      background: #f0f4ff;
      min-height: 100vh;
    }
    .header {
      height: 60px;
      background-color: #335cd6;
      color: white;
      display: flex;
      align-items: center;
      justify-content: flex-end;
      padding: 0 20px;
      position: fixed;
      top: 0;
      left: 240px;
      right: 0;
      z-index: 1000;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }
    .header button {
      border: none;
      background: transparent;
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
    .badge-demandes {
      background-color: #ff5555;
      font-weight: 700;
      font-size: 0.75rem;
      padding: 2px 8px;
      border-radius: 12px;
      margin-left: 8px;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3 class="text-center mb-4">Admin Panel</h3>
  <a href="#" class="menu-link active" data-target="resume">Résumé
    <span class="badge-demandes"><?= $nbDemandesMedecins + $nbDemandesSecretaires + $nbDemandesStructures ?></span>
  </a>
  <a href="#" class="menu-link" data-target="demandesMedecins">Demandes Médecins
    <?php if ($nbDemandesMedecins > 0): ?>
      <span class="badge-demandes"><?= $nbDemandesMedecins ?></span>
    <?php endif; ?>
  </a>
  <a href="#" class="menu-link" data-target="demandesSecretaires">Demandes Secrétaires
    <?php if ($nbDemandesSecretaires > 0): ?>
      <span class="badge-demandes"><?= $nbDemandesSecretaires ?></span>
    <?php endif; ?>
  </a>
  <a href="#" class="menu-link" data-target="demandesStructures">Demandes Structures
    <?php if ($nbDemandesStructures > 0): ?>
      <span class="badge-demandes"><?= $nbDemandesStructures ?></span>
    <?php endif; ?>
  </a>
  <a href="#" class="menu-link" data-target="gestionPatients">Gestion Patients</a>
</div>

<div class="header">
  <div class="me-3">Bienvenue, Admin</div>
  <form method="POST" action="logout.php" style="margin:0;">
    <button type="submit" title="Se déconnecter"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
  </form>
</div>

<main style="margin-top: 60px;">
  
  <!-- Résumé sous forme de cards -->
  <section id="resume" class="content-section active">
    <h2>Résumé du Dashboard</h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card text-white bg-primary h-100">
          <div class="card-body d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Demandes Médecins</h5>
            <p class="card-text display-5"><?= $nbDemandesMedecins ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-success h-100">
          <div class="card-body d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Demandes Secrétaires</h5>
            <p class="card-text display-5"><?= $nbDemandesSecretaires ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-warning h-100">
          <div class="card-body d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Demandes Structures</h5>
            <p class="card-text display-5"><?= $nbDemandesStructures ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-white bg-info h-100">
          <div class="card-body d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Total Patients</h5>
            <p class="card-text display-5"><?= count($patients) ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- Sections cachées -->
  <section id="demandesMedecins" class="content-section">
  <h2>Demandes d'inscription Médecins</h2>
  <?php if (count($demandesMed) > 0): ?>
    <table class="table table-striped table-bordered">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Téléphone</th>
          <th>Email</th>
          <th>Spécialité</th>
          <th>Justificatif</th>
          <th>Date</th>
           <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($demandesMed as $dm): ?>
        <tr>
          <td><?= $dm['id'] ?></td>
          <td><?= htmlspecialchars($dm['nom']) ?></td>
          <td><?= htmlspecialchars($dm['prenom']) ?></td>
          <td><?= htmlspecialchars($dm['telephone']) ?></td>
          <td><?= htmlspecialchars($dm['email']) ?></td>
          <td><?= htmlspecialchars($dm['specialites']) ?></td>
         <td>
    <img src="../uploads/justificatifs_medecins/<?= htmlspecialchars($dm['justificatif']) ?>" 
       alt="Justificatif" 
       style="width: 80px; height: auto; border-radius: 5px;" />
</td>

          <td><?= htmlspecialchars($dm['datedemande']) ?></td>
           <td><?= htmlspecialchars($dm['statut']) ?></td>
          <td>
            <a href="valider_demande_medecin.php?id=<?= $dm['id'] ?>" class="btn btn-success btn-sm">Valider</a>
            
            <a href="refuser_medecin.php?id=<?= $dm['id'] ?>" class="btn btn-danger btn-sm">Refuser</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-info">Aucune demande en attente.</div>
  <?php endif; ?>
</section>

  <section id="demandesSecretaires" class="content-section">
    <h2>Demandes d'inscription Secrétaires</h2>
    <?php if (count($demandesSec) > 0): ?>
    <table class="table table-striped table-bordered">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Téléphone</th>
          <th>Email</th>
          <th>Justificatif</th>
          <th>Date</th>
          <th>Statut</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($demandesSec as $dm): ?>
        <tr>
          <td><?= $dm['id'] ?></td>
          <td><?= htmlspecialchars($dm['nom']) ?></td>
          <td><?= htmlspecialchars($dm['prenom']) ?></td>
          <td><?= htmlspecialchars($dm['telephone']) ?></td>
          <td><?= htmlspecialchars($dm['email']) ?></td>
         

         
         <td>
    <img src="../uploads/justificatifs_sec/<?= htmlspecialchars($dm['justificatif']) ?>" 
       alt="Justificatif" 
       style="width: 80px; height: auto; border-radius: 5px;" />
</td>

          <td><?= htmlspecialchars($dm['datedemande']) ?></td>
           <td><?= htmlspecialchars($dm['statut']) ?></td>
          <td>
            <a href="valider_demande_secretaires.php?id=<?= $dm['id'] ?>" class="btn btn-success btn-sm">Valider</a>
            
            <a href="refuser_secretaires.php?id=<?= $dm['id'] ?>" class="btn btn-danger btn-sm">Refuser</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-info">Aucune demande en attente.</div>
  <?php endif; ?>
</section>

  <section id="demandesStructures" class="content-section">
    <h2>Demandes d'ajout de Structures</h2>
    <p>Ici tu affiches les demandes d'ajout de structures sanitaires...</p>
    <!-- Ajouter ici ton tableau et gestion -->
  </section>

  <section id="gestionPatients" class="content-section">
    <h2>Liste des Patients</h2>
    <table class="table table-striped table-bordered table-hover">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($patients as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p['id']) ?></td>
          <td><?= htmlspecialchars($p['nom']) ?></td>
          <td><?= htmlspecialchars($p['prenom']) ?></td>
          <td><?= htmlspecialchars($p['email']) ?></td>
          <td><?= htmlspecialchars($p['telephone']) ?></td>
          <td>
            <a href="modifier_patients.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
             <a href="../patients/inscription.php" class="btn btn-sm btn-success">Ajouter</a>
            
            <a href="supprimer_patients.php?id=<?= $p['id'] ?>" onclick="return confirm('Confirmer suppression ?')" class="btn btn-sm btn-danger">Supprimer</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
  // Gestion simple des onglets
  document.querySelectorAll('.menu-link').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      // Retirer active dans sidebar
      document.querySelectorAll('.sidebar a').forEach(a => a.classList.remove('active'));
      link.classList.add('active');

      // Cacher toutes les sections
      document.querySelectorAll('.content-section').forEach(section => section.classList.remove('active'));

      // Afficher la section ciblée
      const target = link.getAttribute('data-target');
      const section = document.getElementById(target);
      if(section) section.classList.add('active');
    });
  });
</script>

</body>
</html>
