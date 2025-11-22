
            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              
            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>


<!-- Include DataTables and Initialization -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
  $(document).ready(function() {
    $('#example').DataTable();

    // Show modal for adding project
    $('#addButton').on('click', function() {
      $('#addProjectModal').modal('show');
    });

    // Handle form submission for adding project
    $('#addProjectForm').on('submit', function(e) {
      e.preventDefault();
      // Logic to add the project (e.g., AJAX call or update the table)
      alert('Le projet a été ajouté.');
      $('#addProjectModal').modal('hide');
    });

    // Edit functionality
    $(document).on('click', '.edit-item', function() {
      // Fetch the project data (could be dynamic, here it's static for now)
      var projectName = $(this).closest('tr').find('td').eq(0).text().trim();
      var clientName = $(this).closest('tr').find('td').eq(1).text().trim();
      var status = $(this).closest('tr').find('td').eq(3).text().trim();
      
      // Fill the modal fields with the project data
      $('#editProjectName').val(projectName);
      $('#editClientName').val(clientName);
      $('#editStatus').val(status);

      // Show the edit modal
      $('#editProjectModal').modal('show');
    });

    // Handle form submission for editing project
    $('#editProjectForm').on('submit', function(e) {
      e.preventDefault();
      // Logic to update the project (e.g., AJAX call or update the table)
      alert('Le projet a été modifié.');
      $('#editProjectModal').modal('hide');
    });

    // Delete functionality
    $(document).on('click', '.delete-item', function() {
      var projectRow = $(this).closest('tr');
      var projectName = projectRow.find('td').eq(0).text().trim();

      // Confirm before deleting
      if (confirm('Êtes-vous sûr de vouloir supprimer le projet "' + projectName + '" ?')) {
        // Logic to delete the project (e.g., AJAX call or remove the row from the table)
        projectRow.remove();
        alert('Le projet a été supprimé.');
      }
    });
  });
</script>
<!-- Include DataTables and Bootstrap JS -->

<script>
  $(document).ready(function() {
    $('#revenueTable').DataTable({
      responsive: true,
      autoWidth: false
    });
  });
</script>

<!-- Include DataTables and Initialization -->

<script>
  $(document).ready(function() {
    $('#example').DataTable();

    // Show modal on button click
    $('#addButton').on('click', function() {
      $('#addProjectModal').modal('show');
    });

    // Handle form submission
    $('#addProjectForm').on('submit', function(e) {
      e.preventDefault();
      // Logic to add project (e.g., make an AJAX call or update the table)
      alert('Le projet a été ajouté.');
      $('#addProjectModal').modal('hide');
    });
  });
</script>


<script>
    function confirmModification() {
        return confirm("Êtes-vous sûr de vouloir modifier ?");
    }
    function confirmation() {
        return confirm("Êtes-vous sûr de vouloir supprimer ?");
    }    
    function confirmDeconnexion() {
        return confirm("Êtes-vous vous déconnectez ?");
    }
</script>

<script>
// Faire disparaître le message après 15 secondes
setTimeout(function() {
    var messageBox = document.getElementById("message-box");
    if (messageBox) {
        messageBox.style.transition = "opacity 0.5s ease";
        messageBox.style.opacity = "0";
        setTimeout(function() {
            messageBox.remove(); // Supprimer complètement l'élément après la transition
        }, 500);
    }
}, 5000); // 15 secondes
</script>


  </body>
</html>
