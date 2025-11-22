<?php
require '../dbcon.php';

$id = $_GET['id'];

// Supprimer l'entrée de la corbeille
$sql = "DELETE FROM Corbeille WHERE ID = $id";

if ($con->query($sql)) {
    header("Location: ../html/courriel.php");
} else {
    echo "Erreur lors de la suppression : " . $con->error;
}

$con->close();
?>
