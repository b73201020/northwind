<?php
$pageTitle = '結帳 - NorthWind Shop';
require __DIR__ . '/../layouts/header.php';
$old         = $old ?? [];
$custMode    = $old['customer_mode'] ?? 'existing';
$oldCustId   = (int)($old['existing_customer_id'] ?? 0);
$oldEmpId    = (int)($old['employee_id'] ?? 0);
$oldShipId   = (int)($old['shipper_id'] ?? 0);
?>

<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">首頁</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=cart">購物車</a></li>
                <li class="breadcrumb-item active">結帳</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Steps -->
<div class="bg-white border-bottom">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-auto">
                <div class="d-flex align-items-center gap-3">
                    <div class="step-done"><i class="bi bi-check-lg"></i> 購物車</div>
                    <i class="bi bi-chevron-right text-muted"></i>
                    <div class="step-active"><i class="bi bi-person-lines-fill"></i> 填寫資料</div>
                    <i class="bi bi-chevron-right text-muted"></i>
                    <div class="step-pending"><i class="bi bi-check2-circle"></i> 訂單確認</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill me-1"></i>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <form action="index.php?page=checkout&action=process" method="post">
        <div class="row g-4">

            <!-- ===== LEFT COLUMN ===== -->
            <div class="col-lg-7">

                <!-- 1. Customer selection -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-dark text-white fw-bold">
                        <i class="bi bi-person-lines-fill"></i> 客戶資料
                    </div>
                    <div class="card-body">

                        <!-- Mode toggle -->
                        <div class="btn-group w-100 mb-4" role="group">
                            <input type="radio" class="btn-check" name="customer_mode"
                                   id="mode_existing" value="existing"
                                   <?= $custMode === 'existing' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-dark" for="mode_existing">
                                <i class="bi bi-person-check"></i> 選擇現有客戶
                            </label>

                            <input type="radio" class="btn-check" name="customer_mode"
                                   id="mode_new" value="new"
                                   <?= $custMode === 'new' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-dark" for="mode_new">
                                <i class="bi bi-person-plus"></i> 新客戶填寫
                            </label>
                        </div>

                        <!-- Existing customer dropdown -->
                        <div id="section_existing" class="customer-section">
                            <label class="form-label fw-semibold">
                                選擇客戶 <span class="text-danger">*</span>
                            </label>
                            <select name="existing_customer_id" class="form-select form-select-lg"
                                    id="existingCustomerSelect">
                                <option value="">-- 請選擇客戶 --</option>
                                <?php foreach ($customers as $c): ?>
                                <option value="<?= $c['CustomerID'] ?>"
                                        data-contact="<?= htmlspecialchars($c['ContactName'] ?? '', ENT_QUOTES) ?>"
                                        data-address="<?= htmlspecialchars($c['Address'] ?? '', ENT_QUOTES) ?>"
                                        data-city="<?= htmlspecialchars($c['City'] ?? '', ENT_QUOTES) ?>"
                                        data-country="<?= htmlspecialchars($c['Country'] ?? '', ENT_QUOTES) ?>"
                                        <?= $oldCustId === $c['CustomerID'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['CustomerName']) ?>
                                    (<?= htmlspecialchars($c['City'] ?? '') ?>, <?= htmlspecialchars($c['Country'] ?? '') ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Customer info preview -->
                            <div id="customerPreview" class="mt-3 p-3 bg-light rounded d-none">
                                <div class="row small">
                                    <div class="col-6">
                                        <div class="text-muted">聯絡人</div>
                                        <div class="fw-semibold" id="preContact">—</div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-muted">地址</div>
                                        <div class="fw-semibold" id="preAddress">—</div>
                                    </div>
                                    <div class="col-6 mt-2">
                                        <div class="text-muted">城市</div>
                                        <div class="fw-semibold" id="preCity">—</div>
                                    </div>
                                    <div class="col-6 mt-2">
                                        <div class="text-muted">國家</div>
                                        <div class="fw-semibold" id="preCountry">—</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- New customer form -->
                        <div id="section_new" class="customer-section d-none">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        公司/姓名 <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="customer_name" class="form-control"
                                           value="<?= htmlspecialchars($old['customer_name'] ?? '') ?>"
                                           placeholder="公司名稱或姓名">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        聯絡人姓名 <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="contact_name" class="form-control"
                                           value="<?= htmlspecialchars($old['contact_name'] ?? '') ?>"
                                           placeholder="聯絡人">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">地址</label>
                                    <input type="text" name="address" class="form-control"
                                           value="<?= htmlspecialchars($old['address'] ?? '') ?>"
                                           placeholder="街道地址">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold">
                                        城市 <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="city" class="form-control"
                                           value="<?= htmlspecialchars($old['city'] ?? '') ?>"
                                           placeholder="城市">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">郵遞區號</label>
                                    <input type="text" name="postal_code" class="form-control"
                                           value="<?= htmlspecialchars($old['postal_code'] ?? '') ?>"
                                           placeholder="郵遞區號">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">
                                        國家 <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="country" class="form-control"
                                           value="<?= htmlspecialchars($old['country'] ?? '') ?>"
                                           placeholder="國家">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- 2. Employee -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-dark text-white fw-bold">
                        <i class="bi bi-person-badge"></i> 負責員工
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-semibold">
                            指派員工 <span class="text-danger">*</span>
                        </label>
                        <select name="employee_id" class="form-select" id="employeeSelect">
                            <option value="">-- 請選擇負責員工 --</option>
                            <?php foreach ($employees as $emp): ?>
                            <option value="<?= $emp['EmployeeID'] ?>"
                                    data-notes="<?= htmlspecialchars(mb_substr($emp['Notes'] ?? '', 0, 80), ENT_QUOTES) ?>..."
                                    <?= $oldEmpId === $emp['EmployeeID'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($emp['LastName'] . ', ' . $emp['FirstName']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="empNotes" class="form-text text-muted mt-2 fst-italic d-none"></div>
                    </div>
                </div>

                <!-- 3. Shipping -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">
                        <i class="bi bi-truck"></i> 配送方式
                    </div>
                    <div class="card-body">
                        <?php foreach ($shippers as $shipper): ?>
                        <div class="form-check shipper-option mb-2 p-3 border rounded">
                            <input class="form-check-input" type="radio" name="shipper_id"
                                   id="ship_<?= $shipper['ShipperID'] ?>"
                                   value="<?= $shipper['ShipperID'] ?>"
                                   <?= $oldShipId === $shipper['ShipperID'] ? 'checked' : '' ?>
                                   required>
                            <label class="form-check-label d-flex justify-content-between align-items-center w-100"
                                   for="ship_<?= $shipper['ShipperID'] ?>">
                                <span><i class="bi bi-truck me-2"></i><strong><?= htmlspecialchars($shipper['ShipperName']) ?></strong></span>
                                <small class="text-muted"><?= htmlspecialchars($shipper['Phone']) ?></small>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <!-- ===== RIGHT COLUMN — summary ===== -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm sticky-top" style="top:80px">
                    <div class="card-header bg-dark text-white fw-bold">
                        <i class="bi bi-receipt"></i> 訂單明細
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($items as $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="me-2">
                                    <div class="fw-semibold small"><?= htmlspecialchars($item['ProductName']) ?></div>
                                    <div class="text-muted small">
                                        $<?= number_format($item['Price'], 2) ?> × <?= $item['Quantity'] ?>
                                    </div>
                                </div>
                                <span class="badge bg-secondary">
                                    $<?= number_format($item['Subtotal'], 2) ?>
                                </span>
                            </li>
                            <?php endforeach; ?>
                            <li class="list-group-item d-flex justify-content-between fw-bold fs-5 bg-light">
                                <span>總計</span>
                                <span class="text-danger">$<?= number_format($total, 2) ?></span>
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-warning w-100 fw-bold btn-lg">
                            <i class="bi bi-check2-circle"></i> 確認下訂
                        </button>
                        <a href="index.php?page=cart" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="bi bi-arrow-left"></i> 返回購物車
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script>
// ---- Customer mode toggle ----
function applyMode(mode) {
    document.getElementById('section_existing').classList.toggle('d-none', mode !== 'existing');
    document.getElementById('section_new').classList.toggle('d-none', mode !== 'new');
}

document.querySelectorAll('input[name="customer_mode"]').forEach(r => {
    r.addEventListener('change', () => applyMode(r.value));
});
applyMode(document.querySelector('input[name="customer_mode"]:checked')?.value ?? 'existing');

// ---- Customer info preview ----
const custSelect = document.getElementById('existingCustomerSelect');
const preview    = document.getElementById('customerPreview');

function updatePreview() {
    const opt = custSelect.options[custSelect.selectedIndex];
    if (!opt || !opt.value) { preview.classList.add('d-none'); return; }
    document.getElementById('preContact').textContent = opt.dataset.contact || '—';
    document.getElementById('preAddress').textContent = opt.dataset.address || '—';
    document.getElementById('preCity').textContent    = opt.dataset.city    || '—';
    document.getElementById('preCountry').textContent = opt.dataset.country || '—';
    preview.classList.remove('d-none');
}
custSelect.addEventListener('change', updatePreview);
updatePreview(); // trigger on load if pre-selected

// ---- Employee notes preview ----
const empSelect = document.getElementById('employeeSelect');
const empNotes  = document.getElementById('empNotes');

empSelect.addEventListener('change', () => {
    const opt = empSelect.options[empSelect.selectedIndex];
    if (!opt || !opt.value) { empNotes.classList.add('d-none'); return; }
    empNotes.textContent = opt.dataset.notes || '';
    empNotes.classList.remove('d-none');
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
