
 <!-- Hết slide -->
 <!-- Khu vực sản phẩm -->
 <h3 class="mt-3">Sản phẩm mới</h3>
 <div class="row">
     <?php foreach ($top4Lastest as $pro): ?>
         <!-- Box sản phẩm -->
         <div class="col-3">
             <div class="border rounded mb-4">
                 <div class="bg-light d-flex justify-content-center align-items-center" style="height: 400px;">
                     <img src="<?= BASE_ASSETS_UPLOADS . $pro['image'] ?>" alt="" class="mw-100 mh-100">
                 </div>
                 <!-- Hiển thị nội dung sản phẩm -->
                 <div class="p-2 d-flex align-items-center justify-content-around">
                     <div>
                         <a href="<?= BASE_URL . '?action=detail-product&id=' . $pro["id"] ?>">
                             <h5><?= $pro["name"] ?></h5>
                         </a>
                         <span class="fw-bold"><?= $pro["price"] ?></span>
                     </div>
                     <button class="btn btn-danger">Mua ngay</button>
                 </div>
             </div>
         </div>
         <!-- Hết Box sản phẩm -->
     <?php endforeach; ?>

 </div>
 <!--Het sản pham mớii-->
 <!--sản pham yêu thích nhát-->
 <h3 class="mt-3">Sản phẩm được yêu thích nhất</h3>
 <div class="row">
     <?php foreach ($top4View as $pro): ?>
         <!-- Box sản phẩm -->
         <div class="col-3">
             <div class="border rounded mb-4">
                 <div class="bg-light d-flex justify-content-center align-items-center" style="height: 400px;">
                     <img src="<?= BASE_ASSETS_UPLOADS . $pro['image'] ?>" alt="" class="mw-100 mh-100">
                 </div>
                 <!-- Hiển thị nội dung sản phẩm -->
                 <div class="p-2 d-flex align-items-center justify-content-around">
                     <div>
                         <a href="<?= BASE_URL . '?action=detail-product&id=' . $pro["id"] ?>">
                             <h5><?= $pro["name"] ?></h5>
                         </a>
                         <span class="fw-bold"><?= $pro["price"] ?></span>
                     </div>
                     <button class="btn btn-danger">Mua ngay</button>
                 </div>
             </div>
         </div>
         <!-- Hết Box sản phẩm -->
     <?php endforeach; ?>

 </div>