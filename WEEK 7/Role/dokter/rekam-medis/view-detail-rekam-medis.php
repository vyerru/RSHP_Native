<?php
session_start();
require_once '..\..\..\Class\rekammedis.php';

if (!isset($_GET['id'])) {
    header('Location: view-list-rekam-medis.php');
    exit();
}

$rekamMedisModel = new RekamMedis();
$data = $rekamMedisModel->getRekamMedisLengkapById($_GET['id']);

if (!$data || !$data['utama']) {
    exit('Rekam medis tidak ditemukan.');
}

$rekamMedis = $data['utama'];
$detailTindakan = $data['detail'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Rekam Medis - RSHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../Css/dokter/style.css" rel="stylesheet">
</head>
<body>
    <?php include('../menu.php'); ?>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Detail Rekam Medis</h2>
                <p class="text-muted">Pemeriksaan <strong><?= htmlspecialchars($rekamMedis['nama_pet']) ?></strong> oleh <strong><?= htmlspecialchars($rekamMedis['nama_dokter']) ?></strong></p>
            </div>
            <div class="col-auto">
                <a href="view-list-rekam-medis.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"><i class="bi bi-info-circle-fill"></i>Informasi Umum</div>
                    <div class="card-body info-section p-4">
                        <p><strong>Nama Pet:</strong> <?= htmlspecialchars($rekamMedis['nama_pet']) ?></p>
                        <p><strong>Nama Pemilik:</strong> <?= htmlspecialchars($rekamMedis['nama_pemilik']) ?></p>
                        <p><strong>Dokter Pemeriksa:</strong> <?= htmlspecialchars($rekamMedis['nama_dokter']) ?></p>
                        <p><strong>Tanggal Periksa:</strong> <?= htmlspecialchars(date('d F Y, H:i', strtotime($rekamMedis['created_at']))) ?> WIB</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"><i class="bi bi-clipboard2-pulse-fill"></i>Hasil Pemeriksaan</div>
                    <div class="card-body info-section p-4">
                        <h4>Anamnesa</h4>
                        <p><?= nl2br(htmlspecialchars($rekamMedis['anamnesa'])) ?></p>

                        <h4>Temuan Klinis</h4>
                        <p><?= nl2br(htmlspecialchars($rekamMedis['temuan_klinis'])) ?></p>

                        <h4>Diagnosa</h4>
                        <p><?= nl2br(htmlspecialchars($rekamMedis['diagnosa'])) ?></p>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"><i class="bi bi-bandaid-fill"></i>Rincian Tindakan dan Terapi</div>
                    <div class="card-body p-4">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tindakan/Terapi</th>
                                    <th>Detail Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($detailTindakan)): ?>
                                    <tr><td colspan="2" class="text-center text-muted">Tidak ada tindakan yang ditambahkan.</td></tr>
                                <?php else: ?>
                                    <?php foreach($detailTindakan as $detail): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($detail['deskripsi_tindakan_terapi']) ?></td>
                                        <td><?= nl2br(htmlspecialchars($detail['detail'])) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>