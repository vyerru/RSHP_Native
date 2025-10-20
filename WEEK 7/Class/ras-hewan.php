<?php
require_once __DIR__. '/../Koneksi/koneksi.php';
require_once 'respon.php';

class RasHewan {
    private $db;
    private $idras;
    private $nama_ras;

    public function __construct($idras = 0, $nama_ras = '') {
        $this->db = new Database();
        $this->idras = (int)$idras;
        $this->nama_ras = $this->db->escape($nama_ras);
        if (!$this->db || !$this->db->getConnection()) {
            die("Error: Koneksi DB null di RasHewan!");
        }
    }

    public function get_data() {
        return [
            'idras' => $this->idras,
            'nama_ras' => $this->nama_ras
        ];
    }

    public function insert_db($idjenis_hewan) {
        $sql = "INSERT INTO ras_hewan (nama_ras, idjenis_hewan) VALUES (?, ?)";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("si", $this->nama_ras, $idjenis_hewan);
        $success = $stmt->execute();
        return new Respon($success, $success ? "Ras hewan created" : "Failed to create");
    }

    // Tambahan buat fetch all with jenis (buat tabel grup)
    public function fetch_all_with_jenis() {
        $sql = "SELECT jh.nama_jenis_hewan, rh.idras_hewan, rh.nama_ras
                FROM jenis_hewan jh 
                LEFT JOIN ras_hewan rh ON jh.idjenis_hewan = rh.idjenis_hewan 
                ORDER BY jh.idjenis_hewan, rh.nama_ras";
        $result = $this->db->getConnection()->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Get by ID buat edit
    public function get_by_id($idras_hewan) {
        $sql = "SELECT rh.nama_ras, rh.idjenis_hewan, jh.nama_jenis_hewan 
                FROM ras_hewan rh 
                LEFT JOIN jenis_hewan jh ON rh.idjenis_hewan = jh.idjenis_hewan 
                WHERE rh.idras_hewan = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idras_hewan);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: [];
    }

    // Update
    public function update_db($idras_hewan, $nama_ras, $idjenis_hewan) {
        $sql = "UPDATE ras_hewan SET nama_ras = ?, idjenis_hewan = ? WHERE idras_hewan = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("sii", $nama_ras, $idjenis_hewan, $idras_hewan);
        $success = $stmt->execute();
        return new Respon($success, $success ? "Ras hewan updated" : "Failed to update");
    }

    // Delete
    public function delete_db($idras_hewan) {
        $sql = "DELETE FROM ras_hewan WHERE idras_hewan = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idras_hewan);
        $success = $stmt->execute();
        return new Respon($success, $success ? "Ras hewan deleted" : "Failed to delete");
    }
}