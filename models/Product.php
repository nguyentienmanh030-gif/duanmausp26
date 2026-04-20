<?php
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class Product extends BaseModel
{
    public function getAll()
    {
        $sql = "SELECT p.*, c.name cat_name FROM `products` as p JOIN categories as c ON p.category_id = c.id ORDER BY p.id DESC;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    //!xoa
    public function delete($id)
    {
        $sql =  "DELETE FROM products WHERE `products`.`id` = $id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        header("Location: index.php?mode=admin&action=list-product");
        exit();
    }
    //tim du lieu bang id
    public function find($id)
    {
        $sql = "SELECT * FROM products WHERE id = $id";
        $stms = $this->pdo->prepare($sql);
        $stms->execute();
        return $stms->fetch();
    }
    public function insert($data)
    {
        $sql = "INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `quantity`, `image`) VALUES (NULL, '" . $data["category_id"] . "', '" . $data["name"] . "', '" . $data["description"] . "', '" . $data["price"] . "', '" . $data["quantity"] . "', '" . $data["image"] . "');";
        $stms = $this->pdo->prepare($sql);
        $stms->execute();

        header("Location: index.php?mode=admin&action=list-product");
        exit();
    }

    public function edit($id, $data)
    {
        $sql = "UPDATE products SET
                category_id = :category_id,
                name        = :name,
                description = :description,
                price       = :price,
                quantity    = :quantity,
                image         = :image
            WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':category_id', $data['category_id']);
        $stmt->bindValue(':name',        $data['name']);
        $stmt->bindValue(':description', $data['description']);
        $stmt->bindValue(':price',       $data['price']);
        $stmt->bindValue(':quantity',    $data['quantity']);
        $stmt->bindValue(':image',         $data['image']);
        $stmt->bindValue(':id',          $id);

        return $stmt->execute();
    }

    public function top4Lastest()
    {
        $sql = "SELECT * FROM products ORDER BY ID DESC LIMIT 4";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function updateViewCount($view_count, $id)
    {
        $sql = "UPDATE products SET view_count= $view_count WHERE id = $id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
    }
    public function top4View()
    {
        $sql = "SELECT * FROM products ORDER BY view_count DESC LIMIT 4";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

      // 1. Tổng số sản phẩm
    public function countAll()
    {
        $sql = "SELECT COUNT(*) AS total FROM products";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }

    // 2. Thống kê còn hàng / hết hàng
    public function countByquantiTy()
    {
        $sql = "
            SELECT 
                SUM(CASE WHEN quantity > 0 THEN 1 ELSE 0 END) AS con_hang,
                SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) AS het_hang
            FROM products
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }

    // 3. Thống kê sản phẩm theo danh mục
    public function getByCategory()
    {
        $sql = "
            SELECT c.name AS cate_name, COUNT(p.id) AS total
            FROM cate c
            LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id
        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
}
