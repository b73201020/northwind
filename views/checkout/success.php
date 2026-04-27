<?php
$pageTitle = '訂單成功 #' . $order['OrderID'] . ' - NorthWind Shop';
require __DIR__ . '/../layouts/header.php';
$orderTotal = array_sum(array_map(fn($d) => $d['Price'] * $d['Quantity'], $details));
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Success Header -->
            <div class="text-center mb-5">
                <div class="success-icon mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size:5rem"></i>
                </div>
                <h2 class="fw-bold text-success">訂單已成功建立！</h2>
                <p class="text-muted fs-5">感謝您的訂購，我們將盡快為您處理。</p>
            </div>

            <!-- Order Info Card -->
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt"></i> 訂單資訊</h5>
                        <span class="badge bg-white text-success fw-bold fs-6">
                            訂單 #<?= $order['OrderID'] ?>
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="fw-bold text-muted mb-3">收件人資料</h6>
                            <dl class="row small mb-0">
                                <dt class="col-5 text-muted">公司/姓名</dt>
                                <dd class="col-7"><?= htmlspecialchars($order['CustomerName']) ?></dd>
                                <dt class="col-5 text-muted">地址</dt>
                                <dd class="col-7"><?= htmlspecialchars($order['Address'] ?? '') ?></dd>
                                <dt class="col-5 text-muted">城市</dt>
                                <dd class="col-7"><?= htmlspecialchars($order['City'] ?? '') ?></dd>
                                <dt class="col-5 text-muted">國家</dt>
                                <dd class="col-7"><?= htmlspecialchars($order['Country'] ?? '') ?></dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-muted mb-3">訂單詳情</h6>
                            <dl class="row small mb-0">
                                <dt class="col-5 text-muted">訂單日期</dt>
                                <dd class="col-7"><?= htmlspecialchars($order['OrderDate']) ?></dd>
                                <dt class="col-5 text-muted">配送方式</dt>
                                <dd class="col-7"><?= htmlspecialchars($order['ShipperName']) ?></dd>
                                <dt class="col-5 text-muted">負責員工</dt>
                                <dd class="col-7"><?= htmlspecialchars(($order['FirstName'] ?? '') . ' ' . ($order['LastName'] ?? '')) ?></dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Details Table -->
            <div class="card border-0 shadow mb-4">
                <div class="card-header fw-bold bg-light">
                    <i class="bi bi-list-ul"></i> 訂購商品明細
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>商品名稱</th>
                                <th class="text-center">單位</th>
                                <th class="text-center">單價</th>
                                <th class="text-center">數量</th>
                                <th class="text-end">小計</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($details as $d): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($d['ProductName']) ?></td>
                                <td class="text-center text-muted small"><?= htmlspecialchars($d['Unit'] ?? '') ?></td>
                                <td class="text-center">$<?= number_format($d['Price'], 2) ?></td>
                                <td class="text-center"><?= $d['Quantity'] ?></td>
                                <td class="text-end fw-bold">$<?= number_format($d['Price'] * $d['Quantity'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end fw-bold">訂單總計</td>
                                <td class="text-end fw-bold text-danger fs-5">
                                    $<?= number_format($orderTotal, 2) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex gap-3 justify-content-center">
                <a href="index.php?page=products" class="btn btn-warning btn-lg fw-bold">
                    <i class="bi bi-bag"></i> 繼續購物
                </a>
                <a href="index.php?page=orders&action=show&id=<?= $order['OrderID'] ?>"
                   class="btn btn-outline-dark btn-lg">
                    <i class="bi bi-eye"></i> 查看訂單
                </a>
                <a href="index.php?page=orders" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-list-check"></i> 我的訂單
                </a>
            </div>

        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
