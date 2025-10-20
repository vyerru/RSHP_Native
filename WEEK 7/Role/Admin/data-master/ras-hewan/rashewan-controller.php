<?php
require_once 'C:/xampp/htdocs/PRAKTIKUM/WEEK 7/Class/jenis-hewan.php';
require_once 'C:/xampp/htdocs/PRAKTIKUM/WEEK 7/Class/ras-hewan.php';

class RasHewanController {
    private $rasHewan;
    private $jenisHewan;

    public function __construct() {
        $this->rasHewan = new RasHewan();
        $this->jenisHewan = new JenisHewan();
    }

    public function index() {
        $ras_data = $this->rasHewan->fetch_all_with_jenis();
        // Grup per jenis
        $grouped = [];
        foreach ($ras_data as $row) {
            $jenis = $row['nama_jenis_hewan'];
            if (!isset($grouped[$jenis])) {
                $grouped[$jenis] = [];
            }
            $grouped[$jenis][] = $row;
        }
        return ['grouped_ras' => $grouped];
    }

    public function create() {
        ob_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama_ras = $_POST['nama_ras_hewan'] ?? '';
            $idjenis_hewan = $_POST['idjenis_hewan'] ?? 1;
            $ras = new RasHewan(0, $nama_ras);
            $response = $ras->insert_db($idjenis_hewan);
            if ($response->getResponse()['status']) {
                header("Location: index.php");
                exit;
            } else {
                echo $response->getResponse()['message'];
            }
        }
        ob_end_flush();
    }

    public function edit($idras_hewan) {
        ob_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama_ras = $_POST['nama_ras'] ?? '';
            $idjenis_hewan = $_POST['idjenis_hewan'] ?? 1;
            $response = $this->rasHewan->update_db($idras_hewan, $nama_ras, $idjenis_hewan);
            if ($response->getResponse()['status']) {
                header("Location: index.php");
                exit;
            } else {
                echo $response->getResponse()['message'];
            }
        }
        ob_end_flush();
        return $this->rasHewan->get_by_id($idras_hewan);
    }

    public function delete($idras_hewan) {
        ob_start();
        $response = $this->rasHewan->delete_db($idras_hewan);
        if ($response->getResponse()['status']) {
            header("Location: index.php");
            exit;
        } else {
            echo $response->getResponse()['message'];
        }
        ob_end_flush();
    }
}
