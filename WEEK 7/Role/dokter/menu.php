<?php
if(!isset($_SESSION['user'])){
    header("Location: /PRAKTIKUM/WEEK 7/login.php");
    exit;
}
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="/PRAKTIKUM/WEEK 7/Role/dokter/dashboard.php">
            <i class="bi bi-heart-pulse-fill me-2"></i> RSHP Dokter
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDokter">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarDokter">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/PRAKTIKUM/WEEK 7/Role/dokter/dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/PRAKTIKUM/WEEK 7/Role/dokter/rekam-medis/view-list-rekam-medis.php">Lihat Rekam Medis</a>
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