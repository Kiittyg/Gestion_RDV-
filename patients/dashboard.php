<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../login.php');
    exit;
}

$patient = $_SESSION['user']; // pour accéder à ses infos (nom, id, etc.)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Mon Espace Patient</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background-color: #f6f9fc;
      font-family: 'Segoe UI', sans-serif;
    }
    .sidebar {
      height: 100vh;
      background-color: #335cd6;
      padding: 30px 15px;
      color: white;
      position: fixed;
      width: 250px;
    }
    .sidebar a {
      color: white;
      display: block;
      margin: 15px 0;
      text-decoration: none;
      font-weight: 500;
    }
    .sidebar a:hover {
      text-decoration: underline;
    }
    .content {
      margin-left: 260px;
      padding: 30px;
    }
    .card-dashboard {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .card-dashboard:hover {
      transform: scale(1.01);
    }
    .card-icon {
      font-size: 30px;
      color: #335cd6;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <h3><i class="fa-solid fa-user-injured me-2"></i>Patient</h3>
  <a href="../index.php"><i class="fa-solid fa-house me-2"></i>Accueil</a>
  <a href="../rendezvous/prise.php"><i class="fa-solid fa-calendar-plus me-2"></i>Prendre Rendez-vous</a>
  <a href="profil.php"><i class="fa-solid fa-user me-2"></i>Mon Profil</a>
  <a href="../rendezvous/historique.php"><i class="fa-solid fa-clock-rotate-left me-2"></i>Historique</a>
  <a href="../administrateur/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Déconnexion</a>
</div>

<div class="content">
  <h2 class="mb-4">Bienvenue dans votre espace</h2>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card card-dashboard p-4">
        <div class="d-flex align-items-center">
          <i class="fa-solid fa-calendar-plus card-icon me-3"></i>
          <div>
            <h5>Prendre un RDV</h5>
            <a href="../rendezvous/prise.php" class="text-decoration-none text-primary">Accéder</a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-dashboard p-4">
        <div class="d-flex align-items-center">
          <i class="fa-solid fa-user card-icon me-3"></i>
          <div>
            <h5>Mon Profil</h5>
            <a href="../rendezvous/historique.php" class="text-decoration-none text-primary">Voir</a>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-dashboard p-4">
        <div class="d-flex align-items-center">
          <i class="fa-solid fa-clock-rotate-left card-icon me-3"></i>
          <div>
            <h5>Historique</h5>
            <a href="../rendezvous/historique.php" class="text-decoration-none text-primary">Consulter</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Autres cartes possibles -->
  </div>
</div>

</body>
</html>
