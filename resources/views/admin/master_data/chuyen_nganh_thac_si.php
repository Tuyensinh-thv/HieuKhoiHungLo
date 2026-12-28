<?php
$title = "Quản lý Chuyên ngành Thạc sĩ - Quản trị Tuyển sinh HVU";
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center text-xs text-gray-500 mb-1.5 space-x-2">
                <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700">Hệ thống</a>
                <span>/</span>
                <span class="text-gray-700">Quản lý danh mục</span>
                <span>/</span>
                <span class="text-gray-900 font-medium">Chuyên ngành Thạc sĩ</span>
            </nav>
            <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Danh mục Chuyên ngành Đào tạo Thạc sĩ</h1>
            <p class="text-sm text-gray-500 mt-0.5">Quản lý mã chuyên ngành theo Thông tư 74/2026/TT-BGDĐT, chỉ tiêu và chuẩn ngoại ngữ.</p>
        </div>
        <button type="button" onclick="openCreateModal()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-md text-sm font-medium shadow-sm transition self-start sm:self-auto">
            <i class="fas fa-plus text-xs"></i> Thêm chuyên ngành mới
        </button>
    </div>

    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-md text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span><?= htmlspecialchars($_SESSION['flash_message']) ?></span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">&times;</button>
        </div>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>

    <?php
    $khoaList = array_values(array_unique(array_map(fn($m) => trim((string)($m['khoa_quan_ly'] ?? 'Đào tạo Sau đại học')) ?: 'Đào tạo Sau đại học', $majors ?? [])));
    sort($khoaList);
    $nnList = array_values(array_unique(array_filter(array_map(fn($m) => trim((string)($m['yeu_cau_nn_toi_thieu'] ?? '')), $majors ?? []))));
    sort($nnList);
    ?>

    <!-- Table -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden hv-grid-wrapper">
        <div class="overflow-x-auto hv-grid-scroll">
            <table class="hv-grid-table" data-grid-key="chuyen_nganh_thac_si" data-grid-mode="client">
                <thead>
                    <tr class="hv-grid-head-titles">
                        <th class="hv-col-ctrl" data-col-locked="true">
                            <button type="button" class="hv-refresh-btn" title="Làm mới"><i class="fas fa-sync-alt"></i></button>
                        </th>
                        <th class="hv-col-tt" data-col-locked="true">TT</th>
                        <th data-col-key="ma_chuyen_nganh" data-col-label="Mã chuyên ngành" data-sort-key="ma_chuyen_nganh">
                            <button type="button" class="hv-sort-btn"><span>Mã chuyên ngành</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="ten_chuyen_nganh" data-col-label="Tên chuyên ngành" data-sort-key="ten_chuyen_nganh">
                            <button type="button" class="hv-sort-btn"><span>Tên chuyên ngành</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="khoa_quan_ly" data-col-label="Khoa quản lý" data-sort-key="khoa_quan_ly">
                            <button type="button" class="hv-sort-btn"><span>Khoa quản lý</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="chi_tieu" data-col-label="Chỉ tiêu" data-sort-key="chi_tieu" data-sort-type="number">
                            <button type="button" class="hv-sort-btn is-centered"><span>Chỉ tiêu</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="diem_chuan" data-col-label="Điểm sàn hồ sơ" data-sort-key="diem_chuan" data-sort-type="number">
                            <button type="button" class="hv-sort-btn is-centered"><span>Điểm sàn hồ sơ</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="yeu_cau_nn_toi_thieu" data-col-label="Chuẩn Ngoại ngữ" data-sort-key="yeu_cau_nn_toi_thieu">
                            <button type="button" class="hv-sort-btn is-centered"><span>Chuẩn Ngoại ngữ</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="kich_hoat" data-col-label="Trạng thái" data-sort-key="kich_hoat">
                            <button type="button" class="hv-sort-btn is-centered"><span>Trạng thái</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th class="hv-col-actions" data-col-locked="true">Chức năng</th>
                    </tr>
                    <tr class="hv-grid-head-filters">
                        <th class="hv-col-ctrl">
                            <button type="button" class="hv-clear-filters" title="Xóa bộ lọc"><i class="fas fa-th-large"></i></button>
                        </th>
                        <th class="hv-col-tt">#</th>
                        <th data-col-key="ma_chuyen_nganh">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="ma_chuyen_nganh" placeholder="Mã chuyên ngành">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="ten_chuyen_nganh">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="ten_chuyen_nganh" placeholder="Tên chuyên ngành">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="khoa_quan_ly">
                            <select class="hv-filter-select" data-filter-key="khoa_quan_ly">
                                <option value="">Tất cả Khoa</option>
                                <?php foreach ($khoaList as $k): ?>
                                    <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($k) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </th>
                        <th data-col-key="chi_tieu">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="chi_tieu" placeholder="Chỉ tiêu">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="diem_chuan">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="diem_chuan" placeholder="Điểm sàn">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="yeu_cau_nn_toi_thieu">
                            <select class="hv-filter-select" data-filter-key="yeu_cau_nn_toi_thieu">
                                <option value="">Tất cả</option>
                                <?php foreach ($nnList as $nn): ?>
                                    <option value="<?= htmlspecialchars($nn) ?>"><?= htmlspecialchars($nn) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </th>
                        <th data-col-key="kich_hoat">
                            <select class="hv-filter-select" data-filter-key="kich_hoat">
                                <option value="">Tất cả</option>
                                <option value="1">Hoạt động</option>
                                <option value="0">Tạm ngưng</option>
                            </select>
                        </th>
                        <?php include __DIR__ . '/partials/grid_column_config.php'; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($majors)): ?>
                        <tr class="hv-empty-row">
                            <td data-hv-empty-cell colspan="10">Chưa có chuyên ngành Thạc sĩ nào trong hệ thống.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($majors as $idx => $m): ?>
                            <?php
                            $khoaName = trim((string)($m['khoa_quan_ly'] ?? '')) ?: 'Đào tạo Sau đại học';
                            $isActive = !empty($m['kich_hoat']);
                            ?>
                            <tr>
                                <td class="hv-col-ctrl text-center text-gray-400">—</td>
                                <td class="hv-col-tt hv-cell-tt"><?= $idx + 1 ?></td>
                                <td data-col-key="ma_chuyen_nganh" data-sort-value="<?= htmlspecialchars($m['ma_chuyen_nganh']) ?>" data-filter-value="<?= htmlspecialchars($m['ma_chuyen_nganh']) ?>">
                                    <?= htmlspecialchars($m['ma_chuyen_nganh']) ?>
                                </td>
                                <td data-col-key="ten_chuyen_nganh" data-sort-value="<?= htmlspecialchars($m['ten_chuyen_nganh']) ?>" data-filter-value="<?= htmlspecialchars($m['ten_chuyen_nganh']) ?>">
                                    <?= htmlspecialchars($m['ten_chuyen_nganh']) ?>
                                </td>
                                <td data-col-key="khoa_quan_ly" data-filter-value="<?= htmlspecialchars($khoaName) ?>" data-sort-value="<?= htmlspecialchars($khoaName) ?>">
                                    <?= htmlspecialchars($khoaName) ?>
                                </td>
                                <td data-col-key="chi_tieu" class="text-center" data-sort-value="<?= (int)$m['chi_tieu'] ?>" data-filter-value="<?= (int)$m['chi_tieu'] ?>">
                                    <?= number_format($m['chi_tieu']) ?>
                                </td>
                                <td data-col-key="diem_chuan" class="text-center" data-sort-value="<?= (float)$m['diem_chuan'] ?>" data-filter-value="<?= number_format($m['diem_chuan'], 2) ?>">
                                    <?= number_format($m['diem_chuan'], 2) ?>
                                </td>
                                <td data-col-key="yeu_cau_nn_toi_thieu" class="text-center" data-filter-value="<?= htmlspecialchars((string)$m['yeu_cau_nn_toi_thieu']) ?>" data-sort-value="<?= htmlspecialchars((string)$m['yeu_cau_nn_toi_thieu']) ?>">
                                    <span class="hv-grid-badge"><?= htmlspecialchars($m['yeu_cau_nn_toi_thieu']) ?></span>
                                </td>
                                <td data-col-key="kich_hoat" class="text-center" data-filter-value="<?= $isActive ? '1' : '0' ?>" data-sort-value="<?= $isActive ? 'Hoạt động' : 'Tạm ngưng' ?>">
                                    <?php if ($isActive): ?>
                                        <span class="hv-grid-badge hv-grid-badge-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="hv-grid-badge">Tạm ngưng</span>
                                    <?php endif; ?>
                                </td>
                                <td class="hv-col-actions">
                                    <div class="hv-action-group">
                                        <button type="button" onclick='editMajor(<?= json_encode($m) ?>)' class="hv-action-icon hv-action-edit" title="Chỉnh sửa chuyên ngành">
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

<!-- Modal Form -->
<div id="modalMajor" class="fixed inset-0 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg border border-gray-200 shadow-xl max-w-lg w-full p-6 text-xs">
        <h3 id="modalTitle" class="text-sm font-medium text-gray-900 mb-4 border-b pb-2">Thêm chuyên ngành Thạc sĩ mới</h3>
        <form method="POST" action="<?= url('/admin/master-data/chuyen-nganh-thac-si') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="form_id">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Mã chuyên ngành <span class="text-red-500">*</span></label>
                    <input type="text" name="ma_chuyen_nganh" id="form_ma" required placeholder="Ví dụ: 140101" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                </div>
                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Chuẩn NN tối thiểu</label>
                    <input type="text" name="yeu_cau_nn_toi_thieu" id="form_nn" value="B1" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 mb-1 font-medium">Tên chuyên ngành đào tạo <span class="text-red-500">*</span></label>
                <input type="text" name="ten_chuyen_nganh" id="form_ten" required placeholder="Ví dụ: Quản lý kinh tế" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Khoa chuyên môn phụ trách</label>
                    <input type="text" name="khoa_quan_ly" id="form_khoa" placeholder="Ví dụ: Khoa Sư phạm" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                </div>
                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Chỉ tiêu đào tạo</label>
                    <input type="number" name="chi_tieu" id="form_chi_tieu" value="30" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                </div>
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="kich_hoat" id="form_kich_hoat" value="1" checked class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                <label for="form_kich_hoat" class="ml-2 text-gray-700 cursor-pointer">Kích hoạt tuyển sinh chuyên ngành này</label>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="closeModal()" class="px-3 py-1.5 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">Hủy</button>
                <button type="submit" class="px-4 py-1.5 bg-blue-700 text-white rounded font-medium hover:bg-blue-800">Lưu chuyên ngành</button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateModal() {
    document.getElementById('modalTitle').textContent = 'Thêm chuyên ngành Thạc sĩ mới';
    document.getElementById('form_id').value = '';
    document.getElementById('form_ma').value = '';
    document.getElementById('form_ten').value = '';
    document.getElementById('form_khoa').value = '';
    document.getElementById('form_chi_tieu').value = '30';
    document.getElementById('form_nn').value = 'B1';
    document.getElementById('form_kich_hoat').checked = true;
    document.getElementById('modalMajor').classList.remove('hidden');
}

function editMajor(m) {
    document.getElementById('modalTitle').textContent = 'Cập nhật chuyên ngành Thạc sĩ';
    document.getElementById('form_id').value = m.id;
    document.getElementById('form_ma').value = m.ma_chuyen_nganh;
    document.getElementById('form_ten').value = m.ten_chuyen_nganh;
    document.getElementById('form_khoa').value = m.khoa_quan_ly || '';
    document.getElementById('form_chi_tieu').value = m.chi_tieu || 0;
    document.getElementById('form_nn').value = m.yeu_cau_nn_toi_thieu || 'B1';
    document.getElementById('form_kich_hoat').checked = !!m.kich_hoat;
    document.getElementById('modalMajor').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('modalMajor').classList.add('hidden');
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php';
?>
