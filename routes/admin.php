<?php

$action = $_GET['action'] ?? '/';

match ($action) {
    //'/'         => (new HomeController)->index(),
    '/'           => (new ProductController)->dashboad(),
    //crud product
    'list-product' => (new ProductController)->index(),
    'delete-product' => (new ProductController)->delete(),
    'show-product' => (new ProductController)->show(), //hthi chitiet
    'create-product' => (new ProductController)->create(), //hienthi form taomoi
    'store-product' => (new ProductController)->store(), //luu ttin vao csdl
    'edit-product' => (new ProductController)->editForm(), //hienthi form cnhat
    'update-product' => (new ProductController)->update(), //luu ttin cnhat vao csdl

    'list-category' => (new CategoryController)->index2(),
    'delete-category' => (new CategoryController)->delete(),
    'create-category' => (new CategoryController)->create(),
    'store-category' => (new CategoryController)->store(),
    'edit-category' => (new CategoryController)->editForm(),
    'update-category' => (new CategoryController)->update(),

    'list-user' => (new UserController)->index3(),
    'create-user' => (new UserController)->create(),
    'store-user' => (new UserController)->store(),
    'delete-user' => (new UserController)->delete(),
    'edit-user' => (new UserController)->editForm(),
    'update-user' => (new UserController)->update(),

    'list-comment' => (new CommentController)->index4(),
    'delete-comment' => (new CommentController)->delete()


};
