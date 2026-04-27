<?php
$pageTitle = htmlspecialchars($product['ProductName']) . ' - NorthWind Shop';
require __DIR__ . '/../layouts/header.php';
?>

<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">首頁</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=products">商品列表</a></li>
                <?php if ($product['CategoryName']): ?>
                <li class="breadcrumb-item">
                    <a href="index.php?page=products&category=<?= $product['CategoryID'] ?>">
                        <?= htmlspecialchars($product['CategoryName']) ?>
                    </a>
                </li>
                <?php endif; ?>
                <li class="breadcrumb-item active"><?= htmlspecialchars($product['ProductName']) ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body bg-light d-flex align-items-center justify-content-center"
                     style="height:360px; border-radius:.5rem">
                    <i class="bi bi-box-seam text-muted" style="font-size:6rem"></i>
                </div>
            </div>
            <!-- Supplier Info -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <h6 class="fw-bold text-muted mb-3"><i class="bi bi-building"></i> 供應商資訊</h6>
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-muted">供應商</dt>
                        <dd class="col-7"><?= htmlspecialchars($product['SupplierName'] ?? '-') ?></dd>
                        <dt class="col-5 text-muted">聯絡人</dt>
                        <dd class="col-7"><?= htmlspecialchars($product['SupplierContact'] ?? '-') ?></dd>
                        <dt class="col-5 text-muted">國家/地區</dt>
                        <dd class="col-7"><?= htmlspecialchars($product['SupplierCountry'] ?? '-') ?></dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-md-7">
            <span class="badge bg-secondary mb-2">
                <?= htmlspecialchars($product['CategoryName'] ?? '') ?>
            </span>
            <h2 class="fw-bold mb-2"><?= htmlspecialchars($product['ProductName']) ?></h2>
            <p class="text-muted mb-3"><?= htmlspecialchars($product['CategoryDescription'] ?? '') ?></p>

            <div class="border-top border-bottom py-3 mb-4">
                <span class="display-6 fw-bold text-danger">
                    $<?= number_format($product['Price'], 2) ?>
                </span>
                <span class="text-muted ms-2">/ <?= htmlspecialchars($product['Unit'] ?? '') ?></span>
            </div>

            <dl class="row mb-4">
                <dt class="col-sm-4 text-muted">商品編號</dt>
                <dd class="col-sm-8"><?= $product['ProductID'] ?></dd>
                <dt class="col-sm-4 text-muted">分類</dt>
                <dd class="col-sm-8">
                    <a href="index.php?page=products&category=<?= $product['CategoryID'] ?>">
                        <?= htmlspecialchars($product['CategoryName'] ?? '-') ?>
                    </a>
                </dd>
                <dt class="col-sm-4 text-muted">規格單位</dt>
                <dd class="col-sm-8"><?= htmlspecialchars($product['Unit'] ?? '-') ?></dd>
            </dl>

            <!-- Add to Cart -->
            <form action="index.php?page=cart&action=add" method="post">
                <input type="hidden" name="product_id" value="<?= $product['ProductID'] ?>">
                <input type="hidden" name="redirect" value="cart">
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <div class="input-group">
                            <button type="button" class="btn btn-outline-secondary" onclick="changeQty(-1)">-</button>
                            <input type="number" id="qty" name="quantity" value="1" min="1" max="999"
                                   class="form-control text-center fw-bold">
                            <button type="button" class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
                        </div>
                    </div>
                    <div class="col-8">
                        <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold">
                            <i class="bi bi-cart-plus"></i> 加入購物車
                        </button>
                    </div>
                </div>
            </form>

            <a href="index.php?page=products&category=<?= $product['CategoryID'] ?>"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> 返回同類商品
            </a>
        </div>
    </div>
</div>

<script>
function changeQty(delta) {
    const input = document.getElementById('qty');
    let v = parseInt(input.value) + delta;
    input.value = Math.max(1, Math.min(999, v));
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
