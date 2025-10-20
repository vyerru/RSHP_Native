<?php
require_once 'Koneksi/koneksi.php';
require_once 'Class/user.php';

// Kelas untuk mengelola sesi
class Session
{
    public function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function setUser($userData)
    {
        $_SESSION['user'] = $userData;
    }

    public function setError($message)
    {
        $_SESSION['error'] = $message;
    }
}

// Kelas untuk autentikasi user
class UserLogin
{
    private $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function findByEmail($email)
    {
        return $this->user->findByEmail($email);
    }

    public function verifyPassword($password, $hashedPassword)
    {
        return password_verify($password, $hashedPassword);
    }
}

// Kelas untuk mengelola role
class RoleLogin
{
    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getActiveRole($userId)
    {
        $sql = "SELECT ru.idrole, r.nama_role 
                FROM role_user ru 
                JOIN role r ON ru.idrole = r.idrole 
                WHERE ru.iduser = ? AND ru.status = 1 
                LIMIT 1";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}

// Kelas untuk autentikasi
class Authentication
{
    private $user;
    private $role;
    private $session;

    public function __construct(UserLogin $user, RoleLogin $role, Session $session)
    {
        $this->user = $user;
        $this->role = $role;
        $this->session = $session;
    }

    public function login($email, $password)
    {
        $userData = $this->user->findByEmail($email);

        if ($userData) {
            if ($this->user->verifyPassword($password, $userData['password'])) {
                $roleData = $this->role->getActiveRole($userData['iduser']);

                if ($roleData) {
                    // Siapkan data sesi dasar
                    $this->session->setUser([
                        'id' => $userData['iduser'],
                        'nama' => $userData['nama'],
                        'email' => $userData['email'],
                        'role' => $roleData['nama_role'],
                        'logged_in' => true
                    ]);

                    // Alihkan berdasarkan nama role
                    switch ($roleData['nama_role']) {
                        case 'Administrator':
                            header("Location: Role/Admin/dashboard.php");
                            exit;
                        case 'Dokter':
                            header("Location: Role/dokter/dashboard.php");
                            exit;
                        case 'Perawat':
                            header("Location: Role/perawat/dashboard.php");
                            exit;
                        case 'Resepsionis':
                            header("Location: Role/resepsionis/dashboard.php");
                            exit;
                        case 'Pemilik':
                            header("Location: Role/pemilik/dashboard.php");
                            exit;
                        default:
                            $this->session->setError("Role tidak dikenali!");
                            header("Location: login.php");
                            exit();
                    }
                } else {
                    $this->session->setError("Role tidak ditemukan!");
                    header("Location: login.php");
                    exit();
                }
            } else {
                $this->session->setError("Password Salah!");
                header("Location: login.php");
                exit();
            }
        } else {
            $this->session->setError("Email tidak terdaftar!");
            header("Location: login.php");
            exit();
        }
    }
}

// Inisialisasi objek
$db = new Database();
$session = new Session();
$userObj = new User($db);
$userLogin = new UserLogin($userObj);
$roleLogin = new RoleLogin($db);
$auth = new Authentication($userLogin, $roleLogin, $session);

// Proses login jika ada data POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $auth->login($email, $password);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="Css/login.css" rel="stylesheet">
</head>
<body>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="login-container">
        <div class="login-box">
            <h2 class="login-title">User Login</h2>
            <form action="login.php" method="post">
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" 
                           placeholder="name@example.com" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" 
                           placeholder="Enter your password" name="password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-login">Login</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>