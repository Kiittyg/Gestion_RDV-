<?php
session_start();
include '../monapp/connexion.php'; // ta connexion PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $mdp = $_POST['mdp'] ?? '';

    if (!$email || !$mdp) {
        $error = "Veuillez saisir votre email et mot de passe.";
    } else {
        $roles = ['patients' => 'patient', 'secretaires' => 'secretaire', 'medecins' => 'medecin'];
        $user = null;
        $userRole = null;

        foreach ($roles as $table => $role) {
            $sql = "SELECT * FROM $table WHERE email = :email LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result && password_verify($mdp, $result['mdp'])) {
                $user = $result;
                $userRole = $role;
                break;
            }
        }

        if ($user) {
            // Connexion réussie
            $_SESSION['user'] = $user;
            $_SESSION['role'] = $userRole;
            // Redirection selon le rôle
            if ($userRole === 'patient') {
                header('Location:../patients/dashboard.php');
            } elseif ($userRole === 'secretaire') {
                header('Location: ../secretaires/dashboard.php');
            } elseif ($userRole === 'medecin') {
                header('Location: ../medecins/dashboard.php');
            }
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
?>