<?php
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/CartModel.php';

class ProductPresenter {
    private ProductModel $productModel;
    private CategoryModel $categoryModel;
    private CartModel $cartModel;

    public function __construct() {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->cartModel     = new CartModel();
    }

    public function index(): void {
        $categoryId = (int)($_GET['category'] ?? 0);
        $search     = trim($_GET['search'] ?? '');
        $page       = max(1, (int)($_GET['page'] ?? 1));
        $perPage    = 12;

        $products   = $this->productModel->getAll($categoryId, $search, $page, $perPage);
        $total      = $this->productModel->count($categoryId, $search);
        $pages      = (int)ceil($total / $perPage);
        $categories = $this->categoryModel->getAll();
        $cartCount  = $this->cartModel->count();

        require __DIR__ . '/../views/products/index.php';
    }

    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        $product = $this->productModel->getById($id);

        if (!$product) {
            header('Location: index.php?page=products');
            exit;
        }

        $categories = $this->categoryModel->getAll();
        $cartCount  = $this->cartModel->count();

        require __DIR__ . '/../views/products/show.php';
    }
}
