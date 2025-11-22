<?php
session_start();
require '../dbcon.php';
include "header.php";
?>

<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Table /</span> Utilisateurs</h4>

  <!-- Bouton d'ajout -->
  <div class="mb-3">
    <button class="btn btn-primary" id="addButton"><i class="bx bx-plus me-1"></i> Ajouter un Utilisateur</button>
  </div>

  <!-- DataTable -->
  <div class="card">
  <br>
    <div class="table-responsive text-nowrap">
      <table id="example" class="table display" style="width:100%">
        <thead>
          <tr>
            <th>Nom</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $query = "SELECT * FROM user ";

          $query_run = mysqli_query($con, $query);

          if (mysqli_num_rows($query_run) > 0) {
            foreach ($query_run as $admin) {
              $statusColor = ($admin['status'] === 'connecté') ? 'green' : 'red';
              ?>
              <tr>
                <td>
                  <i class="fab fa-bootstrap fa-lg text-primary me-3"></i> <strong>
                    <?= $admin['nom']; ?>
                  </strong>
                </td>
                <td>
                  <?= $admin['email']; ?>
                </td>
                <td>
                  <span class="badge bg-label-warning me-1">
                    <?= $admin['role']; ?>
                  </span>
                </td>
                <td style='color: $statusColor;'>
                  <?= $admin['status']; ?>
                </td>
                <td>
                  <div class="dropdown">
                    <a class="dropdown-item" href="voir_utilisateurs.php?id=<?= $admin['id']; ?>">
                      <i class="bx bx-edit-alt me-1"></i> Voir & Modifier</a>

                    <form action="traitement/traitement.php" method="POST">
                      <button class="dropdown-item" type="submit" name="delete_user" value="<?= $admin['id']; ?>
                      "onclick="return confirmation();" id="button-supprimer">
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
            echo "<h5> Aucun Utilisateur </h5>";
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
        <h5 class="modal-title" id="addProjectModalLabel">Ajouter Utilisateur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="traitement/traitement.php" method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="projectName" class="form-label">Nom</label>
            <input name="nom" type="text" class="form-control" id="projectName" required>
          </div>
          <div class="mb-3">
            <label for="clientName" class="form-label">Email</label>
            <input name="email" type="text" class="form-control" id="clientName" required>
          </div>

          <div class="mb-3">
            <label for="clientName" class="form-label">Mot de passe</label>
            <input name="password" type="password" class="form-control" id="clientName" required>
          </div>

          <div class="mb-3">
            <label for="clientName" class="form-label">Comfirmer le mot de passe</label>
            <input name="confirm_password" type="password" class="form-control" id="clientName" required>
          </div>

          <div class="mb-3">
            <label for="status" class="form-label">Role</label>
            <select name="role" class="form-control" required>
              <option value="Utilisateurs">Utilisateurs</option>
              <option value="Admin">Admin</option>
            </select>
          </div>
          <button name="save_user" type="submit" class="btn btn-primary">Ajouter</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
include "footer.php";
?>