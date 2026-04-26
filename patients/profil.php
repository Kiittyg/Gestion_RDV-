<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: ../patients/login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Profil Patient</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background: #e9f0fb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .profile-card {
      background: #fff;
      padding: 40px 50px;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0, 89, 222, 0.15);
      max-width: 500px;
      width: 100%;
      text-align: center;
      border: 2px solid #335cd6;
    }
    h2 {
      color: #335cd6;
      margin-bottom: 30px;
      font-weight: 700;
    }
    .info-label {
      font-weight: 600;
      color: #335cd6;
      margin-top: 20px;
      text-align: left;
    }
    .info-value {
      font-size: 1.2rem;
      color: #222;
      background: #f1f6ff;
      padding: 12px 15px;
      border-radius: 10px;
      margin-top: 5px;
      user-select: none; /* empêcher la sélection */
    }
    .btn-logout {
      margin-top: 35px;
      background-color: #335cd6;
      border-color: #335cd6;
      font-weight: 600;
      font-size: 1.1rem;
      padding: 10px 0;
      border-radius: 10px;
      width: 100%;
      transition: background-color 0.3s ease;
      color: white;
      text-decoration: none;
      display: inline-block;
    }
    .btn-logout:hover {
      background-color: #2244aa;
      border-color: #2244aa;
      color: white;
      text-decoration: none;
    }
  </style>
</head>

<body>

<div class="profile-card">
  <a href="../patients/dashboard.php" title="Retour">
  <i class="fa fa-arrow-left fa-2x" style="color:#007bff;"></i>
</a>
  <h2><i class="fa-solid fa-user me-2"></i>Mon Profil</h2>

  <div>
    <div class="info-label">Nom</div>
    <div class="info-value"><?= htmlspecialchars($user['nom']) ?></div>
  </div>

  <div>
    <div class="info-label">Prénom</div>
    <div class="info-value"><?= htmlspecialchars($user['prenom']) ?></div>
  </div>

  <div>
    <div class="info-label">Matricule</div>
    <div class="info-value"><?= htmlspecialchars($user['matricule']) ?></div>
  </div>

  
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
