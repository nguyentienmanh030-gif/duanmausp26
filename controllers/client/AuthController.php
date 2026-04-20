<?php
// có class chứa các function thực thi xử lý logic 
class AuthController
{
    private $userModel;
    //khoi tao
    public function __construct()
    {
        $this->userModel = new User();
    }
    // ===== FORM LOGIN =====
    public function loginForm()
    {
        require_once PATH_VIEW_CLIENT . "login.php";
    }

        public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $email = strtolower(trim($_POST['email']));
        $password = $_POST['password'];

        $user = $this->userModel->findByEmail($email);

        // Nếu đến đây thì login thành công
        $_SESSION['user'] = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'is_admin' => $user['is_admin'] ?? 0
        ];

        header("Location: " . BASE_URL);
        exit;

    }

    // ===== FORM REGISTER =====
    public function registerForm()
    {
        require_once PATH_VIEW_CLIENT . "register.php";
    }

    // ===== XỬ LÝ REGISTER =====
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $email = trim($_POST['email']);

        $regex = '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/';

        if (!preg_match($regex, $email)) {
            $_SESSION['error'] = "Email không đúng định dạng";
            header("Location: " . BASE_URL . "?action=register-form");
            exit;
        }

        //  Check email đã tồn tại
        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = "Email đã tồn tại";
            header("Location: " . BASE_URL . "?action=register-form");
            exit;
        }

        $data = [
            'username' => trim($_POST['username']),
            'email'    => $email,
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'is_admin'    => $_POST['is_admin'],
        ];

        $this->userModel->insert($data);
        header("Location: " . BASE_URL . "?action=login-form");
        exit;
    }


    // ===== LOGOUT =====
    public function logout()
    {
        session_destroy();
        header("Location: " . BASE_URL);
        exit;
    }
}
