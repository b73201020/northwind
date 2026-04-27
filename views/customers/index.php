<?php
$pageTitle = '客戶管理 - NorthWind Shop';
require __DIR__ . '/../layouts/header.php';
?>

<div class="bg-light py-3 border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">首頁</a></li>
                <li class="breadcrumb-item active">客戶管理</li>
            </ol>
        </nav>
    </div>
</div>

<div class="container py-4">

    <!-- Page header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="bi bi-people"></i> 客戶管理</h3>
            <small class="text-muted">
            共 <?= count($customers) ?> 筆客戶資料
            <?= $search === '' ? '（最新加入優先）' : '' ?>
        </small>
        </div>
        <a href="index.php?page=customers&action=create" class="btn btn-warning fw-bold">
            <i class="bi bi-person-plus"></i> 新增客戶
        </a>
    </div>

    <!-- Flash message -->
    <?php if (!empty($flash)): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
        <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'danger' ? 'x-circle' : 'exclamation-triangle') ?>"></i>
        <?= htmlspecialchars($flash['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Search bar -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form action="index.php" method="get" class="row g-2 align-items-center">
                <input type="hidden" name="page" value="customers">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0"
                               placeholder="搜尋客戶名稱、聯絡人、城市、國家..."
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-auto">
                    <button class="btn btn-dark" type="submit">搜尋</button>
                    <?php if ($search !== ''): ?>
                    <a href="index.php?page=customers" class="btn btn-outline-secondary">清除</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <?php if (empty($customers)): ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-person-x display-3"></i>
        <p class="mt-3">找不到符合條件的客戶。</p>
    </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width:60px">#</th>
                            <th>公司/客戶名稱</th>
                            <th>聯絡人</th>
                            <th>城市</th>
                            <th>郵遞區號</th>
                            <th>國家</th>
                            <th class="text-center" style="width:150px">操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $c): ?>
                        <tr>
                            <td class="text-muted small"><?= $c['CustomerID'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($c['CustomerName']) ?></div>
                                <?php if ($c['Address']): ?>
                                <div class="text-muted small text-truncate" style="max-width:200px">
                                    <?= htmlspecialchars($c['Address']) ?>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($c['ContactName'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($c['City'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($c['PostalCode'] ?? '-') ?></td>
                            <td>
                                <span class="badge bg-secondary">
                                    <?= htmlspecialchars($c['Country'] ?? '-') ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="index.php?page=customers&action=edit&id=<?= $c['CustomerID'] ?>"
                                       class="btn btn-outline-primary" title="編輯">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger"
                                            title="刪除"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-id="<?= $c['CustomerID'] ?>"
                                            data-name="<?= htmlspecialchars($c['CustomerName'], ENT_QUOTES) ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title fw-bold" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle"></i> 確認刪除
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>確定要刪除客戶 <strong id="deleteName"></strong> 嗎？</p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-info-circle"></i>
                    若此客戶有訂單記錄，系統將拒絕刪除。
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                <form id="deleteForm" method="post">
                    <button type="submit" class="btn btn-danger fw-bold">
                        <i class="bi bi-trash"></i> 確認刪除
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const deleteModal = document.getElementById('deleteModal');
deleteModal.addEventListener('show.bs.modal', e => {
    const btn  = e.relatedTarget;
    const id   = btn.dataset.id;
    const name = btn.dataset.name;
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteForm').action =
        `index.php?page=customers&action=delete&id=${id}`;
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
