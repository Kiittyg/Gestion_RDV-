<?php
include '../monapp/connexion.php'; // adapte le chemin selon ton projet

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = trim($_POST['mdp'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');

    $errors = [];

    if (!$nom) $errors[] = "Le nom est obligatoire.";
    if (!$prenom) $errors[] = "Le prénom est obligatoire.";
    if (!$telephone) $errors[] = "Le téléphone est obligatoire.";
    if (!$email) $errors[] = "L'email est obligatoire.";
    if (!$mdp) $errors[] = "Le mot de passe est obligatoire.";
    if (!$adresse) $errors[] = "L'adresse est obligatoire.";
    if (!$matricule) $errors[] = "Le matricule est obligatoire.";

    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresse email invalide.";
    }

    if (count($errors) === 0) {
        // Hachage du mot de passe
        $mdpHash = password_hash($mdp, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO patients (nom, prenom, telephone, email, mdp, adresse, matricule) 
                                   VALUES (:nom, :prenom, :telephone, :email, :mdp, :adresse, :matricule)");

            $stmt->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $telephone,
                'email' => $email,
                'mdp' => $mdpHash,
                'adresse' => $adresse,
                'matricule' => $matricule
            ]);

            $success = "Inscription réussie ! Vous pouvez maintenant <a href='../monapp/login.php'>vous connecter</a>.";
        } catch (PDOException $e) {
            $errors[] = "Erreur lors de l'inscription : " . htmlspecialchars($e->getMessage());
        }
    }
} else {
    header("Location: inscription.php"); // rediriger si accès direct
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Résultat inscription</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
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
    .message-box {
      max-width: 480px;
      background: white;
      border-radius: 12px;
      padding: 30px 40px;
      box-shadow: 0 8px 25px rgba(0, 89, 222, 0.15);
      border: 2px solid #335cd6;
      text-align: center;
    }
    .message-box a {
      color: #335cd6;
      text-decoration: none;
      font-weight: 600;
    }
    .message-box a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<div class="message-box">
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <h5>Erreur(s) lors de l'inscription :</h5>
      <ul class="mb-0">
        <?php foreach ($errors as $err): ?>
          <li><?= htmlspecialchars($err) ?></li>
        <?php endforeach; ?>
      </ul>
      <a href="inscription.php" class="btn btn-sm btn-outline-primary mt-3">Retour au formulaire</a>
    </div>
  <?php elseif (isset($success)): ?>
    <div class="alert alert-success">
      <h4>Succès !</h4>
      <p><?= $success ?></p>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
