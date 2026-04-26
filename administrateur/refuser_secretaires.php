<?php
session_start();
include '../monapp/connexion.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Mise à jour du statut en 'refusee'
    $stmt = $pdo->prepare("UPDATE demandes_secretaires SET statut = 'refusee' WHERE id = ?");
    $stmt->execute([$id]);

    // Redirection vers dashboard avec un message dans l'URL (optionnel)
    header('Location: dashboard.php?message=refuse');
    exit;
} else {
    echo "ID de demande manquant.";
}
?>
