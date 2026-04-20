<form action="<?= BASE_URL_ADMIN . '&action=update-category' ?>" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $cate['id'] ?>">
    <label>Tên:</label>
    <input type="text" name="name" class="form-control" value="<?= $cate['name'] ?>">
   <br>
    
    <button class="btn btn-primary" type="submit">Lưu</button>
</form>
<!-- Hết nội dung -->