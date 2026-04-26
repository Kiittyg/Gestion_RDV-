<?php
include '../monapp/connexion.php';

header('Content-Type: application/json');

if (!isset($_GET['medecin_id'])) {
    echo json_encode(['error' => 'medecin_id manquant']);
    exit;
}

$medecin_id = intval($_GET['medecin_id']);

// je récupére la structure sanitaire liée au médecin
$stmt = $pdo->prepare("SELECT structuresanitaires_id FROM medecins WHERE id = ?");
$stmt->execute([$medecin_id]);
$structure = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$structure) {
    echo json_encode(['error' => 'Médecin non trouvé']);
    exit;
}

$structuresanitaires_id = $structure['structuresanitaires_id'];

// Récupérer les secrétaires liés à cette structure
$stmt2 = $pdo->prepare("SELECT nom, prenom FROM secretaires WHERE structuresanitaires_id = ?");
$stmt2->execute([$structuresanitaires_id]);
$secretaires = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'structuresanitaires_id' => $structuresanitaires_id,
    'secretaires' => $secretaires
]);
exit;
