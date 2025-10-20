<?php 
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /PRAKTIKUM/WEEK 7/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Resepsionis - RSHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/resepsionis/style.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="welcome-card">
            <h1 class="display-4 mb-3">
                <i class="bi bi-person-circle me-3"></i>Selamat Datang, Resepsionis!
            </h1>
            <p class="lead mb-0">Kelola registrasi pemilik, pet, dan temu dokter dengan mudah</p>
        </div>

        <div class="row mb-4">
            <div class="col">
                <h3 class="mb-4">Menu Utama</h3>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="/PRAKTIKUM/WEEK 7/Role/resepsionis/register/view-registrasi-pemilik.php" class="text-decoration-none">
                    <div class="card menu-card primary">
                        <div class="card-body">
                            <i class="bi bi-person-plus-fill"></i>
                            <h5>Registrasi Pemilik</h5>
                            <p class="mb-0">Kelola data registrasi pemilik hewan</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="/PRAKTIKUM/WEEK 7/Role/resepsionis/register/view-registrasi-pet.php" class="text-decoration-none">
                    <div class="card menu-card success">
                        <div class="card-body">
                            <i class="bi bi-heart-fill"></i>
                            <h5>Registrasi Pet</h5>
                            <p class="mb-0">Kelola data registrasi hewan peliharaan</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="/PRAKTIKUM/WEEK 7/Role/resepsionis/temu-dokter/view-temu-dokter.php" class="text-decoration-none">
                    <div class="card menu-card info">
                        <div class="card-body">
                            <i class="bi bi-calendar-check-fill"></i>
                            <h5>Temu Dokter</h5>
                            <p class="mb-0">Kelola jadwal pertemuan dengan dokter</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-info-circle-fill text-primary me-2"></i>Informasi
                        </h5>
                        <p class="text-muted mb-0">
                            Sebagai resepsionis, Anda bertanggung jawab untuk mengelola registrasi pemilik hewan, 
                            registrasi hewan peliharaan, dan mengatur jadwal pertemuan dengan dokter. 
                            Pastikan semua data diinput dengan benar dan lengkap.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>