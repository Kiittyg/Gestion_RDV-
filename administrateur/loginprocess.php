<?php
session_start();
include '../monapp/connexion.php';  // adapte le chemin vers ta connexion PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $mdp = $_POST['mdp'] ?? '';

    if (!$email || !$mdp) {
        $_SESSION['login_error'] = "Merci de remplir tous les champs.";
        header('Location: login.php');
        exit;
    }

    // Recherche admin en base
    $sql = "SELECT * FROM admin WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($mdp, $admin['mdp'])) {
        // Connexion réussie
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        header('Location: dashboard.php');
        exit;
    } else {
        $_SESSION['login_error'] = "Email ou mot de passe incorrect.";
        header('Location: login.php');
        exit;
    }
} else {
    header('Location: login.php');
    exit;
}
