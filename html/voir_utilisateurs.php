<?php
session_start();
require '../dbcon.php';
include "header.php";
?>

<!-- Content wrapper -->
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Voir & Modifier /</span> Utilisateur</h4>

    <div class="row">
      <div class="col-md-12">
        <div class="card mb-4">
          <?php
          if (isset($_GET['id'])) {
              $admin_id = mysqli_real_escape_string($con, $_GET['id']);
              $query = "SELECT * FROM user WHERE id = '$admin_id'";
              $query_run = mysqli_query($con, $query);

              if ($query_run && mysqli_num_rows($query_run) > 0) {
                  $admin = mysqli_fetch_array($query_run);
          ?>
                  <h5 class="card-header">Utilisateur : <?= htmlspecialchars($admin['nom'], ENT_QUOTES, 'UTF-8'); ?></h5>
                  <div class="card-body">
                  <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data" >
                      <div class="row">
                        <div class="mb-3 col-md-6" hidden>
                          <input class="form-control" type="hidden" name="admin_id" value="<?= $admin['id']; ?>" />
                        </div>
                        <div class="mb-3 col-md-6">
                          <label for="firstName" class="form-label">Nom</label>
                          <input class="form-control" type="text" name="nom" value="<?= htmlspecialchars($admin['nom']); ?>" autofocus />
                        </div>

                        <div class="mb-3 col-md-6">
                          <label for="email" class="form-label">E-mail</label>
                          <input class="form-control" type="text" name="email" value="<?= htmlspecialchars($admin['email']); ?>" />
                        </div>
                        <div class="mb-3 col-md-6">
                          <label for="organization" class="form-label">Mot de passe</label>
                          <input type="text" class="form-control" name="password" value="<?= htmlspecialchars($admin['password']); ?>" />
                        </div>
                        <div class="mb-3 col-md-6">
                          <label class="form-label" for="phoneNumber">Confirmé Mot de passe </label>
                          <div class="input-group input-group-merge">
                            <input type="text" id="phoneNumber" name="confirm_password" class="form-control"
                              value="<?= htmlspecialchars($admin['confirm_password']); ?>" />
                          </div>
                        </div>
                        <div class="mb-3 col-md-6">
                          <label for="role" class="form-label">Rôle</label>
                          <select name="role" id="role" class="select2 form-select" required>
                            <option value="" disabled <?= empty($admin['role']) ? 'selected' : ''; ?>>Sélectionner le rôle</option>
                            <option value="Utilisateur" <?= ($admin['role'] === 'Utilisateur') ? 'selected' : ''; ?>>Utilisateur</option>
                            <option value="Admin" <?= ($admin['role'] === 'Admin') ? 'selected' : ''; ?>>Admin</option>
                          </select>
                        </div>

                      </div>
                      <div class="mt-2">
                        <button name="update_user" type="submit" class="btn btn-primary me-2" onclick="return confirmModification();">Enregistrer la modification</button>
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
