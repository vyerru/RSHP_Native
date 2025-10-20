<?php
require_once __DIR__. '/../Koneksi/koneksi.php';

class User {
    protected $db;
    protected $nama;
    protected $email;
    protected $password;

    public function __construct($db = null) {
        if ($db && is_object($db)) {
            $this->db = $db;
        } else {
            $this->db = new Database();
        }
        if (!$this->db || !$this->db->getConnection()) {
            die("Error: Koneksi DB null di User constructor!");
        }
    }

    public function findByEmail($email) {
        if ($this->db === null || $this->db->getConnection() === null) {
            die("Error: $this->db is null in findByEmail! Cek constructor atau DBConnection.");
        }
        $sql = "SELECT * FROM user WHERE email = ? LIMIT 1";
        $stmt = $this->db->getConnection()->prepare($sql);
        if ($stmt === false) {
            die("Prepare failed: " . $this->db->getConnection()->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    // Setter untuk nama dan email (tanpa ID)
    public function set_data_user($nama, $email) {
        $this->nama = $this->db->escape($nama);
        $this->email = $this->db->escape($email);
    }

    // Create user dengan ID auto-increment
    public function create($password = PASSWORD_DEFAULT) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO user (nama, email, password) VALUES (?, ?, ?)";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("sss", $this->nama, $this->email, $hashedPassword);
        $result = $stmt->execute();
        return $result;
    }

    // Get user by ID
    public function get_user_by_id($iduser): array {
        $sql = "SELECT * FROM user WHERE iduser = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $iduser);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        if ($result && $data) {
            $this->set_data_user($data['nama'], $data['email']);
            return ['status' => true, 'message' => 'User found', 'data' => $data];
        }
        return ['status' => false, 'message' => 'User not found', 'data' => []];
    }

    // Get all users
    public function getAllUsers() {
        $sql = "SELECT u.iduser, u.nama, u.email, r.nama_role 
                FROM user u 
                LEFT JOIN role_user ru ON u.iduser = ru.iduser 
                LEFT JOIN role r ON ru.idrole = r.idrole";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Update user (tanpa ID manual)
    public function updateUser($iduser, $nama, $email) {
        $sql = "UPDATE user SET nama = ?, email = ? WHERE iduser = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("ssi", $nama, $email, $iduser);
        $result = $stmt->execute();
        return $result;
    }

    // Delete user
    public function deleteUser($iduser) {
        $sqlRole = "DELETE FROM role_user WHERE iduser = ?";
        $stmtRole = $this->db->getConnection()->prepare($sqlRole);
        $stmtRole->bind_param("i", $iduser);
        $stmtRole->execute();

        $sql = "DELETE FROM user WHERE iduser = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $iduser);
        $result = $stmt->execute();
        return $result;
    }

// Getter
    public function getNama() { return $this->nama; }
    public function getEmail() { return $this->email; }
}