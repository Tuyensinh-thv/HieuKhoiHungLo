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
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <span class="text-xs font-medium text-gray-700 uppercase tracking-wider">Danh mục phương thức xét tuyển (<?= count($phuongThucList ?? []) ?>)</span>
            <span class="text-xs text-gray-500">Đồng bộ quy định Bộ GD&ĐT</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm text-gray-900" id="dataTable">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-200 text-xs font-medium text-gray-700">
                        <th class="py-3 px-4 w-12 text-center">STT</th>
                        <th class="py-3 px-4 w-28">Mã PT</th>
                        <th class="py-3 px-4">Tên Phương thức Xét tuyển</th>
                        <th class="py-3 px-4 text-center w-32">Mã Nội Bộ</th>
                        <th class="py-3 px-4 text-center w-36">Cờ (Flag) Ngành</th>
                        <th class="py-3 px-4 text-center w-32">Trạng thái</th>
                        <th class="py-3 px-4 text-center w-28">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($phuongThucList as $row): ?>
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="py-3 px-4 text-center text-xs text-gray-500 font-normal"><?= $row['thu_tu'] ?></td>
                            <td class="py-3 px-4 font-mono text-xs font-medium text-blue-800"><?= htmlspecialchars($row['ma_phuong_thuc']) ?></td>
                            <td class="py-3 px-4 font-normal text-gray-900"><?= htmlspecialchars($row['ten_phuong_thuc']) ?></td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-medium <?= $row['ma_noi_bo'] == '100' ? 'bg-blue-50 text-blue-800 border border-blue-200' : 'bg-purple-50 text-purple-800 border border-purple-200' ?>">
                                    <?= htmlspecialchars($row['ma_noi_bo']) ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <?php if (!empty($row['flag_nganh'])): ?>
                                    <code class="px-2 py-0.5 bg-gray-100 rounded text-gray-700 font-mono text-xs border border-gray-200"><?= htmlspecialchars($row['flag_nganh']) ?></code>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs italic">Mặc định</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <?php if ($row['is_active']): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-normal bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Áp dụng
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-gray-100 text-gray-600 border border-gray-200">
                                        Tạm ẩn
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button type="button" 
                                        onclick="openEditModal('<?= $row['ma_phuong_thuc'] ?>', '<?= htmlspecialchars($row['ten_phuong_thuc'], ENT_QUOTES) ?>', <?= $row['is_active'] ? 'true' : 'false' ?>)"
                                        class="px-2.5 py-1 text-xs font-medium text-blue-700 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 transition" title="Chỉnh sửa trạng thái">
                                    Sửa
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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
