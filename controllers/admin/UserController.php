<?php
// có class chứa các function thực thi xử lý logic 
class UserController
{
    private $userModel;
    public function __construct()
    {
        $this->userModel = new User();
    }
    public function dashboad()
    {
        $title = 'DAY LA TRANG QUAN TRI';
        require_once PATH_VIEW_ADMIN_MAIN;
    }

    public function index3()
    {
        $view = 'user/index';
        $title = 'Danh sach nguoi dung';
        $data = $this->userModel->getAll();
        //var_dump($data);
        //die;
        require_once PATH_VIEW_ADMIN_MAIN;
    }
    public function create()
    {
        $view = 'user/create';
        $title = 'Tao moi nguoi dung';
        // var_dump($cate);
        require_once PATH_VIEW_ADMIN_MAIN;
    }
    public function store()
    {
        try {
            $_SESSION['error'] = "";

            $email = trim($_POST['email']);

            if ($email === "") {
                $_SESSION['error'] = "Email không được để trống";
                header('Location:' . BASE_URL_ADMIN . '&action=create-user');
                exit();
            }

            $regex = '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/';
            if (!preg_match($regex, $email)) {
                $_SESSION['error'] = "Email không đúng định dạng";
                header('Location:' . BASE_URL_ADMIN . '&action=create-user');
                exit();
            }

            if ($this->userModel->findByEmail($email)) {
                $_SESSION['error'] = "Trùng email";
                header('Location:' . BASE_URL_ADMIN . '&action=create-user');
                exit();
            }

            $data = [
                'username' => trim($_POST['username']),
                'email'    => $email,
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'is_main'  => $_POST['is_main'] ?? 0
            ];

            $this->userModel->insert($data);
            header('Location:' . BASE_URL_ADMIN . '&action=list-user');
            exit();
        } catch (Exception $ex) {
            $_SESSION['error'] = "Tạo mới không thành công";
            header('Location:' . BASE_URL_ADMIN . '&action=create-user');
            exit();
        }
    }

    public function delete()
    {
        try {
            if (!isset($_GET["id"])) {
                throw new Exception("Thieu tham so id");
            }
            $id = $_GET["id"];
            $user = $this->userModel->find($id);
            if ($user) {
                $this->userModel->delete($id);
            } else {
                throw new Exception("K ton tai san pham ID = $id");
            }
        } catch (Exception $ex) {
            die("Lỗi khi xóa sản phẩm: " . $ex->getMessage());
        }
    }
    public function editForm()
    {
        if (
            !isset($_GET['id']) ||
            $_GET['id'] === '' ||
            !is_numeric($_GET['id'])
        ) {
            $_SESSION['error'] = "ID không hợp lệ";
            header('Location:' . BASE_URL_ADMIN . '&action=list-user');
            exit();
        }

        $id = (int) $_GET['id'];

        $user = $this->userModel->find($id);

        if (!$user) {
            $_SESSION['error'] = "Người dùng không tồn tại";
            header('Location:' . BASE_URL_ADMIN . '&action=list-user');
            exit();
        }

        $view  = 'user/edit';
        $title = 'Cập nhật người dùng';

        require_once PATH_VIEW_ADMIN_MAIN;
    }


    public function update()
    {
        try {
            $id = $_POST['id'];
            $data = [
                'username' => $_POST['username'],
                'email'    => $_POST['email'],
                'is_main'  => $_POST['is_main']
            ];

            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }

            $this->userModel->edit($id, $data);

            $_SESSION['success'] = "Cập nhật người dùng thành công";
            header("Location: " . BASE_URL_ADMIN . "&action=list-user");
            exit();
        } catch (Exception $ex) {
            $_SESSION['error'] = "Cập nhật thất bại: " . $ex->getMessage();
            header("Location: " . BASE_URL_ADMIN . "&action=edit-user&id=" . $id);
            exit();
        }
    }
}
