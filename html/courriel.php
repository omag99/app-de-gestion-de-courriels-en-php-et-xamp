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
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Table /</span> Courriers</h4>

  <!-- Bouton d'ajout -->
  <div class="mb-3">
    <button class="btn btn-primary" id="addButton"><i class="bx bx-plus me-1"></i> Ajouter un Courriers</button>
  </div>

  <!-- DataTable -->
  <div class="card">
  <br>
    <div class="table-responsive text-nowrap">
      <table id="example" class="table display" style="width:100%">
        <thead>
          <tr>
            <th>Reference</th>
            <th>Expediteur</th>
            <th>Acteur</th>
            <th>Direction</th>
            <th>Date_Réception</th>
            <th>Status</th>
            <th>Notes</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = "
          SELECT 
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
          WHERE status = 'rejeté';
        ";

          $query_run = mysqli_query($con, $query);

          if ($query_run && mysqli_num_rows($query_run) > 0) {
            foreach ($query_run as $courriers) {
              ?>
              <tr>
                <td><?= htmlspecialchars($courriers['reference']); ?></td>
                <td><?= htmlspecialchars($courriers['expediteur_nom'] ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($courriers['sous_expediteur_nom'] ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($courriers['service_nom'] ?? 'N/A'); ?></td>
                <td><?= htmlspecialchars($courriers['date_reception'] ?? 'N/A'); ?></td>
                <td>
                  <form action="traitement/traitement.php" method="POST">
                    <input type="hidden" name="courrier_id" value="<?= $courriers['id_courriers']; ?>">
                    <select name="new_status" class='select2 form-select' onchange="this.form.submit()">
                      <option value="rejeté" <?= $courriers['status'] === 'rejeté' ? 'selected' : ''; ?>>Rejeté</option>
                      <option value="accepté" <?= $courriers['status'] === 'accepté' ? 'selected' : ''; ?>>Accepté</option>
                    </select>
                  </form>
                </td>

                <td>
                  <?= htmlspecialchars(strlen($courriers['notes']) > 30 ? substr($courriers['notes'], 0, 30) . '...' : $courriers['notes']); ?>
                </td>

                <td>
                  <div class="dropdown">
                    <a class="dropdown-item" href="voir_courriel.php?id_courriers=<?= 
                    $courriers['id_courriers']; 
                    ?>">
                      <i class="bx bx-edit-alt me-1"></i> Voir & Modifier
                    </a>
                    <form action="traitement/traitement.php" method="POST" style="display: inline;">
                      <button class="dropdown-item" type="submit" name="delete_courriers"
                        value="<?= 
                        $courriers['id_courriers']; 
                        ?>" 
                        onclick="return confirmation();" 
                        id="button-supprimer">
                        <i class="bx bx-trash me-1"></i> Supprimer
                      </button>
                    </form>
                  </div>
                </td>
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

  <div class="card mt-4">
    <h5 class="card-header">Courriers acceptés</h5>
    <div class="table-responsive text-nowrap">
      <table id="acceptedCouriersTable" class="table display" style="width:100%">
        <thead>
          <tr>
            <th>Référence</th>
            <th>Expéditeur</th>
            <th>Acteur</th>
            <th>Direction</th>
            <th>Date_réception</th>
            <th>Statut</th>
            <th>Notes</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $queryAccepted = " SELECT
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
          WHERE status = 'accepté';
        ";
          $resultAccepted = mysqli_query($con, $queryAccepted);
          if ($resultAccepted && mysqli_num_rows($resultAccepted) > 0) {
            foreach ($resultAccepted as $courrier) {
              echo "<tr>
              <td>" . htmlspecialchars($courrier['reference'] ?? 'N/A') . "</td>
              <td>" . htmlspecialchars($courrier['expediteur_nom'] ?? 'N/A') . "</td>
              <td>" . htmlspecialchars($courrier['sous_expediteur_nom'] ?? 'N/A') . "</td>
              <td>" . htmlspecialchars($courrier['service_nom'] ?? 'N/A') . "</td>
              <td>" . htmlspecialchars($courrier['date_reception'] ?? 'N/A') . "</td>
              <td>
                <form action='traitement/traitement.php' method='POST'>
                    <input type='hidden' name='courrier_id' value='" . htmlspecialchars($courrier['id_courriers']) . "'>
                    <select name='new_status' class='select2 form-select' onchange='this.form.submit()'>
                        <option value='accepté' " . ($courrier['status'] === 'accepté' ? 'selected' : '') . ">Accepté</option>
                        <option value='rejeté' " . ($courrier['status'] === 'rejeté' ? 'selected' : '') . ">Rejeté</option>
                    </select>
                </form>
            </td>
              <td>" . htmlspecialchars(strlen($courriers['notes']) > 30 ? substr($courriers['notes'], 0, 30) . '...' : $courriers['notes']) . "</td>
            </tr>";
            }
          } else {
            echo "<tr><td colspan='7'>Aucun courrier accepté trouvé</td></tr>";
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
        <h5 class="modal-title" id="addProjectModalLabel">Ajouter un courrier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data">

          <!-- Sélection de l'expéditeur -->
          <div class="mb-3">
            <label for="expediteur" class="form-label">Expéditeur</label>
            <select name="expediteur_id" id="expediteur" class="select2 form-select" required>
              <option value="">---- Sélectionnez l'expéditeur ----</option>
              <?php
              $requete = "SELECT nom, id_expediteurs FROM expediteurs ORDER BY id_expediteurs;";
              $retours = mysqli_query($con, $requete);
              while ($retour = mysqli_fetch_array($retours)) {
                echo "<option value='" . $retour["id_expediteurs"] . "'>" . $retour["nom"] . "</option>";
              }
              ?>
            </select>
          </div>

          <!-- Sélection du récepteur -->
          <div class="mb-3">
            <label for="recepteur" class="form-label">Acteur</label>
            <select name="sous_expediteur_id" id="recepteur" class="select2 form-select" required>
              <option value="">---- Sélectionnez l'acteur ----</option>
              <?php
              $requete = "SELECT nom, id_sous_expediteurs FROM sous_expediteurs ORDER BY id_sous_expediteurs;";
              $retours = mysqli_query($con, $requete);
              while ($retour = mysqli_fetch_array($retours)) {
                echo "<option value='" . $retour["id_sous_expediteurs"] . "'>" . $retour["nom"] . "</option>";
              }
              ?>
            </select>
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

          <!-- Date de réception -->
          <div class="mb-3">
            <label for="dateReception" class="form-label">Date de réception</label>
            <input name="date_reception" type="date" class="form-control" id="dateReception" required>
          </div>

          <!-- file -->
          <div class="mb-3">
            <label for="status" class="form-label">Fichier</label>
            <input type="file" name="photo" class="form-control" id="inputGroupFile01">
          </div>

          <!-- Notes -->
          <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea id="notes" name="notes" rows="4" class="form-control" required></textarea>
          </div>

          <!-- Bouton de soumission -->
          <button name="save_courriers" type="submit" class="btn btn-primary">Ajouter</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
include "footer.php";
?>