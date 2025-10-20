<?php
require_once __DIR__. '/../Koneksi/koneksi.php';

class Role {
    private $db;
    private $idrole;
    private $nama_role;

    public function __construct($db = null) {
        if ($db && is_object($db)) {
            $this->db = $db;
        } else {
            $this->db = new Database();
        }
        if (!$this->db || !$this->db->getConnection()) {
            die("Error: Koneksi DB null di Role constructor!");
        }
    }

    public function getAllUsersWithRoles() {
        $sql = "SELECT u.iduser, u.nama, GROUP_CONCAT(CONCAT(r.nama_role, ' (Status: ', ru.status, ')') SEPARATOR ', ') as roles
                FROM user u 
                LEFT JOIN role_user ru ON u.iduser = ru.iduser 
                LEFT JOIN role r ON ru.idrole = r.idrole 
                GROUP BY u.iduser, u.nama";
        $result = $this->db->getConnection()->query($sql);
        $users = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $roles = $row['roles'] ? explode(', ', $row['roles']) : [];
                $processedRoles = [];
                foreach ($roles as $role) {
                    // Ekstrak status dari string (misal "Perawat (Status: 1)")
                    if (preg_match('/\(Status: (\d)\)/', $role, $matches)) {
                        $status = $matches[1];
                        $roleName = trim(preg_replace('/\(Status: \d\)/', '', $role));
                        $statusText = $status == 1 ? 'Aktif' : 'Non-Aktif';
                        $processedRoles[] = $roleName . ' (' . $statusText . ')';
                    }
                }
                $users[] = [
                    'iduser' => $row['iduser'],
                    'nama' => $row['nama'],
                    'roles' => $processedRoles
                ];
            }
        }
        return $users;
    }

    public function getAllRoles() {
        $sql = "SELECT idrole, nama_role FROM role";
        $result = $this->db->getConnection()->query($sql);
        $roles = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $roles[] = [
                    'idrole' => $row['idrole'],
                    'nama_role' => $row['nama_role']
                ];
            }
        }
        return $roles;
    }

    public function addRoleToUser($iduser, $idrole) {
        $status = 1; // Default status aktif
        $sql = "INSERT INTO role_user (iduser, idrole, status) VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE status = VALUES(status)"; // Update status kalau ada
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("iii", $iduser, $idrole, $status);
        return $stmt->execute();
    }
}