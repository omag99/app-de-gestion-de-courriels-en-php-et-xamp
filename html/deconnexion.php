<?php
session_start();
require '../dbcon.php';
// Mettre à jour le statut de l'utilisateur à "déconnecté"
if (isset($_SESSION['id'])) {
    $queryUpdateStatus = "UPDATE `user` SET `status` = 'déconnecté' WHERE `id` = ?";

    // Vérifiez que la connexion existe avant d'exécuter la requête
    if ($con) {
        $stmt = $con->prepare($queryUpdateStatus);
        $stmt->bind_param('i', $_SESSION['id']);
        $stmt->execute();
    } else {
        // Affichez un message d'erreur si la connexion échoue
        echo "Erreur de connexion à la base de données.";
    }
}

session_unset();

session_destroy();

header('Location: ../index.php');
exit();
?>
