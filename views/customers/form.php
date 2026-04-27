<?php
$isEdit    = $customer !== null;
$pageTitle = ($isEdit ? '編輯客戶' : '新增客戶') . ' - NorthWind Shop';
$formAction = $isEdit
    ? 'index.php?page=customers&action=update&id=' . $customer['CustomerID']
    : 'index.php?page=customers&action=store';

// Map form field names → DB column names so edit mode pre-populates correctly
$dbMap = [
    'customer_name' => 'CustomerName',
    'contact_name'  => 'ContactName',
    'address'       => 'Address',
    'city'          => 'City',
    'postal_code'   => 'PostalCode',
    'country'       => 'Country',
];
$val = fn(string $k) => htmlspecialchars($old[$k] ?? $customer[$dbMap[$k]] ?? '');
require __DIR__ . '/../layouts/header.php';
?>

<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">首頁</a></li>
                <li class="breadcrumb-item"><a href="index.php?page=customers">客戶管理</a></li>
                <li class="breadcrumb-item active"><?= $isEdit ? '編輯客戶' : '新增客戶' ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="bi bi-<?= $isEdit ? 'pencil-square' : 'person-plus' ?>"></i>
                    <?= $isEdit ? '編輯客戶資料' : '新增客戶' ?>
                    <?php if ($isEdit): ?>
                    <span class="ms-2 badge bg-secondary">#<?= $customer['CustomerID'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="card-body">
                    <!-- Validation errors -->
                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form action="<?= $formAction ?>" method="post" novalidate>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    公司/客戶名稱 <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="customer_name" class="form-control <?= in_array('請輸入公司/客戶名稱。', $errors ?? []) ? 'is-invalid' : '' ?>"
                                       value="<?= $val('customer_name') ?>"
                                       placeholder="例：Alfreds Futterkiste" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    聯絡人姓名 <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="contact_name" class="form-control <?= in_array('請輸入聯絡人姓名。', $errors ?? []) ? 'is-invalid' : '' ?>"
                                       value="<?= $val('contact_name') ?>"
                                       placeholder="例：Maria Anders" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">地址</label>
                                <input type="text" name="address" class="form-control"
                                       value="<?= $val('address') ?>"
                                       placeholder="街道地址">
                            </div>

                            <div class="col-md-5">
                                <label class="form-label fw-semibold">
                                    城市 <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="city" class="form-control <?= in_array('請輸入城市。', $errors ?? []) ? 'is-invalid' : '' ?>"
                                       value="<?= $val('city') ?>"
                                       placeholder="城市" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">郵遞區號</label>
                                <input type="text" name="postal_code" class="form-control"
                                       value="<?= $val('postal_code') ?>"
                                       placeholder="郵遞區號">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">
                                    國家 <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="country" class="form-control <?= in_array('請輸入國家。', $errors ?? []) ? 'is-invalid' : '' ?>"
                                       value="<?= $val('country') ?>"
                                       placeholder="國家" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="index.php?page=customers" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg"></i> 取消
                            </a>
                            <button type="submit" class="btn btn-warning fw-bold">
                                <i class="bi bi-<?= $isEdit ? 'check-lg' : 'person-plus' ?>"></i>
                                <?= $isEdit ? '儲存變更' : '新增客戶' ?>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <?php if ($isEdit): ?>
            <!-- Order history shortcut -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body d-flex justify-content-between align-items-center py-3">
                    <div>
                        <i class="bi bi-clock-history text-muted me-2"></i>
                        <span class="small">查看此客戶的訂單記錄</span>
                    </div>
                    <a href="index.php?page=orders&customer_id=<?= $customer['CustomerID'] ?>"
                       class="btn btn-sm btn-outline-dark">
                        查看訂單 <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
