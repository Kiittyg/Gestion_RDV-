<?php
session_start();
include '../monapp/connexion.php';

// Vérifie que patient est connecté
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Prendre Rendez-vous</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
 <script>
  document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('search-form');
  form.addEventListener('submit', async (event) => {
    event.preventDefault();  // Empêche le rechargement de la page
    await searchMedecins();
  });
});

async function searchMedecins() {
  const q = document.getElementById('search-specialite').value.trim();
  const resultsDiv = document.getElementById('results');

  if (q.length < 2) {
    resultsDiv.innerHTML = '<p>Veuillez entrer au moins 2 lettres.</p>';
    return;
  }

  try {
    const resp = await fetch(`searchmedecins.php?q=${encodeURIComponent(q)}`);
    const medecins = await resp.json();

    if (medecins.length === 0) {
      resultsDiv.innerHTML = '<p>Aucun médecin trouvé.</p>';
      return;
    }

    resultsDiv.innerHTML = medecins.map(m => `
  <div class="card mb-2 p-2">
    <strong>${m.nom} ${m.prenom}</strong><br>
    Spécialité : ${m.specialites}<br>
    Disponibilite : ${m.disponibilite}<br>
    Structure : ${m.structure_nom ?? 'Non spécifiée'}
    
    <button class="btn btn-sm btn-primary float-end mt-2" onclick="selectMedecin(${m.id}, '${m.nom} ${m.prenom}')">Choisir</button>
  </div>
`).join('');
  } catch (error) {
    resultsDiv.innerHTML = '<p>Erreur lors de la recherche.</p>';
  }
}

function selectMedecin(id, nom) {
  document.getElementById('medecin_id').value = id;
  document.getElementById('medecin_name').textContent = nom;
  document.getElementById('results').innerHTML = '';
  document.getElementById('search-specialite').value = '';
  document.getElementById('rdv-form').style.display = 'block';

  fetch(`get_secretaire.php?medecin_id=${id}`)
    .then(resp => resp.json())
    .then(data => {
      console.log('Réponse get_secretaire.php:', data);  // Ajout debug

      if (data.secretaires && data.secretaires.length > 0) {
        const sec = data.secretaires[0];
        document.getElementById('secretaire_name').textContent = sec.nom + ' ' + sec.prenom;
      } else {
        document.getElementById('secretaire_name').textContent = 'Aucun secrétaire trouvé';
      }
    })
    .catch((err) => {
      console.error('Erreur fetch:', err);
      document.getElementById('secretaire_name').textContent = 'Erreur lors du chargement';
    });
}



</script>

</head>
<body class="container py-5">
 <a href="../patients/dashboard.php" title="Retour">
  <i class="fa fa-arrow-left fa-2x" style="color:#007bff;"></i>
</a>
<h2>Prendre un rendez-vous</h2>

<form id="search-form"onsubmit="return searchMedecins();">
  <div class="input-group mb-3">
    <input type="text" id="search-specialite" class="form-control" placeholder="Tapez une spécialité...">
    <button type="submit" class="btn btn-primary">Rechercher</button>
  </div>
</form>


<div id="results"></div>

<form id="rdv-form" method="POST" action="prendre_rdv_submit.php" style="display:none;" class="mt-4">
  <input type="hidden" name="medecin_id" id="medecin_id" required>
  <p>Médecin sélectionné : <span id="medecin_name" class="fw-bold"></span></p>
  <p>Secrétaire : <span id="secretaire_name" class="fw-bold text-primary"></span></p>

  <div class="mb-3">
    <label for="date_rdv" class="form-label">Date :</label>
    <input type="date" name="date_rdv" id="date_rdv" class="form-control" required min="<?= date('Y-m-d') ?>">
  </div>
  <div class="mb-3">
    <label for="heure_rdv" class="form-label">Heure :</label>
    <input type="time" name="heure_rdv" id="heure_rdv" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-success">Confirmer le rendez-vous</button>
</form>

</body>
</html>
