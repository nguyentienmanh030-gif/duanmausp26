<?php

$action = $_GET['action'] ?? '/';

match ($action) {
    '/'         => (new HomeController)->index(),
    'sanpham'=> (new SanPhamController)->sanpham(),
    'detail-product' => (new DetailProductController)->show(),
    'login-form' => (new AuthController)->loginForm(),
    'login' => (new AuthController)->login(),
    'register-form' => (new AuthController)->registerForm(),
    'register' => (new AuthController)->register(),
    'logout' => (new AuthController)->logout(),
    'store-comment' => (new DetailProductController())->store(),
};
