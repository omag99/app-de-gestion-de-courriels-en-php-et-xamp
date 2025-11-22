<?php

if (!isset($_SESSION['id'])) {
    // Redirigez vers la page de connexion si l'utilisateur n'est pas authentifié
    header("Location: login.php");
    exit();
}

require '../dbcon.php';

?>
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y ">
        <div class="row">
        <div class="container-xxl flex-grow-1 container-p-y order-2 order-md-3">
                <div class="card">
                    <div class="d-flex align-items-end row ">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">
                                    <?php echo htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8'); ?> 🎉
                                </h5>
                                <p class='mb-4'>
                                    Bienvenue,administrateur <span
                                        class='fw-bold'><?php echo htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    ! Vous avez accompli <span class='fw-bold'></span> de vos tâches aujourd'hui.
                                    Continuez ainsi !
                                </p>

                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">
                            <div class="card-body pb-0 px-0 px-md-4">
                                <img src="../assets/img/illustrations/man-with-laptop-light.png" height="140"
                                    alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                    data-app-light-img="illustrations/man-with-laptop-light.png" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total  table 1 -->
            <div class="container-xxl flex-grow-1 container-p-y order-2 order-md-3">
                <div class="card">
                    <div class="row row-bordered g-0">
                        <div class="col-md-12">
                            <h5 class="card-header m-0 me-2 pb-3">Courriers</h5>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="revenueTable" class="table table-bordered display" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Reference</th>
                                                <th>Expediteur</th>
                                                <th>Acteur</th>
                                                <th>Status</th>
                                                <th>Notes</th>
                                                <!-- <th>Actions</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $user_id = $_SESSION['id']; // Récupération de l'ID de l'utilisateur connecté

                                            $query = " SELECT 
                                                courriers.id_courriers,
                                                courriers.reference,
                                                courriers.date_reception,
                                                courriers.status,
                                                courriers.notes,
                                                expediteurs.nom AS expediteur_nom,
                                                sous_expediteurs.nom AS sous_expediteur_nom,
                                                services.nom AS service_nom
                                            FROM courriers 
                                            LEFT JOIN expediteurs ON courriers.expediteur_id = expediteurs.id_expediteurs
                                            LEFT JOIN sous_expediteurs ON courriers.sous_expediteur_id = sous_expediteurs.id_sous_expediteurs
                                            LEFT JOIN services ON courriers.service_id = services.id_services
                                            WHERE courriers.user_id = '$user_id'AND courriers.status = 'rejeté'";
                                            // Filtrer par l'utilisateur connecté

                                            $query_run = mysqli_query($con, $query);
                                            if ($query_run && mysqli_num_rows($query_run) > 0) {
                                                foreach ($query_run as $courriers) {
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?= htmlspecialchars($courriers['reference']); ?>
                                                        </td>
                                                        <td>
                                                            <?= htmlspecialchars($courriers['expediteur_nom'] ?? 'N/A'); ?>
                                                        </td>
                                                        <td>
                                                            <?= htmlspecialchars($courriers['sous_expediteur_nom'] ?? 'N/A'); ?>
                                                        </td>
                                                        <td>
                                                            <?= htmlspecialchars($courriers['status'] ?? 'N/A'); ?>
                                                        </td>
                                                        <td>
                                                            <?= htmlspecialchars(strlen($courriers['notes']) > 30 ? substr($courriers['notes'], 0, 30) . '...' : $courriers['notes']); ?>
                                                        </td>
                                                        <!-- <td>
                                                            <div class="dropdown">
                                                                <a class="dropdown-item"
                                                                    href="voir_courriel.php?id_courriers=<?= 
                                                                    $courriers['id_courriers']; 
                                                                    ?>">
                                                                    <i class="bx bx-edit-alt me-1"></i> Modifier
                                                                </a>
                                                                <form action="traitement/traitement.php" method="POST"
                                                                    style="display: inline;">
                                                                    <button class="dropdown-item" type="submit"
                                                                        name="delete_courriers"
                                                                        value="<?= 
                                                                        $courriers['id_courriers']; 
                                                                        ?>"
                                                                        onclick="return confirmation();" id="button-supprimer">
                                                                        <i class="bx bx-trash me-1"></i> Supprimer
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td> -->
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                echo "<tr><td colspan='8'><h5>Aucun courriers trouvé</h5></td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
                <div class="row">

                </div>
            </div>
        </div>
        <div class="row">

        </div>
    </div>
    <!-- / Content -->