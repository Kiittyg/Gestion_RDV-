<?php
session_start();
include '../monapp/connexion.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'secretaire') {
    header("Location: ../login.php");
    exit;
}

$structuresanitaires_id = $_SESSION['user']['structuresanitaires_id'] ?? null;

if (!$structuresanitaires_id) {
    die("Erreur : structure sanitaire non définie.");
}

$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? 'valider'; // "valider" par défaut

if (!$id) {
    die("Erreur : rendez-vous non spécifié.");
}


// Vérifier que le rendez-vous appartient à la structure
$sqlCheck = "SELECT r.id 
             FROM rendezvous r
             JOIN medecins m ON r.medecins_id = m.id
             WHERE r.id = :id AND m.structuresanitaires_id = :structuresanitaires_id";

$stmtCheck = $pdo->prepare($sqlCheck);
$stmtCheck->execute([
    'id' => $id,
    'structuresanitaires_id' => $structuresanitaires_id
]);

if ($stmtCheck->rowCount() === 0) {
    die("Erreur : vous ne pouvez pas modifier ce rendez-vous.");
}

// Mettre à jour le statut
$newStatut = $action === 'annuler' ? 'annulé' : 'validé';
$sqlUpdate = "UPDATE rendezvous SET statut = :statut WHERE id = :id";
$stmtUpdate = $pdo->prepare($sqlUpdate);
$stmtUpdate->execute([
    'statut' => $newStatut,
    'id' => $id
]);

header("Location: dashboard.php");
exit;
?>
