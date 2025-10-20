<?php
require_once 'C:/xampp/htdocs/PRAKTIKUM/WEEK 7/Class/jenis-hewan.php';

class JenisHewanController {
    private $jenisHewan;

    public function __construct() {
        $this->jenisHewan = new JenisHewan();
    }

    public function index() {
        $response = $this->jenisHewan->helper_fetch_all_jenis_hewan_from_db();
        return $response; // Return array data langsung buat view
    }

    public function create() {
        ob_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama_jenis_hewan'] ?? '';
            $this->jenisHewan->set_data(0, $nama); // ID 0 buat auto-increment
            if ($this->jenisHewan->check_nama_ganda() > 0) {
                echo "Nama jenis hewan sudah ada!";
            } else {
                $respon = $this->jenisHewan->insert_db();
                if ($respon->getResponse()['status']) {
                    header("Location: index.php");
                    exit;
                } else {
                    echo $respon->getResponse()['message'];
                }
            }
        }
        ob_end_flush();
    }

    public function edit($idjenis_hewan) {
        ob_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama_jenis_hewan'] ?? '';
            $this->jenisHewan->set_data($idjenis_hewan, $nama);
            if ($this->jenisHewan->check_nama_ganda() > 0 && $this->jenisHewan->get_name() !== $nama) {
                echo "Nama ganda bro, cek lagi!";
            } else {
                $sql = "UPDATE jenis_hewan SET nama_jenis_hewan = ? WHERE idjenis_hewan = ?";
                $stmt = $this->jenisHewan->koneksi()->prepare($sql);
                $stmt->bind_param("si", $nama, $idjenis_hewan);
                $success = $stmt->execute();
                if ($success) {
                    header("Location: index.php");
                    exit;
                } else {
                    echo "Update gagal!";
                }
            }
        }
        ob_end_flush();
        $this->jenisHewan->set_data($idjenis_hewan, '');
        $this->jenisHewan->get_name_from_db();
        return $this->jenisHewan->get_name();
    }

    public function delete($idjenis_hewan) {
        ob_start();
        $rasCount = $this->jenisHewan->count_ras_by_jenis($idjenis_hewan);
        if ($rasCount > 0) {
            echo "Tidak bisa hapus, ada " . $rasCount . " ras hewan terkait!";
        } else {
            $sql = "DELETE FROM jenis_hewan WHERE idjenis_hewan = ?";
            $stmt = $this->jenisHewan->koneksi()->prepare($sql);
            $stmt->bind_param("i", $idjenis_hewan);
            $success = $stmt->execute();
            if ($success) {
                header("Location: index.php");
                exit;
            } else {
                echo "Delete gagal!";
            }
        }
        ob_end_flush();
    }
}
