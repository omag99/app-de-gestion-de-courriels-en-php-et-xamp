<?php
require '../dbcon.php';

$id = $_GET['id'];

// Définir l'encodage UTF-8 pour la connexion
$con->set_charset("utf8mb4");

// Récupérer les données de la corbeille
$sql = "SELECT * FROM Corbeille WHERE ID = $id";
$result = $con->query($sql);

if ($result && $result->num_rows > 0) {
    $Corbeille = $result->fetch_assoc();
    $table = $Corbeille['Table_Source'];
    $data = json_decode($Corbeille['Données'], true);

    // Liste des colonnes valides pour la table `Stagiaire`
    $valid_columns = [
        "id_courriers", "reference", "expediteur_id", "sous_expediteur_id", "service_id",
        "date_reception", "status", "notes", "Type_Stage",
        "created_at"
    ];

    // Préparer la requête d'insertion dynamique
    $columns = [];
    $values = [];

    function normalize_column($column) {
        $search = ['é', 'è', 'ê', 'ë', 'à', 'â', 'ç', 'ù', 'ô', 'î'];
        $replace = ['e', 'e', 'e', 'e', 'a', 'a', 'c', 'u', 'o', 'i'];
        return str_replace($search, $replace, $column);
    }

    foreach ($data as $key => $value) {
        // Normaliser les noms de colonnes et valeurs
        $column = mysqli_real_escape_string($con, mb_convert_encoding($key, 'UTF-8', 'auto'));
        $val = mysqli_real_escape_string($con, mb_convert_encoding($value, 'UTF-8', 'auto'));

        // Remplacer les caractères spéciaux dans le nom de colonne
        $column = normalize_column($column);

        // Vérifier si le nom de colonne est valide
        if (in_array($column, $valid_columns)) {
            $columns[] = "`" . $column . "`";
            $values[] = "'" . $val . "'";
        }
    }

    $columns_list = implode(", ", $columns);
    $values_list = implode(", ", $values);

    $sql_restore = "INSERT INTO `$table` ($columns_list) VALUES ($values_list)";

    // Exécuter la requête d'insertion
    if ($con->query($sql_restore)) {
        // Supprimer l'entrée de la corbeille après restauration
        $sql_delete = "DELETE FROM Corbeille WHERE ID = $id";
        $con->query($sql_delete);
        header("Location: ../html/courriel.php");
    } else {
        echo "Erreur lors de la restauration : " . $con->error;
    }
} else {
    echo "Aucune donnée trouvée pour cet ID.";
}

$con->close();
?>
