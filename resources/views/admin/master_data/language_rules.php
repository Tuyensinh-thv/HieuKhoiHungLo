<?php
$title = 'Quy đổi điểm Ngoại ngữ - Admin';
ob_start();

$certTypes = [];
foreach (($rules ?? []) as $rItem) {
    $certName = trim((string) ($rItem['loai_chung_chi'] ?? ''));
    if ($certName !== '') {
        $certTypes[$certName] = $certName;
    }
}
ksort($certTypes);
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Quản lý danh mục</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Quy đổi điểm Ngoại ngữ</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Cấu hình Quy đổi Điểm Ngoại ngữ</h1>
                <p class="text-sm text-gray-500 mt-0.5">Thiết lập bảng quy đổi điểm các chứng chỉ ngoại ngữ quốc tế và trong nước sang thang điểm xét tuyển.</p>
            </div>
            <div class="flex items-center gap-2.5 self-start sm:self-auto">
                <a href="<?= url('/admin/dashboard') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-arrow-left text-xs"></i>
                    <span>Về Dashboard</span>
                </a>
                <button type="button" onclick="openModal()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Thêm mức quy đổi</span>
                </button>
            </div>
        </div>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span><?= htmlspecialchars($_SESSION['success']) ?></span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">&times;</button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-800 rounded-md text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-rose-600"></i>
                <span><?= htmlspecialchars($_SESSION['error']) ?></span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800">&times;</button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Data Table Container -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden hv-grid-wrapper">
        <div class="overflow-x-auto hv-grid-scroll">
            <table class="hv-grid-table" data-grid-key="language_rules" data-grid-mode="client">
                <thead>
                    <tr class="hv-grid-head-titles">
                        <th class="hv-col-ctrl" data-col-locked="true">
                            <button type="button" class="hv-refresh-btn" title="Làm mới"><i class="fas fa-sync-alt"></i></button>
                        </th>
                        <th class="hv-col-tt" data-col-locked="true">TT</th>
                        <th data-col-key="loai_chung_chi" data-col-label="Loại chứng chỉ" data-sort-key="loai_chung_chi">
                            <button type="button" class="hv-sort-btn"><span>Loại chứng chỉ</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="diem_min" data-col-label="Từ mức điểm" data-sort-key="diem_min" data-sort-type="number">
                            <button type="button" class="hv-sort-btn is-centered"><span>Từ mức điểm</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="diem_max" data-col-label="Đến mức điểm" data-sort-key="diem_max" data-sort-type="number">
                            <button type="button" class="hv-sort-btn is-centered"><span>Đến mức điểm</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="diem_quy_doi" data-col-label="Điểm quy đổi" data-sort-key="diem_quy_doi" data-sort-type="number">
                            <button type="button" class="hv-sort-btn is-centered"><span>Điểm quy đổi</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="ghi_chu" data-col-label="Ghi chú" data-sort-key="ghi_chu">
                            <button type="button" class="hv-sort-btn"><span>Ghi chú</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th class="hv-col-actions" data-col-locked="true">Chức năng</th>
                    </tr>
                    <tr class="hv-grid-head-filters">
                        <th class="hv-col-ctrl">
                            <button type="button" class="hv-clear-filters" title="Xóa bộ lọc"><i class="fas fa-th-large"></i></button>
                        </th>
                        <th class="hv-col-tt">#</th>
                        <th data-col-key="loai_chung_chi">
                            <select class="hv-filter-select" data-filter-key="loai_chung_chi">
                                <option value="">Tất cả chứng chỉ</option>
                                <?php foreach ($certTypes as $certName): ?>
                                    <option value="<?= htmlspecialchars($certName) ?>"><?= htmlspecialchars($certName) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </th>
                        <th data-col-key="diem_min">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="diem_min" placeholder="Từ điểm">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="diem_max">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="diem_max" placeholder="Đến điểm">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="diem_quy_doi">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="diem_quy_doi" placeholder="Quy đổi">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="ghi_chu">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="ghi_chu" placeholder="Ghi chú">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <?php include __DIR__ . '/partials/grid_column_config.php'; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rules)): ?>
                        <tr class="hv-empty-row">
                            <td data-hv-empty-cell colspan="8">
                                Chưa có quy tắc quy đổi điểm ngoại ngữ nào trong hệ thống.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rules as $idx => $r): ?>
                            <tr>
                                <td class="hv-col-ctrl text-center text-gray-400">—</td>
                                <td class="hv-col-tt hv-cell-tt"><?= $idx + 1 ?></td>
                                <td data-col-key="loai_chung_chi" data-sort-value="<?= htmlspecialchars($r['loai_chung_chi']) ?>" data-filter-value="<?= htmlspecialchars($r['loai_chung_chi']) ?>">
                                    <span class="hv-grid-badge"><?= htmlspecialchars($r['loai_chung_chi']) ?></span>
                                </td>
                                <td data-col-key="diem_min" class="text-center" data-sort-value="<?= htmlspecialchars((string) $r['diem_min']) ?>" data-filter-value="<?= htmlspecialchars((string) $r['diem_min']) ?>">
                                    <?= htmlspecialchars((string) $r['diem_min']) ?>
                                </td>
                                <td data-col-key="diem_max" class="text-center" data-sort-value="<?= htmlspecialchars((string) $r['diem_max']) ?>" data-filter-value="<?= htmlspecialchars((string) $r['diem_max']) ?>">
                                    <?= htmlspecialchars((string) $r['diem_max']) ?>
                                </td>
                                <td data-col-key="diem_quy_doi" class="text-center" data-sort-value="<?= htmlspecialchars((string) $r['diem_quy_doi']) ?>" data-filter-value="<?= htmlspecialchars((string) $r['diem_quy_doi']) ?>">
                                    <span class="hv-grid-badge hv-grid-badge-info"><?= htmlspecialchars((string) $r['diem_quy_doi']) ?></span>
                                </td>
                                <td data-col-key="ghi_chu" data-sort-value="<?= htmlspecialchars((string) ($r['ghi_chu'] ?? '')) ?>" data-filter-value="<?= htmlspecialchars((string) ($r['ghi_chu'] ?? '')) ?>">
                                    <?= htmlspecialchars((string) ($r['ghi_chu'] ?? '')) ?: '—' ?>
                                </td>
                                <td class="hv-col-actions">
                                    <div class="hv-action-group">
                                        <button type="button" onclick='editRule(<?= json_encode($r) ?>)' class="hv-action-icon hv-action-edit" title="Chỉnh sửa quy tắc">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                        <form action="<?= url('/admin/master-data/language-rules/delete') ?>" method="POST" onsubmit="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa quy tắc quy đổi này?')" class="inline-block">
                                            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
                                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                            <button type="submit" class="hv-action-icon hv-action-delete" title="Xóa quy tắc">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Thêm/Sửa Quy đổi Ngoại ngữ -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg w-full max-w-md shadow-xl border border-gray-200 overflow-hidden flex flex-col">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-base font-medium text-gray-900" id="modal-title">Thêm mức quy đổi điểm Ngoại ngữ</h3>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>

        <form action="<?= url('/admin/master-data/language-rules') ?>" method="POST" class="p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="id" id="rule-id" value="">

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Loại chứng chỉ <span class="text-rose-600">*</span></label>
                <input type="text" name="loai_chung_chi" id="loai_chung_chi" list="cert-type-options" required placeholder="VD: IELTS, VSTEP, HSK, JLPT..."
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                <datalist id="cert-type-options">
                    <option value="IELTS">
                    <option value="TOEFL iBT">
                    <option value="VSTEP">
                    <option value="TOEIC">
                    <option value="HSK">
                    <option value="DELF">
                    <option value="JLPT">
                    <option value="TOPIK">
                </datalist>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Từ mức điểm <span class="text-rose-600">*</span></label>
                    <input type="number" step="0.01" name="diem_min" id="diem_min" required placeholder="VD: 4.0"
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Đến mức điểm <span class="text-rose-600">*</span></label>
                    <input type="number" step="0.01" name="diem_max" id="diem_max" required placeholder="VD: 4.5"
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Điểm quy đổi (Thang 10) <span class="text-rose-600">*</span></label>
                <input type="number" step="0.01" name="diem_quy_doi" id="diem_quy_doi" required placeholder="VD: 8.5"
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Ghi chú</label>
                <input type="text" name="ghi_chu" id="ghi_chu" placeholder="VD: Tương đương bậc 3/6 KNLNN..."
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
            </div>

            <div class="pt-4 border-t border-gray-200 flex justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md transition">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    Lưu quy đổi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modal-title').innerText = 'Thêm mức quy đổi điểm Ngoại ngữ';
    document.getElementById('rule-id').value = '';
    document.getElementById('loai_chung_chi').value = '';
    document.getElementById('diem_min').value = '';
    document.getElementById('diem_max').value = '';
    document.getElementById('diem_quy_doi').value = '';
    document.getElementById('ghi_chu').value = '';
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
}

function editRule(r) {
    document.getElementById('modal-title').innerText = 'Chỉnh sửa mức quy đổi điểm Ngoại ngữ';
    document.getElementById('rule-id').value = r.id || '';
    document.getElementById('loai_chung_chi').value = r.loai_chung_chi || '';
    document.getElementById('diem_min').value = r.diem_min ?? '';
    document.getElementById('diem_max').value = r.diem_max ?? '';
    document.getElementById('diem_quy_doi').value = r.diem_quy_doi ?? '';
    document.getElementById('ghi_chu').value = r.ghi_chu || '';
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
}

function closeModal() {
    document.getElementById('modal').classList.remove('flex');
    document.getElementById('modal').classList.add('hidden');
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php';
?>
