<?php
// create_admin.php (à lancer une fois, puis à supprimer ou sécuriser)
include '../monapp/connexion.php';

$email = 'coura@gmail.com';
$mdp_clair = 'coura2019';

$mdp_hash = password_hash($mdp_clair, PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO admin (email, mdp) VALUES (:email, :mdp)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email, 'mdp' => $mdp_hash]);
    echo "Admin créé avec succès.";
} catch (PDOException $e) {
    echo "Erreur lors de l'insertion : " . $e->getMessage();
}
