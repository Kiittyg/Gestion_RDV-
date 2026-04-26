<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Connexion - Clinix</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background: #e9f0fb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .form-container {
      max-width: 500px;
      width: 100%;
      background: #fff;
      padding: 35px 40px;
      border-radius: 16px;
      box-shadow: 0 8px 25px rgba(0, 89, 222, 0.15);
      border: 2px solid #335cd6;
      position: relative;
    }
    .form-container::before {
     
      font-family: "Font Awesome 6 Free";
      font-weight: 900;
      font-size: 50px;
      color: #335cd6;
      position: absolute;
      top: -30px;
      left: 50%;
      transform: translateX(-50%);
      background: white;
      padding: 5px 12px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(51, 92, 214, 0.3);
    }
    h2 {
      text-align: center;
      color: #335cd6;
      font-weight: 700;
      margin-bottom: 30px;
      letter-spacing: 1px;
    }
    label {
      font-weight: 600;
      color: #335cd6;
    }
    .form-control, select.form-select {
      border-radius: 8px;
      border: 1.8px solid #335cd6;
      transition: border-color 0.3s ease;
    }
    .form-control:focus, select.form-select:focus {
      box-shadow: 0 0 8px #335cd6;
      border-color: #2244aa;
    }
    .btn-primary {
      background-color: #335cd6;
      border-color: #335cd6;
      font-weight: 700;
      font-size: 1.2rem;
      padding: 12px;
      border-radius: 10px;
      transition: background-color 0.3s ease;
      color: white;
    }
    .btn-primary:hover {
      background-color: #2244aa;
      border-color: #2244aa;
    }
    /* Responsive */
    @media (max-width: 576px) {
      .form-container {
        padding: 25px 20px;
      }
    }
  </style>
</head>
<body>

<div class="form-container shadow-sm">
  <a href="../index.php" title="Retour">
  <i class="fa fa-arrow-left fa-2x" style="color:#007bff;"></i>
</a>
  <h2><i class="fa-solid fa-right-to-bracket me-2"></i></h2>
  <form method="POST" action="traitementlogin.php" autocomplete="off">
    <div class="mb-3">
      <label for="email" class="form-label">Email :</label>
      <input type="email" id="email" name="email" class="form-control" required placeholder="exemple@mail.com">
    </div>
    <div class="mb-3">
      <label for="mdp" class="form-label">Mot de passe :</label>
      <input type="password" id="mdp" name="mdp" class="form-control" required placeholder="••••••••" autocomplete="new-password">
    </div>
    
    <div class="d-grid mt-4">
      <button type="submit" class="btn btn-primary btn-lg fw-bold">Se connecter</button>
    </div>
  </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
