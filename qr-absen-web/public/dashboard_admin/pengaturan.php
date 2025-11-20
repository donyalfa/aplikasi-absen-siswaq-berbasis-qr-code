<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Popup Zoom-In dengan Redirect</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Efek zoom-in untuk modal */
    .modal.fade .modal-dialog {
      transform: scale(0.7);
      transition: transform 0.4s ease-out, opacity 0.4s ease-out;
      opacity: 0;
    }
    .modal.show .modal-dialog {
      transform: scale(1);
      opacity: 1;
    }
  </style>
</head>
<body>

  <!-- Modal -->
  <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="updateModalLabel">Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          Mohon maaf, tunggu update selanjutnya ya.
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Script untuk otomatis menampilkan modal & redirect -->
  <script>
    window.addEventListener('load', function () {
      var myModalEl = document.getElementById('updateModal');
      var myModal = new bootstrap.Modal(myModalEl);
      myModal.show();

      // Event saat modal ditutup
      myModalEl.addEventListener('hidden.bs.modal', function () {
        // Redirect ke dashboard_admin.php
        window.location.href = "dashboard_admin.php";
      });
    });
  </script>
</body>
</html>
