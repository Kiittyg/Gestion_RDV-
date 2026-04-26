
<?php
include '../monapp/connexion.php';
session_start();
// vérifier que c’est admin connecté

$demandes = $pdo->query("SELECT * FROM demandes_secretaires WHERE statut = 'en_attente' ORDER BY datedemande DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-striped">
  <thead>
    <tr>
      <th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>Date</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($demandes as $d): ?>
    <tr>
      <td><?=htmlspecialchars($d['nom'])?></td>
      <td><?=htmlspecialchars($d['prenom'])?></td>
      <td><?=htmlspecialchars($d['email'])?></td>
      <td><?=htmlspecialchars($d['telephone'])?></td>
      <td><?=htmlspecialchars($d['datedemande'])?></td>
      <td>
        <form method="POST" action="valider_demande_secretaire.php" style="display:inline;">
          <input type="hidden" name="id" value="<?= $d['id'] ?>">
          <button type="submit" class="btn btn-success btn-sm">Valider</button>
        </form>
        <form method="POST" action="refuser_secretaire.php" style="display:inline;">
          <input type="hidden" name="id" value="<?= $d['id'] ?>">
          <button type="submit" class="btn btn-danger btn-sm">Refuser</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
