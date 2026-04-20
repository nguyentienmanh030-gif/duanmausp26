<div class="container mt-4">

    <h2 class="mb-4"><?= htmlspecialchars($pro['name']) ?></h2>

    <div class="row">
        <!-- Ảnh sản phẩm -->
        <div class="col-md-5">
            <img src="<?= BASE_ASSETS_UPLOADS . $pro['image'] ?>"
                alt="<?= htmlspecialchars($pro['name']) ?>"
                class="img-fluid border rounded">
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="col-md-7">
            <p>
                <strong>Giá:</strong>
                <span class="text-danger fs-4">
                    <?= number_format($pro['price']) ?> VNĐ
                </span>
            </p>

            <p>
                <strong>Lượt xem:</strong>
                <?= $pro['view_count'] ?>
            </p>

            <p>
                <strong>Mô tả:</strong><br>
                <?= nl2br(htmlspecialchars($pro['description'])) ?>
            </p>

            <a href="<?= BASE_URL . '?action=add-cart&id=' . $pro['id'] ?>"
                class="btn btn-success mt-3">
                Thêm vào giỏ hàng
            </a>
        </div>
    </div>

</div>
<div class="mt-5">
    <h4 class="fw-semibold mb-4">Bình luận</h4>

    <?php if (empty($comment)): ?>
        <div class="alert alert-secondary">
            Chưa có bình luận nào cho sản phẩm này.
        </div>
    <?php else: ?>
        <?php foreach ($comment as $c): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="text-primary">
                            <?= htmlspecialchars($c['username'] ?? 'Người dùng') ?>
                        </strong>
                        <small class="text-muted">
                            <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?>
                        </small>
                    </div>

                    <p class="mb-0">
                        <?= nl2br(htmlspecialchars($c['content'])) ?>
                    </p>

                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <div class="mt-4">
        <h5 class="fw-semibold mb-3">Viết bình luận</h5>

        <?php if (!isset($_SESSION['user'])): ?>
            <div class="alert alert-warning">
                Vui lòng <a href="<?= BASE_URL ?>?action=login-form">đăng nhập</a> để bình luận.
            </div>
        <?php else: ?>

            <?php if (!empty($_SESSION['comment_error'])): ?>
                <div class="alert alert-danger">
                    <?= $_SESSION['comment_error'];
                    unset($_SESSION['comment_error']); ?>
                </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>?action=store-comment" method="POST">

                <!-- user_id -->
                <input type="hidden" name="user_id" value="<?= $_SESSION['user']['id'] ?>">

                <!-- product_id -->
                <input type="hidden" name="product_id" value="<?= $pro['id'] ?>">
                <!-- status (0 = chờ duyệt) -->
                <input type="hidden" name="status" value="0">

                <div class="mb-3">
                    <textarea
                        name="content"
                        class="form-control"
                        rows="4"
                        placeholder="Nhập nội dung bình luận..."
                        required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Gửi bình luận
                </button>
            </form>

        <?php endif; ?>
    </div>
</div>