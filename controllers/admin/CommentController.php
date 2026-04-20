<?php
class CommentController
{
    private $commentModel;
    public function __construct()
    {
        $this->commentModel = new Comment();
    }
    public function index4()
    {
        $view = 'comment/index';
        $title = 'Danh sach binh luan';
        $data = $this->commentModel->getAll();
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
            $comment = $this->commentModel->find($id);
            if ($comment) {
                $this->commentModel->delete($id);
                header("Location: " . BASE_URL_ADMIN . "&action=list-comment");
                exit();
            } else {
                throw new Exception("K ton tai danh muc ID = $id");
            }
        } catch (Exception $ex) {
            // Alert cho người dùng và quay lại danh sách
            echo "<script>
                alert('Lỗi: " . $ex->getMessage() . "');
                window.location.href = 'index.php?mode=admin&action=list-comment';
              </script>";
            exit();
        }
    }

    public function findCommentByPro()
    {
        if (!isset($_GET["id"])) {
            throw new Exception("Thiếu tham số ID");
        }

        $id = $_GET["id"];

        // Lấy dữ liệu sản phẩm
        $comment = $this->commentModel->findByProduct($id);
        var_dump($comment);
        if (!$comment) {
            throw new Exception("Sản phẩm không tồn tại");
        }
    }


}
