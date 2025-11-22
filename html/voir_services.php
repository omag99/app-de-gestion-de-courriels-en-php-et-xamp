<?php
session_start();
require '../dbcon.php';
include "header.php";
?>

<!-- Content wrapper -->
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Voir & Modifier /</span> Services</h4>

    <div class="row">
      <div class="col-md-12">
        <div class="card mb-4">
          <?php
          if (isset($_GET['id_services'])) {
              $services_id = mysqli_real_escape_string($con, $_GET['id_services']);
              $query = "SELECT * FROM services WHERE id_services = '$services_id'";
              $query_run = mysqli_query($con, $query);

              if ($query_run && mysqli_num_rows($query_run) > 0) {
                  $services = mysqli_fetch_array($query_run);
          ?>
                  <h5 class="card-header">Expéditeurs : <?= htmlspecialchars($services['nom'], ENT_QUOTES, 'UTF-8'); ?></h5>
                  <div class="card-body">
                  <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data" >
                      <div class="row">
                        <div class="mb-3 col-md-6" hidden>
                          <input class="form-control" type="hidden" name="services_id" value="<?= $services['id_services']; ?>" />
                        </div>
                        <div class="mb-3 col-md-6">
                          <label for="firstName" class="form-label">Nom_Direction</label>
                          <input class="form-control" type="text" name="nom" value="<?= htmlspecialchars($services['nom']); ?>" autofocus />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="email" class="form-label">description</label>
                          <input class="form-control" type="text" name="description" value="<?= htmlspecialchars($services['description']); ?>" />
                        </div>
                      </div>
                      <div class="mt-2">
                        <button name="update_services" type="submit" class="btn btn-primary me-2" onclick="return confirmModification();">Enregistrer la modification</button>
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
