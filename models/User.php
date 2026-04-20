<?php
class User extends BaseModel
{
    public function getAll()
    {
        $sql = "SELECT * FROM `users` as u ORDER BY u.id DESC;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

// public function insert($data)
// {
//     $sql = "INSERT INTO users (username, email, password, is_admin)
//             VALUES (:username, :email, :password, :is_admin)";
//     $stmt = $this->pdo->prepare($sql);

//     // Đảm bảo các key luôn tồn tại
//     $params = [
//         ':username' => $data['username'],
//         ':email'    => $data['email'],
//         ':password' => password_hash($data['password'], PASSWORD_DEFAULT), // hash luôn
//         ':is_admin' => $data['is_admin'] ?? 0,  // default = 0
//     ];

//     $stmt->execute($params);
// }
public function insert($data)
{
    $sql = "INSERT INTO users (username, email, password, is_admin)
            VALUES (:username, :email, :password, :is_admin)";
    $stmt = $this->pdo->prepare($sql);
    return $stmt->execute($data);
}


    public function delete($id)
    {
        $sql =  "DELETE FROM users WHERE `users`.`id` = $id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        header("Location: index.php?mode=admin&action=list-user");
        exit();
    }
    //tim du lieu bang id
    public function find($id)
    {
        $sql = "SELECT * FROM users WHERE id = $id";
        $stms = $this->pdo->prepare($sql);
        $stms->execute();
        return $stms->fetch();
    }

    public function edit($id, $data)
    {
        if (empty($id) || !is_numeric($id)) {
            return false;
        }

        $sql = "UPDATE users SET
                username = :username,
                email    = :email,
                is_admin  = :is_admin";

        if (isset($data['password'])) {
            $sql .= ", password = :password";
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':username', $data['username']);
        $stmt->bindValue(':email',    $data['email']);
        $stmt->bindValue(':is_admin',  (int)$data['is_admin']);
        $stmt->bindValue(':id',       (int)$id);

        if (isset($data['password'])) {
            $stmt->bindValue(':password', $data['password']);
        }

        return $stmt->execute();
    }
}
