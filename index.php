<?php
declare(strict_types=1);
session_start();

// Serve static assets
if (isset($_GET['asset'])) {
    switch ($_GET['asset']) {
        case 'css':
            header('Content-Type: text/css');
            readfile(__DIR__ . '/public/css/style.css');
            exit;
        case 'js':
            header('Content-Type: application/javascript');
            readfile(__DIR__ . '/public/js/app.js');
            exit;
    }
}

// Autoload presenters and models
spl_autoload_register(function (string $class): void {
    $dirs = [__DIR__ . '/presenters/', __DIR__ . '/models/'];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$page   = $_GET['page']   ?? 'home';
$action = $_GET['action'] ?? 'index';

try {
    switch ($page) {
        case 'home':
            $p = new HomePresenter();
            $p->index();
            break;

        case 'products':
            $p = new ProductPresenter();
            match ($action) {
                'show'  => $p->show(),
                default => $p->index(),
            };
            break;

        case 'cart':
            $p = new CartPresenter();
            match ($action) {
                'add'    => $p->add(),
                'update' => $p->update(),
                'remove' => $p->remove(),
                default  => $p->index(),
            };
            break;

        case 'checkout':
            $p = new CheckoutPresenter();
            match ($action) {
                'process' => $p->process(),
                'success' => $p->success(),
                default   => $p->index(),
            };
            break;

        case 'customers':
            $p = new CustomerPresenter();
            match ($action) {
                'create' => $p->create(),
                'store'  => $p->store(),
                'edit'   => $p->edit(),
                'update' => $p->update(),
                'delete' => $p->delete(),
                default  => $p->index(),
            };
            break;

        case 'orders':
            $p = new OrderPresenter();
            match ($action) {
                'show'  => $p->show(),
                default => $p->index(),
            };
            break;

        default:
            http_response_code(404);
            echo '<div style="text-align:center;padding:5rem;font-family:sans-serif">';
            echo '<h2>404 — 頁面不存在</h2>';
            echo '<a href="index.php">返回首頁</a>';
            echo '</div>';
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo '<div style="text-align:center;padding:5rem;font-family:sans-serif">';
    echo '<h2>資料庫連線錯誤</h2>';
    echo '<p>請確認 XAMPP 的 MySQL 服務已啟動，且資料庫 <strong>SmallNorthWind</strong> 已匯入。</p>';
    if (ini_get('display_errors')) {
        echo '<pre style="text-align:left;background:#f8d7da;padding:1rem;border-radius:.5rem">';
        echo htmlspecialchars($e->getMessage());
        echo '</pre>';
    }
    echo '<a href="index.php">重試</a></div>';
}
