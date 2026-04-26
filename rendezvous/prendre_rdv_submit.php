<?php
session_start();
include '../monapp/connexion.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: login.php');
    exit;
}

$patients_id = $_SESSION['user']['id'];
$medecin_id = $_POST['medecin_id'] ?? null;
$date_rdv = $_POST['date_rdv'] ?? null;
$heure_rdv = $_POST['heure_rdv'] ?? null;

if (!$medecin_id || !$date_rdv || !$heure_rdv) {
    die("Données invalides");
}

// je récupére l'id de la secrétaire liée au médecin 
$sqlSec = "SELECT s.id FROM secretaires s
           JOIN medecins m ON m.structuresanitaires_id = s.structuresanitaires_id
           WHERE m.id = :medecin_id
           LIMIT 1";
$stmtSec = $pdo->prepare($sqlSec);
$stmtSec->execute(['medecin_id' => $medecin_id]);
$secretaire = $stmtSec->fetch(PDO::FETCH_ASSOC);
$secretaire_id = $secretaire ? $secretaire['id'] : null; // Si je ne trouve pas de secretaire

$sql = "INSERT INTO rendezvous (patients_id, medecins_id, secretaires_id, date, heure, statut) 
        VALUES (:patients_id, :medecins_id, :secretaires_id, :date, :heure, 'confirmé')";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'patients_id' => $patients_id,
    'medecins_id' => $medecin_id,
    'secretaires_id' => $secretaire_id,
    'date' => $date_rdv,
    'heure' => $heure_rdv
]);

header('Location: historique.php?success=1');
exit;
