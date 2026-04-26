<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    // Déjà connecté, redirection vers dashboard admin
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Connexion Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background: #e9f0fb;
      font-family: Arial, sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .login-container {
      background: white;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      max-width: 400px;
      width: 100%;
    }
    h2 {
      color: #335cd6;
      margin-bottom: 25px;
      text-align: center;
    }
    .btn-primary {
      background-color: #335cd6;
      border-color: #335cd6;
    }
    .btn-primary:hover {
      background-color: #2244aa;
      border-color: #2244aa;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <a href="../index.php" title="Retour">
  <i class="fa fa-arrow-left fa-2x" style="color:#007bff;"></i>
</a>
    <h2>Connexion Admin</h2>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="loginprocess.php" autocomplete="off">
      <div class="mb-3">
        <label for="email" class="form-label">Adresse Email</label>
        <input type="email" class="form-control" id="email" name="email" required autofocus />
      </div>
      <div class="mb-3">
        <label for="mdp" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="mdp" name="mdp" required autocomplete="new-password"/>
      </div>
      <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>
  </div>
</body>
</html>
