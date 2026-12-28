<?php $title = 'Quản lý Môn học - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Quản lý danh mục</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Môn học</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Danh mục Môn học</h1>
                <p class="text-sm text-gray-500 mt-0.5">Quản lý danh mục các môn văn hóa, môn năng khiếu và trường dữ liệu điểm số tương ứng.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                <a href="<?= url('/admin/master-data/subjects/export') ?>?csrf_token=<?= (string) $this->csrfToken() ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-file-excel text-xs"></i>
                    <span>Xuất Excel</span>
                </a>
                <button type="button" onclick="openImportModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-file-import text-xs"></i>
                    <span>Nhập Excel</span>
                </button>
                <button type="button" onclick="openModal()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Thêm môn mới</span>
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
        <form action="<?= url('/admin/master-data/subjects') ?>" method="POST" id="bulk-delete-form">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" value="bulk_delete">

            <!-- Bulk actions toolbar -->
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex justify-between items-center hidden" id="bulk-actions">
                <span class="text-xs font-medium text-gray-700">Đã chọn <strong id="selected-count" class="font-medium text-gray-900">0</strong> môn học</span>
                <button type="submit" onclick="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa các môn học đã chọn?')" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-medium rounded transition">
                    <i class="fas fa-trash-alt text-[11px]"></i>
                    <span>Xóa các mục đã chọn</span>
                </button>
            </div>

            <div class="overflow-x-auto hv-grid-scroll">
                <table class="hv-grid-table" data-grid-key="subjects" data-grid-mode="client">
                    <thead>
                        <tr class="hv-grid-head-titles">
                            <th class="hv-col-ctrl" data-col-locked="true">
                                <button type="button" class="hv-refresh-btn" title="Làm mới"><i class="fas fa-sync-alt"></i></button>
                            </th>
                            <th class="hv-col-tt" data-col-locked="true">TT</th>
                            <th data-col-key="ma_mon" data-col-label="Mã môn" data-sort-key="ma_mon">
                                <button type="button" class="hv-sort-btn"><span>Mã môn</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="ten_mon" data-col-label="Tên môn học" data-sort-key="ten_mon">
                                <button type="button" class="hv-sort-btn"><span>Tên môn học</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="loai_mon" data-col-label="Phân loại môn" data-sort-key="loai_mon">
                                <button type="button" class="hv-sort-btn"><span>Phân loại môn</span><i class="fas fa-sort hv-sort-icon"></i></button>
                            </th>
                            <th data-col-key="cot_diem" data-col-label="Trường dữ liệu DB" data-sort-key="cot_diem">
                                <button type="button" class="hv-sort-btn"><span>Trường dữ liệu DB</span><i class="fas fa-sort hv-sort-icon"></i></button>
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
                            <th data-col-key="ma_mon">
                                <div class="hv-filter-input-wrap">
                                    <input type="text" class="hv-filter-input" data-filter-key="ma_mon" placeholder="Mã môn">
                                    <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                                </div>
                            </th>
                            <th data-col-key="ten_mon">
                                <div class="hv-filter-input-wrap">
                                    <input type="text" class="hv-filter-input" data-filter-key="ten_mon" placeholder="Tên môn học">
                                    <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                                </div>
                            </th>
                            <th data-col-key="loai_mon">
                                <select class="hv-filter-select" data-filter-key="loai_mon">
                                    <option value="">Tất cả loại</option>
                                    <option value="van_hoa">Văn hóa</option>
                                    <option value="nang_khieu">Năng khiếu</option>
                                </select>
                            </th>
                            <th data-col-key="cot_diem">
                                <div class="hv-filter-input-wrap">
                                    <input type="text" class="hv-filter-input" data-filter-key="cot_diem" placeholder="Trường dữ liệu DB">
                                    <button type="button" class="hv-filter-icon-btn" title="Lọc"><i class="fas fa-filter"></i></button>
                                </div>
                            </th>
                            <?php include __DIR__ . '/partials/grid_column_config.php'; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($subjects)): ?>
                            <tr class="hv-empty-row">
                                <td data-hv-empty-cell colspan="7">
                                    Chưa có môn học nào trong danh mục.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($subjects as $idx => $sub): ?>
                                <tr>
                                    <td class="hv-col-ctrl">
                                        <input type="checkbox" name="ids[]" value="<?= (int)$sub['id'] ?>" class="hv-row-checkbox">
                                    </td>
                                    <td class="hv-col-tt hv-cell-tt">
                                        <?= (($currentPage ?? 1) - 1) * 15 + $idx + 1 ?>
                                    </td>
                                    <td data-col-key="ma_mon" data-sort-value="<?= htmlspecialchars($sub['ma_mon']) ?>" data-filter-value="<?= htmlspecialchars($sub['ma_mon']) ?>">
                                        <?= htmlspecialchars($sub['ma_mon']) ?>
                                    </td>
                                    <td data-col-key="ten_mon" data-sort-value="<?= htmlspecialchars($sub['ten_mon']) ?>" data-filter-value="<?= htmlspecialchars($sub['ten_mon']) ?>">
                                        <?= htmlspecialchars($sub['ten_mon']) ?>
                                    </td>
                                    <td data-col-key="loai_mon" data-filter-value="<?= htmlspecialchars($sub['loai_mon']) ?>" data-sort-value="<?= $sub['loai_mon'] === 'nang_khieu' ? 'Năng khiếu' : 'Văn hóa' ?>">
                                        <?php if ($sub['loai_mon'] === 'nang_khieu'): ?>
                                            <span class="hv-grid-badge hv-grid-badge-warning">Năng khiếu</span>
                                        <?php else: ?>
                                            <span class="hv-grid-badge">Văn hóa</span>
                                        <?php endif; ?>
                                    </td>
                                    <td data-col-key="cot_diem" data-sort-value="<?= htmlspecialchars((string)($sub['cot_diem'] ?? '')) ?>" data-filter-value="<?= htmlspecialchars((string)($sub['cot_diem'] ?? '')) ?>">
                                        <?= $sub['cot_diem'] ? htmlspecialchars($sub['cot_diem']) : '--' ?>
                                    </td>
                                    <td class="hv-col-actions">
                                        <div class="hv-action-group">
                                            <button type="button" onclick='editSubject(<?= json_encode($sub) ?>)' class="hv-action-icon hv-action-edit" title="Chỉnh sửa môn">
                                                <i class="fas fa-pen"></i>
                                            </button>
                                            <button type="button" onclick="deleteSingle(<?= (int)$sub['id'] ?>)" class="hv-action-icon hv-action-delete" title="Xóa môn">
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

        <!-- Pagination UI -->
        <?php if (($totalPages ?? 1) > 1): ?>
            <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="text-xs text-gray-600">
                    Hiển thị <strong class="font-medium text-gray-900"><?= count($subjects) ?></strong> / <strong class="font-medium text-gray-900"><?= $totalRecords ?></strong> môn học
                </div>

                <nav class="inline-flex items-center gap-1">
                    <?php if ($currentPage > 1): ?>
                        <a href="?page=<?= $currentPage - 1 ?>" class="px-2.5 py-1 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">
                            Trước
                        </a>
                    <?php endif; ?>

                    <?php
                    $start = max(1, $currentPage - 2);
                    $end = min($totalPages, $currentPage + 2);
                    for ($i = $start; $i <= $end; $i++): ?>
                        <a href="?page=<?= $i ?>" class="px-2.5 py-1 text-xs font-medium rounded transition <?= $i === $currentPage ? 'bg-blue-700 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="?page=<?= $currentPage + 1 ?>" class="px-2.5 py-1 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">
                            Sau
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Form xóa đơn lẻ -->
<form id="single-delete-form" action="<?= url('/admin/master-data/subjects') ?>" method="POST" class="hidden">
    <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="single-delete-id">
</form>

<!-- Modal Thêm/Sửa Môn học - Chuẩn Hành chính -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg w-full max-w-lg shadow-xl border border-gray-200 overflow-hidden flex flex-col">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fas fa-book"></i>
                </div>
                <div>
                    <h3 id="modal-title" class="text-base font-medium text-gray-900">Thêm Môn học mới</h3>
                    <p class="text-xs text-gray-500">Khai báo mã môn, tên môn và cột ánh xạ dữ liệu</p>
                </div>
            </div>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="<?= url('/admin/master-data/subjects') ?>" method="POST" class="p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" id="form-action" value="create">
            <input type="hidden" name="id" id="subject-id">

            <div>
                <label for="ma_mon" class="block text-xs font-medium text-gray-700 mb-1">
                    Mã môn <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="ma_mon" id="ma_mon" required placeholder="VD: TOAN, VAN, ANH, NK_HAT"
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md font-mono text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition uppercase">
            </div>

            <div>
                <label for="ten_mon" class="block text-xs font-medium text-gray-700 mb-1">
                    Tên môn học <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="ten_mon" id="ten_mon" required placeholder="VD: Toán học, Hát - Nhạc cụ"
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="loai_mon" class="block text-xs font-medium text-gray-700 mb-1">
                        Loại môn học <span class="text-rose-500">*</span>
                    </label>
                    <select name="loai_mon" id="loai_mon" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                        <option value="van_hoa">Văn hóa</option>
                        <option value="nang_khieu">Năng khiếu</option>
                    </select>
                </div>
                <div>
                    <label for="cot_diem" class="block text-xs font-medium text-gray-700 mb-1">
                        Cột điểm DB (ánh xạ)
                    </label>
                    <input type="text" name="cot_diem" id="cot_diem" placeholder="vd: toan, van, su..."
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md font-mono text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    Lưu môn học
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Nhập từ Excel (CSV) -->
<div id="import-modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg w-full max-w-md shadow-xl border border-gray-200 overflow-hidden flex flex-col">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-file-excel text-emerald-600"></i>
                <h3 class="text-base font-medium text-gray-900">Nhập môn học từ Excel/CSV</h3>
            </div>
            <button type="button" onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form action="<?= url('/admin/master-data/subjects') ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" value="import">

            <p class="text-xs text-gray-600 leading-relaxed">
                Vui lòng tải lên tệp tin CSV (mã hóa UTF-8) theo mẫu danh mục môn học.
            </p>
            <div class="text-left">
                <a href="<?= url('/admin/master-data/subjects/template') ?>" class="text-blue-700 hover:underline text-xs font-medium inline-flex items-center gap-1">
                    <i class="fas fa-download text-[11px]"></i>
                    <span>Tải tệp tin mẫu chuẩn (.csv)</span>
                </a>
            </div>

            <div class="border-2 border-dashed border-gray-300 rounded-md p-6 text-center hover:bg-gray-50 transition relative">
                <input type="file" name="file" required accept=".csv" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 block"></i>
                <p class="text-xs font-medium text-gray-700">Kéo thả tệp tin hoặc nhấp vào để chọn</p>
                <p class="text-[11px] text-gray-400 mt-1">Định dạng file .csv</p>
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
        document.getElementById('modal-title').innerText = 'Thêm Môn học mới';
        document.getElementById('form-action').value = 'create';
        document.getElementById('subject-id').value = '';
        document.getElementById('ma_mon').value = '';
        document.getElementById('ten_mon').value = '';
        document.getElementById('loai_mon').value = 'van_hoa';
        document.getElementById('cot_diem').value = '';
    }

    function closeModal() {
        document.getElementById('modal').classList.add('hidden');
        document.getElementById('modal').classList.remove('flex');
    }

    function editSubject(s) {
        openModal();
        document.getElementById('modal-title').innerText = 'Cập nhật Môn học';
        document.getElementById('form-action').value = 'update';
        document.getElementById('subject-id').value = s.id;
        document.getElementById('ma_mon').value = s.ma_mon || '';
        document.getElementById('ten_mon').value = s.ten_mon || '';
        document.getElementById('loai_mon').value = s.loai_mon || 'van_hoa';
        document.getElementById('cot_diem').value = s.cot_diem || '';
    }

    function openImportModal() {
        document.getElementById('import-modal').classList.remove('hidden');
        document.getElementById('import-modal').classList.add('flex');
    }
    function closeImportModal() {
        document.getElementById('import-modal').classList.add('hidden');
        document.getElementById('import-modal').classList.remove('flex');
    }

    function deleteSingle(id) {
        if (confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa môn học này?')) {
            document.getElementById('single-delete-id').value = id;
            document.getElementById('single-delete-form').submit();
        }
    }
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
