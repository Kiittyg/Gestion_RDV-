<?php
include '../monapp/connexion.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $email = $_POST['email'] ?? '';
    $type = $_POST['type'] ?? '';

    
    if (!$nom || !$adresse || !$telephone || !$email || !$type) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide.";//verifier format @
    } else {
        $sql = "INSERT INTO structuresanitaires (nom, adresse, telephone, email, type) 
                VALUES (:nom, :adresse, :telephone, :email, :type)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom' => $nom,
            'adresse' => $adresse,
            'telephone' => $telephone,
            'email' => $email,
            'type' => $type
        ]);
        $success = "Structure ajoutée avec succès.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Ajouter une Structure Sanitaire - Clinix</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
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
    max-width: 600px;
    width: 100%;
    background: #fff;
    padding: 35px 40px;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0, 89, 222, 0.15);
    border: 2px solid #335cd6;
    position: relative;
  }
  .form-container::before {
    /* medical cross */
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    font-size: 50px;
    color: #335cd6;
    position: absolute;
    top: -25px;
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
  .form-control {
    border-radius: 8px;
    border: 1.8px solid #335cd6;
    transition: border-color 0.3s ease;
  }
  .form-control:focus {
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
  }
  .btn-primary:hover {
    background-color: #2244aa;
    border-color: #2244aa;
  }
  .alert {
    font-weight: 600;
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
  <h2><i class="fa-solid fa-hospital me-2"></i></h2>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="POST" action="" autocomplete="off">
    <div class="mb-3">
      <label for="nom" class="form-label">Nom</label>
      <input type="text" name="nom" id="nom" class="form-control" required placeholder="Nom de la structure" />
    </div>
    <div class="mb-3">
      <label for="adresse" class="form-label">Adresse</label>
      <input type="text" name="adresse" id="adresse" class="form-control" required placeholder="Rue, quartier, ville" />
    </div>
    <div class="mb-3">
      <label for="telephone" class="form-label">Téléphone</label>
      <input type="tel" name="telephone" id="telephone" class="form-control" required placeholder="+221 ..." />
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" name="email" id="email" class="form-control" required placeholder="exemple@mail.com" />
    </div>
    <div class="mb-3">
      <label for="type" class="form-label">Type</label>
      <input type="text" name="type" id="type" class="form-control" required placeholder="Hôpital, Clinique..." />
    </div>
    <div class="d-grid mt-4">
      <button type="submit" class="btn btn-primary btn-lg fw-bold">Ajouter</button>
    </div>
  </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
