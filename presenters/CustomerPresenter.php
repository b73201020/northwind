<?php
require_once __DIR__ . '/../models/CustomerModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/CartModel.php';

class CustomerPresenter {
    private CustomerModel $model;
    private CategoryModel $categoryModel;
    private CartModel $cartModel;

    public function __construct() {
        $this->model         = new CustomerModel();
        $this->categoryModel = new CategoryModel();
        $this->cartModel     = new CartModel();
    }

    // GET ?page=customers
    public function index(): void {
        $search     = trim($_GET['search'] ?? '');
        $customers  = $search !== '' ? $this->model->search($search) : $this->model->getAll();
        $categories = $this->categoryModel->getAll();
        $cartCount  = $this->cartModel->count();
        $flash      = $this->popFlash();

        require __DIR__ . '/../views/customers/index.php';
    }

    // GET ?page=customers&action=create
    public function create(): void {
        $categories = $this->categoryModel->getAll();
        $cartCount  = $this->cartModel->count();
        $errors     = $this->popSession('cust_errors');
        $old        = $this->popSession('cust_old');
        $customer   = null;

        require __DIR__ . '/../views/customers/form.php';
    }

    // POST ?page=customers&action=store
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=customers');
            exit;
        }

        [$data, $errors] = $this->validate($_POST);

        if ($errors) {
            $_SESSION['cust_errors'] = $errors;
            $_SESSION['cust_old']    = $_POST;
            header('Location: index.php?page=customers&action=create');
            exit;
        }

        $this->model->create(...array_values($data));
        $_SESSION['cust_flash'] = ['type' => 'success', 'msg' => '客戶「' . $data['name'] . '」已成功新增！'];
        header('Location: index.php?page=customers&search=' . urlencode($data['name']));
        exit;
    }

    // GET ?page=customers&action=edit&id=N
    public function edit(): void {
        $customer = $this->findOrRedirect();

        $categories = $this->categoryModel->getAll();
        $cartCount  = $this->cartModel->count();
        $errors     = $this->popSession('cust_errors');
        $old        = $this->popSession('cust_old') ?: $customer;

        require __DIR__ . '/../views/customers/form.php';
    }

    // POST ?page=customers&action=update&id=N
    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=customers');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        if (!$this->model->getById($id)) {
            header('Location: index.php?page=customers');
            exit;
        }

        [$data, $errors] = $this->validate($_POST);

        if ($errors) {
            $_SESSION['cust_errors'] = $errors;
            $_SESSION['cust_old']    = $_POST;
            header("Location: index.php?page=customers&action=edit&id=$id");
            exit;
        }

        $this->model->update($id, ...array_values($data));
        $_SESSION['cust_flash'] = ['type' => 'success', 'msg' => '客戶「' . $data['name'] . '」資料已更新！'];
        header('Location: index.php?page=customers&search=' . urlencode($data['name']));
        exit;
    }

    // POST ?page=customers&action=delete&id=N
    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=customers');
            exit;
        }

        $id = (int)($_GET['id'] ?? 0);
        if (!$this->model->getById($id)) {
            header('Location: index.php?page=customers');
            exit;
        }

        if ($this->model->hasOrders($id)) {
            $_SESSION['cust_flash'] = ['type' => 'danger', 'msg' => '無法刪除：此客戶有關聯的訂單記錄。'];
            header('Location: index.php?page=customers');
            exit;
        }

        $this->model->delete($id);
        $_SESSION['cust_flash'] = ['type' => 'warning', 'msg' => '客戶已刪除。'];
        header('Location: index.php?page=customers');
        exit;
    }

    // ---- helpers ----

    private function validate(array $post): array {
        $name    = trim($post['customer_name'] ?? '');
        $contact = trim($post['contact_name']  ?? '');
        $address = trim($post['address']       ?? '');
        $city    = trim($post['city']          ?? '');
        $postal  = trim($post['postal_code']   ?? '');
        $country = trim($post['country']       ?? '');

        $errors = [];
        if ($name    === '') $errors[] = '請輸入公司/客戶名稱。';
        if ($contact === '') $errors[] = '請輸入聯絡人姓名。';
        if ($city    === '') $errors[] = '請輸入城市。';
        if ($country === '') $errors[] = '請輸入國家。';

        return [
            ['name' => $name, 'contact' => $contact, 'address' => $address,
             'city' => $city, 'postal' => $postal, 'country' => $country],
            $errors,
        ];
    }

    private function findOrRedirect(): array {
        $id = (int)($_GET['id'] ?? 0);
        $customer = $this->model->getById($id);
        if (!$customer) {
            header('Location: index.php?page=customers');
            exit;
        }
        return $customer;
    }

    private function popFlash(): array {
        $f = $_SESSION['cust_flash'] ?? [];
        unset($_SESSION['cust_flash']);
        return $f;
    }

    private function popSession(string $key): array {
        $v = $_SESSION[$key] ?? [];
        unset($_SESSION[$key]);
        return $v;
    }
}
