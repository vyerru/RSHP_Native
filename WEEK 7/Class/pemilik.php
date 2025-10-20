<?php 
require_once __DIR__ . '/../Koneksi/koneksi.php'; 
require_once __DIR__ . '/user.php';

class pemilik extends user {
    private $no_wa;
    private $alamat;
    private $idpemilik;

    public function set_data_lengkap_pemilik($nama, $email, $no_wa, $alamat) {
        parent::set_data_user($nama, $email);
        $this->no_wa = $this->db->escape($no_wa);
        $this->alamat = $this->db->escape($alamat);
    }

    public function create_pemilik($password) {
        if (parent::create($password)) {
            $userData = $this->findByEmail($this->getEmail());
            $iduser = $userData['iduser'];

            $sql = "INSERT INTO pemilik (iduser, no_wa, alamat) VALUES (?, ?, ?)";
            $stmt = $this->db->getConnection()->prepare($sql);
            $stmt->bind_param("iss", $iduser, $this->no_wa, $this->alamat);
            return $stmt->execute();
        }
        return false;
    }

    public function get_user_by_id($idpemilik): array {
        $sql = "SELECT u.*, p.no_wa, p.alamat 
                FROM pemilik p JOIN user u ON p.iduser = u.iduser
                WHERE p.idpemilik = ?";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpemilik);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();

        if ($data) {
            $this->set_data_lengkap_pemilik($data['nama'], $data['email'], $data['no_wa'], $data['alamat']);
            $this->idpemilik = $idpemilik;
            return ['status' => true, 'message' => 'Pemilik ditemukan', 'data' => $data];
        }
        return ['status' => false, 'message' => 'Pemilik tidak ditemukan', 'data' => []];
    }

    public function getAllPemilik() {
        $sql = "SELECT p.idpemilik, u.nama 
                FROM pemilik p JOIN user u ON p.iduser = u.iduser 
                ORDER BY u.nama ASC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Fungsi baru untuk mendapatkan idpemilik berdasarkan iduser
    public function getPemilikIdByUserId($iduser) {
        $sql = "SELECT idpemilik FROM pemilik WHERE iduser = ? LIMIT 1";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $iduser);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['idpemilik'] ?? null;
    }

    // Fungsi baru untuk mendapatkan daftar pet milik seorang pemilik
    public function getPetsByPemilikId($idpemilik) {
        $sql = "SELECT p.nama, p.tanggal_lahir, p.warna_tanda, rh.nama_ras
                FROM pet p
                LEFT JOIN ras_hewan rh ON p.idras_hewan = rh.idras_hewan
                WHERE p.idpemilik = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpemilik);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}