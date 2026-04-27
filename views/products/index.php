<?php
$pageTitle = '商品列表 - NorthWind Shop';
require __DIR__ . '/../layouts/header.php';
?>

<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">首頁</a></li>
                <li class="breadcrumb-item active">商品列表</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        <!-- Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm sticky-top" style="top:80px">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-funnel"></i> 篩選商品
                </div>
                <div class="card-body">
                    <!-- Search -->
                    <form action="index.php" method="get" class="mb-3">
                        <input type="hidden" name="page" value="products">
                        <label class="form-label small fw-bold">關鍵字搜尋</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control"
                                   value="<?= htmlspecialchars($search) ?>" placeholder="商品名稱...">
                            <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </form>

                    <!-- Categories -->
                    <label class="form-label small fw-bold">商品分類</label>
                    <div class="list-group list-group-flush">
                        <a href="index.php?page=products<?= $search ? '&search='.urlencode($search) : '' ?>"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center
                                  <?= $categoryId === 0 ? 'active' : '' ?>">
                            全部商品
                            <span class="badge bg-secondary"><?= array_sum(array_column($categories,'ProductCount')) ?></span>
                        </a>
                        <?php foreach ($categories as $cat): ?>
                        <a href="index.php?page=products&category=<?= $cat['CategoryID'] ?><?= $search ? '&search='.urlencode($search) : '' ?>"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center
                                  <?= $categoryId === $cat['CategoryID'] ? 'active' : '' ?>">
                            <?= htmlspecialchars($cat['CategoryName']) ?>
                            <span class="badge bg-secondary"><?= $cat['ProductCount'] ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">
                        <?php if ($categoryId > 0): ?>
                            <?php foreach ($categories as $c): if ($c['CategoryID'] === $categoryId) echo htmlspecialchars($c['CategoryName']); endforeach; ?>
                        <?php elseif ($search): ?>
                            搜尋「<?= htmlspecialchars($search) ?>」
                        <?php else: ?>
                            全部商品
                        <?php endif; ?>
                    </h5>
                    <small class="text-muted">共 <?= $total ?> 項商品</small>
                </div>
            </div>

            <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="bi bi-search display-3 text-muted"></i>
                <h5 class="mt-3 text-muted">找不到符合的商品</h5>
                <a href="index.php?page=products" class="btn btn-outline-dark mt-2">清除篩選</a>
            </div>
            <?php else: ?>
            <div class="row g-3">
                <?php foreach ($products as $product): ?>
                <div class="col-sm-6 col-xl-4">
                    <div class="card product-card h-100 border-0 shadow-sm">
                        <a href="index.php?page=products&action=show&id=<?= $product['ProductID'] ?>"
                           class="text-decoration-none">
                            <div class="product-img-wrap bg-light d-flex align-items-center justify-content-center">
                                <i class="bi bi-box-seam text-muted" style="font-size:2.5rem"></i>
                            </div>
                        </a>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="badge bg-secondary small">
                                    <?= htmlspecialchars($product['CategoryName'] ?? '') ?>
                                </span>
                                <span class="text-muted small">ID: <?= $product['ProductID'] ?></span>
                            </div>
                            <a href="index.php?page=products&action=show&id=<?= $product['ProductID'] ?>"
                               class="text-decoration-none text-dark">
                                <h6 class="card-title fw-bold">
                                    <?= htmlspecialchars($product['ProductName']) ?>
                                </h6>
                            </a>
                            <p class="text-muted small mb-0"><?= htmlspecialchars($product['Unit'] ?? '') ?></p>
                            <p class="text-muted small"><?= htmlspecialchars($product['SupplierName'] ?? '') ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold text-danger fs-5">
                                    $<?= number_format($product['Price'], 2) ?>
                                </span>
                                <form action="index.php?page=cart&action=add" method="post">
                                    <input type="hidden" name="product_id" value="<?= $product['ProductID'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="redirect" value="products<?= $categoryId ? '&category='.$categoryId : '' ?>">
                                    <button class="btn btn-warning btn-sm">
                                        <i class="bi bi-cart-plus"></i> 加入
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($pages > 1): ?>
            <nav class="mt-4" aria-label="分頁">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=products&p=<?= $page-1 ?><?= $categoryId ? '&category='.$categoryId : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=products&p=<?= $i ?><?= $categoryId ? '&category='.$categoryId : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>">
                            <?= $i ?>
                        </a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=products&p=<?= $page+1 ?><?= $categoryId ? '&category='.$categoryId : '' ?><?= $search ? '&search='.urlencode($search) : '' ?>">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
