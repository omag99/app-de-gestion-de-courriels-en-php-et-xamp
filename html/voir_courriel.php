<?php
session_start();
require '../dbcon.php';
include "header.php";
?>

<!-- Content wrapper -->
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Voir & Modifier /</span> courriers</h4>

    <div class="row">
      <div class="col-md-12">
        <div class="card mb-4">
          <?php
          if (isset($_GET['id_courriers'])) {
            $courriers_id = mysqli_real_escape_string($con, $_GET['id_courriers']);
            $query = "SELECT 
            courriers.id_courriers,
            courriers.reference,
            courriers.date_reception,
            courriers.photo,
            courriers.notes,
            expediteurs.nom AS expediteur_nom,
            sous_expediteurs.nom AS sous_expediteur_nom,
            services.nom AS service_nom
          FROM 
            courriers
          LEFT JOIN expediteurs ON courriers.expediteur_id = expediteurs.id_expediteurs
          LEFT JOIN sous_expediteurs ON courriers.sous_expediteur_id = sous_expediteurs.id_sous_expediteurs
          LEFT JOIN services ON courriers.service_id = services.id_services
         WHERE id_courriers = '$courriers_id'";
            $query_run = mysqli_query($con, $query);

            if ($query_run && mysqli_num_rows($query_run) > 0) {
              $courriers = mysqli_fetch_array($query_run);
              ?>
              <h5 class="card-header">Courriers : <?= htmlspecialchars($courriers['reference'], ENT_QUOTES, 'UTF-8'); ?>
              </h5>
              <div class="card-body">
                <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data">
                  <div class="row">
                    <div class="mb-3 col-md-6" hidden>
                      <input class="form-control" type="hidden" name="courriers_id"
                        value="<?= $courriers['id_courriers']; ?>" />
                    </div>
                    <div class="mb-3 col-md-6">
                      <label for="firstName" class="form-label">Reference</label>
                      <input class="form-control" type="text" value="<?= htmlspecialchars($courriers['reference']); ?>"
                        autofocus readonly="" />
                    </div>

                    <div class="mb-3 col-md-6">
                      <label for="email" class="form-label">Expediteur_nom</label>
                      <select name="expediteur_id" id="expediteur" class="select2 form-select" required>
                        <option value="" disabled <?= empty($courriers['expediteur_nom']) ? 'selected' : ''; ?>>Sélectionner
                          le
                          expediteur
                        </option>
                        <?php
                        $requete = "SELECT nom, id_expediteurs FROM expediteurs ORDER BY id_expediteurs;";
                        $retours = mysqli_query($con, $requete);
                        while ($retour = mysqli_fetch_array($retours)) {
                          echo "<option value='" . $retour["id_expediteurs"] . "'>" . $retour["nom"] . "</option>";
                        }
                        ?>
                      </select>
                    </div>
                    <div class="mb-3 col-md-6">
                      <label for="email" class="form-label">Acteur</label>
                      <select name="sous_expediteur_id" id="recepteur" class="select2 form-select" required>
                        <option value="" disabled <?= empty($courriers['sous_expediteur_nom']) ? 'selected' : ''; ?>>
                          Sélectionner l'acteur
                        </option>
                        <?php
                        $requete = "SELECT nom, id_sous_expediteurs FROM sous_expediteurs ORDER BY id_sous_expediteurs;";
                        $retours = mysqli_query($con, $requete);
                        while ($retour = mysqli_fetch_array($retours)) {
                          echo "<option value='" . $retour["id_sous_expediteurs"] . "'>" . $retour["nom"] . "</option>";
                        }
                        ?>
                      </select>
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
                      <label for="email" class="form-label">Date_reception</label>
                      <input class="form-control" type="date" name="date_reception"
                        value="<?= htmlspecialchars($courriers['date_reception']); ?>" />
                    </div>
                    <div class="mb-3 col-md-6">
                      <label for="fileInput" class="form-label">Fichier</label>
                      <input class="form-control" type="file" id="fileInput" name="photo" />
                      <?php if (!empty($courriers['photo'])): ?>
                        <small class="text-muted d-block mt-2">
                          Document actuel :
                          <a href="mes_fichiers/<?= ($courriers['photo']); ?>" target="_blank">
                            <?= htmlspecialchars($courriers['photo']); ?>
                          </a>
                        </small>
                      <?php else: ?>
                        <small class="text-muted d-block mt-2">Aucun fichier disponible.</small>
                      <?php endif; ?>
                    </div>
                    <div class="mb-3 col-md-6">
                      <label for="email" class="form-label">Notes</label>
                      <textarea id="notes" name="notes" rows="4" class="form-control" value=""
                        required><?= htmlspecialchars($courriers['notes']); ?></textarea>
                    </div>
                  </div>
                  <div class="mt-2">
                    <button name="update_courriers" type="submit" class="btn btn-primary me-2" onclick="return confirmModification();">Enregistrer la
                      modification
                    </button>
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