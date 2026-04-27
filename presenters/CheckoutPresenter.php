<?php
require_once __DIR__ . '/../models/CartModel.php';
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/CustomerModel.php';
require_once __DIR__ . '/../models/EmployeeModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class CheckoutPresenter {
    private CartModel $cartModel;
    private OrderModel $orderModel;
    private CustomerModel $customerModel;
    private EmployeeModel $employeeModel;
    private CategoryModel $categoryModel;

    public function __construct() {
        $this->cartModel     = new CartModel();
        $this->orderModel    = new OrderModel();
        $this->customerModel = new CustomerModel();
        $this->employeeModel = new EmployeeModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index(): void {
        if ($this->cartModel->isEmpty()) {
            header('Location: index.php?page=cart');
            exit;
        }

        $items      = $this->cartModel->getItems();
        $total      = $this->cartModel->getTotal();
        $cartCount  = $this->cartModel->count();
        $shippers   = $this->orderModel->getShippers();
        $customers  = $this->customerModel->getAll();
        $employees  = $this->employeeModel->getAll();
        $categories = $this->categoryModel->getAll();
        $errors     = $_SESSION['checkout_errors'] ?? [];
        $old        = $_SESSION['checkout_old'] ?? [];
        unset($_SESSION['checkout_errors'], $_SESSION['checkout_old']);

        require __DIR__ . '/../views/checkout/index.php';
    }

    public function process(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $this->cartModel->isEmpty()) {
            header('Location: index.php?page=checkout');
            exit;
        }

        $customerMode = $_POST['customer_mode'] ?? 'existing';
        $existingId   = (int)($_POST['existing_customer_id'] ?? 0);
        $employeeId   = (int)($_POST['employee_id'] ?? 0);
        $shipperId    = (int)($_POST['shipper_id'] ?? 0);

        $errors = [];

        // Validate customer
        if ($customerMode === 'existing') {
            if ($existingId <= 0) {
                $errors[] = '請選擇客戶。';
            } elseif (!$this->customerModel->getById($existingId)) {
                $errors[] = '所選客戶不存在，請重新選擇。';
            }
        } else {
            $name    = trim($_POST['customer_name'] ?? '');
            $contact = trim($_POST['contact_name']  ?? '');
            $address = trim($_POST['address']        ?? '');
            $city    = trim($_POST['city']           ?? '');
            $postal  = trim($_POST['postal_code']    ?? '');
            $country = trim($_POST['country']        ?? '');

            if ($name    === '') $errors[] = '請輸入公司/姓名。';
            if ($contact === '') $errors[] = '請輸入聯絡人姓名。';
            if ($city    === '') $errors[] = '請輸入城市。';
            if ($country === '') $errors[] = '請輸入國家。';
        }

        if ($employeeId <= 0) $errors[] = '請選擇負責員工。';
        if ($shipperId  <= 0) $errors[] = '請選擇配送方式。';

        if ($errors) {
            $_SESSION['checkout_errors'] = $errors;
            $_SESSION['checkout_old']    = $_POST;
            header('Location: index.php?page=checkout');
            exit;
        }

        // Resolve customerId
        if ($customerMode === 'existing') {
            $customerId = $existingId;
        } else {
            $customerId = $this->customerModel->create(
                $name, $contact, $address ?? '', $city, $postal ?? '', $country
            );
        }

        $orderId = $this->orderModel->create($customerId, $shipperId, $employeeId);

        foreach ($this->cartModel->getRaw() as $productId => $qty) {
            $this->orderModel->addDetail($orderId, $productId, $qty);
        }

        $this->cartModel->clear();
        header("Location: index.php?page=checkout&action=success&id=$orderId");
        exit;
    }

    public function success(): void {
        $orderId = (int)($_GET['id'] ?? 0);
        $order   = $this->orderModel->getById($orderId);

        if (!$order) {
            header('Location: index.php');
            exit;
        }

        $details    = $this->orderModel->getDetailsByOrderId($orderId);
        $cartCount  = $this->cartModel->count();
        $categories = $this->categoryModel->getAll();

        require __DIR__ . '/../views/checkout/success.php';
    }
}
