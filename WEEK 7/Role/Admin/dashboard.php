<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RSHP Unair</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/admin/dashboard.css" rel="stylesheet">
    <link href="../../Css/admin/menu.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="dashboard-container">
        <div class="welcome-section mb-4">
            <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['nama']); ?></h2>
            <p class="text-light mb-0">Administrator Dashboard RSHP Unair</p>
        </div>

        <div class="quick-actions">
            <h4 class="mb-4">Menu Utama</h4>
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="data-master/index.php" class="menu-card">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-folder-fill mb-3"></i>
                                <h5 class="card-title">Data Master</h5>
                                <p class="card-text">Kelola data jenis dan ras hewan</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="menu-card">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-person-fill mb-3"></i>
                                <h5 class="card-title">Data Pasien</h5>
                                <p class="card-text">Kelola data pasien dan pemilik</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="menu-card">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-file-earmark-text-fill mb-3"></i>
                                <h5 class="card-title">Laporan</h5>
                                <p class="card-text">Lihat dan cetak laporan</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>