<?php
include '../monapp/connexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Récupérer la demande
    $stmt = $pdo->prepare("SELECT * FROM demandes_medecins WHERE id = ?");
    $stmt->execute([$id]);
    $demande = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($demande) {
        // Insérer dans la table medecins
        $insert = $pdo->prepare("INSERT INTO medecins (nom, prenom, email,mdp, telephone, adresse, matricule,specialites,disponibilite, structuresanitaires_id, justificatif) VALUES (?, ?, ?,?, ?, ?, ?, ?, ?,?,?)");
        $insert->execute([
            $demande['nom'],
            $demande['prenom'],
            $demande['email'],
             $demande['mdp'],
            $demande['telephone'],
            $demande['adresse'],
            $demande['matricule'],
             $demande['specialites'], 
             $demande['disponibilite'],
            $demande['structuresanitaires_id'],
            $demande['justificatif']
        ]);

        // Supprimer la demande ou mettre à jour statut
        $pdo->prepare("DELETE FROM demandes_medecins WHERE id = ?")->execute([$id]);
        // ou
        // $pdo->prepare("UPDATE demandes_medecins SET statut = 'validee' WHERE id = ?")->execute([$id]);
    }
    // Après la mise à jour en base, tu fais une redirection :

     echo '<div style="padding:20px; background:#d4edda; color:#155724; border:1px solid #c3e6cb;">
            ✅ Demande validée avec succès. <br><br>
            <a href="dashboard.php" style="color:#155724; text-decoration:underline;">Retour au tableau de bord</a>
        </div>';
    } else {
        echo "Demande introuvable.";
   
}




   

?>
