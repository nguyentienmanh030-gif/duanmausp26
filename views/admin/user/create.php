<form action="<?= BASE_URL_ADMIN . '&action=store-user' ?>" method="POST" enctype="multipart/form-data">
    <label for="" class="form-label">Tên:</label>
    <input type="text" name="username" class="form-control">
    </div>
    <div class="mt-3 mb-3">
        <label for="" class="form-label">Email</label>
        <input type="text" name="email" class="form-control">
    </div>
    <div class="mt-3 mb-3">
        <label for="" class="form-label">Mật khẩu</label>
        <input type="text" name="password" class="form-control">
    </div>
    <div class="mt-3 mb-3">
        <label for="" class="form-label">Quyền</label>
        <select name="is_admin">
            <option value="0">Người dùng</option>
        </select>
    </div>

    <button class="btn btn-primary" type="submit">Thêm</button>
</form>