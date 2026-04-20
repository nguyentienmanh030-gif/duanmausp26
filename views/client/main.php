<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Home' ?></title>

    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul style="height: 80px;" class="navbar-nav me-auto">
                    <div style="display: flex;margin-top: 20px;">
                        <img src="http://localhost/06_T2_WEB2041.04_WEB2041-main/assets/uploads/logo.jpg" style="width: 50px;height: 50px; margin-right: 40px;display: flex;" alt="">
                        <li class="nav-item">
                            <a class="nav-link text-uppercase" href="<?= BASE_URL ?>">Trang chủ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-uppercase" href="<?= BASE_URL ?>?action=sanpham">Sản phẩm</a>
                        </li>
                        <?php if (($_SESSION['user']['is_admin'] ?? 0) == 1): ?>
                            <li class="nav-item">
                                <a href="<?= BASE_URL_ADMIN ?>" class="nav-link text-uppercase">Quản trị</a>
                            </li>
                        <?php endif; ?>
                    </div>
                </ul>

                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['user'])): ?>
                        <li class="nav-item d-flex align-items-center">
                            <span class="me-2">Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong></span>
                        </li>

                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>?action=logout" class="btn btn-sm btn-outline-secondary">Đăng xuất</a>
                        </li>

                    <?php else: ?>
                        <li class="nav-item me-2">
                            <a href="<?= BASE_URL ?>?action=login-form" class="btn btn-sm btn-outline-primary">Đăng nhập</a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= BASE_URL ?>?action=register-form" class="btn btn-sm btn-primary">Đăng ký</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mt-3 mb-3"><?= $title ?? '' ?></h1>

        <div class="row">
            <?php
            if (isset($view)) {
                require_once PATH_VIEW_CLIENT . $view . '.php';
            }
            ?>
        </div>
    </div>
    <nav style="background-color: antiquewhite;" class="navbar navbar-expand-lg navbar-light bg-light">
            <a style="margin-left: 100px;" href="<?= BASE_URL ?>">
                <img style="width: 50px; height: 50px;" src="http://localhost/06_T2_WEB2041.04_WEB2041-main/assets/uploads/logo.jpg"alt="brand logo">
            </a>
            <li>lien he:<a href="">0389553685</a></li>


    </nav>

</body>

</html>