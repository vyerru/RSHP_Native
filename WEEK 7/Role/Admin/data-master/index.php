<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../../../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Master - RSHP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../Css/admin/menu.css" rel="stylesheet">
    <link href="../../../Css/admin/data-master/data-master.css" rel="stylesheet">
</head>
<body>
    <?php include('../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Data Master</h2>
                <p class="text-muted">Kelola semua data master sistem</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Kelompok Data Hewan -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="bi bi-github"></i> Data Hewan</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="jenis-hewan/index.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-tags"></i> Jenis Hewan
                            </a>
                            <a href="ras-hewan/index.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-tag"></i> Ras Hewan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kelompok Data Pengguna -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="bi bi-people"></i> Data Pengguna</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="data-user/index.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-person"></i> Data User
                            </a>
                            <a href="manajemen-role/index.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-person-badge"></i> Manajemen Role
                            </a>
                            <a href="data-pemilik/index.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-person-vcard"></i> Data Pemilik
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kelompok Data Medis -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="bi bi-hospital"></i> Data Medis</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group">
                            <a href="data-kategori/index.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-bookmark"></i> Data Kategori
                            </a>
                            <a href="data-kategori-klinis/index.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-clipboard2-pulse"></i> Data Kategori Klinis
                            </a>
                            <a href="data-kode-terapi/index.php" class="list-group-item list-group-item-action">
                                <i class="bi bi-bandaid"></i> Data Kode Terapi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>