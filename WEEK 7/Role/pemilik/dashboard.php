<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'Pemilik') {
    header("Location: /PRAKTIKUM/WEEK 7/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik - RSHP Unair</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/pemilik/style.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h1 class="h3">Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['nama']); ?>!</h1>
                        <p class="text-muted">Kelola semua informasi terkait hewan kesayangan Anda di sini.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="daftar-pet.php" class="menu-card">
                    <div class="card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-heart-fill mb-3"></i>
                            <h5 class="card-title">Daftar Pet Anda</h5>
                            <p class="card-text text-muted">Lihat semua data hewan peliharaan yang terdaftar.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="daftar-reservasi.php" class="menu-card">
                    <div class="card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-calendar2-check-fill mb-3"></i>
                            <h5 class="card-title">Riwayat Reservasi</h5>
                            <p class="card-text text-muted">Cek riwayat janji temu Anda dengan dokter kami.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="daftar-rekam-medis.php" class="menu-card">
                    <div class="card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-file-earmark-medical-fill mb-3"></i>
                            <h5 class="card-title">Riwayat Rekam Medis</h5>
                            <p class="card-text text-muted">Akses catatan kesehatan dan histori pengobatan pet Anda.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>