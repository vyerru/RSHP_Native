<?php
require_once 'C:xampp/htdocs/PRAKTIKUM/WEEK 6/Class/user.php'; // Ganti ke relative, atau biarin absolut kalau lo suka

class UserController {
    private $user;
    private $db; // Tambah DB instance

    public function __construct() {
        $this->db = new Database(); // Bikin DB di sini
        $this->user = new User($this->db); // Pass DB ke User
    }

    public function index() {
        $data['users'] = $this->user->getAllUsers();
        return $data;
    }

    public function create() {
        ob_start(); // Mulai buffering biar header aman
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->set_data_user($_POST['nama'], $_POST['email']);
            $result = $this->user->create($_POST['password']);
            if ($result) {
                header("Location: index.php"); // Sederhanain path, atau pake absolut: "http://localhost/PRAKTIKUM/WEEK 6/Role/Admin/data-master/data-user/index.php"
                exit;
            } else {
                echo "Gagal insert!"; // Fallback kalau gagal
            }
        }
        ob_end_flush();
    }

    public function edit($iduser) {
        ob_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->user->updateUser($iduser, $_POST['nama'], $_POST['email']);
            header("Location: index.php");
            exit;
        }
        ob_end_flush();
        return $this->user->get_user_by_id($iduser);
    }

    public function delete($iduser) {
        ob_start();
        $this->user->deleteUser($iduser);
        header("Location: index.php");
        exit;
        ob_end_flush();
    }

    public function resetPassword($iduser) {
        ob_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Tetapkan password default secara langsung
            $defaultPassword = '123456';
            $newPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
            $sql = "UPDATE user SET password = ? WHERE iduser = ?";
            $stmt = $this->db->getConnection()->prepare($sql);
            $stmt->bind_param("si", $newPassword, $iduser);
            $result = $stmt->execute();

            if ($result) {
                // Tambahkan status ke URL untuk notifikasi
                header("Location: index.php?status=resetsukses");
                exit;
            } else {
                header("Location: index.php?status=resetgagal");
                exit;
            }
        }
        ob_end_flush();
        return $this->user->get_user_by_id($iduser);
    }
}
