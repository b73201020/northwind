<?php
require_once __DIR__ . '/../models/CartModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class CartPresenter {
    private CartModel $cartModel;
    private CategoryModel $categoryModel;

    public function __construct() {
        $this->cartModel     = new CartModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void {
        $items      = $this->cartModel->getItems();
        $total      = $this->cartModel->getTotal();
        $cartCount  = $this->cartModel->count();
        $categories = $this->categoryModel->getAll();
        $message    = $_SESSION['cart_message'] ?? '';
        unset($_SESSION['cart_message']);

        require __DIR__ . '/../views/cart/index.php';
    }

    public function add(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=products');
            exit;
        }
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty       = max(1, (int)($_POST['quantity'] ?? 1));
        $redirect  = $_POST['redirect'] ?? 'cart';

        if ($productId > 0) {
            $this->cartModel->add($productId, $qty);
            $_SESSION['cart_message'] = '商品已加入購物車！';
        }

        header("Location: index.php?page=$redirect");
        exit;
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=cart');
            exit;
        }
        $quantities = $_POST['quantities'] ?? [];
        foreach ($quantities as $productId => $qty) {
            $this->cartModel->update((int)$productId, (int)$qty);
        }
        $_SESSION['cart_message'] = '購物車已更新！';
        header('Location: index.php?page=cart');
        exit;
    }

    public function remove(): void {
        $productId = (int)($_GET['id'] ?? 0);
        if ($productId > 0) {
            $this->cartModel->remove($productId);
            $_SESSION['cart_message'] = '商品已從購物車移除。';
        }
        header('Location: index.php?page=cart');
        exit;
    }
}
