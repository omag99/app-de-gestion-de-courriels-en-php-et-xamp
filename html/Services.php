<?php
session_start();
require '../dbcon.php';
include "header.php";
?>

<?php
if (isset($_SESSION['message'])) {
    ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $_SESSION['message']; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
    </div>
    <?php
    unset($_SESSION['message']);
}
?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Table /</span> Directions</h4>

    <!-- Bouton d'ajout -->
    <div class="mb-3">
        <button class="btn btn-primary" id="addButton"><i class="bx bx-plus me-1"></i> Ajouter un Direction</button>
    </div>

    <!-- DataTable -->
    <div class="card">
    <br>
        <div class="table-responsive text-nowrap">
            <table id="example" class="table display" style="width:100%">
    <thead>
    <tr>
        <th>Nom_Direction</th>
        <th>Description</th>
        <th>Nombre de Courriers</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>
    <?php
    // Requête SQL pour récupérer les services avec le nombre de courriers
    $query = "
        SELECT services.id_services, services.nom, services.description, COUNT(courriers.id_courriers) AS nb_courriers
        FROM services
        LEFT JOIN courriers ON courriers.service_id = services.id_services
        GROUP BY services.id_services;
    ";

    $query_run = mysqli_query($con, $query);

    if (mysqli_num_rows($query_run) > 0) {
        foreach ($query_run as $services) {
            ?>
            <tr>
                <td>
                    <i class="fab fa-bootstrap fa-lg text-primary me-3"></i>
                    <strong>
                        <?= $services['nom']; ?>
                    </strong>
                </td>
                <td>
                    <?= $services['description']; ?>
                </td>
                <td>
    <a href="liste_courrier.php?service_id=<?= $services['id_services']; ?>" class="">
        Voir les courriers par service (<?= $services['nb_courriers']; ?>)
    </a>
</td>

                <td>
                    <div class="dropdown">
                        <a class="dropdown-item" href="voir_services.php?id_services=<?= $services['id_services']; ?>">
                            <i class="bx bx-edit-alt me-1"></i> Voir & Modifier</a>
                        <form action="traitement/traitement.php" method="POST">
                            <button class="dropdown-item" type="submit" name="delete_services" value="<?= $services['id_services']; ?>" onclick="return confirmation();">
                                <i class="bx bx-trash me-1"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php
        }
    } else {
        echo "<h5> Aucun services </h5>";
    }
    ?>
</tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal for Adding Project -->
<div class="modal fade" id="addProjectModal" tabindex="-1" aria-labelledby="addProjectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProjectModalLabel">Ajouter Direction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="projectName" class="form-label">Nom Direction</label>
                        <input name="nom" type="text" class="form-control" id="projectName" required>
                    </div>

                    <div class="mb-3">
                        <label for="projectName" class="form-label">Description</label>
                        <input name="description" type="text" class="form-control" id="projectName" required>
                    </div>

                    <button name="save_services" type="submit" class="btn btn-primary">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include "footer.php";
?>