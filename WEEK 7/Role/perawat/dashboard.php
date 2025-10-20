<?php 
session_start();
// Cek sesi dan role
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'Perawat') {
    header("Location: /PRAKTIKUM/WEEK 7/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perawat - RSHP Unair</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/perawat/style.css" rel="stylesheet">
    <link href="../../Css/perawat/menu.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="dashboard-container">
        <div class="welcome-section mb-4">
            <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['nama']); ?></h2>
            <p class="text-light mb-0">Dashboard Perawat RSHP Unair</p>
        </div>

        <div class="quick-actions">
            <h4 class="mb-4">Menu Utama</h4>
            <div class="row g-4 justify-content-center">
                <div class="col-md-6">
                    <a href="rekam-medis/view-list-reservasi.php" class="menu-card">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-file-earmark-medical-fill mb-3"></i>
                                <h5 class="card-title">Buat Rekam Medis</h5>
                                <p class="card-text">Pilih janji temu untuk dibuatkan rekam medis.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="#" class="menu-card">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <i class="bi bi-calendar2-check-fill mb-3"></i>
                                <h5 class="card-title">Lihat Jadwal</h5>
                                <p class="card-text">Lihat jadwal temu dokter yang akan datang.</p>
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