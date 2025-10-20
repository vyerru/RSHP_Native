<?php
session_start();
require_once '../../../Class/temu-dokter.php';

class TemuDokterController {
    public function daftar() {
        $temuDokter = new TemuDokter();
        $no_urut = $temuDokter->daftarTemu($_POST['idpet'], $_POST['idrole_user_dokter']);

        if ($no_urut) {
            header("Location: view-temu-dokter.php?status=sukses&no_urut=" . $no_urut);
        } else {
            header("Location: view-temu-dokter.php?status=gagal");
        }
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new TemuDokterController();
    $controller->daftar();
}
