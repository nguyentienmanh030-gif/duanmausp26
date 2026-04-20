<form action="<?= BASE_URL_ADMIN . '&action=update-product' ?>"
    method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $pro['id'] ?>">
    <input type="hidden" name="img_old" value="<?= $pro['image'] ?>">

    <label>Tên:</label>
    <input type="text" name="name" class="form-control" value="<?= $pro['name'] ?>">

    <label>Danh mục:</label>
    <select name="category_id" class="form-control">
        <?php foreach ($cate as $cat): ?>
            <option value="<?= $cat['id'] ?>"
                <?= $cat['id'] == $pro['category_id'] ? 'selected' : '' ?>>
                <?= $cat['name'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Mô tả:</label>
    <input type="text" name="description" class="form-control" value="<?= $pro['description'] ?>">

    <label>Giá:</label>
    <input type="number" name="price" class="form-control" value="<?= $pro['price'] ?>">

    <label>Số lượng:</label>
    <input type="number" name="quantity" class="form-control" value="<?= $pro['quantity'] ?>">


    <img src="<?= BASE_ASSETS_UPLOADS . $pro['image'] ?>" width="120" class="mt-2">

    <label>Ảnh mới:</label>
    <input type="file" name="image" class="form-control">


    <button class="btn btn-primary mt-3">Cập nhật</button>
</form>