<?php
$pageTitle = '訂單 #' . $order['OrderID'] . ' - NorthWind Shop';
require __DIR__ . '/../layouts/header.php';
$orderTotal = array_sum(array_map(fn($d) => $d['Price'] * $d['Quantity'], $details));
?>

<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">首頁</a></li>
                <li class="breadcrumb-item">
                    <a href="index.php?page=orders&customer_id=<?= $order['CustomerID'] ?>">訂單查詢</a>
                </li>
                <li class="breadcrumb-item active">訂單 #<?= $order['OrderID'] ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">
            <i class="bi bi-receipt"></i> 訂單 #<?= $order['OrderID'] ?>
        </h3>
        <span class="badge bg-success fs-6">已成立</span>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header fw-bold bg-light">
                    <i class="bi bi-person"></i> 客戶資料
                </div>
                <div class="card-body">
                    <dl class="row small mb-0">
                        <dt class="col-5 text-muted">客戶名稱</dt>
                        <dd class="col-7"><?= htmlspecialchars($order['CustomerName']) ?></dd>
                        <dt class="col-5 text-muted">地址</dt>
                        <dd class="col-7"><?= htmlspecialchars($order['Address'] ?? '-') ?></dd>
                        <dt class="col-5 text-muted">城市</dt>
                        <dd class="col-7"><?= htmlspecialchars($order['City'] ?? '-') ?></dd>
                        <dt class="col-5 text-muted">國家</dt>
                        <dd class="col-7"><?= htmlspecialchars($order['Country'] ?? '-') ?></dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header fw-bold bg-light">
                    <i class="bi bi-truck"></i> 配送資料
                </div>
                <div class="card-body">
                    <dl class="row small mb-0">
                        <dt class="col-5 text-muted">配送商</dt>
                        <dd class="col-7"><?= htmlspecialchars($order['ShipperName']) ?></dd>
                        <dt class="col-5 text-muted">訂單日期</dt>
                        <dd class="col-7"><?= htmlspecialchars($order['OrderDate']) ?></dd>
                        <dt class="col-5 text-muted">負責員工</dt>
                        <dd class="col-7">
                            <?= htmlspecialchars(($order['FirstName'] ?? '') . ' ' . ($order['LastName'] ?? '')) ?>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header fw-bold bg-light">
                    <i class="bi bi-bar-chart"></i> 訂單摘要
                </div>
                <div class="card-body d-flex flex-column justify-content-center text-center">
                    <div class="mb-2">
                        <div class="text-muted small">訂購品項數</div>
                        <div class="fw-bold fs-3"><?= count($details) ?></div>
                    </div>
                    <div>
                        <div class="text-muted small">訂單總金額</div>
                        <div class="fw-bold fs-3 text-danger">$<?= number_format($orderTotal, 2) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header fw-bold bg-dark text-white">
            <i class="bi bi-list-ul"></i> 訂購商品明細
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>商品名稱</th>
                        <th class="text-center">規格單位</th>
                        <th class="text-end">單價</th>
                        <th class="text-center">數量</th>
                        <th class="text-end">小計</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($details as $i => $d): ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td>
                            <a href="index.php?page=products&action=show&id=<?= $d['ProductID'] ?>"
                               class="fw-semibold text-decoration-none text-dark">
                                <?= htmlspecialchars($d['ProductName']) ?>
                            </a>
                        </td>
                        <td class="text-center text-muted small"><?= htmlspecialchars($d['Unit'] ?? '') ?></td>
                        <td class="text-end">$<?= number_format($d['Price'], 2) ?></td>
                        <td class="text-center"><?= $d['Quantity'] ?></td>
                        <td class="text-end fw-bold text-danger">
                            $<?= number_format($d['Price'] * $d['Quantity'], 2) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <td colspan="5" class="text-end fw-bold">訂單總計</td>
                        <td class="text-end fw-bold text-danger fs-5">
                            $<?= number_format($orderTotal, 2) ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="index.php?page=orders&customer_id=<?= $order['CustomerID'] ?>"
           class="btn btn-outline-dark">
            <i class="bi bi-arrow-left"></i> 返回訂單列表
        </a>
        <a href="index.php?page=products" class="btn btn-warning fw-bold">
            <i class="bi bi-bag"></i> 繼續購物
        </a>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
