<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'Pemilik') { exit('Akses ditolak'); }

require_once '../../Class/pemilik.php';
require_once '../../Class/rekammedis.php';

$pemilikModel = new Pemilik();
$rekamMedisModel = new RekamMedis();
$idpemilik = $pemilikModel->getPemilikIdByUserId($_SESSION['user']['id']);
$rekamMedisList = $idpemilik ? $rekamMedisModel->getRekamMedisByPemilikId($idpemilik) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Rekam Medis - RSHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/pemilik/style.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Riwayat Rekam Medis</h2>
                <p class="text-muted">Catatan kesehatan hewan peliharaan Anda.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal Periksa</th>
                                <th>Nama Pet</th>
                                <th>Diagnosa</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php if (empty($rekamMedisList)): ?>
                                <tr><td colspan="4" class="text-center text-muted">Tidak ada riwayat rekam medis.</td></tr>
                            <?php else: ?>
                                <?php foreach ($rekamMedisList as $rm): ?>
                                <tr>
                                    <td><?= htmlspecialchars($rm['created_at']) ?></td>
                                    <td><?= htmlspecialchars($rm['nama_pet']) ?></td>
                                    <td><?= htmlspecialchars($rm['diagnosa']) ?></td>
                                    <td class="text-center">
                                        <a href="detail-rekam-medis.php?id=<?= $rm['idrekam_medis'] ?>" class="btn btn-primary btn-sm">
                                            <i class="bi bi-search me-1"></i> Lihat Detail
                                        </a>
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