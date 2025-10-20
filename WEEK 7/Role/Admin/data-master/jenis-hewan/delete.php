<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../../../../login.php");
    exit();
}

require_once 'jenishewan-controller.php';

$controller = new JenisHewanController();
$id = $_GET['id'] ?? null;

if ($id) {
    // Get jenis hewan name for confirmation message
    $nama = $controller->edit($id);
?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hapus Jenis Hewan - RSHP Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
        <link href="../../../../Css/admin/menu.css" rel="stylesheet">
        <link href="../../../../Css/admin/data-master/jenis-hewan/create.css" rel="stylesheet">
    </head>
    <body>
        <?php include('../../menu.php'); ?>

        <div class="container mt-5 pt-4">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body text-center p-5">
                            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                            <h3 class="mt-4 mb-3">Konfirmasi Hapus</h3>
                            <p class="mb-4">
                                Apakah Anda yakin ingin menghapus jenis hewan:<br>
                                <strong><?php echo htmlspecialchars($nama); ?></strong>?
                            </p>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="confirm_delete" value="1">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Ya, Hapus
                                </button>
                                <a href="index.php" class="btn btn-secondary ms-2">
                                    <i class="bi bi-x-circle"></i> Batal
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
<?php
} else {
    header("Location: index.php");
    exit();
}

// Process deletion after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $controller->delete($id);
    header("Location: index.php");
    exit();
}
?>