<?php
require_once '../../../../Class/Role.php';

class RoleController {
    private $role;
    private $db;

    public function __construct() {
        $this->db = new Database();
        $this->role = new Role($this->db);
    }

    public function index() {
        $data['users'] = $this->role->getAllUsersWithRoles();
        return $data;
    }

    public function addRole($iduser) {
        ob_start();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $idrole = $_POST['idrole'] ?? null;
            if ($idrole) {
                $this->role->addRoleToUser($iduser, $idrole);
                header("Location: index.php");
                exit;
            }
        }
        ob_end_flush();
        return $this->role->getAllRoles();
    }
}
