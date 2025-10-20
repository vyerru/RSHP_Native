<?php
require_once 'C:/xampp/htdocs/PRAKTIKUM/WEEK 7/Koneksi/koneksi.php';
require_once 'respon.php';

class JenisHewan {
    private $db;
    private $idjenis;
    private $nama_jenis;
    private $ras_hewan = [];

    public function __construct($db = null) {
        if ($db && is_object($db)) {
            $this->db = $db;
        } else {
            $this->db = new Database();
        }
        if (!$this->db || !$this->db->getConnection()) {
            die("Error: Koneksi DB null!");
        }
    }

    public function koneksi() {
        return $this->db->getConnection();
    }

    public function set_data($idjenis, $nama) {
        $this->idjenis = (int)$idjenis;
        $this->nama_jenis = $this->db->escape($nama);
    }

    public function insert_db() {
        $sql = "INSERT INTO jenis_hewan (nama_jenis_hewan) VALUES (?)";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("s", $this->nama_jenis);
        $success = $stmt->execute();
        return new Respon($success, $success ? "Jenis hewan created" : "Failed to create");
    }

    public function check_nama_ganda() {
        $sql = "SELECT COUNT(*) as count FROM jenis_hewan WHERE nama_jenis_hewan = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("s", $this->nama_jenis);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['count'];
    }

    public function get_id() {
        return $this->idjenis;
    }

    public function get_name() {
        return $this->nama_jenis;
    }

    public function get_ras() {
        return $this->ras_hewan;
    }

    public function fetch_ras_from_db() {
        $this->ras_hewan = []; // Reset array
        $sql = "SELECT rh.idras_hewan, rh.nama_ras_hewan FROM ras_hewan rh WHERE rh.idjenis_hewan = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $this->idjenis);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $this->ras_hewan[] = $row;
        }
    }

    public function get_name_from_db() {
        $sql = "SELECT nama_jenis_hewan FROM jenis_hewan WHERE idjenis_hewan = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $this->idjenis);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $this->nama_jenis = $result['nama_jenis_hewan'] ?? '';
    }

    public function helper_fetch_all_jenis_hewan_from_db() {
        $sql = "SELECT idjenis_hewan, nama_jenis_hewan FROM jenis_hewan";
        $result = $this->db->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function helper_fetch_all_with_ras_from_db() {
        $sql = "SELECT jh.idjenis_hewan, jh.nama_jenis_hewan, rh.idras_hewan, rh.nama_ras_hewan 
                FROM jenis_hewan jh 
                LEFT JOIN ras_hewan rh ON jh.idjenis_hewan = rh.idjenis_hewan";
        $result = $this->db->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Method baru buat cek relasi ras_hewan
    public function count_ras_by_jenis($idjenis_hewan) {
        $sql = "SELECT COUNT(*) as count FROM ras_hewan WHERE idjenis_hewan = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idjenis_hewan);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['count'];
    }

    public function helper_fetch_all_with_ras_grouped() {
        $sql = "SELECT jh.idjenis_hewan, jh.nama_jenis_hewan, rh.idras_hewan, rh.nama_ras_hewan 
                FROM jenis_hewan jh 
                LEFT JOIN ras_hewan rh ON jh.idjenis_hewan = rh.idjenis_hewan 
                ORDER BY jh.idjenis_hewan, rh.idras_hewan";
        $result = $this->db->getConnection()->query($sql);
        $grouped = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $idjenis = $row['idjenis_hewan'];
                if (!isset($grouped[$idjenis])) {
                    $grouped[$idjenis] = [
                        'nama_jenis_hewan' => $row['nama_jenis_hewan'],
                        'ras' => []
                    ];
                }
                $grouped[$idjenis]['ras'][] = $row;
            }
        }
        return array_values($grouped); // Return array grouped per jenis
    }
}