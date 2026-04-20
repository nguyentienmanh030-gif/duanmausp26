<form action="<?= BASE_URL_ADMIN . '&action=update-user' ?>" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    <div class="mt-3 mb-3">
        <label class="form-label">Tên:</label>
        <input type="text" name="username" class="form-control"
            value="<?= $user['username'] ?? '' ?>">
    </div>

    <div class="mt-3 mb-3">
        <label class="form-label">Email</label>
        <input type="text" name="email" class="form-control"
            value="<?= $user['email'] ?? '' ?>">
    </div>

    <div class="mt-3 mb-3">
        <label class="form-label">Mật khẩu</label>
        <input type="text" name="password" class="form-control"
            value="<?= $user['password'] ?? '' ?>">
    </div>

    <div class="mt-3 mb-3">
        <label class="form-label">Quyền</label>
        <select name="is_admin" class="form-control">
            <option value="0" <?= (isset($user['is_admin']) && $user['is_admin'] == 0) ? 'selected' : '' ?>>
                Người dùng
            </option>
        </select>
    </div>

    <button class="btn btn-primary" type="submit">Lưu</button>
</form>