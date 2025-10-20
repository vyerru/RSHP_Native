<?php 
session_start();
require_once '../../../Class/pet.php';
require_once '../../../Class/temu-dokter.php';

$petModel = new Pet();
$pets = $petModel->getAllPets();
$temuDokterModel = new TemuDokter();
$dokters = $temuDokterModel->getDokterAktif();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Temu Dokter - RSHP Resepsionis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../Css/resepsionis/style.css" rel="stylesheet">
</head>
<body>
    <?php include('../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Pendaftaran Temu Dokter</h2>
                <p class="text-muted">Buat janji temu antara pet dengan dokter.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body p-4">
                        <?php if(isset($_GET['status'])): ?>
                            <?php if($_GET['status'] == 'sukses'): ?>
                                <div class="alert alert-success d-flex align-items-center" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    <div>Pendaftaran berhasil! Nomor urut: <strong><?= htmlspecialchars($_GET['no_urut']) ?></strong></div>
                                </div>
                            <?php elseif($_GET['status'] == 'gagal'): ?>
                                <div class="alert alert-danger d-flex align-items-center" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    <div>Pendaftaran gagal. Silakan coba lagi.</div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <form method="POST" action="temu-dokter-controller.php">
                            <div class="mb-3">
                                <label for="idpet" class="form-label">Pilih Pet</label>
                                <select class="form-select" id="idpet" name="idpet" required>
                                    <option value="">-- Pilih Pet --</option>
                                    <?php foreach ($pets as $pet): ?>
                                        <option value="<?= $pet['idpet'] ?>"><?= htmlspecialchars($pet['nama']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="idrole_user_dokter" class="form-label">Pilih Dokter</label>
                                <select class="form-select" id="idrole_user_dokter" name="idrole_user_dokter" required>
                                    <option value="">-- Pilih Dokter --</option>
                                    <?php foreach ($dokters as $dokter): ?>
                                        <option value="<?= $dokter['idrole_user'] ?>"><?= htmlspecialchars($dokter['nama']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-calendar-check-fill me-2"></i>Daftarkan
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