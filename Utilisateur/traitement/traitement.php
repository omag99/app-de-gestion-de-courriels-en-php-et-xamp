<?php
session_start();
require '../../dbcon.php';
require '../functionsReference.php';


///  code de traitement courriers///
if (isset($_POST['delete_courriers'])) { 
    $courriers_id = mysqli_real_escape_string($con, $_POST['delete_courriers']);

    // Récupérer les données avant suppression
    $select_query = "SELECT * FROM courriers WHERE id_courriers='$courriers_id'";
    $select_result = mysqli_query($con, $select_query);

    if ($select_result && mysqli_num_rows($select_result) > 0) {
        $user_data = mysqli_fetch_assoc($select_result);

        // Encodage JSON sécurisé
        $data_json = json_encode($user_data, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
        $date_suppression = date('Y-m-d H:i:s');

        // Insérer les données supprimées dans la table Corbeille
        $insert_query = "INSERT INTO corbeille (Table_Source, Données, Date_Suppression) VALUES ('courriers', '$data_json', '$date_suppression')";
        $insert_result = mysqli_query($con, $insert_query);

        if ($insert_result) {
            // Supprimer les données après les avoir sauvegardées
            $delete_query = "DELETE FROM courriers WHERE id_courriers='$courriers_id'";
            $delete_result = mysqli_query($con, $delete_query);

            if ($delete_result) {
                $_SESSION['message'] = "Utilisateur supprimé et déplacé dans la corbeille avec succès.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur lors de la suppression de l'utilisateur.";
                $_SESSION['message_type'] = "error";
            }
        } else {
            $_SESSION['message'] = "Erreur lors de l'ajout des données à la corbeille.";
            $_SESSION['message_type'] = "error";
        }
    } else {
        $_SESSION['message'] = "Utilisateur introuvable.";
        $_SESSION['message_type'] = "error";
    }

    // Redirection
    header("Location: ../courriel.php");
    exit(0);
}


if (isset($_POST['update_courriers'])) {
    $courriers_id = mysqli_real_escape_string($con, $_POST['courriers_id']);

    $expediteur_id = mysqli_real_escape_string($con, $_POST['expediteur_id']);
    $sous_expediteur_id = mysqli_real_escape_string($con, $_POST['sous_expediteur_id']);
    $service_id = mysqli_real_escape_string($con, $_POST['service_id']);
    $date_reception = mysqli_real_escape_string($con, $_POST['date_reception']);
    $photo = mysqli_real_escape_string($con, $_POST['photo']);
    $notes = mysqli_real_escape_string($con, $_POST['notes']);

    $photo = $_FILES['photo']['name']; //le nom de la courses et name son introduction ////// == name="course"
    $chemin = "../../html/mes_fichiers/" . $photo;     // $chemin = "image/" ==le lien de l'image
    move_uploaded_file($_FILES['photo']['tmp_name'], $chemin);

    $query = "UPDATE courriers SET
    expediteur_id = '$expediteur_id',
    sous_expediteur_id = '$sous_expediteur_id',
    service_id = '$service_id',
    date_reception = '$date_reception',
    photo = '$photo',
    notes = '$notes'
    WHERE id_courriers = '$courriers_id'";

    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Modification appliquer avec succès";
        $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
        header("Location: ../courriel.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Modification non appliquer ";
        $_SESSION['message_type'] = "error";
        header("Location: ../courriel.php");
        exit(0);
    }
    ;

}


// inserer
if (!isset($_SESSION['id'])) {
    $_SESSION['message'] = "Vous devez être connecté.";
    $_SESSION['message_type'] = "error";
    header("Location: ../../index.php");
    exit();
}
if (isset($_POST['save_courriers'])) {
    $user_id = $_SESSION['id'];
    if (!$user_id) {
        $_SESSION['message'] = "Utilisateur non reconnu.";
        $_SESSION['message_type'] = "error";
        header("Location: ../courriel.php");
        exit();
    }

    $expediteur_id = mysqli_real_escape_string($con, $_POST['expediteur_id']);
    $sous_expediteur_id = mysqli_real_escape_string($con, $_POST['sous_expediteur_id']);
    $service_id = mysqli_real_escape_string($con, $_POST['service_id']);
    $date_reception = mysqli_real_escape_string($con, $_POST['date_reception']);
    $notes = mysqli_real_escape_string($con, $_POST['notes']);

    // Générer une référence automatique
    $reference = generateReference(10);

    // Vérifier si la référence existe déjà
    $check_query = "SELECT * FROM courriers WHERE reference = '$reference'";
    $check_query_run = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        $_SESSION['message'] = "Ce courrier existe déjà.";
        $_SESSION['message_type'] = "error";
        header("Location: ../courriel.php");
        exit();
    }

    // Gestion du fichier photo
    $photo = $_FILES['photo']['name']; //le nom de la courses et name son introduction ////// == name="course"
    $chemin = "../../html/mes_fichiers/" . $photo;     // $chemin = "image/" ==le lien de l'image
    move_uploaded_file($_FILES['photo']['tmp_name'], $chemin);

    // Insérer le courrier
    $query = "INSERT INTO courriers
    (expediteur_id, sous_expediteur_id, service_id, date_reception, photo, notes, reference, user_id)
        VALUES
    ('$expediteur_id', '$sous_expediteur_id', '$service_id', '$date_reception', '$photo', '$notes', '$reference', '$user_id')";

    if (mysqli_query($con, $query)) {
        $_SESSION['message'] = "Création réussie.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Échec de la création.";
        $_SESSION['message_type'] = "error";
    }

    header("Location: ../courriel.php");
    exit();
}
// fin insertion



// modification des status
if (isset($_POST['courrier_id']) && isset($_POST['new_status'])) {
    $courrierId = $_POST['courrier_id'];
    $newStatus = $_POST['new_status'];
    
    $updateQuery = "UPDATE courriers SET status = ? WHERE id_courriers = ?";
    $stmt = $con->prepare($updateQuery);
    $stmt->bind_param("si", $newStatus, $courrierId);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Le statut du courrier a été mis à jour.";
    } else {
        $_SESSION['message'] = "Erreur lors de la mise à jour du statut.";
    }
    header("Location: ../courriel.php");
    exit();
}