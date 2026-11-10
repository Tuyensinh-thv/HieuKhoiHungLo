<?php $title = 'Quản lý Điều kiện Xét tuyển - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-700">Cấu hình tuyển sinh</span>
            <span>/</span>
            <span class="text-gray-900 font-medium">Điều kiện Xét tuyển</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Quản lý Điều kiện Xét tuyển</h1>
                <p class="text-sm text-gray-500 mt-0.5">Thiết lập các tiêu chí ngưỡng điểm sàn, quy tắc loại trừ và điều kiện trúng tuyển theo từng ngành.</p>
            </div>
            <button onclick="openModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-plus text-xs"></i>
                <span>Thêm quy tắc mới</span>
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (!empty($_GET['msg'])): ?>
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-md text-emerald-800 text-sm flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span>Lưu thông tin quy tắc xét tuyển thành công!</span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Rules Table Container -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <span class="text-xs font-medium text-gray-700 uppercase tracking-wider">Danh sách quy tắc điều kiện (<?= count($rules ?? []) ?>)</span>
            <span class="text-xs text-gray-500">Tự động áp dụng khi xử lý hồ sơ và lọc ảo</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm text-gray-900">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-200 text-xs font-medium text-gray-700">
                        <th class="py-3 px-4 w-12 text-center">STT</th>
                        <th class="py-3 px-4">Tên quy tắc & Thông báo lỗi</th>
                        <th class="py-3 px-4">Loại điều kiện</th>
                        <th class="py-3 px-4">Ngành áp dụng</th>
                        <th class="py-3 px-4">Biểu thức logic</th>
                        <th class="py-3 px-4 text-center">Trạng thái</th>
                        <th class="py-3 px-4 text-center w-28">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($rules)): ?>
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-gray-500">
                                <i class="fas fa-clipboard-check text-3xl text-gray-300 mb-2 block"></i>
                                <span>Chưa có quy tắc xét tuyển nào được thiết lập.</span>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rules as $idx => $rule): ?>
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3 px-4 text-center text-gray-500 text-xs font-normal">
                                    <?= $idx + 1 ?>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-medium text-gray-900"><?= htmlspecialchars($rule['name']) ?></div>
                                    <?php if (!empty($rule['message'])): ?>
                                        <div class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                            <i class="fas fa-info-circle text-gray-400 text-[11px]"></i>
                                            <span><?= htmlspecialchars($rule['message']) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <?php if ($rule['rule_type'] === 'minimum'): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-blue-50 text-blue-700 border border-blue-200">
                                            Ngưỡng tối thiểu
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-rose-50 text-rose-700 border border-rose-200">
                                            Điều kiện loại trừ
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <?php if (!empty($rule['ten_nganh'])): ?>
                                        <span class="text-sm font-normal text-gray-900"><?= htmlspecialchars($rule['ten_nganh']) ?></span>
                                        <?php if (!empty($rule['ma_nganh'])): ?>
                                            <span class="text-xs text-gray-500 block">(<?= htmlspecialchars($rule['ma_nganh']) ?>)</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-emerald-50 text-emerald-800 border border-emerald-200">
                                            Áp dụng tất cả ngành
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4">
                                    <code class="px-2 py-1 bg-gray-100 rounded text-xs font-mono text-gray-800 border border-gray-200 block max-w-xs truncate" title="<?= htmlspecialchars($rule['condition']) ?>">
                                        <?= htmlspecialchars($rule['condition']) ?>
                                    </code>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <?php if (!empty($rule['is_active'])): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-normal bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Đang bật
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-gray-100 text-gray-600 border border-gray-200">
                                            Tắt
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" onclick='editRule(<?= json_encode($rule) ?>)' class="px-2.5 py-1 text-xs font-medium text-blue-700 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 transition" title="Chỉnh sửa quy tắc">
                                            Sửa
                                        </button>
                                        <a href="<?= url('/admin/rules/delete?id=' . $rule['id']) ?>" onclick="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa quy tắc này?')" class="px-2.5 py-1 text-xs font-medium text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 rounded border border-rose-200 transition" title="Xóa quy tắc">
                                            Xóa
                                        </a>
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

<!-- Modal Thêm/Sửa Quy tắc Xét tuyển -->
<div id="modal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm hidden items-center justify-center p-4 z-[100]">
    <div class="bg-white rounded-lg w-full max-w-lg shadow-xl border border-gray-200 overflow-hidden flex flex-col max-h-[92vh] animate-in fade-in zoom-in-95 duration-150">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fas fa-gavel"></i>
                </div>
                <div>
                    <h3 id="modal-title" class="text-base font-medium text-gray-900">Thêm quy tắc mới</h3>
                    <p class="text-xs text-gray-500">Cấu hình biểu thức điều kiện và thông báo vi phạm</p>
                </div>
            </div>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-md hover:bg-gray-200/60 transition" aria-label="Đóng">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form action="<?= url('/admin/rules/save') ?>" method="POST" id="ruleForm" class="flex flex-col flex-grow overflow-hidden">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="rule_id">

            <div class="p-6 overflow-y-auto space-y-4 text-sm text-gray-900 flex-grow">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-900 mb-1">
                        Tên quy tắc <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" required 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition"
                           placeholder="Ví dụ: Điểm tổng xét tuyển tối thiểu 15 điểm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="rule_type" class="block text-sm font-medium text-gray-900 mb-1">
                            Loại điều kiện <span class="text-rose-500">*</span>
                        </label>
                        <select name="rule_type" id="rule_type" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <option value="minimum">Điều kiện tối thiểu (Sàn)</option>
                            <option value="disqualify">Điều kiện loại trừ (Liệt)</option>
                        </select>
                    </div>
                    <div>
                        <label for="ma_nganh" class="block text-sm font-medium text-gray-900 mb-1">
                            Phạm vi ngành áp dụng
                        </label>
                        <select name="ma_nganh" id="ma_nganh" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <option value="">Tất cả các ngành</option>
                            <?php foreach ($majors as $m): ?>
                                <option value="<?= htmlspecialchars($m['ma_nganh']) ?>">
                                    <?= htmlspecialchars($m['ma_nganh'] . ' - ' . $m['ten_nganh']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="condition" class="block text-sm font-medium text-gray-900 mb-1">
                        Biểu thức điều kiện (Định dạng JSON) <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="condition" id="condition" rows="3" required 
                              class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-xs font-mono focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition"
                              placeholder='{"field": "diem_tong", "op": ">=", "value": 15}'></textarea>
                    <p class="text-xs text-gray-500 mt-1">Cấu trúc mẫu: <code class="bg-gray-100 px-1 py-0.5 rounded text-gray-700">{"field": "diem_tong", "op": ">=", "value": 15}</code></p>
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-gray-900 mb-1">
                        Thông báo khi không đạt điều kiện
                    </label>
                    <input type="text" name="message" id="message" 
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-gray-900 text-sm focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition"
                           placeholder="Ví dụ: Tổng điểm xét tuyển chưa đạt ngưỡng tối thiểu">
                </div>

                <div class="pt-1">
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" id="is_active" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                        <span class="text-sm font-medium text-gray-900">Kích hoạt quy tắc này ngay khi lưu</span>
                    </label>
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
                    Lưu Quy tắc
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
        document.getElementById('modal-title').innerText = 'Thêm quy tắc mới';
        document.getElementById('rule_id').value = '';
        document.getElementById('name').value = '';
        document.getElementById('rule_type').value = 'minimum';
        document.getElementById('ma_nganh').value = '';
        document.getElementById('condition').value = '{"field": "diem_tong", "op": ">=", "value": 15}';
        document.getElementById('message').value = '';
        document.getElementById('is_active').checked = true;
    }

    function closeModal() {
        const modal = document.getElementById('modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function editRule(r) {
        openModal();
        document.getElementById('modal-title').innerText = 'Cập nhật quy tắc';
        document.getElementById('rule_id').value = r.id;
        document.getElementById('name').value = r.name || '';
        document.getElementById('rule_type').value = r.rule_type || 'minimum';
        document.getElementById('ma_nganh').value = r.ma_nganh || '';
        document.getElementById('condition').value = r.condition || '';
        document.getElementById('message').value = r.message || '';
        document.getElementById('is_active').checked = parseInt(r.is_active) === 1 || r.is_active === true;
    }
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
