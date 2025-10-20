<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'Pemilik') { exit('Akses ditolak'); }

require_once '../../Class/pemilik.php';
require_once '../../Class/rekammedis.php';
$pemilikModel = new Pemilik();
$rekamMedisModel = new RekamMedis();
$idpemilik = $pemilikModel->getPemilikIdByUserId($_SESSION['user']['id']);
$reservasiList = $idpemilik ? $rekamMedisModel->getReservasiByPemilikId($idpemilik) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Reservasi - RSHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/pemilik/style.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Riwayat Reservasi</h2>
                <p class="text-muted">Daftar janji temu yang pernah Anda buat.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Waktu Daftar</th>
                                <th>Nama Pet</th>
                                <th>Dokter</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reservasiList)): ?>
                                <tr><td colspan="4" class="text-center text-muted">Tidak ada riwayat reservasi.</td></tr>
                            <?php else: ?>
                                <?php foreach ($reservasiList as $reservasi): ?>
                                <tr>
                                    <td><?= htmlspecialchars($reservasi['waktu_daftar']) ?></td>
                                    <td><?= htmlspecialchars($reservasi['nama_pet']) ?></td>
                                    <td><?= htmlspecialchars($reservasi['nama_dokter']) ?></td>
                                    <td>
                                        <?php if ($reservasi['status'] == 'B'): ?>
                                            <span class="badge bg-warning text-dark">Booking</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>