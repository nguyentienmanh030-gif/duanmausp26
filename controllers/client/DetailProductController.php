<?php
class DetailProductController
{
    private $productModel;
    private $commentModel;
    public function __construct()
    {
        $this->productModel = new Product();
        $this->commentModel = new Comment();
    }

    public function show()
    {
        $view = 'detail_product';
        $title = 'Chi tiết sản phẩm';
        try {
            if (!isset($_GET["id"])) {
                throw new Exception("Không tồn tại tham số ID");
            }
            $id = $_GET["id"];

            //thông tin chi tiết sản phẩm
            $pro = $this->productModel->find($id);
            $comment = $this->commentModel->findByProduct($id);
            if (empty($pro)) {
                throw new Exception("Không tồn tại Sản phẩm với ID = $id");
            }
            //cập nhập view_count
            $view_count = $pro["view_count"] + 1;
            // Gọi CSDL cập nhật view_count
            $this->productModel->updateViewCount($view_count, $id);
        }catch (Exception $ex) {
            die($ex->getMessage());
        }
        require_once PATH_VIEW_CLIENT_MAIN;
    }

    public function store()
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        // Validate nội dung
        if (trim($_POST['content']) === '') {
            $_SESSION['comment_error'] = "Nội dung bình luận không được để trống";
            header("Location: " . BASE_URL . "?action=detail-product&id=" . $_POST['product_id']);
            exit;
        }

        $data = [
            'user_id'    => $_POST['user_id'],
            'product_id' => $_POST['product_id'],
            'content'    => trim($_POST['content']),
            'status'     => 0
        ];

        $this->commentModel->insert($data);
        header("Location: " . BASE_URL . "?action=detail-product&id=" . $data['product_id']);
        exit;
    }
}
