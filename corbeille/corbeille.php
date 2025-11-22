<?php
require '../dbcon.php';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion archive</title>
    <!-- Lien vers le fichier CSS -->
    <link rel="stylesheet" href="styles.css"> <!-- Chemin vers votre fichier CSS -->
    <!-- Optionnel : Inclure Bootstrap si nécessaire -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />
</head>

<body>

    <div class="container mt-5">
        <!-- Bouton Retour -->
        <button onclick="history.back()" class="btn btn-secondary mb-3">Retour</button>
        <h2 class="text-center mb-4">Archives</h2>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Table Source</th>
                    <th>Données</th>
                    <th>Date de Suppression</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
    <?php
    $sql = "SELECT * FROM corbeille";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        while ($Corbeille = $result->fetch_assoc()) {
            $data = json_decode($Corbeille['Données'], true);

            // Vérification si les champs Nom, Prenom, et Email existent
            $reference = isset($data['reference']) ? $data['reference'] : "N/A";
            $date_reception= isset($data['date_reception']) ? $data['date_reception'] : "N/A";
            $status = isset($data['status']) ? $data['status'] : "N/A";

            echo "<tr>
                <td>{$Corbeille['ID']}</td>
                <td>{$Corbeille['Table_Source']}</td>
                <td>
                    <strong>reference:</strong> $reference<br>
                    <strong>date_reception:</strong> $date_reception<br>
                    <strong>status:</strong> $status
                </td>
                <td>{$Corbeille['Date_Suppression']}</td>
                <td>
                    <button class='btn btn-success' onclick='restaurer({$Corbeille['ID']})'>Restaurer</button>
                    <button class='btn btn-danger' onclick='supprimerDefinitivement({$Corbeille['ID']})'>Supprimer Définitivement</button>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='5' class='text-center'>Aucun enregistrement trouvé.</td></tr>";
    }
    ?>
</tbody>

        </table>
    </div>

    <script>
        function restaurer(id) {
            if (confirm("Voulez-vous vraiment restaurer cet enregistrement ?")) {
                window.location.href = "restaurer.php?id=" + id;
            }
        }

        function supprimerDefinitivement(id) {
            if (confirm("Voulez-vous vraiment supprimer définitivement cet enregistrement ?")) {
                window.location.href = "supprimer_definitivement.php?id=" + id;
            }
        }
    </script>

</body>

</html>
<?php
$con->close();
?>