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
        $error = "Email invalide.";
    } else {
        $sql = "INSERT INTO demandes_structure (nom, adresse, telephone, email, type, statut, date_demande)
                VALUES (:nom, :adresse, :telephone, :email, :type, 'en attente', NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom' => $nom,
            'adresse' => $adresse,
            'telephone' => $telephone,
            'email' => $email,
            'type' => $type
        ]);
        $success = "Demande envoyée avec succès. Elle sera examinée sous peu.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Demande d'ajout de structure sanitaire</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body {
    background: #f4f7fa;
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
    padding: 30px 35px;
    border-radius: 15px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    border: 2px solid #4472c4;
  }
  h2 {
    color: #335cd6;
    text-align: center;
    margin-bottom: 25px;
    font-weight: 700;
  }
  label {
    color: #335cd6;
    font-weight: 600;
  }
  .form-control {
    border: 1.5px solid #335cd6;
    border-radius: 8px;
    transition: border-color 0.3s ease;
  }
  .form-control:focus {
    border-color: #2244aa;
    box-shadow: 0 0 8px #2244aa;
  }
  .btn-primary {
    background-color: #335cd6;
    border-color: #335cd6;
    font-weight: 700;
    font-size: 1.1rem;
    padding: 10px;
    border-radius: 10px;
    width: 100%;
    transition: background-color 0.3s ease;
  }
  .btn-primary:hover {
    background-color: #2244aa;
    border-color: #2244aa;
  }
  .alert {
    font-weight: 600;
  }
</style>
</head>
<body>
  <div class="form-container shadow-sm">
    <h2><i class="fa-solid fa-hospital me-2"></i> Demande d'ajout de structure</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="" autocomplete="off">
      <div class="mb-3">
        <label for="nom">Nom de la structure</label>
        <input type="text" id="nom" name="nom" class="form-control" placeholder="Ex: Clinique XYZ" required>
      </div>
      <div class="mb-3">
        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" class="form-control" placeholder="Rue, quartier, ville" required>
      </div>
      <div class="mb-3">
        <label for="telephone">Téléphone</label>
        <input type="tel" id="telephone" name="telephone" class="form-control" placeholder="+221 ..." required>
      </div>
      <div class="mb-3">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="exemple@mail.com" required>
      </div>
      <div class="mb-3">
        <label for="type">Type de structure</label>
        <input type="text" id="type" name="type" class="form-control" placeholder="Hôpital, Clinique, Centre de santé..." required>
      </div>

      <button type="submit" class="btn btn-primary">Envoyer la demande</button>
    </form>
  </div>
</body>
</html>
