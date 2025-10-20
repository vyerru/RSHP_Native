<?php
session_start();
require_once '../../../Class/rekammedis.php';
require_once '../../../Class/temu-dokter.php';

$rekamMedisModel = new RekamMedis();
$temuDokterModel = new TemuDokter();
$dokterList = $temuDokterModel->getDokterAktif();
$semuaTindakan = $rekamMedisModel->getSemuaTindakanTerapi();

$id_rekam_medis = $_GET['id'] ?? null;
$id_reservasi = $_GET['idreservasi'] ?? null;
$detail_tindakan = [];
$data_utama = null;

if ($id_rekam_medis) {
    $rekam_medis_lengkap = $rekamMedisModel->getRekamMedisLengkapById($id_rekam_medis);
    $data_utama = $rekam_medis_lengkap['utama'];
    $detail_tindakan = $rekam_medis_lengkap['detail'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Rekam Medis - RSHP Perawat</title>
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
                <h2 class="page-title">
                    <?php echo $id_rekam_medis ? 'Detail Rekam Medis' : 'Buat Rekam Medis Baru'; ?>
                </h2>
                <p class="text-muted">
                    <?php echo $id_rekam_medis ? 'Tambahkan tindakan atau terapi untuk rekam medis ini.' : 'Isi data pemeriksaan awal.'; ?>
                </p>
            </div>
             <?php if ($id_rekam_medis): ?>
                <div class="col-auto">
                    <a href="view-list-reservasi.php" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Selesai & Kembali
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="row g-4 <?php echo !$id_rekam_medis ? 'justify-content-center' : '' ?>">
            <div class="<?php echo $id_rekam_medis ? 'col-lg-6' : 'col-lg-8' ?>">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-clipboard-pulse me-2"></i>Informasi Pemeriksaan
                    </div>
                    <div class="card-body">
                        <form action="rekam-medis-controller.php" method="POST">
                            <input type="hidden" name="action" value="create_rekam_medis">
                            <input type="hidden" name="idreservasi_dokter" value="<?= htmlspecialchars($id_reservasi) ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Anamnesa</label>
                                <textarea name="anamnesa" class="form-control" rows="3" <?= $id_rekam_medis ? 'disabled' : 'required' ?>><?= htmlspecialchars($data_utama['anamnesa'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Temuan Klinis</label>
                                <textarea name="temuan_klinis" class="form-control" rows="3" <?= $id_rekam_medis ? 'disabled' : 'required' ?>><?= htmlspecialchars($data_utama['temuan_klinis'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Diagnosa</label>
                                <textarea name="diagnosa" class="form-control" rows="3" <?= $id_rekam_medis ? 'disabled' : 'required' ?>><?= htmlspecialchars($data_utama['diagnosa'] ?? '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Dokter Pemeriksa</label>
                                <select name="dokter_pemeriksa" class="form-select" <?= $id_rekam_medis ? 'disabled' : 'required' ?>>
                                    <?php foreach ($dokterList as $dokter): ?>
                                        <option value="<?= $dokter['idrole_user'] ?>" <?= (isset($data_utama['dokter_pemeriksa']) && $data_utama['dokter_pemeriksa'] == $dokter['idrole_user']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dokter['nama']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <?php if (!$id_rekam_medis && $id_reservasi): ?>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-save"></i> Simpan & Lanjut
                                    </button>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($id_rekam_medis): ?>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-bandaid me-2"></i>Tindakan & Terapi
                    </div>
                    <div class="card-body">
                        <form action="rekam-medis-controller.php" method="POST" class="mb-4">
                            <input type="hidden" name="action" value="add_tindakan">
                            <input type="hidden" name="idrekam_medis" value="<?= $id_rekam_medis ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Pilih Tindakan/Terapi</label>
                                <select name="idkode_tindakan_terapi" class="form-select" required>
                                    <?php foreach ($semuaTindakan as $tindakan): ?>
                                        <option value="<?= $tindakan['idkode_tindakan_terapi'] ?>"><?= htmlspecialchars($tindakan['deskripsi_tindakan_terapi']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Detail Keterangan</label>
                                <textarea name="detail_tindakan" class="form-control" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-plus-lg"></i> Tambah Tindakan
                            </button>
                        </form>
                        <hr>
                        <h6>Daftar Tindakan</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <tbody>
                                    <?php if (empty($detail_tindakan)): ?>
                                        <tr><td class="text-center text-muted">Belum ada tindakan yang ditambahkan.</td></tr>
                                    <?php else: ?>
                                        <?php foreach($detail_tindakan as $detail): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($detail['deskripsi_tindakan_terapi']) ?></strong><br>
                                                <small class="text-muted"><?= nl2br(htmlspecialchars($detail['detail'])) ?></small>
                                            </td>
                                            <td class="text-end">
                                                <a href="rekam-medis-controller.php?action=delete_tindakan&iddetail=<?= $detail['iddetail_rekam_medis'] ?>&idrekam=<?= $id_rekam_medis ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus tindakan ini?')">
                                                    <i class="bi bi-trash"></i>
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
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>