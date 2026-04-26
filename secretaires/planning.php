<?php
session_start();
include '../monapp/connexion.php';

// Vérification rôle secrétaire
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'secretaire') {
    header("Location: ../login.php");
    exit;
}

// Récupérer l'id de la structure sanitaire de la secrétaire (à adapter selon ton système)
$structuresanitaires_id = $_SESSION['structuressanitaires_id'] ?? null;
if (!$structuresanitaires_id) {
    die("Erreur : structure sanitaire non définie.");
}

// Récupérer les rendez-vous liés à cette structure sanitaire
$sql = "SELECT  date, heure, statut,
               p.nom AS nom_patient, p.prenom AS prenom_patient,
               m.nom AS nom_medecin, m.prenom AS prenom_medecin
        FROM rendezvous rv
        JOIN patients p ON rv.patients_id = p.id
        JOIN medecins m ON rv.medecins_id = m.id
        WHERE rv.structuressanitairesid = :$structuresanitaires_id
        ORDER BY date ASC, heure ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['$structuresanitaires_id' => $structuresanitaires_id]);
$rendezvous = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Planning Secrétaire</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Planning des rendez-vous - Structure sanitaire</h2>

    <?php if (empty($rendezvous)): ?>
        <div class="alert alert-info">Aucun rendez-vous trouvé pour votre structure.</div>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Patient</th>
                    <th>Médecin</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rendezvous as $rv): ?>
                <tr>
                    <td><?= htmlspecialchars($rv['date']) ?></td>
                    <td><?= htmlspecialchars($rv['heure']) ?></td>
                    <td><?= htmlspecialchars($rv['prenom_patient'].' '.$rv['nom_patient']) ?></td>
                    <td><?= htmlspecialchars('Dr '.$rv['prenom_medecin'].' '.$rv['nom_medecin']) ?></td>
                    <td><?= htmlspecialchars($rv['statut']) ?></td>
                    <td>
                        <a href="valider_rv.php?id=<?= $rv['id'] ?>" class="btn btn-success btn-sm">Valider</a>
                        <a href="valider_rv.php?id=<?= $rv['id'] ?>&action=annuler" class="btn btn-danger btn-sm">Annuler</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="../dashboard_secretaire.php" class="btn btn-secondary mt-3">Retour au dashboard</a>
</div>
</body>
</html>
