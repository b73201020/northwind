<?php
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/CustomerModel.php';
require_once __DIR__ . '/../models/CartModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class OrderPresenter {
    private OrderModel $orderModel;
    private CustomerModel $customerModel;
    private CartModel $cartModel;
    private CategoryModel $categoryModel;

    public function __construct() {
        $this->orderModel    = new OrderModel();
        $this->customerModel = new CustomerModel();
        $this->cartModel     = new CartModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void {
        $customerId = (int)($_GET['customer_id'] ?? 0);
        $customers  = $this->customerModel->getAll();
        $orders     = $customerId > 0 ? $this->orderModel->getByCustomerId($customerId) : [];
        $customer   = $customerId > 0 ? $this->customerModel->getById($customerId) : null;
        $cartCount  = $this->cartModel->count();
        $categories = $this->categoryModel->getAll();

        require __DIR__ . '/../views/orders/index.php';
    }

    public function show(): void {
        $orderId = (int)($_GET['id'] ?? 0);
        $order   = $this->orderModel->getById($orderId);

        if (!$order) {
            header('Location: index.php?page=orders');
            exit;
        }

        $details    = $this->orderModel->getDetailsByOrderId($orderId);
        $cartCount  = $this->cartModel->count();
        $categories = $this->categoryModel->getAll();

        require __DIR__ . '/../views/orders/show.php';
    }
}
