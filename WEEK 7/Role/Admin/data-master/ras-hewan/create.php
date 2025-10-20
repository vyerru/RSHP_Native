<?php
session_start();
require_once 'rashewan-controller.php';

$controller = new RasHewanController();
$controller->create();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ras Hewan - RSHP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../../Css/admin/menu.css" rel="stylesheet">
    <link href="../../../../Css/admin/data-master/ras-hewan.css" rel="stylesheet">
</head>
<body>
    <?php include('../../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Tambah Ras Hewan</h2>
                <p class="text-muted">Tambah data ras hewan baru</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="create.php">
                            <div class="mb-3">
                                <label for="idjenis_hewan" class="form-label">Jenis Hewan</label>
                                <select class="form-select" id="idjenis_hewan" name="idjenis_hewan" required>
                                    <option value="">Pilih Jenis Hewan</option>
                                    <?php
                                    $jenis = (new JenisHewan())->helper_fetch_all_jenis_hewan_from_db();
                                    foreach ($jenis as $jh):
                                        echo "<option value='{$jh['idjenis_hewan']}'>";
                                        echo htmlspecialchars($jh['nama_jenis_hewan']);
                                        echo "</option>";
                                    endforeach;
                                    ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="nama_ras_hewan" class="form-label">Nama Ras Hewan</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nama_ras_hewan" 
                                       name="nama_ras_hewan" 
                                       required
                                       autofocus>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Simpan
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