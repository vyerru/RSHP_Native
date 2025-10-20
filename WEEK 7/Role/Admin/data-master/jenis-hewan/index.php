<?php
session_start();
require_once 'jenishewan-controller.php';

$controller = new JenisHewanController();
$data = $controller->index();
$jenis_hewan = $data;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenis Hewan - RSHP Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="../../../../Css/admin/menu.css" rel="stylesheet">
    <link href="../../../../Css/admin/data-master/jenis-hewan/style.css" rel="stylesheet">
</head>
<body>
    <?php include('../../menu.php'); ?>

    <div class="container mt-5 pt-4">
        <div class="row mb-4">
            <div class="col">
                <h2 class="page-title">Jenis Hewan</h2>
                <p class="text-muted">Kelola data jenis hewan</p>
            </div>
            <div class="col-auto">
                <a href="create.php" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Jenis
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>ID Jenis</th>
                                <th>Nama Jenis</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jenis_hewan as $jh): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($jh['idjenis_hewan']); ?></td>
                                <td><?php echo htmlspecialchars($jh['nama_jenis_hewan']); ?></td>
                                <td>
                                    <a href="edit.php?id=<?php echo $jh['idjenis_hewan']; ?>" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $jh['idjenis_hewan']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus jenis hewan ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>