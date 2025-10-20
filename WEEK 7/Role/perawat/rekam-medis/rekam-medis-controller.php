<?php
session_start();
require_once '../../../Class/rekammedis.php';
require_once '../../../Class/temu-dokter.php'; // Diperlukan untuk mengambil daftar dokter

class RekamMedisControllerPerawat {
    private $rekamMedisModel;

    public function __construct() {
        $this->rekamMedisModel = new RekamMedis();
    }

    public function create() {
        if (!isset($_POST['idreservasi_dokter'])) {
             header('Location: view-list-reservasi.php?status=gagal_reservasi');
             exit();
        }
        $id_dokter = $_POST['dokter_pemeriksa'];
        $id_rekam_medis_baru = $this->rekamMedisModel->createRekamMedis(
            $_POST['idreservasi_dokter'],
            $_POST['anamnesa'],
            $_POST['temuan_klinis'],
            $_POST['diagnosa'],
            $id_dokter
        );

        if ($id_rekam_medis_baru) {
            // Redirect kembali ke halaman yang sama untuk menambah detail
            header('Location: view-create-rekam-medis.php?id=' . $id_rekam_medis_baru . '&status=sukses_create');
        } else {
            header('Location: view-list-reservasi.php?status=gagal_create');
        }
        exit();
    }

    public function addTindakan() {
        $this->rekamMedisModel->addDetailTindakan(
            $_POST['idrekam_medis'],
            $_POST['idkode_tindakan_terapi'],
            $_POST['detail_tindakan']
        );
        header('Location: view-create-rekam-medis.php?id=' . $_POST['idrekam_medis']);
        exit();
    }

    public function deleteTindakan() {
        if(isset($_GET['iddetail']) && isset($_GET['idrekam'])) {
            $this->rekamMedisModel->deleteDetailTindakan($_GET['iddetail']);
            header('Location: view-create-rekam-medis.php?id=' . $_GET['idrekam']);
            exit();
        }
    }
}


// Router sederhana untuk menentukan aksi
if (isset($_POST['action'])) {
    $controller = new RekamMedisControllerPerawat();
    if ($_POST['action'] == 'create_rekam_medis') {
        $controller->create();
    } elseif ($_POST['action'] == 'add_tindakan') {
        $controller->addTindakan();
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'delete_tindakan') {
    $controller = new RekamMedisControllerPerawat();
    $controller->deleteTindakan();
}