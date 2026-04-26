
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Inscription Patient - Clinix</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background: #e9f0fb; /* fond bleu très clair */
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .form-container {
      max-width: 700px;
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
      letter-spacing: 1px;
    }
    label {
      font-weight: 600;
      color: #335cd6;
    }
    .form-control {
      
      border-radius: 8px;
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
    /* Responsive spacing */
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
  <h2><i class="fa-solid fa-user-plus me-2"></i>Inscription Patient</h2>
  <form method="POST" action="traitement.php" autocomplete="off">
    <div class="row g-4">
      <div class="col-md-6">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" class="form-control" id="nom" name="nom" required placeholder="Votre nom">
      </div>
      <div class="col-md-6">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" class="form-control" id="prenom" name="prenom" required placeholder="Votre prénom">
      </div>
       <div class="col-md-6">
     <label for="telephone" class="form-label">Téléphone</label>
     <input type="tel" class="form-control" id="telephone" name="telephone" required autocomplete="new-tel" placeholder="+221 ">
    </div>
      <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required placeholder="exemple@mail.com">
      </div>
      <div class="col-md-6">
        <label for="mdp" class="form-label">Mot de passe</label>
        <input type="password" class="form-control" id="mdp" name="mdp" required placeholder="••••••••" autocomplete="new-password">
      </div>
      <div class="col-md-6">
        <label for="adresse" class="form-label">Adresse</label>
        <input type="text" class="form-control" id="adresse" name="adresse" required placeholder="Rue, quartier, ville">
      </div>
      <div class="col-md-6">
        <label for="matricule" class="form-label">Matricule</label>
        <input type="text" class="form-control" id="matricule" name="matricule" required placeholder="Numéro d'identification">
      </div>
    </div>

    <div class="mt-4 d-grid">
      <button type="submit" class="btn btn-primary btn-lg fw-bold">S’inscrire</button>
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
