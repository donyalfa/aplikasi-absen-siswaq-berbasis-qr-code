<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../auth.php';
require_login();

// Hanya admin
if ($_SESSION['user']['role'] !== 'admin') {
    header('Location: dashboard_admin.php');
    exit;
}

$pdo = get_pdo();
$users = $pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CRUD User - QR Absen</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php include __DIR__ . '/partials_nav_admin.php'; ?>
<?php include __DIR__ . '/partials_sidebar_admin.php'; ?>

<div class="content-wrapper p-3">
    <section class="content-header">
        <h1 class="mb-3"><i class="fas fa-users"></i> Daftar User</h1>
    </section>

    <section class="content container-fluid">
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#userModal" onclick="openForm('tambah')">
            <i class="fas fa-plus"></i> Tambah User
        </button>

        <div class="card">
            <div class="card-body table-responsive">
                <table id="userTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $id=1; foreach($users as $u): ?>
                        <tr>
                            <td><?= $id++ ?></td>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td>
                                <span class="badge bg-<?= $u['role']=='admin'?'danger':'secondary' ?>">
                                    <?= htmlspecialchars($u['role']) ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick='openForm("edit", <?= json_encode($u) ?>)' data-bs-toggle="modal" data-bs-target="#userModal">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteUser(<?= $u['id'] ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
</div>

<!-- Modal Form User -->
<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="userForm">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Tambah User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="userId">
          <input type="hidden" name="action" id="action" value="save">
          <div class="mb-3">
            <label>Username</label>
            <input type="text" class="form-control" name="username" id="username" required>
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input type="password" class="form-control" name="password" id="password">
          </div>
          <div class="mb-3">
            <label>Role</label>
            <select class="form-control" name="role" id="role">
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary" id="submitBtn">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
  $('#userTable').DataTable();
});

// Buka form tambah / edit
function openForm(type, user = null) {
  if (type === 'tambah') {
    $('#modalTitle').text('Tambah User');
    $('#submitBtn').text('Tambah');
    $('#userForm')[0].reset();
    $('#userId').val('');
  } else if (type === 'edit') {
    $('#modalTitle').text('Edit User');
    $('#submitBtn').text('Update');
    $('#userId').val(user.id);
    $('#username').val(user.username);
    $('#role').val(user.role);
    $('#password').val('');
  }
}

// Submit form
$('#userForm').on('submit', function(e) {
  e.preventDefault();
  const formData = $(this).serialize();

  $.post('../../api/post_crud_user.php', formData, function(data) {
    // data sudah objek JS, tidak perlu JSON.parse()
    alert(data.message);
    if (data.success) location.reload();
  });
});

// Delete user
function deleteUser(id) {
  if (confirm('Yakin hapus user ini?')) {
    $.post('../../api/post_crud_user.php', { action:'delete', id }, function(data) {
      alert(data.message);
      if (data.success) location.reload();
    });
  }
}
</script>
</body>
</html>
