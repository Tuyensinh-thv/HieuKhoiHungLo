<?php $title = 'Quản lý Vùng Tuyển sinh - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Cấu hình tuyển sinh</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Cấu hình Vùng</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Cấu hình Vùng Tuyển sinh</h1>
                <p class="text-sm text-gray-500 mt-0.5">Thiết lập giới hạn hộ khẩu thường trú theo tỉnh/thành phố đối với các nhóm ngành đặc thù (VD: Nhóm ngành Sư phạm).</p>
            </div>
            <button onclick="openModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-plus text-xs"></i>
                <span>Thêm cấu hình mới</span>
            </button>
        </div>
    </div>

    <!-- Alert / Lưu ý nghiệp vụ chuẩn hành chính -->
    <div class="mb-5 p-4 bg-blue-50 border border-blue-200 rounded-md text-sm text-blue-900 flex items-start gap-3">
        <div class="text-blue-600 mt-0.5">
            <i class="fas fa-info-circle text-base"></i>
        </div>
        <div class="text-xs leading-relaxed text-blue-900">
            <span class="font-medium">Nguyên tắc áp dụng vùng:</span> Hệ thống sẽ tự động kiểm tra hộ khẩu thường trú của thí sinh. Nếu đăng ký vào các ngành có mã bắt đầu bằng <strong class="font-medium text-blue-950">Mã tiền tố (Prefix)</strong>, thí sinh bắt buộc phải có nơi thường trú thuộc <strong class="font-medium text-blue-950">Tỉnh/Thành phố</strong> tương ứng được quy định trong bảng dưới đây.
        </div>
    </div>

    <?php
    $zoneProvinceOptions = [];
    foreach (($zones ?? []) as $zItem) {
        $pLabel = $zItem['ten_tinh'] ?? $zItem['ma_tinh'] ?? '';
        if ($pLabel !== '') {
            $zoneProvinceOptions[$pLabel] = $pLabel;
        }
    }
    ksort($zoneProvinceOptions);
    ?>
    <!-- Data Table Container -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden hv-grid-wrapper">
        <div class="overflow-x-auto hv-grid-scroll">
            <table class="hv-grid-table" data-grid-key="zones" data-grid-mode="client">
                <thead>
                    <tr class="hv-grid-head-titles">
                        <th class="hv-col-ctrl" data-col-locked="true">
                            <button type="button" class="hv-refresh-btn" title="Làm mới"><i class="fas fa-sync-alt"></i></button>
                        </th>
                        <th class="hv-col-tt" data-col-locked="true">TT</th>
                        <th data-col-key="ma_nganh_prefix" data-col-label="Mã tiền tố ngành (Prefix)" data-sort-key="ma_nganh_prefix">
                            <button type="button" class="hv-sort-btn"><span>Mã tiền tố ngành (Prefix)</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th data-col-key="ten_tinh" data-col-label="Tỉnh / Thành phố được phép đăng ký" data-sort-key="ten_tinh">
                            <button type="button" class="hv-sort-btn"><span>Tỉnh / Thành phố được phép đăng ký</span><i class="fas fa-sort hv-sort-icon"></i></button>
                        </th>
                        <th class="hv-col-actions" data-col-locked="true">Chức năng</th>
                    </tr>
                    <tr class="hv-grid-head-filters">
                        <th class="hv-col-ctrl">
                            <button type="button" class="hv-clear-filters" title="Xóa bộ lọc"><i class="fas fa-th-large"></i></button>
                        </th>
                        <th class="hv-col-tt">#</th>
                        <th data-col-key="ma_nganh_prefix">
                            <div class="hv-filter-input-wrap">
                                <input type="text" class="hv-filter-input" data-filter-key="ma_nganh_prefix" placeholder="Mã tiền tố ngành">
                                <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                            </div>
                        </th>
                        <th data-col-key="ten_tinh">
                            <select class="hv-filter-select" data-filter-key="ten_tinh">
                                <option value="">Tất cả Tỉnh / Thành phố</option>
                                <?php foreach ($zoneProvinceOptions as $pLabel): ?>
                                    <option value="<?= htmlspecialchars($pLabel) ?>"><?= htmlspecialchars($pLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </th>
                        <?php include __DIR__ . '/partials/grid_column_config.php'; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($zones)): ?>
                        <tr class="hv-empty-row">
                            <td data-hv-empty-cell colspan="5">
                                Chưa có quy định giới hạn vùng tuyển sinh nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($zones as $idx => $zone): ?>
                            <?php $zoneProvince = $zone['ten_tinh'] ?? $zone['ma_tinh']; ?>
                            <tr>
                                <td class="hv-col-ctrl text-center text-gray-400">—</td>
                                <td class="hv-col-tt hv-cell-tt"><?= $idx + 1 ?></td>
                                <td data-col-key="ma_nganh_prefix" data-sort-value="<?= htmlspecialchars($zone['ma_nganh_prefix']) ?>" data-filter-value="<?= htmlspecialchars($zone['ma_nganh_prefix'] . '*') ?>">
                                    <span class="hv-grid-badge"><?= htmlspecialchars($zone['ma_nganh_prefix']) ?>*</span>
                                    <?php if (in_array($zone['ma_nganh_prefix'], ['7140', '1402'], true)): ?>
                                        <span class="text-xs text-gray-500 ml-2">(Nhóm ngành Sư phạm / Đào tạo giáo viên)</span>
                                    <?php endif; ?>
                                </td>
                                <td data-col-key="ten_tinh" data-sort-value="<?= htmlspecialchars($zoneProvince) ?>" data-filter-value="<?= htmlspecialchars($zoneProvince) ?>">
                                    <?= htmlspecialchars($zoneProvince) ?>
                                </td>
                                <td class="hv-col-actions">
                                    <div class="hv-action-group">
                                        <form action="<?= url('/admin/master-data/zones/delete') ?>" method="POST" onsubmit="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa quy định vùng này?')" class="inline-block">
                                            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
                                            <input type="hidden" name="id" value="<?= $zone['id'] ?>">
                                            <button type="submit" class="hv-action-icon hv-action-delete" title="Xóa quy định">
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

<!-- Modal Thêm Cấu hình Vùng - Chuẩn Hành chính Nhà Nước -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-[100]">
    <div class="bg-white rounded-lg w-full max-w-md shadow-xl border border-gray-200 overflow-hidden flex flex-col max-h-[92vh] animate-in fade-in zoom-in-95 duration-150">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <h3 class="text-base font-medium text-gray-900">Thêm cấu hình vùng</h3>
                    <p class="text-xs text-gray-500">Giới hạn hộ khẩu cho nhóm ngành xét tuyển</p>
                </div>
            </div>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="<?= url('/admin/master-data/zones/save') ?>" method="POST" class="flex flex-col flex-grow overflow-hidden">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            
            <div class="p-6 overflow-y-auto space-y-4 text-sm text-gray-900 flex-grow">
                <div>
                    <label for="ma_nganh_prefix" class="block text-sm font-medium text-gray-900 mb-1">
                        Mã tiền tố ngành (Prefix) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="ma_nganh_prefix" id="ma_nganh_prefix" required value="1402" placeholder="VD: 1402 hoặc 7140" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    <p class="text-xs text-gray-500 mt-1">Nhập 4 ký tự đầu của mã ngành. Ví dụ: <code class="bg-gray-100 px-1 py-0.5 rounded text-gray-700">1402</code> (mã 2027) hoặc <code class="bg-gray-100 px-1 py-0.5 rounded text-gray-700">7140</code> là nhóm ngành Sư phạm.</p>
                </div>
                
                <div>
                    <label for="ma_tinh" class="block text-sm font-medium text-gray-900 mb-1">
                        Tỉnh / Thành phố được phép <span class="text-rose-500">*</span>
                    </label>
                    <select name="ma_tinh" id="ma_tinh" required 
                            class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                        <option value="">-- Chọn Tỉnh / Thành phố --</option>
                        <?php foreach ($provinces as $p): ?>
                            <option value="<?= htmlspecialchars($p['ma_tinh']) ?>">
                                <?= htmlspecialchars($p['ma_tinh'] . ' - ' . $p['ten_tinh']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Chỉ những thí sinh có hộ khẩu tại tỉnh này mới được đăng ký các ngành thuộc tiền tố trên.</p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-200 flex items-center justify-end gap-3 flex-shrink-0">
                <button type="button" onclick="closeModal()" 
                        class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                    Hủy bỏ
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    Lưu cấu hình
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        const modal = document.getElementById('modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeModal() {
        const modal = document.getElementById('modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
