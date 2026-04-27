<?php
$pageTitle = '購物車 - NorthWind Shop';
require __DIR__ . '/../layouts/header.php';
?>

<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">首頁</a></li>
                <li class="breadcrumb-item active">購物車</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="bi bi-cart3"></i> 我的購物車</h3>

    <?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> <?= htmlspecialchars($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x display-1 text-muted"></i>
        <h4 class="mt-3 text-muted">購物車是空的</h4>
        <p class="text-muted">快去選購您喜愛的商品吧！</p>
        <a href="index.php?page=products" class="btn btn-warning btn-lg fw-bold">
            <i class="bi bi-bag"></i> 開始購物
        </a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <form action="index.php?page=cart&action=update" method="post" id="cartForm">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>商品</th>
                                    <th class="text-center">單價</th>
                                    <th class="text-center" style="width:140px">數量</th>
                                    <th class="text-end">小計</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-light rounded p-2">
                                                <i class="bi bi-box-seam fs-4 text-muted"></i>
                                            </div>
                                            <div>
                                                <a href="index.php?page=products&action=show&id=<?= $item['ProductID'] ?>"
                                                   class="fw-bold text-decoration-none text-dark">
                                                    <?= htmlspecialchars($item['ProductName']) ?>
                                                </a>
                                                <div class="small text-muted"><?= htmlspecialchars($item['CategoryName'] ?? '') ?></div>
                                                <div class="small text-muted"><?= htmlspecialchars($item['Unit'] ?? '') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">$<?= number_format($item['Price'], 2) ?></td>
                                    <td class="text-center">
                                        <div class="input-group input-group-sm">
                                            <button type="button" class="btn btn-outline-secondary qty-btn" data-id="<?= $item['ProductID'] ?>" data-delta="-1">-</button>
                                            <input type="number" name="quantities[<?= $item['ProductID'] ?>]"
                                                   value="<?= $item['Quantity'] ?>" min="0" max="999"
                                                   class="form-control text-center qty-input" data-id="<?= $item['ProductID'] ?>"
                                                   style="width:50px">
                                            <button type="button" class="btn btn-outline-secondary qty-btn" data-id="<?= $item['ProductID'] ?>" data-delta="1">+</button>
                                        </div>
                                    </td>
                                    <td class="text-end fw-bold text-danger" id="sub_<?= $item['ProductID'] ?>">
                                        $<?= number_format($item['Subtotal'], 2) ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="index.php?page=cart&action=remove&id=<?= $item['ProductID'] ?>"
                                           class="btn btn-outline-danger btn-sm"
                                           onclick="return confirm('確定移除此商品？')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-outline-dark">
                        <i class="bi bi-arrow-clockwise"></i> 更新購物車
                    </button>
                    <a href="index.php?page=products" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> 繼續購物
                    </a>
                </div>
            </form>
        </div>

        <!-- Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-receipt"></i> 訂單摘要
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <?php foreach ($items as $item): ?>
                        <dt class="col-8 text-muted small text-truncate">
                            <?= htmlspecialchars($item['ProductName']) ?>
                            <span class="ms-1">×<?= $item['Quantity'] ?></span>
                        </dt>
                        <dd class="col-4 text-end small">$<?= number_format($item['Subtotal'], 2) ?></dd>
                        <?php endforeach; ?>
                    </dl>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold fs-5">總計</span>
                        <span class="fw-bold fs-4 text-danger" id="grandTotal">
                            $<?= number_format($total, 2) ?>
                        </span>
                    </div>
                    <a href="index.php?page=checkout" class="btn btn-warning w-100 fw-bold btn-lg">
                        <i class="bi bi-credit-card"></i> 前往結帳
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id    = this.dataset.id;
        const delta = parseInt(this.dataset.delta);
        const input = document.querySelector(`.qty-input[data-id="${id}"]`);
        let v = Math.max(0, Math.min(999, parseInt(input.value) + delta));
        input.value = v;
    });
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
