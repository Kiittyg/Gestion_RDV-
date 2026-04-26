<?php
session_start();
include '../monapp/connexion.php';

// Vérifie que l'utilisateur est connecté et qu'il est patient OU secrétaire
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['patient', 'secretaire'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    die("ID du rendez-vous manquant.");
}

$rdv_id = intval($_GET['id']);

// Mise à jour du statut à "annulé"
$sql = "UPDATE rendezvous SET statut = 'annulé' WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $rdv_id]);

// Redirection vers une page différente selon le rôle
if ($_SESSION['role'] === 'patient') {
    header('Location: historique.php?annule=1');
} else {
    header('Location: ../secretaires/dashboard.php?annule=1');
}
exit;
