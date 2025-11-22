<?php
session_start();
require '../dbcon.php';
include "header.php";

// Vérification du paramètre de service
$serviceId = isset($_GET['service_id']) ? intval($_GET['service_id']) : 0;

// Si aucun service n'est sélectionné, afficher un message
if ($serviceId === 0) {
    echo "<p>Veuillez sélectionner un service.</p>";
    exit;
}

$query = "SELECT courriers.id_courriers, courriers.reference, courriers.date_reception, services.nom AS service_nom
          FROM courriers
          LEFT JOIN services ON courriers.service_id = services.id_services
          WHERE courriers.service_id = ?
          ORDER BY courriers.date_reception";

$stmt = $con->prepare($query);
$stmt->bind_param("i", $serviceId);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    echo '<div class="container mt-5">';
    echo '<h1 class="mb-4">Liste des Courriers pour le Service Sélectionné</h1>';

    $currentService = null;
    echo '<div class="list-group">';

    while ($row = $result->fetch_assoc()) {
        if ($currentService === null) {
            $currentService = $row['service_nom'];
            echo '<h4 class="mt-4">Service : ' . htmlspecialchars($currentService) . '</h4>';
        }

        echo '<a href="#" class="list-group-item list-group-item-action">';
        echo 'Référence : ' . htmlspecialchars($row['reference']) . ' - Reçu le ' . htmlspecialchars($row['date_reception']);
        echo '</a>';
    }

    echo '</div>';
    echo '</div>';
} else {
    echo '<p>Aucun courrier trouvé pour ce service.</p>';
}

$stmt->close();
$con->close();

include "footer.php";
?>
