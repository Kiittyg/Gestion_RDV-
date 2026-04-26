<?php
include '../monapp/connexion.php';

$q = $_GET['q'] ?? '';
$q = trim($q);

if (!$q) {
    echo json_encode([]);
    exit;
}

try {
    // Préparer la requête
    $stmt = $pdo->prepare("
    SELECT  m.id,m.nom, m.prenom, m.specialites,m.disponibilite, s.nom AS structure_nom
    FROM medecins m
    LEFT JOIN structuresanitaires s ON m.structuresanitaires_id = s.id
    WHERE m.specialites LIKE :q
    ORDER BY m.nom
    LIMIT 10
");
    $stmt->execute(['q' => "%$q%"]);
    $medecins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($medecins);
} catch (PDOException $e) {
    
    echo json_encode(['error' => $e->getMessage()]);
}
