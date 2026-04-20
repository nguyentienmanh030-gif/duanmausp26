<?php
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class Comment extends BaseModel
{
    public function getAll()
    {
        $sql = "SELECT c.*, u.username,p.name FROM `comments` as c 
        JOIN users as u ON c.user_id = u.id
        JOIN products as p ON c.product_id = p.id
        ORDER BY p.id DESC;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function delete($id)
    {
        $sql =  "DELETE FROM comments WHERE `comments`.`id` = $id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        header("Location: index.php?mode=admin&action=list-comment");
        exit();
    }

    public function findByProduct($pro_id)
    {
        $sql = "SELECT u.username, p.name, c.content ,c.created_at FROM comments as c
        JOIN products as p ON c.product_id = p.id
        JOIN users as u ON c.user_id = u.id
        WHERE c.product_id = $pro_id";
        $stms = $this->pdo->prepare($sql);
        $stms->execute();
        return $stms->fetchAll();
    }

    public function find($id)
    {
        $sql = "SELECT * FROM comments WHERE id = $id";
        $stms = $this->pdo->prepare($sql);
        $stms->execute();
        return $stms->fetch();
    }

public function insert($data)
{
    $created_at = date('Y-m-d H:i:s'); // thời gian hiện tại
    $sql = "INSERT INTO `comments` (`id`, `user_id`, `product_id`, `content`, `status`, `created_at`) 
            VALUES (NULL, :user_id, :product_id, :content, :status, :created_at)";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        'user_id'    => $data['user_id'],
        'product_id' => $data['product_id'],
        'content'    => $data['content'],
        'status'     => $data['status'],
        'created_at' => $created_at
    ]);
}
}
