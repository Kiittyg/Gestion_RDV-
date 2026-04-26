
<?php
include '../monapp/connexion.php';
$structuresanitaires = $pdo->query("SELECT id, nom FROM structuresanitaires ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Demande d'inscription - Médecin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background: #e9f0fb;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }
    .form-container {
      max-width: 750px;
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
      font-weight: 800;
      font-size: 50px;
      color: #335cd6;
      position: absolute;
      top: -25px;
      left: 50%;
      transform: translateX(-50%);
      background: white;
      padding: 5px 10px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(51, 92, 214, 0.3);
    }
    h2 {
      text-align: center;
      color: #335cd6;
      font-weight: 700;
      margin-bottom: 30px;
    }
    label {
      font-weight: 600;
      color: #335cd6;
    }
    .form-control, .form-select {
      
      border-radius: 8px;
      transition: border-color 0.3s ease;
      background-color: white;    /* fond blanc */
        color: #000;  
    }
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 8px black;  /* ombre noire au focus */
        border-color: black;        /* bordure noire au focus */
        background-color: white;
    }
    .btn-primary {
      background-color: #335cd6;
      border-color: #335cd6;
      font-weight: 500;
      font-size: 1.2rem;
      padding: 12px;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }
    .btn-submit:hover {
      background-color: #2244aa;
    }
    ::placeholder {
  color: #888888;
  font-style: italic;
}

  </style>
</head>
<body>

<div class="form-container">
  <a href="../index.php" title="Retour">
  <i class="fa fa-arrow-left fa-2x" style="color:#007bff;"></i>
</a>
  <h2><i class="fa-solid fa-file-signature me-2"></i></h2>
  <form method="POST" action="traitement.php" enctype="multipart/form-data" autocomplete="off">
    <div class="row g-4">
      <div class="col-md-6">
        <label for="nom">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" required   >
      </div>
      <div class="col-md-6">
        <label for="prenom">Prénom</label>
        <input type="text" class="form-control" id="prenom" name="prenom" required >
      </div>
      <div class="col-md-6">
     <label for="telephone" >Téléphone</label>
     <input type="tel" class="form-control" id="telephone" name="telephone" required autocomplete="new-tel" placeholder="+221 ">
    </div>

      <div class="col-md-6">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" required >
      </div>
      <div class="col-md-6">
        <label for="mdp">Mot de passe</label>
        <input type="password" class="form-control" id="mdp" name="mdp" required autocomplete="new-password" >
      </div>
      <div class="col-md-6">
        <label for="adresse">Adresse</label>
        <input type="text" class="form-control" id="adresse" name="adresse" required placeholder="Rue, quartier, ville">
      </div>
      <div class="col-md-6">
        <label for="matricule">Matricule</label>
        <input type="text" class="form-control" id="matricule" name="matricule" required placeholder="Numéro d'identification">
      </div>
      <div class="col-md-6">
        <label for="specialites">Spécialités</label>
        <input type="text" class="form-control" id="specialites" name="specialites" required placeholder="Ex: Cardiologie, Dermatologie">
      </div>
      <div class="col-md-6">
        <label for="disponibilite">Disponibilité</label>
        <input type="text" class="form-control" id="disponibilite" name="disponibilite" required placeholder="Ex: Lun-Ven 8h-12h">
      </div>
      <div class="col-md-6">
  <label for="structure">Structure Sanitaire</label>
  <select class="form-select" id="structure" name="structuresanitaires_id" required>
    <option value="">-- Choisir une structure --</option>
    <?php foreach ($structuresanitaires as $structure): ?>
      <option value="<?= htmlspecialchars($structure['id']) ?>">
        <?= htmlspecialchars($structure['nom']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <small class="form-text text-muted mt-2">
    Vous ne trouvez pas votre structure ? 
    <a href="../structure/demande.php" class="btn btn-link p-0 align-baseline">Demande d'ajout</a>
  </small>
</div>
      <div class="col-md-6">
        <label for="justificatif">Justificatif (badge/photo)</label>
        <input type="file" class="form-control" id="justificatif" name="justificatif" accept="image/*" required>
      </div>
    </div>
    <div class="mt-4 d-grid">
      <button type="submit" class="btn btn-primary btn-lg fw-bold text-white">Envoyer la demande</button>
    </div>
  </form>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const nomInput = document.getElementById("nom");
  const prenomInput = document.getElementById("prenom");
  const telephoneInput = document.getElementById("telephone");
  const matriculeInput = document.getElementById("matricule");

  function genererMatricule() {
    const nom = nomInput.value.trim();
    const telephone = telephoneInput.value.trim();

    if (nom.length >= 2 && telephone.length >= 4) {
      const lettresNom = nom.slice(-3).toUpperCase();
      const chiffresTel = telephone.slice(-4);
      const aleatoire = Math.floor(Math.random() * 90 + 10); // entre 10 et 99
      const matricule = `${lettresNom}${chiffresTel}${aleatoire}`;
      matriculeInput.value = matricule;
    }
  }

  nomInput.addEventListener("input", genererMatricule);
  telephoneInput.addEventListener("input", genererMatricule);
});
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
