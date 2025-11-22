<?php
session_start();
require '../../dbcon.php';
require '../functionsReference.php';

if (isset($_POST['delete_user'])) {
    $admin_id = mysqli_real_escape_string($con, $_POST['delete_user']);

    $query = "DELETE FROM user WHERE id='$admin_id' ";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Suppression reuissit";
        $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
        header("Location: ../Utilisateurs.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Suppression non reuissit";
        $_SESSION['message_type'] = "error";
        header("Location: ../Utilisateurs.php");
        exit(0);
    }
}

if (isset($_POST['update_user'])) {
    $admin_id = mysqli_real_escape_string($con, $_POST['admin_id']);

    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);
    $role = mysqli_real_escape_string($con, $_POST['role']);

    if ($password === $confirm_password) {
        // Hachage du mot de passe pour plus de sécurité
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $con_hashed_password = password_hash($confirm_password, PASSWORD_BCRYPT);
        $query = "UPDATE user SET nom='$nom', email='$email', password='$hashed_password', confirm_password='$con_hashed_password', role='$role' WHERE id='$admin_id' ";
        $query_run = mysqli_query($con, $query);


        if ($query_run) {
            $_SESSION['message'] = "Modification appliquer avec succès";
            $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
            header("Location: ../Utilisateurs.php");
            exit(0);
        }
        // else {
        //     $_SESSION['message'] = "Modification non appliquer ";
        //     header("Location: modifier_admin.php");
        //     exit(0);
        // }
    } else {
        $_SESSION['message'] = "Modification non appliquer ";
        $_SESSION['message_type'] = "error";
        header("Location: ../Utilisateurs.php");
    }
    ;

}

if (isset($_POST['save_user'])) {
    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($con, $_POST['confirm_password']);
    $role = mysqli_real_escape_string($con, $_POST['role']);

    // Vérification si l'utilisateur existe déjà
    $check_query = "SELECT * FROM user WHERE nom = '$nom' OR email = '$email'";
    $check_query_run = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        // Si l'utilisateur existe déjà
        $_SESSION['message'] = "Cet utilisateur existe déjà.";
        $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
        header("Location: ../Utilisateurs.php");
        exit(0);
    } else {
        // Vérification de la correspondance des mots de passe
        if ($password === $confirm_password) {
            // Hachage du mot de passe pour plus de sécurité
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            $query = "INSERT INTO user (nom, email, password, role) VALUES ('$nom', '$email', '$hashed_password', '$role')";
            $query_run = mysqli_query($con, $query);

            if ($query_run) {
                $_SESSION['message'] = "Création réussie.";
                $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
                header("Location: ../Utilisateurs.php");
                exit(0);
            } else {
                // Gestion des erreurs d'ajout dans la base de données
                $_SESSION['message'] = "Échec de la création. Veuillez réessayer.";
                $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
                header("Location: ../Utilisateurs.php");
                exit(0);
            }
        } else {
            // Message si les mots de passe ne correspondent pas
            $_SESSION['message'] = "Les mots de passe ne correspondent pas.";
            $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
            header("Location: ../Utilisateurs.php");
            exit(0);
        }
    }
}
///  code de traitement user///



///  code de traitement expediteur///
if (isset($_POST['delete_expediteurs'])) {
    $expediteurs_id = mysqli_real_escape_string($con, $_POST['delete_expediteurs']);

    $query = "DELETE FROM expediteurs WHERE id_expediteurs='$expediteurs_id' ";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Suppression reuissit";
        $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
        header("Location: ../Expediteurs.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Suppression non reuissit";
        $_SESSION['message_type'] = "error";
        header("Location: ../Expediteurs.php");
        exit(0);
    }
}

if (isset($_POST['update_expediteurs'])) {
    $expediteurs_id = mysqli_real_escape_string($con, $_POST['expediteurs_id']);

    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $service_id  = mysqli_real_escape_string($con, $_POST['service_id']);

    $query = "UPDATE expediteurs SET nom='$nom', contact='$contact', service_id='$service_id' WHERE id_expediteurs='$expediteurs_id' ";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Modification appliquer avec succès";
        $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
        header("Location: ../Expediteurs.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Modification non appliquer ";
        $_SESSION['message_type'] = "error";
        header("Location: ../Expediteurs.php");
        exit(0);
    }
    ;

}


if (isset($_POST['save_expediteurs'])) {
    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $service_id  = mysqli_real_escape_string($con, $_POST['service_id']);

    // Vérification si l'utilisateur existe déjà
    $check_query = "SELECT * FROM expediteurs WHERE nom = '$nom' ";
    $check_query_run = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        // Si l'utilisateur existe déjà
        $_SESSION['message'] = "Ce nom d'utilisateur existe déjà.";
        $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
        header("Location: ../Expediteurs.php");
        exit(0);
    } else {
        $query = "INSERT INTO expediteurs (nom,contact,service_id) VALUES ('$nom','$contact','$service_id')";
        $query_run = mysqli_query($con, $query);

        if ($query_run) {
            $_SESSION['message'] = "Création réussie.";
            $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
            header("Location: ../Expediteurs.php");
            exit(0);
        } else {
            // Gestion des erreurs d'ajout dans la base de données
            $_SESSION['message'] = "Échec de la création. Veuillez réessayer.";
            $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
            header("Location: ../Expediteurs.php");
            exit(0);
        }

    }
}



///  code de traitement sous_expediteurs///
if (isset($_POST['delete_sous_expediteurs'])) {
    $sous_expediteurs_id = mysqli_real_escape_string($con, $_POST['delete_sous_expediteurs']);

    $query = "DELETE FROM sous_expediteurs WHERE id_sous_expediteurs='$sous_expediteurs_id' ";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Suppression reuissit";
        $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
        header("Location: ../sous_expediteurs.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Suppression non reuissit";
        $_SESSION['message_type'] = "error";
        header("Location: ../sous_expediteurs.php");
        exit(0);
    }
}

if (isset($_POST['update_sous_expediteurs'])) {
    $sous_expediteurs_id = mysqli_real_escape_string($con, $_POST['sous_expediteurs_id']);

    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);

    $query = "UPDATE sous_expediteurs SET nom='$nom', contact='$contact' WHERE id_sous_expediteurs='$sous_expediteurs_id' ";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Modification appliquer avec succès";
        $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
        header("Location: ../sous_expediteurs.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Modification non appliquer ";
        $_SESSION['message_type'] = "error";
        header("Location: ../sous_expediteurs.php");
        exit(0);
    }
    ;

}


if (isset($_POST['save_sous_expediteurs'])) {
    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);


    // Vérification si l'utilisateur existe déjà
    $check_query = "SELECT * FROM sous_expediteurs WHERE contact = '$contact' ";
    $check_query_run = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        // Si l'utilisateur existe déjà
        $_SESSION['message'] = "Cet utilisateur existe déjà.";
        $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
        header("Location: ../sous_expediteurs.php");
        exit(0);
    } else {
        $query = "INSERT INTO sous_expediteurs (nom, contact) VALUES ('$nom', '$contact')";
        $query_run = mysqli_query($con, $query);

        if ($query_run) {
            $_SESSION['message'] = "Création réussie.";
            $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
            header("Location: ../sous_expediteurs.php");
            exit(0);
        } else {
            // Gestion des erreurs d'ajout dans la base de données
            $_SESSION['message'] = "Échec de la création. Veuillez réessayer.";
            $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
            header("Location: ../sous_expediteurs.php");
            exit(0);
        }

    }
}



///  code de traitement services///
if (isset($_POST['delete_services'])) {
    $services_id = mysqli_real_escape_string($con, $_POST['delete_services']);

    $query = "DELETE FROM services WHERE id_services='$services_id' ";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Suppression reuissit";
        $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
        header("Location: ../Services.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Suppression non reuissit";
        $_SESSION['message_type'] = "error";
        header("Location: ../Services.php");
        exit(0);
    }
}

if (isset($_POST['update_services'])) {
    $services_id = mysqli_real_escape_string($con, $_POST['services_id']);

    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $description = mysqli_real_escape_string($con, $_POST['description']);

    $query = "UPDATE services SET nom='$nom', description='$description' WHERE id_services='$services_id' ";
    $query_run = mysqli_query($con, $query);

    if ($query_run) {
        $_SESSION['message'] = "Modification appliquer avec succès";
        $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
        header("Location: ../Services.php");
        exit(0);
    } else {
        $_SESSION['message'] = "Modification non appliquer ";
        $_SESSION['message_type'] = "error";
        header("Location: ../Services.php");
        exit(0);
    }
    ;

}

if (isset($_POST['save_services'])) {
    $nom = mysqli_real_escape_string($con, $_POST['nom']);
    $description = mysqli_real_escape_string($con, $_POST['description']);


    // Vérification si l'utilisateur existe déjà
    $check_query = "SELECT * FROM services WHERE description = '$description' ";
    $check_query_run = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        // Si l'utilisateur existe déjà
        $_SESSION['message'] = "Cet utilisateur existe déjà.";
        $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
        header("Location: ../Services.php");
        exit(0);
    } else {
        $query = "INSERT INTO services (nom, description) VALUES ('$nom', '$description')";
        $query_run = mysqli_query($con, $query);

        if ($query_run) {
            $_SESSION['message'] = "Création réussie.";
            $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
            header("Location: ../Services.php");
            exit(0);
        } else {
            // Gestion des erreurs d'ajout dans la base de données
            $_SESSION['message'] = "Échec de la création. Veuillez réessayer.";
            $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
            header("Location: ../Services.php");
            exit(0);
        }

    }
}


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
    $chemin = "../mes_fichiers/" . $photo;     // $chemin = "image/" ==le lien de l'image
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

if (isset($_POST['save_courriers'])) {

    $expediteur_id = mysqli_real_escape_string($con, $_POST['expediteur_id']);
    $sous_expediteur_id = mysqli_real_escape_string($con, $_POST['sous_expediteur_id']);
    $service_id = mysqli_real_escape_string($con, $_POST['service_id']);
    $date_reception = mysqli_real_escape_string($con, $_POST['date_reception']);
    $photo = mysqli_real_escape_string($con, $_POST['photo']);
    $notes = mysqli_real_escape_string($con, $_POST['notes']);
        // Générer une référence automatique de 10 caractères
    $reference = generateReference(10);
    // Vérification si l'utilisateur existe déjà
    $check_query = "SELECT * FROM courriers WHERE reference = '$reference' ";
    $check_query_run = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_query_run) > 0) {
        // Si l'utilisateur existe déjà
        $_SESSION['message'] = "Cet utilisateur existe déjà.";
        $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
        header("Location: ../courriel.php");
        exit(0);
    } else {

        $photo = $_FILES['photo']['name']; //le nom de la courses et name son introduction ////// == name="course"
        $chemin = "../mes_fichiers/" . $photo;     // $chemin = "image/" ==le lien de l'image
        move_uploaded_file($_FILES['photo']['tmp_name'], $chemin);

        $query = "INSERT INTO courriers (expediteur_id,sous_expediteur_id,service_id,date_reception,photo,notes,reference)
        VALUES ('$expediteur_id','$sous_expediteur_id','$service_id','$date_reception','$photo','$notes','$reference')";
        $query_run = mysqli_query($con, $query);

        if ($query_run) {
            $_SESSION['message'] = "Création réussie.";
            $_SESSION['message_type'] = "success"; // Utilisé pour afficher une alerte en vert
            header("Location: ../courriel.php");
            exit(0);
        } else {
            // Gestion des erreurs d'ajout dans la base de données
            $_SESSION['message'] = "Échec de la création. Veuillez réessayer.";
            $_SESSION['message_type'] = "error"; // Utilisé pour afficher une alerte en rouge
            header("Location: ../courriel.php");
            exit(0);
        }

    }
}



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