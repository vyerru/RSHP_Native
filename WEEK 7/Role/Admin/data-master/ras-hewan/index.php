<?php
session_start();
require_once 'rashewan-controller.php';

$controller = new RasHewanController();
$data = $controller->index();
$grouped_ras = $data['grouped_ras'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ras Hewan - RSHP Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../../../../Css/admin/menu.css" rel="stylesheet">
    <style>
        .card {
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        .btn-action {
            padding: 5px 15px;
        }
        .ras-item {
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .ras-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body class="bg-light">
    <?php include('../../menu.php'); ?>

    <div class="container mt-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="card-title mb-0">
                        <i class="fas fa-paw text-primary me-2"></i>
                        Daftar Ras Hewan
                    </h2>
                    <a href="create.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Ras
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th width="25%">Jenis Hewan</th>
                                <th>Ras</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($grouped_ras as $jenis => $ras_list): ?>
                            <tr>
                                <td class="align-middle"><?php echo htmlspecialchars($jenis); ?></td>
                                <td>
                                    <?php foreach ($ras_list as $ras): ?>
                                        <?php if ($ras['idras_hewan'] === null) continue; ?>
                                        <div class="ras-item d-flex justify-content-between align-items-center">
                                            <span><?php echo htmlspecialchars($ras['nama_ras']); ?></span>
                                            <div>
                                                <a href="edit.php?id=<?php echo $ras['idras_hewan']; ?>" 
                                                   class="btn btn-warning btn-sm me-2">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="delete.php?id=<?php echo $ras['idras_hewan']; ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus ras ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </td>
                                <td class="text-center align-middle">
                                    <a href="create.php?jenis=<?php echo urlencode($jenis); ?>" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus-circle me-1"></i>Tambah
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

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>