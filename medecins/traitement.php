<?php
// traitement_demande_medecin.php

include '../monapp/connexion.php'; // connexion à la base (PDO)

$error = '';
$success = '';

// Vérifier si formulaire soumis en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données postées
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';
    $adresse = trim($_POST['adresse'] ?? '');
    $matricule = trim($_POST['matricule'] ?? '');
    $specialites = trim($_POST['specialites'] ?? '');
    $disponibilite = trim($_POST['disponibilite'] ?? '');
    $structuresanitaires_id = $_POST['structuresanitaires_id'] ?? null;

    // Vérification des champs obligatoires
    if (!$nom || !$prenom || !$telephone || !$email || !$mdp || !$adresse || !$matricule || !$specialites || !$disponibilite || !$structuresanitaires_id) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    }

    // Validation du fichier uploadé
    if (empty($_FILES['justificatif']['name'])) {
        $error = "Le justificatif (badge/photo) est obligatoire.";
    } else {
        $file = $_FILES['justificatif'];

        // Vérifier l'erreur d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = "Erreur lors de l'upload du fichier.";
        } else {
            // Vérifier le type MIME autorisé (images uniquement)
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!in_array($mime, $allowedTypes)) {
                $error = "Format de fichier non autorisé. Veuillez uploader une image (jpeg, png, gif, webp).";
            }
        }
    }

    if (!$error) {
        // Hash du mot de passe
        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

        // Préparer le nom unique du fichier pour éviter les collisions
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('justif_') . '.' . $ext;
        $uploadDir = __DIR__ . '/../uploads/justificatifs_medecins/'; // dossier d'upload (à créer avec droits)
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $uploadPath = $uploadDir . $filename;

        // Déplacer le fichier uploadé
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $error = "Impossible de sauvegarder le fichier justificatif.";
        } else {
            // Insérer la demande dans la BDD
            $sql = "INSERT INTO demandes_medecins
                (nom, prenom, telephone, email, mdp, adresse, matricule, specialites, disponibilite, structuresanitaires_id, justificatif)
                VALUES
                (:nom, :prenom, :telephone, :email, :mdp, :adresse, :matricule, :specialites, :disponibilite, :structuresanitaires_id, :justificatif)";

            $stmt = $pdo->prepare($sql);
            $res = $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':telephone' => $telephone,
                ':email' => $email,
                ':mdp' => $mdp_hash,
                ':adresse' => $adresse,
                ':matricule' => $matricule,
                ':specialites' => $specialites,
                ':disponibilite' => $disponibilite,
                ':structuresanitaires_id' => $structuresanitaires_id,
                ':justificatif' => $filename,
            ]);

            if ($res) {
                $success = "Votre demande a bien été envoyée. Vous serez contacté après validation.";
            } else {
                $error = "Une erreur est survenue lors de l'enregistrement de votre demande.";
                // Supprimer le fichier uploadé si insertion échoue
                unlink($uploadPath);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<title>Traitement Demande Médecin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light p-5">

<div class="container" style="max-width:600px;">
  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <a href="inscriptionmed.php" class="btn btn-secondary">Retour au formulaire</a>
  <?php elseif ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <a href="login.php" class="btn btn-primary">Se connecter</a>
  <?php else: ?>
    <div class="alert alert-info">Formulaire non soumis correctement.</div>
    <a href="../index.php" class="btn btn-secondary">Retour a l'accueil</a>
  <?php endif; ?>
</div>

</body>
</html>
