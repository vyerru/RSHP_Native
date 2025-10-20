<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'Pemilik') { exit('Akses ditolak'); }

require_once '../../Class/pemilik.php';
$pemilikModel = new Pemilik();
$idpemilik = $pemilikModel->getPemilikIdByUserId($_SESSION['user']['id']);
$pets = $idpemilik ? $pemilikModel->getPetsByPemilikId($idpemilik) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pet Anda - RSHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/pemilik/style.css" rel="stylesheet">
</head>
<body>
    <?php include('menu.php'); ?>
    <div class="container mt-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Daftar Pet Anda</h2>
                <p class="text-muted">Berikut adalah daftar hewan peliharaan yang terdaftar atas nama Anda.</p>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Pet</th>
                                <th>Tanggal Lahir</th>
                                <th>Warna/Tanda</th>
                                <th>Ras</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pets)): ?>
                                <tr><td colspan="4" class="text-center text-muted">Anda belum memiliki pet terdaftar.</td></tr>
                            <?php else: ?>
                                <?php foreach ($pets as $pet): ?>
                                <tr>
                                    <td><?= htmlspecialchars($pet['nama']) ?></td>
                                    <td><?= htmlspecialchars($pet['tanggal_lahir']) ?></td>
                                    <td><?= htmlspecialchars($pet['warna_tanda']) ?></td>
                                    <td><?= htmlspecialchars($pet['nama_ras'] ?? 'Umum/Tidak ada ras') ?></td>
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