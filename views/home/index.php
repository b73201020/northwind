<?php
$pageTitle = 'NorthWind Shop - 頂級進口食品電子商務';
require __DIR__ . '/../layouts/header.php';
?>

<!-- Hero Banner -->
<section class="hero-banner text-white py-5 mb-0">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-4 fw-bold mb-3">探索全球頂級美食</h1>
                <p class="lead mb-4 opacity-75">從歐洲到亞洲，精選超過 70 種頂級進口食品、飲料與調味料，直達您的餐桌。</p>
                <a href="index.php?page=products" class="btn btn-warning btn-lg fw-bold me-3">
                    <i class="bi bi-bag-fill"></i> 立即購物
                </a>
                <a href="#categories" class="btn btn-outline-light btn-lg">
                    <i class="bi bi-grid"></i> 瀏覽分類
                </a>
            </div>
            <div class="col-lg-5 text-center d-none d-lg-block">
                <div class="hero-icon-wrap">
                    <i class="bi bi-basket2-fill display-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<div class="bg-warning py-3">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4">77+</div>
                <div class="small">精選商品</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4">8</div>
                <div class="small">商品分類</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4">29</div>
                <div class="small">合作供應商</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-bold fs-4">3</div>
                <div class="small">配送選項</div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<section id="categories" class="py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-4">
            <h2 class="fw-bold">商品分類</h2>
            <p class="text-muted">依照您的需求選擇商品分類</p>
        </div>
        <div class="row g-3">
            <?php
            $icons = ['bi-cup-straw','bi-egg-fried','bi-fire','bi-droplet','bi-flower1','bi-gem','bi-snow','bi-star'];
            $colors = ['primary','success','danger','info','warning','secondary','dark','primary'];
            foreach ($categories as $i => $cat):
                $icon  = $icons[$i % count($icons)];
                $color = $colors[$i % count($colors)];
            ?>
            <div class="col-6 col-md-3">
                <a href="index.php?page=products&category=<?= $cat['CategoryID'] ?>"
                   class="card category-card h-100 text-decoration-none border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <div class="category-icon mb-3 text-<?= $color ?>">
                            <i class="bi <?= $icon ?> display-5"></i>
                        </div>
                        <h6 class="card-title fw-bold text-dark mb-1">
                            <?= htmlspecialchars($cat['CategoryName']) ?>
                        </h6>
                        <span class="badge bg-<?= $color ?>"><?= $cat['ProductCount'] ?> 項商品</span>
                        <p class="card-text text-muted small mt-2 mb-0">
                            <?= htmlspecialchars(mb_substr($cat['Description'] ?? '', 0, 40)) ?>...
                        </p>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">精選商品</h2>
                <p class="text-muted mb-0">熱銷高評價商品推薦</p>
            </div>
            <a href="index.php?page=products" class="btn btn-outline-dark">
                查看全部 <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $product): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <div class="product-img-wrap bg-light d-flex align-items-center justify-content-center">
                        <i class="bi bi-box-seam text-muted" style="font-size:3rem"></i>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary mb-2 align-self-start">
                            <?= htmlspecialchars($product['CategoryName'] ?? '') ?>
                        </span>
                        <h6 class="card-title fw-bold flex-grow-1">
                            <?= htmlspecialchars($product['ProductName']) ?>
                        </h6>
                        <p class="text-muted small mb-2"><?= htmlspecialchars($product['Unit'] ?? '') ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="fw-bold text-danger fs-5">
                                $<?= number_format($product['Price'], 2) ?>
                            </span>
                            <div class="d-flex gap-1">
                                <a href="index.php?page=products&action=show&id=<?= $product['ProductID'] ?>"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="index.php?page=cart&action=add" method="post" class="d-inline">
                                    <input type="hidden" name="product_id" value="<?= $product['ProductID'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="redirect" value="home">
                                    <button class="btn btn-sm btn-warning">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="bg-dark text-white py-5">
    <div class="container text-center">
        <h3 class="fw-bold mb-3">準備好下訂單了嗎？</h3>
        <p class="text-muted mb-4">享受便捷的線上購物體驗，多種配送選項任您選擇。</p>
        <a href="index.php?page=products" class="btn btn-warning btn-lg fw-bold">
            <i class="bi bi-bag-heart"></i> 開始購物
        </a>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
