</main>

<footer class="bg-dark text-light py-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold"><i class="bi bi-shop"></i> NorthWind Shop</h5>
                <p class="text-secondary small">全球頂級食品與飲料批發商，提供最優質的進口食品。</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold">快速連結</h6>
                <ul class="list-unstyled small">
                    <li><a href="index.php" class="footer-link">首頁</a></li>
                    <li><a href="index.php?page=products" class="footer-link">所有商品</a></li>
                    <li><a href="index.php?page=cart" class="footer-link">購物車</a></li>
                    <li><a href="index.php?page=customers" class="footer-link">客戶管理</a></li>
                    <li><a href="index.php?page=orders" class="footer-link">訂單查詢</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold">配送服務</h6>
                <ul class="list-unstyled small" style="color:#adb5bd">
                    <li><i class="bi bi-truck"></i> Speedy Express</li>
                    <li><i class="bi bi-truck"></i> United Package</li>
                    <li><i class="bi bi-truck"></i> Federal Shipping</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center small mb-0" style="color:#adb5bd">
            &copy; <?= date('Y') ?> NorthWind Shop &mdash; 基於 Northwind 資料庫範例
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="index.php?asset=js"></script>
</body>
</html>
