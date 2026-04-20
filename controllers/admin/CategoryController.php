<?php
class CategoryController
{
    private $cateModel;
    public function __construct()
    {
        $this->cateModel = new Category();
    }
    public function index2()
    {
        $view = 'category/index';
        $title = 'Danh sach danh muc';
        $data = $this->cateModel->getAll(); 
        require_once PATH_VIEW_ADMIN_MAIN;
    }
    public function delete()
    {
        try {
            if (!isset($_GET["id"])) {
                throw new Exception("Thieu tham so id");
            }
            $id = $_GET["id"];
            $cate = $this->cateModel->find($id);
            if ($cate) {
                $this->cateModel->delete($id);
                header("Location: " . BASE_URL_ADMIN . "&action=list-category");
                exit();
            } else {
                throw new Exception("K ton tai danh muc ID = $id");
            }
        } catch (Exception $ex) {
            // Alert cho người dùng và quay lại danh sách
            echo "<script>
                alert('Lỗi: " . $ex->getMessage() . "');
                window.location.href = 'index.php?mode=admin&action=list-category';
              </script>";
            exit();
        }
    }
    public function create()
    {
        $view = 'category/create';
        $title = 'Tao moi danh muc';
        $cate = $this->cateModel->getAll();
        // var_dump($cate);

        require_once PATH_VIEW_ADMIN_MAIN;
    }

    // public function store()
    // {
    //     try {
    //         $data = $_POST;
    //         var_dump($data);

    //         $this->cateModel->insert($data);
    //     } catch (Exception $ex) {
    //         throw new Exception("Tao moi k thanh cong");
    //     }
    //     // header('Location:' . BASE_URL_ADMIN . '&action=create-product');
    //     // exit();
    // }
    public function store()
{
    try {
        if (empty($_POST)) {
            throw new Exception("Không có dữ liệu gửi lên");
        }

        $this->cateModel->insert($_POST);

        header("Location: index.php?mode=admin&action=list-category");
        exit();
    } catch (Exception $ex) {
        echo $ex->getMessage();
    }
}

    public function editForm()
    {
        if (!isset($_GET["id"])) {
            throw new Exception("Thiếu tham số ID");
        }

        $id = $_GET["id"];

        // Lấy dữ liệu sản phẩm
        $cate = $this->cateModel->find($id);
        if (!$cate) {
            throw new Exception("Sản phẩm không tồn tại");
        }

        $view  = 'category/edit';
        $title = 'Cập nhật sản phẩm';

        require_once PATH_VIEW_ADMIN_MAIN; // layout chung
    }
    public function update()
    {
        try {
            $id = $_POST["id"];
            $data = $_POST;
            var_dump($data);
            $this->cateModel->edit($id, $data);
        } catch (Exception $ex) {
            throw new Exception("Cập nhật danh mục không thành công: " . $ex->getMessage());
        }

        header("Location: " . BASE_URL_ADMIN . "&action=list-category");
        exit();
    }
}
