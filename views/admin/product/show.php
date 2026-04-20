<div class="container mt-4">

    <h2 class="mb-4">Thông tin sản phẩm</h2>

    <div class="card" style="max-width: 650px;">
        <div class="card-body">

            <div class="text-center mb-3">
                <img src="<?= BASE_ASSETS_UPLOADS . $pro['image'] ?>"
                    alt="Product Image"
                    class="img-fluid"
                    style="max-height: 250px;">
            </div>

            <p><strong>Tên sản phẩm:</strong> <?= $pro['name'] ?></p>

            <p><strong>Danh mục:</strong>
                <?php foreach ($cate as $cat): ?>
                    <?= $cat['id'] == $pro['category_id'] ? $cat['name'] : '' ?>
                <?php endforeach; ?>
            </p>

            <p><strong>Giá:</strong> <?= number_format($pro['price']) ?> VNĐ</p>

            <p><strong>Số lượng:</strong> <?= $pro['quantity'] ?></p>

            <p><strong>Mô tả:</strong> <?= $pro['description'] ?></p>

            <a href="<?= BASE_URL_ADMIN . '&action=list-product' ?>"
                class="btn btn-secondary mt-3">Quay lại</a>

        </div>
    </div>
</div>