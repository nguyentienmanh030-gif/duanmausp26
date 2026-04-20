<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên người dùng</th>
            <th>Tên sản phẩm</th>
            <th>Bình luận</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <!-- cl c -->
        <?php foreach ($data as $pro): ?>
            <tr>
                <td><?= $pro["id"] ?></td>
                <td><?= $pro["username"] ?></td>
                <td><?= $pro["name"] ?></td>
                <td><?= $pro["content"] ?></td>
                <td>
                    <a href="<?= BASE_URL_ADMIN . '&action=delete-comment&id=' . $pro["id"] ?>"
                        onclick="return confirm('B chắc muốn xóa k?');"
                        class="btn btn-danger">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>