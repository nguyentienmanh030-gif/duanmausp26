<?php
// có class chứa các function thực thi xử lý logic 
class ProductController
{
    private $productModel;
    private $catModel;


    public function __construct()
    {
        $this->productModel = new Product();
        $this->catModel = new Category();
    }
    public function dashboad()
    {
        $title = 'DAY LA TRANG QUAN TRI';
        require_once PATH_VIEW_ADMIN_MAIN;
    }

    public function index()
    {
        $view = 'product/index';
        $title = 'Danh sach san pham';
        $data = $this->productModel->getAll();
        //var_dump($data);
        //die;
        require_once PATH_VIEW_ADMIN_MAIN;
    }
    public function delete()
    {
        try {
            if (!isset($_GET["id"])) {
                throw new Exception("Thieu tham so id");
            }
            $id = $_GET["id"];
            $pro = $this->productModel->find($id);
            if ($pro) {
                $this->productModel->delete($id);
            } else {
                throw new Exception("K ton tai san pham ID = $id");
            }
        } catch (Exception $ex) {
            die("Lỗi khi xóa sản phẩm: " . $ex->getMessage());
        }
    }
    //tao moi
    public function create()
    {
        $view = 'product/create';
        $title = 'Tao moi san pham';
        $cate = $this->catModel->getAll();
        // var_dump($cate);

        require_once PATH_VIEW_ADMIN_MAIN;
    }

    public function store()
    {
        try {
            $data = $_POST + $_FILES;
            if ($data["image"]["size"] > 0) {
                $data["image"] = upload_file('products', $data["image"]);
            } else {
                $data["image"] = null;
            }
            $this->productModel->insert($data);
        } catch (Exception $ex) {
            throw new Exception("Tao moi k thanh cong");
        }
        header('Location:' . BASE_URL_ADMIN . '&action=create-product');
        exit();
    }

     public function show()
    {
        if (!isset($_GET["id"])) {
            throw new Exception("Thiếu tham số ID");
        }

        $id = $_GET["id"];

        // Lấy dữ liệu sản phẩm
        $pro = $this->productModel->find($id);

        if (!$pro) {
            throw new Exception("Sản phẩm không tồn tại");
        }

        // Lấy danh mục nếu cần
        $cate = $this->catModel->getAll();

        $view  = 'product/show';
        $title = 'Chi tiết sản phẩm';

        require_once PATH_VIEW_ADMIN_MAIN; // layout chung
    }

    public function editForm()
    {
        if (!isset($_GET["id"])) {
            throw new Exception("Thiếu tham số ID");
        }

        $id = $_GET["id"];

        // Lấy dữ liệu sản phẩm
        $pro = $this->productModel->find($id);

        if (!$pro) {
            throw new Exception("Sản phẩm không tồn tại");
        }

        // Lấy danh mục nếu cần
        $cate = $this->catModel->getAll();

        $view  = 'product/edit';
        $title = 'Cập nhật sản phẩm';

        require_once PATH_VIEW_ADMIN_MAIN; // layout chung
    }

public function update()
{
    try {
        $id = $_POST["id"];
        $data = $_POST;

        if (isset($_FILES["image"]) && $_FILES["image"]["size"] > 0) {
            $data["image"] = upload_file("products", $_FILES["image"]);
        } else {
            $data["image"] = $_POST["img_old"]; // ✅ ĐÚNG
        }

        $this->productModel->edit($id, $data);

    } catch (Exception $ex) {
        throw new Exception("Cập nhật sản phẩm không thành công: " . $ex->getMessage());
    }

    header("Location: " . BASE_URL_ADMIN . "&action=list-product");
    exit();
}

}
