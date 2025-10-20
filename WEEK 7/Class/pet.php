<?php
require_once __DIR__ . '/../Koneksi/koneksi.php';

class Pet {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function create_pet($nama, $tgl_lahir, $warna, $jk, $idpemilik, $idras) {
        $sql = "INSERT INTO pet (nama, tanggal_lahir, warna_tanda, jenis_kelamin, idpemilik, idras_hewan) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("ssssii", $nama, $tgl_lahir, $warna, $jk, $idpemilik, $idras);
        return $stmt->execute();
    }

    public function getAllPets() {
        $sql = "SELECT idpet, nama FROM pet ORDER BY nama ASC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }
}