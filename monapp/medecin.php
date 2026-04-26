<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php
session_start();
if ($_SESSION['role'] !== 'medecin') {
    header("Location: login.php");
    exit;
}
echo "Bienvenue Dr " . $_SESSION['nom'] . ", vous êtes connecté.";
echo "<br><a href='medecins/afficher_planning.php'>Voir planning</a>";
?>
