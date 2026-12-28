<?php $title = 'Quản lý Ngành đào tạo - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Quản lý danh mục</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Ngành đào tạo</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Danh mục Ngành đào tạo</h1>
                <p class="text-sm text-gray-500 mt-0.5">Quản lý danh sách các ngành tuyển sinh, chỉ tiêu, tổ hợp môn và ngưỡng đảm bảo chất lượng đầu vào.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                <a href="<?= url('/admin/master-data/majors/export') ?>?csrf_token=<?= (string) $this->csrfToken() ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-file-excel text-xs"></i>
                    <span>Xuất Excel</span>
                </a>
                <button type="button" onclick="openImportModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-file-import text-xs"></i>
                    <span>Nhập Excel</span>
                </button>
                <button type="button" onclick="openModal()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Thêm ngành mới</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-md text-emerald-800 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span><?= htmlspecialchars($_SESSION['success']) ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">&times;</button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-md text-rose-800 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-rose-600"></i>
                <span><?= htmlspecialchars($_SESSION['error']) ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">&times;</button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Table Container -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <form action="<?= url('/admin/master-data/majors/actions') ?>" method="POST" id="bulk-delete-form">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" value="bulk_delete">

            <!-- Bulk actions toolbar -->
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex justify-between items-center hidden" id="bulk-actions">
                <span class="text-xs font-medium text-gray-700">Đã chọn <strong id="selected-count" class="font-medium text-gray-900">0</strong> ngành đào tạo</span>
                <button type="submit" onclick="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa các ngành đã chọn?')" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-medium rounded transition">
                    <i class="fas fa-trash-alt text-[11px]"></i>
                    <span>Xóa các mục đã chọn</span>
                </button>
            </div>

            <div class="overflow-x-auto hv-grid-scroll">
                <table class="hv-grid-table" data-grid-key="majors" data-grid-mode="client">
                    <thead>
                        <tr class="hv-grid-head-titles">
                            <th class="hv-col-ctrl" data-col-locked="true">
                                <button type="button" class="hv-refresh-btn" title="Làm mới"><i class="fas fa-sync-alt"></i></button>
                            </th>
                            <th class="hv-col-tt" data-col-locked="true">TT</th>
                            <th data-col-key="ma_nganh" data-col-label="Mã ngành" data-sort-key="ma_nganh">
                                <button type="button" class="hv-sort-btn"><span>Mã ngành</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="ten_nganh" data-col-label="Tên ngành đào tạo" data-sort-key="ten_nganh">
                                <button type="button" class="hv-sort-btn"><span>Tên ngành đào tạo</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="nhom_nganh" data-col-label="Nhóm" data-sort-key="nhom_nganh">
                                <button type="button" class="hv-sort-btn"><span>Nhóm</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="chi_tieu" data-col-label="Chỉ tiêu" data-sort-key="chi_tieu" data-sort-type="number">
                                <button type="button" class="hv-sort-btn is-centered"><span>Chỉ tiêu</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="nguong_hoc_luc" data-col-label="KQHT L12" data-sort-key="nguong_hoc_luc">
                                <button type="button" class="hv-sort-btn is-centered"><span>KQHT L12</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="nguong_diem_thpt" data-col-label="Điểm THPT" data-sort-key="nguong_diem_thpt" data-sort-type="number">
                                <button type="button" class="hv-sort-btn is-centered"><span>Điểm THPT</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="nguong_diem_hocba" data-col-label="Điểm Học bạ" data-sort-key="nguong_diem_hocba" data-sort-type="number">
                                <button type="button" class="hv-sort-btn is-centered"><span>Điểm Học bạ</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="trang_thai" data-col-label="Trạng thái" data-sort-key="trang_thai">
                                <button type="button" class="hv-sort-btn is-centered"><span>Trạng thái</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th class="hv-col-actions" data-col-locked="true">Chức năng</th>
                        </tr>
                        <tr class="hv-grid-head-filters">
                            <th class="hv-col-ctrl">
                                <input type="checkbox" id="select-all" class="hv-select-all" title="Chọn tất cả">
                            </th>
                            <th class="hv-col-tt">
                                <button type="button" class="hv-clear-filters" title="Xóa bộ lọc"><i class="fas fa-th-large"></i></button>
                            </th>
                            <th data-col-key="ma_nganh">
                                <div class="hv-filter-input-wrap">
                                    <input type="text" class="hv-filter-input" data-filter-key="ma_nganh" placeholder="Mã ngành">
                                    <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                                </div>
                            </th>
                            <th data-col-key="ten_nganh">
                                <div class="hv-filter-input-wrap">
                                    <input type="text" class="hv-filter-input" data-filter-key="ten_nganh" placeholder="Tên ngành đào tạo">
                                    <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                                </div>
                            </th>
                            <th data-col-key="nhom_nganh">
                                <select class="hv-filter-select" data-filter-key="nhom_nganh">
                                    <option value="">Tất cả nhóm</option>
                                    <option value="SuPham">Sư phạm</option>
                                    <option value="SuPhamDacThu">SP Đặc thù</option>
                                    <option value="DieuDuong">Điều dưỡng</option>
                                    <option value="Khac">Khác</option>
                                </select>
                            </th>
                            <th data-col-key="chi_tieu">
                                <div class="hv-filter-input-wrap">
                                    <input type="text" class="hv-filter-input" data-filter-key="chi_tieu" placeholder="Chỉ tiêu">
                                    <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                                </div>
                            </th>
                            <th data-col-key="nguong_hoc_luc">
                                <select class="hv-filter-select" data-filter-key="nguong_hoc_luc">
                                    <option value="">Tất cả</option>
                                    <option value="Tot">≥ Tốt</option>
                                    <option value="Kha">≥ Khá</option>
                                    <option value="Dat">≥ Đạt</option>
                                    <option value="none">Không yêu cầu</option>
                                </select>
                            </th>
                            <th data-col-key="nguong_diem_thpt">
                                <div class="hv-filter-input-wrap">
                                    <input type="text" class="hv-filter-input" data-filter-key="nguong_diem_thpt" placeholder="Điểm THPT">
                                    <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                                </div>
                            </th>
                            <th data-col-key="nguong_diem_hocba">
                                <div class="hv-filter-input-wrap">
                                    <input type="text" class="hv-filter-input" data-filter-key="nguong_diem_hocba" placeholder="Điểm Học bạ">
                                    <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                                </div>
                            </th>
                            <th data-col-key="trang_thai">
                                <select class="hv-filter-select" data-filter-key="trang_thai">
                                    <option value="">Tất cả</option>
                                    <option value="1">Đang mở</option>
                                    <option value="0">Tạm ẩn</option>
                                </select>
                            </th>
                            <?php include __DIR__ . '/partials/grid_column_config.php'; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($majors)): ?>
                            <tr class="hv-empty-row">
                                <td data-hv-empty-cell colspan="11">
                                    Chưa có ngành đào tạo nào trong hệ thống.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($majors as $idx => $major): ?>
                                <?php
                                $nhom = $major['nhom_nganh'] ?? 'Khac';
                                $nhomLabels = ['SuPham' => 'Sư phạm', 'SuPhamDacThu' => 'SP Đặc thù', 'DieuDuong' => 'Điều dưỡng', 'Khac' => '--'];
                                $nguongHL = $major['nguong_hoc_luc'] ?? '';
                                $hlLabels = ['Tot' => '≥ Tốt', 'Kha' => '≥ Khá', 'Dat' => '≥ Đạt', 'ChuaDat' => 'Chưa Đạt'];
                                $rawKichHoat = $major['kich_hoat'] ?? null;
                                $isActive = ($rawKichHoat === null || $rawKichHoat === 't' || $rawKichHoat === true || $rawKichHoat === '1' || $rawKichHoat === 1);
                                ?>
                                <tr>
                                    <td class="hv-col-ctrl">
                                        <input type="checkbox" name="ids[]" value="<?= htmlspecialchars($major['ma_nganh']) ?>" class="hv-row-checkbox">
                                    </td>
                                    <td class="hv-col-tt hv-cell-tt"><?= $idx + 1 ?></td>
                                    <td data-col-key="ma_nganh" data-sort-value="<?= htmlspecialchars($major['ma_nganh']) ?>" data-filter-value="<?= htmlspecialchars($major['ma_nganh']) ?>">
                                        <?= htmlspecialchars($major['ma_nganh']) ?>
                                    </td>
                                    <td data-col-key="ten_nganh" data-sort-value="<?= htmlspecialchars($major['ten_nganh']) ?>" data-filter-value="<?= htmlspecialchars($major['ten_nganh']) ?>">
                                        <div><?= htmlspecialchars($major['ten_nganh']) ?></div>
                                        <?php if (!empty($major['diem_nam_truoc'])): ?>
                                            <div class="text-[11px] text-gray-500 mt-0.5">Điểm chuẩn năm trước: <?= (float)$major['diem_nam_truoc'] ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td data-col-key="nhom_nganh" class="text-center" data-filter-value="<?= htmlspecialchars($nhom) ?>" data-sort-value="<?= htmlspecialchars($nhomLabels[$nhom] ?? $nhom) ?>">
                                        <?php if ($nhom !== 'Khac' && !empty($nhomLabels[$nhom])): ?>
                                            <span class="hv-grid-badge"><?= htmlspecialchars($nhomLabels[$nhom]) ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-400">--</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-col-key="chi_tieu" class="text-center" data-sort-value="<?= (int)($major['chi_tieu'] ?? 0) ?>" data-filter-value="<?= htmlspecialchars((string)($major['chi_tieu'] ?? '')) ?>">
                                        <?= $major['chi_tieu'] ? htmlspecialchars((string)$major['chi_tieu']) : '--' ?>
                                    </td>
                                    <td data-col-key="nguong_hoc_luc" class="text-center" data-filter-value="<?= htmlspecialchars($nguongHL ?: 'none') ?>" data-sort-value="<?= htmlspecialchars($nguongHL ? ($hlLabels[$nguongHL] ?? $nguongHL) : '') ?>">
                                        <?= $nguongHL ? htmlspecialchars($hlLabels[$nguongHL] ?? $nguongHL) : '--' ?>
                                    </td>
                                    <td data-col-key="nguong_diem_thpt" class="text-center" data-sort-value="<?= isset($major['nguong_diem_thpt']) && $major['nguong_diem_thpt'] !== null ? (float)$major['nguong_diem_thpt'] : '' ?>" data-filter-value="<?= isset($major['nguong_diem_thpt']) && $major['nguong_diem_thpt'] !== null ? (float)$major['nguong_diem_thpt'] : '' ?>">
                                        <?= isset($major['nguong_diem_thpt']) && $major['nguong_diem_thpt'] !== null ? (float)$major['nguong_diem_thpt'] : '--' ?>
                                    </td>
                                    <td data-col-key="nguong_diem_hocba" class="text-center" data-sort-value="<?= isset($major['nguong_diem_hocba']) && $major['nguong_diem_hocba'] !== null ? (float)$major['nguong_diem_hocba'] : '' ?>" data-filter-value="<?= isset($major['nguong_diem_hocba']) && $major['nguong_diem_hocba'] !== null ? (float)$major['nguong_diem_hocba'] : '' ?>">
                                        <?= isset($major['nguong_diem_hocba']) && $major['nguong_diem_hocba'] !== null ? (float)$major['nguong_diem_hocba'] : '--' ?>
                                    </td>
                                    <td data-col-key="trang_thai" class="text-center" data-filter-value="<?= $isActive ? '1' : '0' ?>" data-sort-value="<?= $isActive ? '1' : '0' ?>">
                                        <label class="relative inline-flex items-center cursor-pointer" style="display:inline-flex;align-items:center;">
                                            <input type="checkbox" <?= $isActive ? 'checked' : '' ?>
                                                   onchange="toggleMajorActive('<?= htmlspecialchars($major['ma_nganh'], ENT_QUOTES) ?>', this)"
                                                   style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);border:0;">
                                            <div class="toggle-track" style="width:36px;height:18px;border-radius:9px;background:<?= $isActive ? '#059669' : '#e2e8f0' ?>;position:relative;transition:background 0.2s;cursor:pointer;">
                                                <div class="toggle-thumb" style="position:absolute;top:2px;left:<?= $isActive ? '19px' : '2px' ?>;width:14px;height:14px;border-radius:50%;background:#fff;border:1px solid <?= $isActive ? '#059669' : '#cbd5e1' ?>;transition:left 0.2s;"></div>
                                            </div>
                                        </label>
                                    </td>
                                    <td class="hv-col-actions">
                                        <div class="hv-action-group">
                                            <button type="button" onclick='editMajor(<?= json_encode($major) ?>)' class="hv-action-icon hv-action-edit" title="Chỉnh sửa ngành">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <button type="button" onclick="deleteSingle('<?= htmlspecialchars($major['ma_nganh'], ENT_QUOTES) ?>')" class="hv-action-icon hv-action-delete" title="Xóa ngành">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
</div>

<!-- Form xóa đơn lẻ -->
<form id="single-delete-form" action="<?= url('/admin/master-data/majors/delete') ?>" method="POST" class="hidden">
    <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
    <input type="hidden" name="ma" id="single-delete-id">
</form>

<!-- Modal Thêm/Sửa Ngành đào tạo - Chuẩn Hành chính -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg w-full max-w-3xl shadow-xl border border-gray-200 flex flex-col max-h-[92vh] overflow-hidden animate-in fade-in zoom-in-95 duration-150">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <h3 id="modal-title" class="text-base font-medium text-gray-900">Thêm Ngành đào tạo mới</h3>
                    <p class="text-xs text-gray-500">Cấu hình mã ngành, chỉ tiêu và ngưỡng chất lượng đầu vào</p>
                </div>
            </div>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>

        <!-- Modal Body (Scrollable) -->
        <div class="p-6 overflow-y-auto space-y-6 flex-grow text-sm text-gray-900">
            <form action="<?= url('/admin/master-data/majors') ?>" method="POST" id="major-form">
                <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
                <input type="hidden" name="action" id="form-action" value="create">
                <input type="hidden" name="old_ma" id="old_ma">

                <div class="space-y-6">
                    <!-- Nhóm 1: Thông tin cơ bản -->
                    <div>
                        <div class="text-xs font-medium text-gray-900 uppercase tracking-wider mb-3 pb-1 border-b border-gray-200 flex items-center gap-2">
                            <span class="w-5 h-5 rounded bg-gray-100 text-gray-700 flex items-center justify-center text-xs">1</span>
                            <span>Thông tin cơ bản</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="ma_nganh" class="block text-xs font-medium text-gray-700 mb-1">Mã ngành <span class="text-rose-500">*</span></label>
                                <input type="text" name="ma_nganh" id="ma_nganh" required
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md font-mono text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition" placeholder="VD: 7480201">
                            </div>
                            <div>
                                <label for="ten_nganh" class="block text-xs font-medium text-gray-700 mb-1">Tên ngành đào tạo <span class="text-rose-500">*</span></label>
                                <input type="text" name="ten_nganh" id="ten_nganh" required
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition" placeholder="VD: Công nghệ thông tin">
                            </div>
                            <div>
                                <label for="chi_tieu" class="block text-xs font-medium text-gray-700 mb-1">Chỉ tiêu tuyển sinh</label>
                                <input type="number" name="chi_tieu" id="chi_tieu"
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition" placeholder="VD: 150">
                            </div>
                            <div>
                                <label for="diem_nam_truoc" class="block text-xs font-medium text-gray-700 mb-1">Điểm chuẩn năm trước (tham khảo)</label>
                                <input type="number" step="0.001" name="diem_nam_truoc" id="diem_nam_truoc"
                                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition" placeholder="VD: 21.5">
                            </div>
                        </div>
                    </div>

                    <!-- Nhóm 2: Ngưỡng đảm bảo chất lượng đầu vào -->
                    <div>
                        <div class="text-xs font-medium text-gray-900 uppercase tracking-wider mb-3 pb-1 border-b border-gray-200 flex items-center gap-2">
                            <span class="w-5 h-5 rounded bg-gray-100 text-gray-700 flex items-center justify-center text-xs">2</span>
                            <span>Ngưỡng đảm bảo chất lượng đầu vào (Quy chế Bộ GD&ĐT)</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-gray-50/60 rounded-md border border-gray-200">
                            <div>
                                <label for="nhom_nganh" class="block text-xs font-medium text-gray-700 mb-1">Nhóm ngành đặc thù</label>
                                <select name="nhom_nganh" id="nhom_nganh"
                                        class="w-full px-2.5 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                                    <option value="Khac">Khác (Không ngưỡng đặc thù)</option>
                                    <option value="SuPham">Sư phạm</option>
                                    <option value="SuPhamDacThu">SP Đặc thù (GDTC, Âm nhạc, Mỹ thuật)</option>
                                    <option value="DieuDuong">Sức khỏe / Điều dưỡng</option>
                                </select>
                            </div>
                            <div>
                                <label for="nguong_hoc_luc" class="block text-xs font-medium text-gray-700 mb-1">KQ Học tập Lớp 12</label>
                                <select name="nguong_hoc_luc" id="nguong_hoc_luc"
                                        class="w-full px-2.5 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                                    <option value="">-- Không yêu cầu --</option>
                                    <option value="Tot">≥ Tốt</option>
                                    <option value="Kha">≥ Khá</option>
                                    <option value="Dat">≥ Đạt</option>
                                </select>
                            </div>
                            <div>
                                <label for="nguong_diem_thpt" class="block text-xs font-medium text-gray-700 mb-1">Ngưỡng điểm THPT</label>
                                <input type="number" step="any" min="0" max="30" name="nguong_diem_thpt" id="nguong_diem_thpt" placeholder="VD: 19"
                                       class="w-full px-2.5 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            </div>
                            <div>
                                <label for="nguong_diem_hocba" class="block text-xs font-medium text-gray-700 mb-1">Ngưỡng điểm Học bạ</label>
                                <input type="number" step="any" min="0" max="30" name="nguong_diem_hocba" id="nguong_diem_hocba" placeholder="VD: 20"
                                       class="w-full px-2.5 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            </div>
                        </div>
                    </div>

                    <!-- Nhóm 3: Xét tuyển đặc thù -->
                    <div>
                        <div class="text-xs font-medium text-gray-900 uppercase tracking-wider mb-3 pb-1 border-b border-gray-200 flex items-center gap-2">
                            <span class="w-5 h-5 rounded bg-gray-100 text-gray-700 flex items-center justify-center text-xs">3</span>
                            <span>Phương thức xét tuyển đặc thù mở rộng</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="flex items-start gap-2.5 p-3 rounded-md border border-gray-200 bg-gray-50/50 hover:bg-gray-100/60 cursor-pointer transition">
                                <input type="checkbox" name="co_xet_chung_chi" id="co_xet_chung_chi" value="1" class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                                <div>
                                    <span class="text-xs font-medium text-gray-900 block leading-tight">Xét chứng chỉ Ngoại ngữ</span>
                                    <span class="text-[11px] text-gray-500 block mt-0.5">Áp dụng phương thức TS03</span>
                                </div>
                            </label>

                            <label class="flex items-start gap-2.5 p-3 rounded-md border border-gray-200 bg-gray-50/50 hover:bg-gray-100/60 cursor-pointer transition">
                                <input type="checkbox" name="co_diem_nangkhieu_thpt" id="co_diem_nangkhieu_thpt" value="1" class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                                <div>
                                    <span class="text-xs font-medium text-gray-900 block leading-tight">Xét THPT + Năng khiếu</span>
                                    <span class="text-[11px] text-gray-500 block mt-0.5">Áp dụng phương thức TS04</span>
                                </div>
                            </label>
                            
                            <label class="flex items-start gap-2.5 p-3 rounded-md border border-gray-200 bg-gray-50/50 hover:bg-gray-100/60 cursor-pointer transition">
                                <input type="checkbox" name="co_diem_nangkhieu_hochba" id="co_diem_nangkhieu_hochba" value="1" class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                                <div>
                                    <span class="text-xs font-medium text-gray-900 block leading-tight">Xét Học bạ + Năng khiếu</span>
                                    <span class="text-[11px] text-gray-500 block mt-0.5">Áp dụng phương thức TS05</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Nhóm 4: Tổ hợp xét tuyển áp dụng -->
                    <div>
                        <div class="text-xs font-medium text-gray-900 uppercase tracking-wider mb-2 pb-1 border-b border-gray-200 flex items-center gap-2">
                            <span class="w-5 h-5 rounded bg-gray-100 text-gray-700 flex items-center justify-center text-xs">4</span>
                            <span>Tổ hợp môn xét tuyển cho ngành này</span>
                        </div>
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2 max-h-36 overflow-y-auto p-3 border border-gray-200 rounded-md bg-gray-50/30">
                            <?php foreach ($combinations as $c): ?>
                                <label class="flex items-center gap-1.5 p-2 bg-white rounded border border-gray-200 hover:border-blue-600 cursor-pointer transition">
                                    <input type="checkbox" name="combinations[]" value="<?= $c['ma_to_hop'] ?>" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-3.5 h-3.5">
                                    <span class="font-mono text-xs font-medium text-gray-800"><?= $c['ma_to_hop'] ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Nhóm 5: Khu vực địa bàn tuyển sinh -->
                    <div>
                        <div class="text-xs font-medium text-gray-900 uppercase tracking-wider mb-2 pb-1 border-b border-gray-200 flex items-center gap-2">
                            <span class="w-5 h-5 rounded bg-gray-100 text-gray-700 flex items-center justify-center text-xs">5</span>
                            <span>Giới hạn địa bàn tuyển sinh theo Tỉnh/Thành phố</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2 max-h-40 overflow-y-auto p-3 border border-gray-200 rounded-md bg-gray-50/30">
                            <?php foreach ($provinces as $p): ?>
                                <label class="flex items-center gap-1.5 p-1.5 bg-white rounded border border-gray-200 hover:border-blue-600 cursor-pointer transition">
                                    <input type="checkbox" name="provinces[]" value="<?= $p['ma_tinh'] ?>" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-3.5 h-3.5">
                                    <span class="text-xs text-gray-700 line-clamp-1"><?= $p['ten_tinh'] ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <p class="text-[11px] text-gray-500 mt-1.5 italic">* Bỏ chọn tất cả để áp dụng tuyển sinh trên toàn quốc.</p>
                    </div>

                    <!-- Ghi chú -->
                    <div>
                        <label for="ghi_chu" class="block text-xs font-medium text-gray-700 mb-1">Ghi chú bổ sung</label>
                        <textarea name="ghi_chu" id="ghi_chu" rows="2"
                                  class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition"
                                  placeholder="Thông tin quy định đặc biệt (nếu có)..."></textarea>
                    </div>
                </div>
            </form>
        </div>

        <!-- Modal Footer -->
        <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-200 flex items-center justify-end gap-3 flex-shrink-0">
            <button type="button" onclick="closeModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                Hủy bỏ
            </button>
            <button type="submit" form="major-form" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                Lưu dữ liệu
            </button>
        </div>
    </div>
</div>

<!-- Modal Nhập Ngành từ Excel -->
<div id="import-modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg w-full max-w-md shadow-xl border border-gray-200 overflow-hidden flex flex-col">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-file-excel text-emerald-600"></i>
                <h3 class="text-base font-medium text-gray-900">Nhập danh mục từ Excel</h3>
            </div>
            <button type="button" onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form action="<?= url('/admin/master-data/majors/actions') ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" value="import">

            <p class="text-xs text-gray-600 leading-relaxed">
                Tải lên tệp bảng tính chứa danh mục ngành đào tạo (.xlsx, .xls). Vui lòng sử dụng đúng định dạng mẫu.
            </p>
            <div class="text-left">
                <a href="<?= url('/admin/master-data/majors/template') ?>" class="text-blue-700 hover:underline text-xs font-medium inline-flex items-center gap-1">
                    <i class="fas fa-download text-[11px]"></i>
                    <span>Tải tệp tin Excel mẫu chuẩn (.xls)</span>
                </a>
            </div>

            <div class="border-2 border-dashed border-gray-300 rounded-md p-6 text-center hover:bg-gray-50 transition relative">
                <input type="file" name="file" required accept=".xlsx, .xls, .csv" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 block"></i>
                <p class="text-xs font-medium text-gray-700">Kéo thả tệp tin hoặc nhấp vào đây để chọn</p>
                <p class="text-[11px] text-gray-400 mt-1">Hỗ trợ tệp .xlsx, .xls, .csv</p>
            </div>

            <div class="pt-3 border-t border-gray-200 flex justify-end gap-2.5">
                <button type="button" onclick="closeImportModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium rounded-md">Hủy</button>
                <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-md shadow-sm">Bắt đầu nhập dữ liệu</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modal').classList.remove('hidden');
        document.getElementById('modal').classList.add('flex');
        document.getElementById('modal-title').innerText = 'Thêm Ngành đào tạo mới';
        document.getElementById('form-action').value = 'create';
        document.getElementById('old_ma').value = '';
        document.getElementById('ma_nganh').value = '';
        document.getElementById('ten_nganh').value = '';
        document.getElementById('chi_tieu').value = '';
        document.getElementById('diem_nam_truoc').value = '';
        document.getElementById('ghi_chu').value = '';
        document.getElementById('nhom_nganh').value = 'Khac';
        document.getElementById('nguong_hoc_luc').value = '';
        document.getElementById('nguong_diem_thpt').value = '';
        document.getElementById('nguong_diem_hocba').value = '';
        document.getElementById('co_xet_chung_chi').checked = false;
        document.getElementById('co_diem_nangkhieu_thpt').checked = false;
        document.getElementById('co_diem_nangkhieu_hochba').checked = false;

        document.querySelectorAll('input[name="combinations[]"]').forEach(cb => cb.checked = false);
        document.querySelectorAll('input[name="provinces[]"]').forEach(cb => cb.checked = false);
    }

    function closeModal() {
        document.getElementById('modal').classList.add('hidden');
        document.getElementById('modal').classList.remove('flex');
    }

    function editMajor(m) {
        openModal();
        document.getElementById('modal-title').innerText = 'Cập nhật Ngành đào tạo';
        document.getElementById('form-action').value = 'update';
        document.getElementById('old_ma').value = m.ma_nganh;
        document.getElementById('ma_nganh').value = m.ma_nganh;
        document.getElementById('ten_nganh').value = m.ten_nganh;
        document.getElementById('chi_tieu').value = m.chi_tieu || '';
        document.getElementById('diem_nam_truoc').value = m.diem_nam_truoc || '';
        document.getElementById('ghi_chu').value = m.ghi_chu || '';
        document.getElementById('nhom_nganh').value = m.nhom_nganh || 'Khac';
        document.getElementById('nguong_hoc_luc').value = m.nguong_hoc_luc || '';
        document.getElementById('nguong_diem_thpt').value = m.nguong_diem_thpt || '';
        document.getElementById('nguong_diem_hocba').value = m.nguong_diem_hocba || '';
        
        document.getElementById('co_xet_chung_chi').checked = m.co_xet_chung_chi ? true : false;
        document.getElementById('co_diem_nangkhieu_thpt').checked = m.co_diem_nangkhieu_thpt ? true : false;
        document.getElementById('co_diem_nangkhieu_hochba').checked = m.co_diem_nangkhieu_hochba ? true : false;

        document.querySelectorAll('input[name="combinations[]"]').forEach(cb => {
            cb.checked = m.combination_ids && m.combination_ids.includes(cb.value);
        });

        document.querySelectorAll('input[name="provinces[]"]').forEach(cb => {
            cb.checked = false;
            if (m.khu_vuc_tuyen_sinh) {
                const allowed = m.khu_vuc_tuyen_sinh.split(',');
                if (allowed.includes(cb.value)) cb.checked = true;
            }
        });
    }

    function openImportModal() {
        document.getElementById('import-modal').classList.remove('hidden');
        document.getElementById('import-modal').classList.add('flex');
    }

    function closeImportModal() {
        document.getElementById('import-modal').classList.add('hidden');
        document.getElementById('import-modal').classList.remove('flex');
    }

    function deleteSingle(ma) {
        if (confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa ngành học này? Hành động này không thể hoàn tác.')) {
            document.getElementById('single-delete-id').value = ma;
            document.getElementById('single-delete-form').submit();
        }
    }

    async function toggleMajorActive(ma, checkbox) {
        const formData = new FormData();
        formData.append('ma_nganh', ma);
        formData.append('csrf_token', '<?= (string) $this->csrfToken() ?>');

        const label = checkbox.closest('label');
        const track = label ? label.querySelector('.toggle-track') : null;
        const thumb = label ? label.querySelector('.toggle-thumb') : null;

        try {
            const response = await fetch('<?= url('/admin/master-data/majors/toggle-active') ?>', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.status) {
                const isActive = result.kich_hoat;
                checkbox.checked = isActive;
                const td = checkbox.closest('td[data-col-key="trang_thai"]');
                if (td) {
                    td.dataset.filterValue = isActive ? '1' : '0';
                    td.dataset.sortValue = isActive ? '1' : '0';
                }
                if (track) {
                    track.style.background = isActive ? '#059669' : '#e2e8f0';
                }
                if (thumb) {
                    thumb.style.left = isActive ? '19px' : '2px';
                    thumb.style.borderColor = isActive ? '#059669' : '#cbd5e1';
                }
                if (typeof showToast === 'function') {
                    showToast(result.message, 'success');
                }
            } else {
                alert(result.message || 'Có lỗi xảy ra');
                checkbox.checked = !checkbox.checked;
                const reverted = checkbox.checked;
                if (track) track.style.background = reverted ? '#059669' : '#e2e8f0';
                if (thumb) {
                    thumb.style.left = reverted ? '19px' : '2px';
                    thumb.style.borderColor = reverted ? '#059669' : '#cbd5e1';
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Lỗi kết nối máy chủ');
            checkbox.checked = !checkbox.checked;
            const reverted = checkbox.checked;
            if (track) track.style.background = reverted ? '#059669' : '#e2e8f0';
            if (thumb) {
                thumb.style.left = reverted ? '19px' : '2px';
                thumb.style.borderColor = reverted ? '#059669' : '#cbd5e1';
            }
        }
    }
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php';
?>
