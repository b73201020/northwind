<?php
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/CartModel.php';

class HomePresenter {
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private CartModel $cartModel;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->cartModel = new CartModel();
    }

    public function index(): void {
        $featured   = $this->productModel->getFeatured(8);
        $categories = $this->categoryModel->getAll();
        $cartCount  = $this->cartModel->count();

        require __DIR__ . '/../views/home/index.php';
    }
}
