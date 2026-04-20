<a href="<?= BASE_URL_ADMIN . '&action=create-user' ?>" class="btn btn-success">Thêm mới</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Email</th>
            <th>Mật khẩu</th>
            <th>Quyền</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data as $pro): ?>
            <tr>
                <td><?= $pro["id"] ?></td>

                <td><?= $pro["username"] ?></td>
                <td><?= $pro["email"] ?></td>
                <td><?= $pro["password"] ?></td>
                <td><?= $pro["is_admin"] ?></td>
                <td>
                    <a href="<?= BASE_URL_ADMIN . '&action=edit-user&id=' . $pro["id"] ?>" class="btn btn-success">Sửa</a>
                    <a href="<?= BASE_URL_ADMIN . '&action=delete-user&id=' . $pro["id"] ?>"
                        onclick="return confirm('B chắc muốn xóa k?');"
                        class="btn btn-danger">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>