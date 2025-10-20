<?php
if(!isset($_SESSION['user'])){
    // Arahkan ke halaman login jika sesi tidak ditemukan
    header("Location: /PRAKTIKUM/WEEK 7/login.php");
    exit;
}
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="/PRAKTIKUM/WEEK 7/Role/perawat/dashboard.php">
            <img src="/PRAKTIKUM/WEEK 7/Css/Gambar/logo-rshp.png" alt="RSHP Logo" height="30" class="d-inline-block align-text-top me-2">
            RSHP Perawat
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPerawat">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarPerawat">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/PRAKTIKUM/WEEK 7/Role/perawat/dashboard.php">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/PRAKTIKUM/WEEK 7/Role/perawat/rekam-medis/view-list-reservasi.php">
                        <i class="bi bi-file-earmark-medical"></i> Buat Rekam Medis
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['user']['nama']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/PRAKTIKUM/WEEK 7/login.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>