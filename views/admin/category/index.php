<a href="<?= BASE_URL_ADMIN . '&action=create-category' ?>" class="btn btn-success">Thêm mới danh mục</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Hành Động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data as $cate): ?>
            <tr>
                <td><?= $cate["id"] ?></td>
                <td><?= $cate["name"] ?></td>
                <td>
                    <a href="<?= BASE_URL_ADMIN . '&action=edit-category&id=' . $cate["id"] ?>" class="btn btn-success">Sửa</a>
                    <a href="<?= BASE_URL_ADMIN . '&action=delete-category&id=' . $cate["id"] ?>"
                        onclick="return confirm('B chắc muốn xóa k?');"
                        class="btn btn-danger">Xóa</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>