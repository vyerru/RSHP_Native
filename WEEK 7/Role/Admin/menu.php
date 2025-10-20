<?php
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm" style="background-color: #005590;">
    <div class="container-fluid">
        <a class="navbar-brand" href="/PRAKTIKUM/WEEK 7/Role/Admin/dashboard.php">
            <img src="Css\Gambar\UNAIR_SEAL_LOGO_2025_RGB-01.png" alt="RSHP Logo" height="30" class="d-inline-block align-text-top me-2">
            RSHP Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarAdmin">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/PRAKTIKUM/WEEK 7/Role/Admin/dashboard.php">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-folder"></i> Data Master
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/PRAKTIKUM/WEEK 7/Role/Admin/data-master/data-user/index.php">Data User</a></li>
                        <li><a class="dropdown-item" href="/PRAKTIKUM/WEEK 7/Role/Admin/data-master/manajemen-role/index.php">Manajemen Role</a></li>
                        <li><a class="dropdown-item" href="/PRAKTIKUM/WEEK 7/Role/Admin/data-master/jenis-hewan/index.php">Jenis Hewan</a></li>
                        <li><a class="dropdown-item" href="/PRAKTIKUM/WEEK 7/Role/Admin/data-master/ras-hewan/index.php">Ras Hewan</a></li>
                    </ul>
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