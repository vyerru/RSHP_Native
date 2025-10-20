<?php
session_start();
require_once 'C:\xampp\htdocs\PRAKTIKUM\WEEK 7\Class\pemilik.php';
require_once 'C:\xampp\htdocs\PRAKTIKUM\WEEK 7\Class\ras-hewan.php';

$pemilikModel = new Pemilik();
$pemilikList = $pemilikModel->getAllPemilik();
$rasModel = new RasHewan();
$rasList = $rasModel->fetch_all_with_jenis();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pet - RSHP Resepsionis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/resepsionis/style.css" rel="stylesheet">
</head>
<body>
    <?php include('../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Registrasi Pet Baru</h2>
                <p class="text-muted">Daftarkan hewan peliharaan baru ke dalam sistem.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body p-4">
                        <?php if (isset($_GET['status'])): ?>
                            <?php if ($_GET['status'] == 'sukses'): ?>
                                <div class="alert alert-success d-flex align-items-center" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    <div>Pet baru berhasil ditambahkan!</div>
                                </div>
                            <?php elseif ($_GET['status'] == 'gagal'): ?>
                                <div class="alert alert-danger d-flex align-items-center" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    <div>Gagal menambahkan pet. Silakan coba lagi.</div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <form method="POST" action="registrasi-controller.php">
                            <input type="hidden" name="action" value="register_pet">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Pet</label>
                                <input type="text" class="form-control" id="nama" name="nama" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                            </div>
                            <div class="mb-3">
                                <label for="warna_tanda" class="form-label">Warna/Tanda</label>
                                <input type="text" class="form-control" id="warna_tanda" name="warna_tanda">
                            </div>
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="J">Jantan</option>
                                    <option value="B">Betina</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="idpemilik" class="form-label">Pemilik</label>
                                <select class="form-select" id="idpemilik" name="idpemilik" required>
                                    <option value="">-- Pilih Pemilik --</option>
                                    <?php foreach ($pemilikList as $p): ?>
                                        <option value="<?= $p['idpemilik'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="idras_hewan" class="form-label">Ras Hewan</label>
                                <select class="form-select" id="idras_hewan" name="idras_hewan">
                                    <option value="">-- Tidak Ada Ras Spesifik --</option>
                                    <?php 
                                    $current_jenis = "";
                                    foreach ($rasList as $r): 
                                        if (!is_null($r['idras_hewan'])):
                                            if ($current_jenis != $r['nama_jenis_hewan']) {
                                                if ($current_jenis != "") echo "</optgroup>";
                                                $current_jenis = $r['nama_jenis_hewan'];
                                                echo "<optgroup label='" . htmlspecialchars($current_jenis) . "'>";
                                            }
                                    ?>
                                            <option value="<?= $r['idras_hewan'] ?>">
                                                <?= htmlspecialchars($r['nama_ras']) ?>
                                            </option>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    if ($current_jenis != "") echo "</optgroup>";
                                    ?>
                                </select>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-heart-fill me-2"></i>Daftarkan Pet
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>