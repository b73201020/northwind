<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'NorthWind 電子商務') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="index.php?asset=css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-shop"></i> NorthWind Shop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="bi bi-house"></i> 首頁</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-grid"></i> 分類
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="index.php?page=products">全部商品</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php foreach ($categories ?? [] as $cat): ?>
                        <li>
                            <a class="dropdown-item" href="index.php?page=products&category=<?= $cat['CategoryID'] ?>">
                                <?= htmlspecialchars($cat['CategoryName']) ?>
                                <span class="badge bg-secondary"><?= $cat['ProductCount'] ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=customers"><i class="bi bi-people"></i> 客戶管理</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=orders"><i class="bi bi-clock-history"></i> 訂單查詢</a>
                </li>
            </ul>
            <form class="d-flex me-3" action="index.php" method="get">
                <input type="hidden" name="page" value="products">
                <div class="input-group">
                    <input class="form-control form-control-sm" type="search" name="search"
                           placeholder="搜尋商品..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                    <button class="btn btn-outline-light btn-sm" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
            <a href="index.php?page=cart" class="btn btn-warning position-relative">
                <i class="bi bi-cart3"></i> 購物車
                <?php if (($cartCount ?? 0) > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= $cartCount ?>
                </span>
                <?php endif; ?>
            </a>
        </div>
    </div>
</nav>

<main>
