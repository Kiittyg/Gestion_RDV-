<?php
session_start();
include '../monapp/connexion.php';



// Vérifie que le patient est connecté
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$patients_id = $_SESSION['user']['id'];




//je recupere des rendez-vous avec l'ID 

    $sql = "SELECT r.id, r.date, r.heure, r.statut, 
               m.nom AS medecin_nom, m.specialites, 
               s.nom AS structure_nom,
               sec.nom AS secretaire_nom, sec.prenom AS secretaire_prenom, sec.telephone
        FROM rendezvous r
        JOIN medecins m ON r.medecins_id = m.id
        JOIN structuresanitaires s ON m.structuresanitaires_id = s.id
        LEFT JOIN secretaires sec ON sec.structuresanitaires_id = s.id
        WHERE r.patients_id = :patients_id
        ORDER BY r.date DESC, r.heure DESC";




$stmt = $pdo->prepare($sql);
$stmt->execute(['patients_id' => $patients_id]);
$rdvs = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Historique des Rendez-vous</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

</head>
<body class="container py-5">
<a href="../patients/dashboard.php" title="Retour">
  <i class="fa fa-arrow-left fa-2x" style="color:#007bff;"></i>
</a>

<h2>Historique de vos rendez-vous</h2>
<?php if (isset($_GET['annule'])): ?>
  <div class="alert alert-warning">Rendez-vous annulé avec succès.</div>
<?php endif; ?>
<?php if (isset($_GET['success'])): ?>
  <div class="alert alert-success">Rendez-vous pris avec succès !</div>
<?php endif; ?>

<?php if (count($rdvs) > 0): ?>
<table class="table table-striped table-hover">
  <thead class="table-primary">
    <tr>
      <th>Date</th>
      <th>Heure</th>
      <th>Médecin</th>
      <th>Spécialité</th>
      <th>Statut</th>
      <th>Structure</th>
      <th>Secrétaire</th>
      <th>Téléphone</th>

      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rdvs as $rdv): ?>
      <tr>
        <td><?= htmlspecialchars($rdv['date']) ?></td>
        <td><?= htmlspecialchars($rdv['heure']) ?></td>
        <td><?= htmlspecialchars($rdv['medecin_nom']) ?></td>
        <td><?= htmlspecialchars($rdv['specialites']) ?></td>
        <td><?= htmlspecialchars($rdv['statut']) ?></td>
        <td><?= htmlspecialchars($rdv['structure_nom']) ?></td>
        <td><?= htmlspecialchars($rdv['secretaire_prenom'] . ' ' . $rdv['secretaire_nom']) ?></td>
        <td><?= htmlspecialchars($rdv['telephone']) ?></td>

        <td>
          <a href="modifer_rdv.php?id=<?= $rdv['id'] ?>" class="btn btn-sm btn-warning">Modifier</a>
          <a href="annuler_rdv.php?id=<?= $rdv['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer l\'annulation ?')">Annuler</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
  <div class="alert alert-info">Aucun rendez-vous enregistré.</div>
<?php endif; ?>

</body>
</html>
