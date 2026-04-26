
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS (dans le <head>) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Document</title>
</head>
<body>
    <?php
session_start();
if ($_SESSION['role'] !== 'secretaire') {
    header("Location: login.php");
    exit;
}
echo "Bienvenue " . $_SESSION['nom'] . ", vous êtes connecté comme secrétaire.";
echo "<br><a href='secretaires/planning.php'>Voir tous les rendez-vous</a>";
?>
    <!-- Optionnel : Bootstrap JS (en bas du <body>) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


