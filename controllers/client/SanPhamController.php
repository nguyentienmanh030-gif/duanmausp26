<?php

class SanPhamController
{
    private $productModel;
    public function __construct(){
        $this->productModel = new Product();
    }
    public function sanpham() 
    {
        $view = 'sanpham';
        $top4Lastest = $this->productModel->top4Lastest();
        $top4View = $this->productModel->top4View();

        require_once PATH_VIEW_CLIENT_MAIN;
    }
}
?>