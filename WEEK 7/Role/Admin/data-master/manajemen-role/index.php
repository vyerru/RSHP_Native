<?php
session_start();
require_once 'rolecontroller.php';

$controller = new RoleController();
$data = $controller->index();
$users = $data['users'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Role - RSHP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../../Css/admin/menu.css" rel="stylesheet">
    <link href="../../../../Css/admin/data-master/data-role.css" rel="stylesheet">
</head>
<body>
    <?php include('../../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Manajemen Role</h2>
                <p class="text-muted">Kelola role pengguna sistem</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID User</th>
                                <th>Nama</th>
                                <th>Role</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($u['iduser']); ?></td>
                                <td><?php echo htmlspecialchars($u['nama']); ?></td>
                                <td>
                                    <?php if (!empty($u['roles'])): ?>
                                        <?php foreach ($u['roles'] as $role): ?>
                                            <span class="badge bg-primary me-1">
                                                <?php echo htmlspecialchars($role); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada role</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="add_role.php?id=<?php echo $u['iduser']; ?>" 
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-circle"></i> Tambah Role
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>