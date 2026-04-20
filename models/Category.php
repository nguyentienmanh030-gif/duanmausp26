<?php
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class Category extends BaseModel
{
    public function getAll()
    {
        $sql = "SELECT * FROM categories";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //!xoa
    public function delete($id)
    {
        try {
            $sql =  "DELETE FROM categories WHERE `categories`.`id` = $id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
        } catch (PDOException $e) {
            // Lỗi ràng buộc khóa ngoại (mã 1451 trong MySQL)
            if ($e->getCode() == "23000") {
                // Trả lỗi để controller xử lý
                throw new Exception("Không thể xóa danh mục vì đang có sản phẩm thuộc danh mục này!");
            }
            throw $e;
        }
        // header("Location: index.php?mode=admin&action=list-product");
        // exit();
    }
    //!show
    public function find($id)
    {
        $sql = "SELECT * FROM categories WHERE id = $id";
        $stms = $this->pdo->prepare($sql);
        $stms->execute();
        return $stms->fetch();
    }
    //!sửa
    public function edit($id, $data)
    {
        $sql = "UPDATE categories SET
                name        = :name
            WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':name',        $data['name']);
        $stmt->bindValue(':id',          $id);

        return $stmt->execute();
    }
    //!them
    // public function insert($data)
    // {
    //     $sql = "INSERT INTO `categories` (`id`,`name`) VALUES (NULL, '" . $data["name"] . "');";
    //     $stms = $this->pdo->prepare($sql);
    //     $stms->execute();

    //     header("Location: index.php?mode=admin&action=list-category");
    //     exit();
    // }
    public function insert($data)
{
    if (!isset($data['name']) || trim($data['name']) === '') {
        throw new Exception("Tên danh mục không hợp lệ");
    }

    $sql = "INSERT INTO categories (name) VALUES (:name)";
    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':name', $data['name']);
    $stmt->execute();
}

}
