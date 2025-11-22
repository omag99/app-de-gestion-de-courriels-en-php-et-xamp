<?php
session_start();
require '../dbcon.php';
include "header.php";
?>

<!-- Content wrapper -->
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Voir & Modifier /</span> Acteur</h4>

    <div class="row">
      <div class="col-md-12">
        <div class="card mb-4">
          <?php
          if (isset($_GET['id_sous_expediteurs'])) {
              $sous_expediteurs_id = mysqli_real_escape_string($con, $_GET['id_sous_expediteurs']);
              $query = "SELECT * FROM sous_expediteurs WHERE id_sous_expediteurs = '$sous_expediteurs_id'";
              $query_run = mysqli_query($con, $query);

              if ($query_run && mysqli_num_rows($query_run) > 0) {
                  $sous_expediteurs = mysqli_fetch_array($query_run);
          ?>
                  <h5 class="card-header">Acteur : <?= htmlspecialchars($sous_expediteurs['nom'], ENT_QUOTES, 'UTF-8'); ?></h5>
                  <div class="card-body">
                  <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data" >
                      <div class="row">
                        <div class="mb-3 col-md-6" hidden>
                          <input class="form-control" type="hidden" name="sous_expediteurs_id" value="<?= $sous_expediteurs['id_sous_expediteurs']; ?>" />
                        </div>
                        <div class="mb-3 col-md-6">
                          <label for="firstName" class="form-label">Nom</label>
                          <input class="form-control" type="text" name="nom" value="<?= htmlspecialchars($sous_expediteurs['nom']); ?>" autofocus />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="email" class="form-label">Contact</label>
                          <input class="form-control" type="text" name="contact" value="<?= htmlspecialchars($sous_expediteurs['contact']); ?>" />
                        </div>
                      </div>
                      <div class="mt-2">
                        <button name="update_sous_expediteurs" type="submit" class="btn btn-primary me-2" onclick="return confirmModification();">Enregistrer la modification</button>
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
