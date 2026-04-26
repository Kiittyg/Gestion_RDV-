<?php
session_start();

// Détruire toutes les variables de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Redirection vers la page de login
header('Location: ../index.php');
exit;
