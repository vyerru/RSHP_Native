<?php
session_start();
ob_start();
require_once 'usercontroller.php';

$controller = new UserController();
$iduser = $_GET['id'] ?? null;

if (!$iduser) {
    header("Location: index.php");
    exit;
}

$userData = $controller->resetPassword($iduser);
ob_end_flush();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - RSHP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../../Css/admin/menu.css" rel="stylesheet">
    <link href="../../../../Css/admin/data-master/data-user/crud.css" rel="stylesheet">
</head>
<body>
    <?php include('../../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Reset Password User</h2>
                <p class="text-muted">Konfirmasi reset password</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-warning" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Perhatian!</strong> Password user akan direset ke <strong>'123456'</strong>. Apakah Anda yakin ingin melanjutkan?
                        </div>
                        
                        <form method="POST" action="reset_password.php?id=<?php echo $iduser; ?>">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-key-fill"></i> Reset Password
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