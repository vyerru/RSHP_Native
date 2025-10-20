<?php
session_start();
// Pastikan user adalah Pemilik dan sudah login
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'Pemilik') {
    exit('Akses ditolak. Anda harus login sebagai Pemilik.');
}
// Pastikan ID rekam medis diberikan
if (!isset($_GET['id'])) {
    header('Location: daftar-rekam-medis.php');
    exit();
}

require_once '../../Class/rekammedis.php';
require_once '../../Class/pemilik.php';

$id_rekam_medis = $_GET['id'];
$id_user_login = $_SESSION['user']['id'];

$rekamMedisModel = new RekamMedis();
$pemilikModel = new Pemilik();

// 1. Dapatkan ID pemilik berdasarkan user yang login
$idpemilik_login = $pemilikModel->getPemilikIdByUserId($id_user_login);

// 2. Ambil data rekam medis lengkap
$data = $rekamMedisModel->getRekamMedisLengkapById($id_rekam_medis);

// Cek jika data tidak ditemukan
if (!$data || !$data['utama']) {
    exit('Rekam medis tidak ditemukan.');
}

$rekamMedis = $data['utama'];
$detailTindakan = $data['detail'];

// 3. Verifikasi Kepemilikan (SANGAT PENTING)
if (!$idpemilik_login || $rekamMedis['idpemilik'] != $idpemilik_login) {
    exit('Akses Ditolak: Anda tidak memiliki hak untuk melihat rekam medis ini.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Rekam Medis - RSHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/pemilik/style.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Detail Rekam Medis</h2>
                <p class="text-muted">Informasi lengkap untuk <strong><?= htmlspecialchars($rekamMedis['nama_pet']) ?></strong> pada tanggal <?= htmlspecialchars(date('d F Y', strtotime($rekamMedis['created_at']))) ?></p>
            </div>
            <div class="col-auto">
                <a href="daftar-rekam-medis.php" class="btn btn-secondary">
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
                        <p><strong>Dokter Pemeriksa:</strong> <?= htmlspecialchars($rekamMedis['nama_dokter']) ?></p>
                        <p><strong>Tanggal Periksa:</strong> <?= htmlspecialchars($rekamMedis['created_at']) ?></p>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card">
                     <div class="card-header"><i class="bi bi-clipboard2-pulse-fill"></i>Hasil Pemeriksaan</div>
                    <div class="card-body info-section p-4">
                        <h4>Anamnesa (Keluhan Awal)</h4>
                        <p><?= nl2br(htmlspecialchars($rekamMedis['anamnesa'])) ?></p>

                        <h4>Temuan Klinis (Hasil Pemeriksaan Fisik)</h4>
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
                                    <th>Tindakan/Terapi yang Diberikan</th>
                                    <th>Detail Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($detailTindakan)): ?>
                                    <tr><td colspan="2" class="text-center text-muted">Tidak ada tindakan yang tercatat.</td></tr>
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