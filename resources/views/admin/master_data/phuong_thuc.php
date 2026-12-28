<?php 
$title = 'Quản lý Phương thức Tuyển sinh - Admin';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Quản lý danh mục</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Phương thức TS</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Danh mục Phương thức Tuyển sinh</h1>
                <p class="text-sm text-gray-500 mt-0.5">Quản lý các mã phương thức xét tuyển quy định bởi Bộ GD&ĐT và cấu hình trạng thái áp dụng.</p>
            </div>
            <a href="<?= url('/admin/dashboard') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Về Dashboard</span>
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-md text-emerald-800 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-md text-rose-800 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-rose-600"></i>
                <span><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
        </div>
    <?php endif; ?>

    <!-- Table Container -->
    <?php
    $maNoiBoList = array_values(array_unique(array_filter(array_map(fn($r) => (string)($r['ma_noi_bo'] ?? ''), $phuongThucList ?? []))));
    sort($maNoiBoList);
    ?>
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden hv-grid-wrapper">
        <div class="overflow-x-auto hv-grid-scroll">
            <table class="hv-grid-table" data-grid-key="phuong_thuc" data-grid-mode="client" id="dataTable">
                <thead>
                    <tr class="hv-grid-head-titles">
                        <th class="hv-col-ctrl" data-col-locked="true">
                            <button type="button" class="hv-refresh-btn" title="Làm mới"><i class="fas fa-sync-alt"></i></button>
                        </th>
                        <th class="hv-col-tt" data-col-locked="true">TT</th>
                        <th data-col-key="ma_phuong_thuc" data-col-label="Mã PT" data-sort-key="ma_phuong_thuc">
                            <button type="button" class="hv-sort-btn"><span>Mã PT</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="ten_phuong_thuc" data-col-label="Tên Phương thức Xét tuyển" data-sort-key="ten_phuong_thuc">
                            <button type="button" class="hv-sort-btn"><span>Tên Phương thức Xét tuyển</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="ma_noi_bo" data-col-label="Mã Nội Bộ" data-sort-key="ma_noi_bo">
                            <button type="button" class="hv-sort-btn is-centered"><span>Mã Nội Bộ</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="flag_nganh" data-col-label="Cờ (Flag) Ngành" data-sort-key="flag_nganh">
                            <button type="button" class="hv-sort-btn is-centered"><span>Cờ (Flag) Ngành</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="is_active" data-col-label="Trạng thái" data-sort-key="is_active">
                            <button type="button" class="hv-sort-btn is-centered"><span>Trạng thái</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th class="hv-col-actions" data-col-locked="true">Chức năng</th>
                    </tr>
                    <tr class="hv-grid-head-filters">
                        <th class="hv-col-ctrl">
                            <button type="button" class="hv-clear-filters" title="Xóa bộ lọc"><i class="fas fa-th-large"></i></button>
                        </th>
                        <th class="hv-col-tt">#</th>
                        <th data-col-key="ma_phuong_thuc">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="ma_phuong_thuc" placeholder="Mã PT">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="ten_phuong_thuc">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="ten_phuong_thuc" placeholder="Tên Phương thức Xét tuyển">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="ma_noi_bo">
                            <select class="hv-filter-select" data-filter-key="ma_noi_bo">
                                <option value="">Tất cả mã</option>
                                <?php foreach ($maNoiBoList as $mnb): ?>
                                    <option value="<?= htmlspecialchars($mnb) ?>"><?= htmlspecialchars($mnb) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </th>
                        <th data-col-key="flag_nganh">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="flag_nganh" placeholder="Cờ Ngành">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="is_active">
                            <select class="hv-filter-select" data-filter-key="is_active">
                                <option value="">Tất cả</option>
                                <option value="1">Áp dụng</option>
                                <option value="0">Tạm ẩn</option>
                            </select>
                        </th>
                        <?php include __DIR__ . '/partials/grid_column_config.php'; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($phuongThucList)): ?>
                        <tr class="hv-empty-row">
                            <td data-hv-empty-cell colspan="8">Chưa có phương thức tuyển sinh nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($phuongThucList as $idx => $row): ?>
                            <?php $isActive = !empty($row['is_active']); ?>
                            <tr>
                                <td class="hv-col-ctrl text-center text-gray-400">—</td>
                                <td class="hv-col-tt hv-cell-tt"><?= $row['thu_tu'] ?? ($idx + 1) ?></td>
                                <td data-col-key="ma_phuong_thuc" data-sort-value="<?= htmlspecialchars($row['ma_phuong_thuc']) ?>" data-filter-value="<?= htmlspecialchars($row['ma_phuong_thuc']) ?>">
                                    <?= htmlspecialchars($row['ma_phuong_thuc']) ?>
                                </td>
                                <td data-col-key="ten_phuong_thuc" data-sort-value="<?= htmlspecialchars($row['ten_phuong_thuc']) ?>" data-filter-value="<?= htmlspecialchars($row['ten_phuong_thuc']) ?>">
                                    <?= htmlspecialchars($row['ten_phuong_thuc']) ?>
                                </td>
                                <td data-col-key="ma_noi_bo" class="text-center" data-filter-value="<?= htmlspecialchars((string)($row['ma_noi_bo'] ?? '')) ?>" data-sort-value="<?= htmlspecialchars((string)($row['ma_noi_bo'] ?? '')) ?>">
                                    <span class="hv-grid-badge <?= ($row['ma_noi_bo'] ?? '') == '100' ? 'hv-grid-badge-info' : 'hv-grid-badge-warning' ?>">
                                        <?= htmlspecialchars($row['ma_noi_bo']) ?>
                                    </span>
                                </td>
                                <td data-col-key="flag_nganh" class="text-center" data-filter-value="<?= htmlspecialchars((string)($row['flag_nganh'] ?? '')) ?>" data-sort-value="<?= htmlspecialchars((string)($row['flag_nganh'] ?? '')) ?>">
                                    <?= !empty($row['flag_nganh']) ? htmlspecialchars($row['flag_nganh']) : 'Mặc định' ?>
                                </td>
                                <td data-col-key="is_active" class="text-center" data-filter-value="<?= $isActive ? '1' : '0' ?>" data-sort-value="<?= $isActive ? 'Áp dụng' : 'Tạm ẩn' ?>">
                                    <?php if ($isActive): ?>
                                        <span class="hv-grid-badge hv-grid-badge-success">Áp dụng</span>
                                    <?php else: ?>
                                        <span class="hv-grid-badge">Tạm ẩn</span>
                                    <?php endif; ?>
                                </td>
                                <td class="hv-col-actions">
                                    <div class="hv-action-group">
                                        <button type="button"
                                                onclick="openEditModal('<?= htmlspecialchars($row['ma_phuong_thuc'], ENT_QUOTES) ?>', '<?= htmlspecialchars($row['ten_phuong_thuc'], ENT_QUOTES) ?>', <?= $isActive ? 'true' : 'false' ?>)"
                                                class="hv-action-icon hv-action-edit" title="Chỉnh sửa trạng thái">
                                            <i class="fas fa-pen"></i>
                                        </button>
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

<!-- Modal Cập nhật Phương thức Tuyển sinh - Chuẩn Hành chính -->
<div id="editModal" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-white rounded-lg w-full max-w-md shadow-xl border border-gray-200 overflow-hidden flex flex-col animate-in fade-in zoom-in-95 duration-150">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fas fa-sliders-h"></i>
                </div>
                <div>
                    <h3 class="text-base font-medium text-gray-900">Cập nhật Phương thức</h3>
                    <p class="text-xs text-gray-500">Bật/tắt trạng thái áp dụng cho thí sinh</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('editModal')" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>
        
        <!-- Modal Body -->
        <form action="<?= url('/admin/master-data/phuong-thuc/save') ?>" method="POST" id="editForm">
            <?= csrf_field() ?>
            <input type="hidden" name="ma_phuong_thuc" id="edit_ma">
            
            <div class="p-6 space-y-4 text-sm text-gray-900">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Mã Phương thức</label>
                    <input type="text" id="disp_ma" class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-md font-mono text-gray-600 text-sm" disabled>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Tên Phương thức Tuyển sinh</label>
                    <input type="text" id="disp_ten" class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-md text-gray-600 text-sm" disabled>
                    <p class="text-[11px] text-gray-500 mt-1 italic">* Tên và mã phương thức là quy chuẩn cố định của Bộ GD&ĐT.</p>
                </div>

                <div class="pt-2">
                    <label class="flex items-start gap-3 p-3 border border-gray-200 rounded-md bg-gray-50/50 hover:bg-gray-100/60 cursor-pointer transition">
                        <input type="checkbox" name="is_active" id="edit_active" class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                        <div>
                            <span class="text-sm font-medium text-gray-900 block leading-tight">Cho phép sử dụng trong kỳ tuyển sinh</span>
                            <span class="text-xs text-gray-500 block mt-0.5">Bật để hiển thị phương thức này cho thí sinh đăng ký xét tuyển</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-200 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(ma, ten, isActive) {
    document.getElementById('edit_ma').value = ma;
    document.getElementById('disp_ma').value = ma;
    document.getElementById('disp_ten').value = ten;
    document.getElementById('edit_active').checked = isActive;
    const modal = document.getElementById('editModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}

// Close on backdrop click
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal('editModal');
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/admin.php';
?>
