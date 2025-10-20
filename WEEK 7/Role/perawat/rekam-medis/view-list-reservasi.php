<?php
session_start();
require_once '../../../Class/rekammedis.php';
$rekamMedisModel = new RekamMedis();
$reservasiList = $rekamMedisModel->getReservasiTanpaRekamMedis();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Reservasi - RSHP Perawat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../Css/perawat/menu.css" rel="stylesheet">
    <link href="../../../Css/perawat/style.css" rel="stylesheet">
</head>
<body>
    <?php include('../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Pilih Reservasi</h2>
                <p class="text-muted">Pilih janji temu yang akan dibuatkan rekam medis.</p>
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
                                <th>Nama Pemilik</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($reservasiList)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada reservasi yang perlu dibuatkan rekam medis.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($reservasiList as $reservasi): ?>
                                <tr>
                                    <td><?= htmlspecialchars($reservasi['waktu_daftar']) ?></td>
                                    <td><?= htmlspecialchars($reservasi['nama_pet']) ?></td>
                                    <td><?= htmlspecialchars($reservasi['nama_pemilik']) ?></td>
                                    <td class="text-center">
                                        <a href="view-create-rekam-medis.php?idreservasi=<?= $reservasi['idreservasi_dokter'] ?>" class="btn btn-primary btn-sm">
                                            <i class="bi bi-file-earmark-plus"></i> Buat Rekam Medis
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