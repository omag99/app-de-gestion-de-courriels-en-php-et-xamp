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
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Table /</span> Expéditeurs</h4>

    <!-- Bouton d'ajout -->
    <div class="mb-3">
        <button class="btn btn-primary" id="addButton"><i class="bx bx-plus me-1"></i> Ajouter un Expéditeur</button>
    </div>

    <!-- DataTable -->
    <div class="card">
    <br>
        <div class="table-responsive text-nowrap">
            <table id="example" class="table display" style="width:100%">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Contact</th>
                        <th>Service_Nom</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT
                                expediteurs.id_expediteurs,
                                expediteurs.contact AS expediteur_contact,
                                expediteurs.nom AS expediteur_nom,
                                services.nom AS service_nom
                            FROM expediteurs
                            LEFT JOIN services ON expediteurs.service_id = services.id_services
                            ";

                    $query_run = mysqli_query($con, $query);

                    if (mysqli_num_rows($query_run) > 0) {
                        foreach ($query_run as $expediteurs) {
                            ?>
                            <tr>
                                <td>
                                    <i class="fab fa-bootstrap fa-lg text-primary me-3"></i> <strong>
                                        <?= $expediteurs['expediteur_nom']; ?>
                                    </strong>
                                </td>
                                <td>
                                    <?= $expediteurs['expediteur_contact']; ?>
                                </td>
                                <td>
                                    <?= $expediteurs['service_nom']; ?>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <a class="dropdown-item" href="voir_expediteurs.php?id_expediteurs=<?= $expediteurs['id_expediteurs']; ?>">
                                            <i class="bx bx-edit-alt me-1"></i> Voir & Modifier</a>
                                        <form action="traitement/traitement.php" method="POST">
                                            <button class="dropdown-item" type="submit" name="delete_expediteurs"
                                                value="<?= $expediteurs['id_expediteurs']; ?>" onclick="return confirmation();"
                                                id="button-supprimer">
                                                <i class="bx bx-trash me-1"></i>
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<h5> Aucun Expediteur </h5>";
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
                <h5 class="modal-title" id="addProjectModalLabel">Ajouter Expediteur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                        <label for="projectName" class="form-label">Nom</label>
                        <input name="nom" type="text" class="form-control" id="projectName" required>
                    </div>

                    <!-- Sélection du service -->
                    <div class="mb-3">
                        <label for="service" class="form-label">Direction</label>
                        <select name="service_id" id="service" class="select2 form-select" required>
                        <option value="">---- Sélectionnez la direction ----</option>
                        <?php
                        $requete = "SELECT nom, id_services FROM services ORDER BY id_services;";
                        $retours = mysqli_query($con, $requete);
                        while ($retour = mysqli_fetch_array($retours)) {
                            echo "<option value='" . $retour["id_services"] . "'>" . $retour["nom"] . "</option>";
                        }
                        ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="projectName" class="form-label">Contact</label>
                        <input name="contact" type="text" class="form-control" id="projectName" required>
                    </div>

                    <button name="save_expediteurs" type="submit" class="btn btn-primary">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include "footer.php";
?>