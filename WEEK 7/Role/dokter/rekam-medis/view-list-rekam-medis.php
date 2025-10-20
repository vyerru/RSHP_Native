<?php
session_start();
require_once '..\..\..\Class\rekammedis.php';
$rekamMedisModel = new RekamMedis();
$rekamMedisList = $rekamMedisModel->getAllRekamMedis();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Rekam Medis - RSHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../Css/dokter/style.css" rel="stylesheet">
</head>
<body>
    <?php include('../menu.php'); ?>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Daftar Seluruh Rekam Medis</h2>
                <p class="text-muted">Berikut adalah daftar semua rekam medis yang tercatat dalam sistem.</p>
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
                                <th>Dokter Pemeriksa</th>
                                <th>Diagnosa</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rekamMedisList)): ?>
                                <tr><td colspan="5" class="text-center text-muted">Belum ada rekam medis yang tercatat.</td></tr>
                            <?php else: ?>
                                <?php foreach($rekamMedisList as $rm): ?>
                                <tr>
                                    <td><?= htmlspecialchars($rm['created_at']) ?></td>
                                    <td><?= htmlspecialchars($rm['nama_pet']) ?></td>
                                    <td><?= htmlspecialchars($rm['nama_dokter']) ?></td>
                                    <td><?= htmlspecialchars($rm['diagnosa']) ?></td>
                                    <td class="text-center">
                                        <a href="view-detail-rekam-medis.php?id=<?= $rm['idrekam_medis'] ?>" class="btn btn-primary btn-sm">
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