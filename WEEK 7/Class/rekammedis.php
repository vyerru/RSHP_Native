<?php
require_once __DIR__ . '/../Koneksi/koneksi.php';

class RekamMedis {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Mengambil daftar reservasi yang belum memiliki rekam medis
    public function getReservasiTanpaRekamMedis() {
        $sql = "SELECT td.idreservasi_dokter, td.waktu_daftar, p.nama as nama_pet, u.nama as nama_pemilik
                FROM temu_dokter td
                JOIN pet p ON td.idpet = p.idpet
                JOIN pemilik pm ON p.idpemilik = pm.idpemilik
                JOIN user u ON pm.iduser = u.iduser
                LEFT JOIN rekam_medis rm ON td.idreservasi_dokter = rm.idreservasi_dokter
                WHERE rm.idrekam_medis IS NULL
                ORDER BY td.waktu_daftar DESC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Membuat rekam medis baru
    public function createRekamMedis($idreservasi, $anamnesa, $temuan_klinis, $diagnosa, $id_dokter) {
        $sql = "INSERT INTO rekam_medis (idreservasi_dokter, anamnesa, temuan_klinis, diagnosa, dokter_pemeriksa, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("isssi", $idreservasi, $anamnesa, $temuan_klinis, $diagnosa, $id_dokter);
        $stmt->execute();
        return $this->db->getConnection()->insert_id; // Mengembalikan ID rekam medis yang baru dibuat
    }

    // Mengambil semua data tindakan terapi dari database
    public function getSemuaTindakanTerapi() {
        return $this->db->query("SELECT * FROM kode_tindakan_terapi ORDER BY deskripsi_tindakan_terapi ASC")->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan detail tindakan ke rekam medis
    public function addDetailTindakan($idrekam_medis, $idkode_tindakan, $detail) {
        $sql = "INSERT INTO detail_rekam_medis (idrekam_medis, idkode_tindakan_terapi, detail) VALUES (?, ?, ?)";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("iis", $idrekam_medis, $idkode_tindakan, $detail);
        return $stmt->execute();
    }
    
    // Mengambil semua detail tindakan dari sebuah rekam medis
    public function getDetailTindakanByRekamMedisId($idrekam_medis) {
        $sql = "SELECT d.iddetail_rekam_medis, k.deskripsi_tindakan_terapi, d.detail
                FROM detail_rekam_medis d
                JOIN kode_tindakan_terapi k ON d.idkode_tindakan_terapi = k.idkode_tindakan_terapi
                WHERE d.idrekam_medis = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idrekam_medis);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Menghapus detail tindakan
    public function deleteDetailTindakan($iddetail) {
        $sql = "DELETE FROM detail_rekam_medis WHERE iddetail_rekam_medis = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $iddetail);
        return $stmt->execute();
    }
    
    // Mengambil semua rekam medis untuk ditampilkan ke dokter
    public function getAllRekamMedis() {
        $sql = "SELECT rm.idrekam_medis, rm.created_at, p.nama as nama_pet, u.nama as nama_dokter, rm.diagnosa
                FROM rekam_medis rm
                JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
                JOIN pet p ON td.idpet = p.idpet
                JOIN role_user ru ON rm.dokter_pemeriksa = ru.idrole_user
                JOIN user u ON ru.iduser = u.iduser
                ORDER BY rm.created_at DESC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // Mengambil satu rekam medis lengkap dengan detailnya
    public function getRekamMedisLengkapById($idrekam_medis) {
        $data = [];
        // Ambil data utama
        // TAMBAHKAN pm.idpemilik di sini
        $sql_main = "SELECT rm.*, p.nama as nama_pet, pem.nama as nama_pemilik, dok.nama as nama_dokter, pm.idpemilik
                     FROM rekam_medis rm
                     JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
                     JOIN pet p ON td.idpet = p.idpet
                     JOIN pemilik pm ON p.idpemilik = pm.idpemilik
                     JOIN user pem ON pm.iduser = pem.iduser
                     JOIN role_user ru ON rm.dokter_pemeriksa = ru.idrole_user
                     JOIN user dok ON ru.iduser = dok.iduser
                     WHERE rm.idrekam_medis = ?";
        $stmt_main = $this->db->getConnection()->prepare($sql_main);
        $stmt_main->bind_param("i", $idrekam_medis);
        $stmt_main->execute();
        $data['utama'] = $stmt_main->get_result()->fetch_assoc();
        
        // Ambil detail tindakan
        $data['detail'] = $this->getDetailTindakanByRekamMedisId($idrekam_medis);
        
        return $data;
    }
    public function getReservasiByPemilikId($idpemilik) {
        $sql = "SELECT td.waktu_daftar, p.nama as nama_pet, td.status, u.nama as nama_dokter
                FROM temu_dokter td
                JOIN pet p ON td.idpet = p.idpet
                JOIN role_user ru ON td.idrole_user = ru.idrole_user
                JOIN user u ON ru.iduser = u.iduser
                WHERE p.idpemilik = ?
                ORDER BY td.waktu_daftar DESC";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpemilik);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    // Fungsi baru untuk mendapatkan daftar rekam medis milik seorang pemilik
    public function getRekamMedisByPemilikId($idpemilik) {
        $sql = "SELECT rm.idrekam_medis, rm.created_at, p.nama as nama_pet, rm.diagnosa
                FROM rekam_medis rm
                JOIN temu_dokter td ON rm.idreservasi_dokter = td.idreservasi_dokter
                JOIN pet p ON td.idpet = p.idpet
                WHERE p.idpemilik = ?
                ORDER BY rm.created_at DESC";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $idpemilik);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}