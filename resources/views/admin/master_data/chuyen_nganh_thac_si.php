<?php
$title = "Quản lý Chuyên ngành Thạc sĩ - Quản trị Tuyển sinh HVU";
include __DIR__ . '/../layouts/admin.php';
?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <nav class="flex items-center text-xs text-gray-500 mb-1 space-x-2">
                <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700">Trang chủ</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Danh mục Sau đại học</span>
            </nav>
            <h1 class="text-xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-list-alt text-indigo-600 mr-2.5"></i> Danh mục Chuyên ngành Đào tạo Thạc sĩ
            </h1>
        </div>
        <button type="button" onclick="openCreateModal()" class="px-3.5 py-1.5 bg-indigo-600 text-white rounded text-xs font-medium hover:bg-indigo-700 shadow-sm flex items-center">
            <i class="fas fa-plus mr-1.5"></i> Thêm chuyên ngành mới
        </button>
    </div>

    <?php if (!empty($_SESSION['flash_message'])): ?>
        <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded text-xs flex items-center">
            <i class="fas fa-check-circle mr-2"></i> <?= htmlspecialchars($_SESSION['flash_message']) ?>
        </div>
        <?php unset($_SESSION['flash_message']); ?>
    <?php endif; ?>

    <!-- Table -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs text-gray-600">
            <thead class="bg-gray-50 border-b border-gray-200 text-[11px] uppercase font-semibold text-gray-700">
                <tr>
                    <th class="py-3 px-4">Mã chuyên ngành</th>
                    <th class="py-3 px-4">Tên chuyên ngành</th>
                    <th class="py-3 px-4">Khoa quản lý</th>
                    <th class="py-3 px-4 text-center">Chỉ tiêu</th>
                    <th class="py-3 px-4 text-center">Điểm sàn hồ sơ</th>
                    <th class="py-3 px-4 text-center">Chuẩn Ngoại ngữ</th>
                    <th class="py-3 px-4 text-center">Trạng thái</th>
                    <th class="py-3 px-4 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($majors)): ?>
                    <tr><td colspan="8" class="py-8 text-center text-gray-400">Chưa có chuyên ngành Thạc sĩ nào trong hệ thống.</td></tr>
                <?php else: ?>
                    <?php foreach ($majors as $m): ?>
                        <tr class="hover:bg-gray-50/80">
                            <td class="py-3 px-4 font-mono font-medium text-indigo-600"><?= htmlspecialchars($m['ma_chuyen_nganh']) ?></td>
                            <td class="py-3 px-4 font-semibold text-gray-900"><?= htmlspecialchars($m['ten_chuyen_nganh']) ?></td>
                            <td class="py-3 px-4 text-gray-700"><?= htmlspecialchars($m['khoa_quan_ly'] ?? 'Đào tạo Sau đại học') ?></td>
                            <td class="py-3 px-4 text-center font-mono"><?= number_format($m['chi_tieu']) ?></td>
                            <td class="py-3 px-4 text-center font-mono"><?= number_format($m['diem_chuan'], 2) ?></td>
                            <td class="py-3 px-4 text-center"><span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-semibold text-[11px]"><?= htmlspecialchars($m['yeu_cau_nn_toi_thieu']) ?></span></td>
                            <td class="py-3 px-4 text-center">
                                <?= $m['kich_hoat'] ? '<span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-medium">Hoạt động</span>' : '<span class="px-2 py-0.5 rounded bg-gray-100 text-gray-600 text-[10px]">Tạm ngưng</span>' ?>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <button type="button" onclick='editMajor(<?= json_encode($m) ?>)' class="px-2 py-1 bg-white border border-gray-300 rounded text-xs text-gray-700 hover:bg-gray-50">
                                    <i class="fas fa-edit mr-1"></i> Sửa
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form -->
<div id="modalMajor" class="fixed inset-0 bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white rounded-lg border border-gray-200 shadow-xl max-w-lg w-full p-6 text-xs">
        <h3 id="modalTitle" class="text-sm font-bold text-gray-900 mb-4 border-b pb-2">Thêm chuyên ngành Thạc sĩ mới</h3>
        <form method="POST" action="<?= url('/admin/master-data/chuyen-nganh-thac-si') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="form_id">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Mã chuyên ngành <span class="text-red-500">*</span></label>
                    <input type="text" name="ma_chuyen_nganh" id="form_ma" required placeholder="Ví dụ: 8140101" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                </div>
                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Chuẩn NN tối thiểu</label>
                    <input type="text" name="yeu_cau_nn_toi_thieu" id="form_nn" value="B1" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 mb-1 font-medium">Tên chuyên ngành đào tạo <span class="text-red-500">*</span></label>
                <input type="text" name="ten_chuyen_nganh" id="form_ten" required placeholder="Ví dụ: Quản lý giáo dục / Khoa học môi trường" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs">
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
                <input type="checkbox" name="kich_hoat" id="form_kich_hoat" value="1" checked class="w-4 h-4 text-indigo-600 border-gray-300 rounded">
                <label for="form_kich_hoat" class="ml-2 text-gray-700 cursor-pointer">Kích hoạt tuyển sinh chuyên ngành này</label>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="closeModal()" class="px-3 py-1.5 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">Hủy</button>
                <button type="submit" class="px-4 py-1.5 bg-indigo-600 text-white rounded font-medium hover:bg-indigo-700">Lưu chuyên ngành</button>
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
