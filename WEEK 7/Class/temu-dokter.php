<?php
require_once __DIR__ . '/../Koneksi/koneksi.php';

class TemuDokter {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getDokterAktif() {
        $sql = "SELECT ru.idrole_user, u.nama 
                FROM role_user ru JOIN user u ON ru.iduser = u.iduser 
                WHERE ru.idrole = 2 AND ru.status = 1"; // idrole 2 = Dokter
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function daftarTemu($idpet, $idrole_user_dokter) {
        $conn = $this->db->getConnection();
        
        $sql_urut = "SELECT MAX(no_urut) as max_urut FROM temu_dokter WHERE DATE(waktu_daftar) = CURDATE()";
        $result_urut = $conn->query($sql_urut);
        $no_urut = ($result_urut->fetch_assoc()['max_urut'] ?? 0) + 1;

        $sql_insert = "INSERT INTO temu_dokter (idpet, idrole_user, no_urut, status) VALUES (?, ?, ?, 'B')"; // B = Booking
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("iii", $idpet, $idrole_user_dokter, $no_urut);
        
        if ($stmt->execute()) {
            return $no_urut;
        }
        return false;
    }
}