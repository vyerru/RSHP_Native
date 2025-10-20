<?php
session_start();
ob_start();
require_once 'rolecontroller.php';

$controller = new RoleController();
$iduser = $_GET['id'] ?? null;

if (!$iduser) {
    header("Location: index.php");
    exit;
}

$allRoles = $controller->addRole($iduser);
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Role - RSHP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../../Css/admin/menu.css" rel="stylesheet">
    <link href="../../../../Css/admin/data-master/data-role/crud.css" rel="stylesheet">
</head>
<body>
    <?php include('../../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Tambah Role</h2>
                <p class="text-muted">Tambah role untuk User ID: <strong><?php echo htmlspecialchars($iduser); ?></strong></p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="add_role.php?id=<?php echo $iduser; ?>">
                            <div class="mb-3">
                                <label for="idrole" class="form-label">Pilih Role</label>
                                <select class="form-select" 
                                        id="idrole" 
                                        name="idrole" 
                                        required
                                        autofocus>
                                    <option value="">-- Pilih Role --</option>
                                    <?php foreach ($allRoles as $role): ?>
                                        <option value="<?php echo $role['idrole']; ?>">
                                            <?php echo htmlspecialchars($role['nama_role']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-plus-circle"></i> Tambah Role
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>