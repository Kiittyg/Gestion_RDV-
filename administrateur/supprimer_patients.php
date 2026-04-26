<?php
include '../monapp/connexion.php';

$id = intval($_GET['id'] ?? 0);

// Supprimer le patient
$stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
$stmt->execute([$id]);

// Redirection
header('Location: dashboard.php');
exit;
?>
