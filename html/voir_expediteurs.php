<?php
session_start();
require '../dbcon.php';
include "header.php";
?>

<!-- Content wrapper -->
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Voir & Modifier /</span> Expediteur</h4>

    <div class="row">
      <div class="col-md-12">
        <div class="card mb-4">
          <?php
          if (isset($_GET['id_expediteurs'])) {
              $expediteurs_id = mysqli_real_escape_string($con, $_GET['id_expediteurs']);
              $query = 
              " SELECT
                    expediteurs.id_expediteurs,
                    expediteurs.contact AS expediteur_contact,
                    expediteurs.nom AS expediteur_nom,
                    services.nom AS service_nom
                FROM expediteurs
                LEFT JOIN services ON expediteurs.service_id = services.id_services
              WHERE id_expediteurs = '$expediteurs_id'";
              $query_run = mysqli_query($con, $query);

              if ($query_run && mysqli_num_rows($query_run) > 0) {
                  $expediteurs = mysqli_fetch_array($query_run);
          ?>
                  <h5 class="card-header">Expéditeurs : <?= htmlspecialchars($expediteurs['expediteur_nom'], ENT_QUOTES, 'UTF-8'); ?></h5>
                  <div class="card-body">
                  <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data" >
                      <div class="row">
                        <div class="mb-3 col-md-6" hidden>
                          <input class="form-control" type="hidden" name="expediteurs_id" value="<?= $expediteurs['id_expediteurs']; ?>" />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="firstName" class="form-label">Nom</label>
                          <input class="form-control" type="text" name="nom" value="<?= htmlspecialchars($expediteurs['expediteur_nom']); ?>" autofocus />
                        </div>
                        <div class="mb-3 col-md-6">

                      <label for="email" class="form-label">Direction_nom</label>
                      <select name="service_id" id="service" class="select2 form-select" required>
                        <option value="" disabled <?= empty($courriers['service_nom']) ? 'selected' : ''; ?>>Sélectionner la
                        direction
                        </option>
                        <?php
                        $requete = "SELECT nom, id_services FROM services ORDER BY id_services;";
                        $retours = mysqli_query($con, $requete);
                        while ($retour = mysqli_fetch_array($retours)) {
                          echo "<option value='" . $retour["id_services"] . "'>" . $retour["nom"] . "</option>";
                        }
                        ?>
                      </select>

                    </div>
                        <div class="mb-3 col-md-6">
                          <label for="email" class="form-label">Contact</label>
                          <input class="form-control" type="text" name="contact" value="<?= htmlspecialchars($expediteurs['expediteur_contact']); ?>" />
                        </div>
                      </div>
                      <div class="mt-2">
                        <button name="update_expediteurs" type="submit" class="btn btn-primary me-2" onclick="return confirmModification();">Enregistrer la modification</button>
                        <button type="reset" class="btn btn-outline-secondary">Restorer</button>
                      </div>
                    </form>
                  </div>
          <?php
              } else {
                  echo "<h4>Aucun utilisateur trouvé</h4>";
              }
          } else {
              echo "<h4>ID utilisateur non spécifié</h4>";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
include "footer.php";
?>
