<?php
$pageTitle = '訂單查詢 - NorthWind Shop';
require __DIR__ . '/../layouts/header.php';
?>

<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">首頁</a></li>
                <li class="breadcrumb-item active">訂單查詢</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-clock-history"></i> 訂單查詢</h3>

    <!-- Customer Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-dark text-white fw-bold">
            <i class="bi bi-person-search"></i> 選擇客戶
        </div>
        <div class="card-body">
            <form action="index.php" method="get" class="row g-3 align-items-end">
                <input type="hidden" name="page" value="orders">
                <div class="col-md-8">
                    <label class="form-label fw-bold">客戶名稱</label>
                    <select name="customer_id" class="form-select">
                        <option value="">-- 選擇客戶 --</option>
                        <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['CustomerID'] ?>"
                                <?= ($customerId ?? 0) == $c['CustomerID'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['CustomerName']) ?> (<?= htmlspecialchars($c['City'] ?? '') ?>, <?= htmlspecialchars($c['Country'] ?? '') ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-dark w-100">
                        <i class="bi bi-search"></i> 查詢訂單
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($customer): ?>
    <div class="d-flex align-items-center mb-3">
        <h5 class="fw-bold mb-0">
            <i class="bi bi-building"></i>
            <?= htmlspecialchars($customer['CustomerName']) ?>
        </h5>
        <span class="ms-2 text-muted small">
            <?= htmlspecialchars($customer['City'] ?? '') ?>, <?= htmlspecialchars($customer['Country'] ?? '') ?>
        </span>
        <span class="ms-auto badge bg-secondary"><?= count($orders) ?> 筆訂單</span>
    </div>

    <?php if (empty($orders)): ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox display-3"></i>
        <p class="mt-3">此客戶尚無訂單記錄。</p>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>訂單編號</th>
                            <th>訂單日期</th>
                            <th>配送方式</th>
                            <th class="text-center">項目數</th>
                            <th class="text-end">總金額</th>
                            <th class="text-center">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <span class="badge bg-primary fs-6">#<?= $order['OrderID'] ?></span>
                            </td>
                            <td><?= htmlspecialchars($order['OrderDate']) ?></td>
                            <td>
                                <i class="bi bi-truck me-1"></i>
                                <?= htmlspecialchars($order['ShipperName']) ?>
                            </td>
                            <td class="text-center"><?= $order['ItemCount'] ?> 項</td>
                            <td class="text-end fw-bold text-danger">
                                $<?= number_format($order['Total'] ?? 0, 2) ?>
                            </td>
                            <td class="text-center">
                                <a href="index.php?page=orders&action=show&id=<?= $order['OrderID'] ?>"
                                   class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-eye"></i> 查看
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
