<?php $title = 'Quản lý Tổ hợp xét tuyển - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Quản lý danh mục</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Tổ hợp xét tuyển</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Danh mục Tổ hợp xét tuyển</h1>
                <p class="text-sm text-gray-500 mt-0.5">Quản lý danh sách các khối tổ hợp xét tuyển 3 môn thi dùng cho xét tuyển THPT và Học bạ.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                <a href="<?= url('/admin/master-data/combinations/export') ?>?csrf_token=<?= (string) $this->csrfToken() ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-file-excel text-xs"></i>
                    <span>Xuất Excel</span>
                </a>
                <button type="button" onclick="openImportModal()" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-file-import text-xs"></i>
                    <span>Nhập Excel</span>
                </button>
                <button type="button" onclick="openModal()" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Thêm tổ hợp</span>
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
        <form action="<?= url('/admin/master-data/combinations') ?>" method="POST" id="bulk-delete-form">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" value="bulk_delete">
            
            <!-- Bulk actions toolbar -->
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex justify-between items-center hidden" id="bulk-actions">
                <span class="text-xs font-medium text-gray-700">Đã chọn <strong id="selected-count" class="font-medium text-gray-900">0</strong> tổ hợp</span>
                <button type="submit" onclick="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa các tổ hợp đã chọn?')" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-medium rounded transition">
                    <i class="fas fa-trash-alt text-[11px]"></i>
                    <span>Xóa các mục đã chọn</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm text-gray-900">
                    <thead>
                        <tr class="bg-gray-50/75 border-b border-gray-200 text-xs font-medium text-gray-700">
                            <th class="py-3 px-3.5 w-10 text-center">
                                <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                            </th>
                            <th class="py-3 px-4 w-12 text-center">STT</th>
                            <th class="py-3 px-4">Mã tổ hợp</th>
                            <th class="py-3 px-4">Môn thi 1</th>
                            <th class="py-3 px-4">Môn thi 2</th>
                            <th class="py-3 px-4">Môn thi 3</th>
                            <th class="py-3 px-4 text-center w-28">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if (empty($combinations)): ?>
                            <tr>
                                <td colspan="7" class="py-12 px-4 text-center text-gray-500">
                                    <i class="fas fa-layer-group text-3xl text-gray-300 mb-2 block"></i>
                                    <span>Chưa có tổ hợp môn nào trong hệ thống.</span>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($combinations as $idx => $combo): ?>
                                <tr class="hover:bg-gray-50/80 transition">
                                    <td class="py-3 px-3.5 text-center">
                                        <input type="checkbox" name="ids[]" value="<?= $combo['id'] ?>" class="item-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                                    </td>
                                    <td class="py-3 px-4 text-center text-gray-500 text-xs font-normal">
                                        <?= $idx + 1 ?>
                                    </td>
                                    <td class="py-3 px-4 font-mono text-sm font-medium text-blue-800">
                                        <?= htmlspecialchars($combo['ma_to_hop']) ?>
                                    </td>
                                    <td class="py-3 px-4 text-gray-900 font-normal">
                                        <?= htmlspecialchars($combo['mon1_ten'] ?? '--') ?>
                                    </td>
                                    <td class="py-3 px-4 text-gray-900 font-normal">
                                        <?= htmlspecialchars($combo['mon2_ten'] ?? '--') ?>
                                    </td>
                                    <td class="py-3 px-4 text-gray-900 font-normal">
                                        <?= htmlspecialchars($combo['mon3_ten'] ?? '--') ?>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <button type="button" onclick='editCombo(<?= json_encode($combo) ?>)' class="px-2 py-1 text-xs font-medium text-blue-700 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 transition" title="Chỉnh sửa tổ hợp">
                                                Sửa
                                            </button>
                                            <button type="button" onclick="deleteSingle(<?= (int)$combo['id'] ?>)" class="px-2 py-1 text-xs font-medium text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 rounded border border-rose-200 transition" title="Xóa tổ hợp">
                                                Xóa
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
<form id="single-delete-form" action="<?= url('/admin/master-data/combinations') ?>" method="POST" class="hidden">
    <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="single-delete-id">
</form>

<!-- Modal Thêm/Sửa Tổ hợp - Chuẩn Hành chính -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg w-full max-w-lg shadow-xl border border-gray-200 overflow-hidden flex flex-col">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <h3 id="modal-title" class="text-base font-medium text-gray-900">Thêm Tổ hợp mới</h3>
                    <p class="text-xs text-gray-500">Cấu hình mã tổ hợp và 3 môn thi thành phần</p>
                </div>
            </div>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="<?= url('/admin/master-data/combinations') ?>" method="POST" class="p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" id="form-action" value="create">
            <input type="hidden" name="id" id="combo-id">
            
            <div>
                <label for="ma_to_hop" class="block text-xs font-medium text-gray-700 mb-1">
                    Mã tổ hợp <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="ma_to_hop" id="ma_to_hop" required placeholder="Ví dụ: A00, B00, C00, D01"
                       class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md font-mono text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition uppercase">
                <p class="text-xs text-gray-500 mt-1">Quy chuẩn mã khối theo danh mục quy định của Bộ GD&ĐT.</p>
            </div>
            
            <div class="space-y-3 pt-2">
                <?php for($i=1; $i<=3; $i++): ?>
                    <div>
                        <label for="mon_<?= $i ?>_id" class="block text-xs font-medium text-gray-700 mb-1">
                            Môn thi <?= $i ?> <span class="text-rose-500">*</span>
                        </label>
                        <select name="mon_<?= $i ?>_id" id="mon_<?= $i ?>_id" required 
                                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <option value="">-- Chọn môn học --</option>
                            <?php foreach ($subjects as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['ma_mon'] . ' - ' . $s['ten_mon']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endfor; ?>
            </div>

            <!-- Modal Footer -->
            <div class="pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                    Hủy bỏ
                </button>
                <button type="submit" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    Lưu tổ hợp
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
                <h3 class="text-base font-medium text-gray-900">Nhập tổ hợp từ Excel/CSV</h3>
            </div>
            <button type="button" onclick="closeImportModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <form action="<?= url('/admin/master-data/combinations') ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
            <input type="hidden" name="action" value="import">
            
            <p class="text-xs text-gray-600 leading-relaxed">
                Vui lòng tải lên tệp tin CSV (mã hóa UTF-8) chứa danh sách các tổ hợp theo đúng mẫu quy định.
            </p>
            <div class="text-left">
                <a href="<?= url('/admin/master-data/combinations/template') ?>" class="text-blue-700 hover:underline text-xs font-medium inline-flex items-center gap-1">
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
        document.getElementById('modal-title').innerText = 'Thêm Tổ hợp mới';
        document.getElementById('form-action').value = 'create';
        document.getElementById('combo-id').value = '';
        document.getElementById('ma_to_hop').value = '';
        document.getElementById('mon_1_id').value = '';
        document.getElementById('mon_2_id').value = '';
        document.getElementById('mon_3_id').value = '';
    }
    
    function closeModal() {
        document.getElementById('modal').classList.add('hidden');
        document.getElementById('modal').classList.remove('flex');
    }
    
    function editCombo(c) {
        openModal();
        document.getElementById('modal-title').innerText = 'Cập nhật Tổ hợp';
        document.getElementById('form-action').value = 'update';
        document.getElementById('combo-id').value = c.id;
        document.getElementById('ma_to_hop').value = c.ma_to_hop || '';
        document.getElementById('mon_1_id').value = c.mon_1_id || '';
        document.getElementById('mon_2_id').value = c.mon_2_id || '';
        document.getElementById('mon_3_id').value = c.mon_3_id || '';
    }

    function openImportModal() {
        document.getElementById('import-modal').classList.remove('hidden');
        document.getElementById('import-modal').classList.add('flex');
    }
    function closeImportModal() {
        document.getElementById('import-modal').classList.add('hidden');
        document.getElementById('import-modal').classList.remove('flex');
    }

    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');

    function updateBulkActions() {
        const checked = document.querySelectorAll('.item-checkbox:checked');
        if (checked.length > 0) {
            bulkActions.classList.remove('hidden');
            selectedCount.innerText = checked.length;
        } else {
            bulkActions.classList.add('hidden');
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateBulkActions();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });

    function deleteSingle(id) {
        if (confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa tổ hợp này? Hành động này sẽ hủy liên kết với các ngành đang sử dụng.')) {
            document.getElementById('single-delete-id').value = id;
            document.getElementById('single-delete-form').submit();
        }
    }
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
