<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'Dokter') {
    header("Location: /PRAKTIKUM/WEEK 7/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Dokter - RSHP Unair</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/dokter/style.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm mb-4" style="background-color: #e9f7ef;">
                    <div class="card-body p-4">
                        <h1 class="h3">Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['nama']); ?>!</h1>
                        <p class="text-muted">Halaman ini adalah pusat kendali Anda untuk mengelola data medis pasien.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6">
                <a href="rekam-medis/view-list-rekam-medis.php" class="menu-card">
                    <div class="card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-journal-medical mb-3"></i>
                            <h5 class="card-title">Lihat Semua Rekam Medis</h5>
                            <p class="card-text text-muted">Akses dan kelola seluruh riwayat medis pasien yang ada di sistem.</p>
                        </div>
                    </div>
                </a>
            </div>
             <div class="col-md-6">
                <a href="#" class="menu-card">
                    <div class="card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-calendar2-week-fill mb-3"></i>
                            <h5 class="card-title">Jadwal Praktik</h5>
                            <p class="card-text text-muted">Lihat jadwal praktik dan janji temu Anda yang akan datang.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>