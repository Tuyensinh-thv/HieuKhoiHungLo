<?php $title = 'Quản lý Danh mục Xã / Phường - Admin'; ?>
<?php ob_start(); ?>

<?php
function sortUrl($field, $currentSort, $currentDir, $filters) {
    $dir = 'ASC';
    if ($currentSort === $field) {
        $dir = $currentDir === 'ASC' ? 'DESC' : 'ASC';
    }
    
    $query = $_GET;
    $query['sort'] = $field;
    $query['dir'] = $dir;
    
    return url('/admin/master-data/wards') . '?' . http_build_query($query);
}

function sortIcon($field, $currentSort, $currentDir) {
    if ($currentSort !== $field) {
        return '<i class="fas fa-sort text-gray-400 ml-1"></i>';
    }
    return $currentDir === 'ASC' 
        ? '<i class="fas fa-sort-up text-blue-700 ml-1"></i>' 
        : '<i class="fas fa-sort-down text-blue-700 ml-1"></i>';
}

function pageUrl($page, $filters) {
    $query = $_GET;
    $query['page'] = $page;
    return url('/admin/master-data/wards') . '?' . http_build_query($query);
}
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Quản lý danh mục</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Xã / Phường</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Danh mục Xã / Phường</h1>
                <p class="text-sm text-gray-500 mt-0.5">Danh mục mã đơn vị hành chính cấp xã, phường, thị trấn phục vụ xác định nơi thường trú thí sinh.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                <a href="<?= url('/admin/master-data/wards/export') ?>?csrf_token=<?= (string) $this->csrfToken() ?>&<?= http_build_query($filters) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-file-excel text-xs"></i>
                    <span>Xuất Excel</span>
                </a>
                <button type="button" onclick="openImportModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-file-import text-xs"></i>
                    <span>Nhập Excel</span>
                </button>
                <button type="button" onclick="openModal()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Thêm xã mới</span>
                </button>
            </div>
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

    <!-- Bộ lọc tìm kiếm -->
    <div class="bg-white border border-gray-200 rounded-lg p-4 mb-5 shadow-sm">
        <form method="GET" action="<?= url('/admin/master-data/wards') ?>" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-4">
                <label class="block text-xs font-medium text-gray-700 mb-1">Tỉnh / Thành phố</label>
                <select name="ma_tinh" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    <option value="">-- Tất cả các Tỉnh / TP --</option>
                    <?php foreach ($provinces as $p): ?>
                        <option value="<?= $p['ma_tinh'] ?>" <?= ($filters['ma_tinh'] ?? '') === $p['ma_tinh'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['ma_tinh']) ?> - <?= htmlspecialchars($p['ten_tinh']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="sm:col-span-6">
                <label class="block text-xs font-medium text-gray-700 mb-1">Từ khóa tìm kiếm</label>
                <div class="relative">
                    <input type="text" name="search" value="<?= htmlspecialchars($filters['search'] ?? '') ?>" placeholder="Tìm kiếm theo tên hoặc mã xã/phường..." 
                           class="w-full pl-8 pr-3 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    <div class="absolute left-2.5 top-2.5 text-gray-400">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-filter text-[11px]"></i>
                    <span>Lọc</span>
                </button>
                <a href="<?= url('/admin/master-data/wards') ?>" class="px-3 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-medium rounded-md transition shadow-sm">
                    Đặt lại
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table Container -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <form action="<?= url('/admin/master-data/wards/actions') ?>" method="POST" id="bulk-delete-form">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" value="bulk_delete">
            
            <!-- Bulk actions toolbar -->
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex justify-between items-center hidden" id="bulk-actions">
                <span class="text-xs font-medium text-gray-700">Đã chọn <strong id="selected-count" class="font-medium text-gray-900">0</strong> xã/phường</span>
                <button type="submit" onclick="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa các mục đã chọn?')" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-medium rounded transition">
                    <i class="fas fa-trash-alt text-[11px]"></i>
                    <span>Xóa các mục đã chọn</span>
                </button>
            </div>

            <div class="overflow-x-auto max-h-[calc(100vh-320px)]">
                <table class="w-full text-left border-collapse text-sm text-gray-900">
                    <thead class="sticky top-0 z-10 bg-gray-50">
                        <tr class="border-b border-gray-200 text-xs font-medium text-gray-700">
                            <th class="py-3 px-3.5 w-10 text-center">
                                <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                            </th>
                            <th class="py-3 px-4 w-28">
                                <a href="<?= sortUrl('ma_tinh', $filters['sort'], $filters['dir'], $filters) ?>" class="inline-flex items-center text-gray-700 hover:text-blue-700">
                                    Mã Tỉnh <?= sortIcon('ma_tinh', $filters['sort'], $filters['dir']) ?>
                                </a>
                            </th>
                            <th class="py-3 px-4 w-60">
                                <a href="<?= sortUrl('ten_tinh', $filters['sort'], $filters['dir'], $filters) ?>" class="inline-flex items-center text-gray-700 hover:text-blue-700">
                                    Tên Tỉnh / Thành phố <?= sortIcon('ten_tinh', $filters['sort'], $filters['dir']) ?>
                                </a>
                            </th>
                            <th class="py-3 px-4 w-32">
                                <a href="<?= sortUrl('ma_xa', $filters['sort'], $filters['dir'], $filters) ?>" class="inline-flex items-center text-gray-700 hover:text-blue-700">
                                    Mã Xã <?= sortIcon('ma_xa', $filters['sort'], $filters['dir']) ?>
                                </a>
                            </th>
                            <th class="py-3 px-4">
                                <a href="<?= sortUrl('ten_xa', $filters['sort'], $filters['dir'], $filters) ?>" class="inline-flex items-center text-gray-700 hover:text-blue-700">
                                    Tên Xã / Phường <?= sortIcon('ten_xa', $filters['sort'], $filters['dir']) ?>
                                </a>
                            </th>
                            <th class="py-3 px-4 text-center w-28">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($wards)): ?>
                            <tr>
                                <td colspan="6" class="py-12 px-4 text-center text-gray-500">
                                    <i class="fas fa-map-marker-alt text-3xl text-gray-300 mb-2 block"></i>
                                    <span>Chưa có dữ liệu xã/phường phù hợp.</span>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($wards as $w): ?>
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="py-3 px-3.5 text-center">
                                        <input type="checkbox" name="ids[]" value="<?= $w['ma_xa'] ?>" class="item-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs font-medium text-gray-600">
                                        <?= htmlspecialchars($w['ma_tinh']) ?>
                                    </td>
                                    <td class="py-3 px-4 text-xs text-gray-700 font-normal">
                                        <?= htmlspecialchars($w['ten_tinh'] ?? 'Chưa xác định') ?>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-xs font-medium text-blue-800">
                                        <?= htmlspecialchars($w['ma_xa']) ?>
                                    </td>
                                    <td class="py-3 px-4 font-normal text-gray-900">
                                        <?= htmlspecialchars($w['ten_xa']) ?>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <button type="button" onclick='editWard(<?= json_encode($w) ?>)' class="px-2.5 py-1 text-xs font-medium text-blue-700 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 transition" title="Chỉnh sửa xã/phường">
                                            Sửa
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </form>

        <!-- Pagination UI -->
        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-3.5 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-3">
                <div class="text-xs text-gray-600">
                    Hiển thị <strong class="font-medium text-gray-900"><?= count($wards) ?></strong> / <strong class="font-medium text-gray-900"><?= $totalRecords ?></strong> xã/phường
                </div>

                <nav class="inline-flex items-center gap-1">
                    <?php if ($currentPage > 1): ?>
                        <a href="<?= pageUrl($currentPage - 1, $filters) ?>" class="px-2.5 py-1 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">
                            Trước
                        </a>
                    <?php endif; ?>

                    <?php
                    $start = max(1, $currentPage - 2);
                    $end = min($totalPages, $currentPage + 2);
                    for ($i = $start; $i <= $end; $i++): ?>
                        <a href="<?= pageUrl($i, $filters) ?>" class="px-2.5 py-1 text-xs font-medium rounded transition <?= $i === $currentPage ? 'bg-blue-700 text-white' : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($currentPage < $totalPages): ?>
                        <a href="<?= pageUrl($currentPage + 1, $filters) ?>" class="px-2.5 py-1 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 transition">
                            Sau
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Thêm/Sửa Xã - Chuẩn Hành chính -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg w-full max-w-md shadow-xl border border-gray-200 overflow-hidden flex flex-col">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fas fa-map-pin"></i>
                </div>
                <div>
                    <h3 id="modal-title" class="text-base font-medium text-gray-900">Xã / Phường</h3>
                    <p class="text-xs text-gray-500">Cấu hình mã xã và tên xã theo tỉnh tương ứng</p>
                </div>
            </div>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="<?= url('/admin/master-data/wards') ?>" method="POST" class="p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="old_ma" id="old_ma">
            
            <div>
                <label for="ma_tinh" class="block text-xs font-medium text-gray-700 mb-1">
                    Tỉnh / Thành phố <span class="text-rose-500">*</span>
                </label>
                <select name="ma_tinh" id="ma_tinh" required 
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    <option value="">-- Chọn Tỉnh / Thành phố --</option>
                    <?php foreach ($provinces as $p): ?>
                        <option value="<?= $p['ma_tinh'] ?>"><?= htmlspecialchars($p['ma_tinh']) ?> - <?= htmlspecialchars($p['ten_tinh']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label for="ma_xa" class="block text-xs font-medium text-gray-700 mb-1">
                    Mã Xã / Phường <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="ma_xa" id="ma_xa" required placeholder="Ví dụ: 25255..." 
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md font-mono text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
            </div>
            
            <div>
                <label for="ten_xa" class="block text-xs font-medium text-gray-700 mb-1">
                    Tên Xã / Phường <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="ten_xa" id="ten_xa" required placeholder="Ví dụ: Phường Tiên Cát..." 
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
            </div>
            
            <!-- Modal Footer -->
            <div class="pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    Lưu dữ liệu
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Nhập từ Excel -->
<div id="import-modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg w-full max-w-md shadow-xl border border-gray-200 overflow-hidden flex flex-col">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-file-excel text-emerald-600"></i>
                <h3 class="text-base font-medium text-gray-900">Nhập danh mục Xã/Phường từ Excel</h3>
            </div>
            <button type="button" onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form action="<?= url('/admin/master-data/wards/actions') ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" value="import">
            
            <p class="text-xs text-gray-600 leading-relaxed">
                Tải lên tệp Excel chứa mã xã/phường (Cột A: Mã Xã, Cột B: Tên Xã, Cột C: Mã Tỉnh).
            </p>
            <div class="text-left">
                <a href="<?= url('/admin/master-data/wards/template') ?>" class="text-blue-700 hover:underline text-xs font-medium inline-flex items-center gap-1">
                    <i class="fas fa-download text-[11px]"></i>
                    <span>Tải tệp tin Excel mẫu chuẩn (.xls)</span>
                </a>
            </div>
            
            <div class="border-2 border-dashed border-gray-300 rounded-md p-6 text-center hover:bg-gray-50 transition relative">
                <input type="file" name="file" required accept=".xlsx, .xls, .csv" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 block"></i>
                <p class="text-xs font-medium text-gray-700">Kéo thả tệp tin hoặc nhấp vào để chọn</p>
                <p class="text-[11px] text-gray-400 mt-1">Định dạng .xlsx, .xls, .csv</p>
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
        document.getElementById('modal-title').innerText = "Thêm xã mới";
        document.getElementById('old_ma').value = "";
        document.getElementById('ma_tinh').value = "";
        document.getElementById('ma_xa').value = "";
        document.getElementById('ma_xa').removeAttribute('readonly');
        document.getElementById('ten_xa').value = "";
        
        document.getElementById('modal').classList.remove('hidden');
        document.getElementById('modal').classList.add('flex');
    }

    function editWard(ward) {
        document.getElementById('modal-title').innerText = "Chỉnh sửa xã/phường";
        document.getElementById('old_ma').value = ward.ma_xa;
        document.getElementById('ma_tinh').value = ward.ma_tinh;
        document.getElementById('ma_xa').value = ward.ma_xa;
        document.getElementById('ma_xa').setAttribute('readonly', 'true');
        document.getElementById('ten_xa').value = ward.ten_xa;
        
        document.getElementById('modal').classList.remove('hidden');
        document.getElementById('modal').classList.add('flex');
    }

    function closeModal() {
        document.getElementById('modal').classList.remove('flex');
        document.getElementById('modal').classList.add('hidden');
    }

    function openImportModal() {
        document.getElementById('import-modal').classList.remove('hidden');
        document.getElementById('import-modal').classList.add('flex');
    }

    function closeImportModal() {
        document.getElementById('import-modal').classList.remove('flex');
        document.getElementById('import-modal').classList.add('hidden');
    }

    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');

    function updateBulkActions() {
        const checked = document.querySelectorAll('.item-checkbox:checked');
        if (checked.length > 0) {
            selectedCount.innerText = checked.length;
            bulkActions.classList.remove('hidden');
        } else {
            bulkActions.classList.add('hidden');
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
            });
            updateBulkActions();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
