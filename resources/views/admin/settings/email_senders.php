<?php ob_start(); ?>

<div class="p-6">
    <div class="flex justify-between items-center mb-5">
        <div>
            <h2 class="text-lg font-medium text-gray-900 flex items-center">
                <i class="fas fa-envelope text-blue-700 mr-2"></i> Cấu hình Email SMTP Rotating
            </h2>
            <p class="text-sm text-gray-500 mt-0.5">Quản lý danh sách các tài khoản email để gửi thư tự động và hàng loạt.</p>
        </div>
        <button onclick="openModal()" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition text-sm flex items-center">
            <i class="fas fa-plus mr-2"></i> Thêm tài khoản
        </button>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="mb-5 p-3 bg-green-50 border border-green-200 text-green-800 rounded-md flex items-center text-sm">
            <i class="fas fa-check-circle mr-2 text-green-600"></i> Cập nhật dữ liệu thành công!
        </div>
    <?php endif; ?>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider" style="width: 50px;">STT</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Email tài khoản</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">SMTP Server</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Hạn mức ngày</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Đã gửi (nay)</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Vai trò</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Loại</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider" style="width: 130px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    <?php if (empty($senders)): ?>
                        <tr>
                            <td colspan="9" class="px-6 py-10 text-center text-gray-400 text-sm">
                                Chưa có tài khoản nào được cấu hình.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($senders as $index => $s): ?>
                            <tr class="hover:bg-gray-50 transition <?= $s['is_default'] ? 'bg-blue-50/30' : '' ?>">
                                <td class="px-4 py-3 text-center text-gray-500"><?= $index + 1 ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center">
                                        <?php if ($s['is_default']): ?>
                                            <i class="fas fa-star text-yellow-500 mr-2 text-xs" title="Mặc định"></i>
                                        <?php endif; ?>
                                        <span class="text-gray-900"><?= htmlspecialchars($s['email']) ?></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($s['smtp_host']) ?>:<?= $s['smtp_port'] ?></td>
                                <td class="px-4 py-3 text-center text-gray-900"><?= number_format($s['daily_limit']) ?></td>
                                <td class="px-4 py-3 text-center">
                                    <?php 
                                        $percent = min(100, ($s['sent_today'] / max(1, $s['daily_limit'])) * 100);
                                        $color = $percent > 90 ? 'text-red-600' : ($percent > 70 ? 'text-yellow-600' : 'text-green-600');
                                    ?>
                                    <span class="<?= $color ?> font-medium"><?= number_format($s['sent_today']) ?></span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <?php if ($s['is_default']): ?>
                                        <span class="text-xs font-medium text-blue-700">Mặc định</span>
                                    <?php else: ?>
                                        <span class="text-xs text-gray-400">Thông thường</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-600">
                                        <?= htmlspecialchars($s['category'] ?? 'all') ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <?php if ($s['is_active']): ?>
                                        <span class="text-green-600 text-sm">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-sm">Tạm dừng</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex justify-center gap-1">
                                        <button type="button" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-blue-700 hover:bg-blue-50 rounded-md transition btn-test-connection" data-id="<?= $s['id'] ?>" title="Test">
                                            <i class="fas fa-paper-plane text-xs"></i>
                                        </button>
                                        <button onclick='editSender(<?= json_encode($s) ?>)' class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-blue-700 hover:bg-blue-50 rounded-md transition" title="Sửa">
                                            <i class="fas fa-edit text-xs"></i>
                                        </button>
                                        <form action="<?= url('/admin/settings/email-senders/delete') ?>" method="POST" onsubmit="return confirm('Xác nhận xóa tài khoản này?')" class="inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-md transition" title="Xóa">
                                                <i class="fas fa-trash-alt text-xs"></i>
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

<!-- Modal Form -->
<div id="senderModal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <h3 id="modalTitle" class="text-base font-medium text-gray-900">Thêm tài khoản SMTP mới</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        
        <form action="<?= url('/admin/settings/email-senders/save') ?>" method="POST" class="p-6 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="field-id" value="">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tên hiển thị</label>
                <input type="text" name="name" id="field-name" required placeholder="VD: Tuyển sinh HVU"
                       value="Tổ tuyển sinh - Trường Đại học Hùng Vương"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email tài khoản</label>
                <input type="email" name="email" id="field-email" required placeholder="VD: tuyensinh01@gmail.com"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">SMTP Host</label>
                    <input type="text" name="smtp_host" id="field-smtp_host" required value="smtp.gmail.com"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Port</label>
                    <input type="number" name="smtp_port" id="field-smtp_port" required value="587"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500 text-center">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">SMTP User</label>
                <input type="text" name="smtp_user" id="field-smtp_user" required placeholder="Username email"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">SMTP Password</label>
                <input type="password" name="smtp_pass" id="field-smtp_pass" required placeholder="Mật khẩu ứng dụng"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Mã hóa</label>
                    <select name="smtp_encryption" id="field-smtp_encryption" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="tls">TLS</option>
                        <option value="ssl">SSL</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Hạn mức/ngày</label>
                    <input type="number" name="daily_limit" id="field-daily_limit" required value="1000"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500 text-center">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Phân loại</label>
                    <select name="category" id="field-category" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="all">Tất cả</option>
                        <option value="admission_letter">Thư trúng tuyển</option>
                        <option value="bulk">Gửi hàng loạt</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-6 pt-2">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_default" id="field-is_default" value="1" class="sr-only peer">
                    <div class="w-9 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-700"></div>
                    <span class="ml-2 text-sm text-gray-700">Mặc định</span>
                </label>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" id="field-is_active" value="1" checked class="sr-only peer">
                    <div class="w-9 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-700"></div>
                    <span class="ml-2 text-sm text-gray-700">Kích hoạt</span>
                </label>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2.5 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-md transition text-sm">Hủy</button>
                <button type="submit" class="flex-1 px-4 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition text-sm">Lưu thông tin</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modalTitle').innerText = 'Thêm tài khoản SMTP mới';
        document.getElementById('field-id').value = '';
        document.getElementById('field-name').value = 'Tổ tuyển sinh - Trường Đại học Hùng Vương';
        document.getElementById('field-email').value = '';
        document.getElementById('field-smtp_host').value = 'smtp.gmail.com';
        document.getElementById('field-smtp_port').value = '587';
        document.getElementById('field-smtp_encryption').value = 'tls';
        document.getElementById('field-daily_limit').value = '1000';
        document.getElementById('field-smtp_user').value = '';
        document.getElementById('field-smtp_pass').value = '';
        document.getElementById('field-is_active').checked = true;
        document.getElementById('field-is_default').checked = false;
        document.getElementById('field-category').value = 'all';
        document.getElementById('senderModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('senderModal').classList.add('hidden');
    }

    function editSender(data) {
        document.getElementById('modalTitle').innerText = 'Chỉnh sửa tài khoản';
        document.getElementById('field-id').value = data.id;
        document.getElementById('field-name').value = data.name;
        document.getElementById('field-email').value = data.email;
        document.getElementById('field-smtp_host').value = data.smtp_host;
        document.getElementById('field-smtp_port').value = data.smtp_port;
        document.getElementById('field-smtp_user').value = data.smtp_user;
        document.getElementById('field-smtp_pass').value = data.smtp_pass;
        document.getElementById('field-smtp_encryption').value = data.smtp_encryption;
        document.getElementById('field-daily_limit').value = data.daily_limit;
        document.getElementById('field-category').value = data.category || 'all';
        document.getElementById('field-is_active').checked = data.is_active == 1 || data.is_active === true || data.is_active === 't' || data.is_active === '1';
        document.getElementById('field-is_default').checked = data.is_default == 1 || data.is_default === true || data.is_default === 't' || data.is_default === '1';
        document.getElementById('senderModal').classList.remove('hidden');
    }

    window.onclick = function(event) {
        const modal = document.getElementById('senderModal');
        if (event.target == modal) closeModal();
    }

    $(document).ready(function() {
        $(document).on('click', '.btn-test-connection', function() {
        const btn = $(this);
        const id = btn.data('id');
        const originalHtml = btn.html();

        if (confirm('Gửi email thử nghiệm từ tài khoản này?')) {
            const recipient = prompt('Nhập email nhận thư thử nghiệm:', 'tuyensinh@hvu.edu.vn');
            if (!recipient) return;

            btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);

            $.ajax({
                url: '<?= url("/admin/settings/email-senders/test") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id,
                    test_email: recipient,
                    _csrf_token: '<?= csrf_token() ?>'
                },
                success: function(res) {
                    if (res.success) {
                        alert('Thành công: ' + res.message);
                    } else {
                        alert('Thất bại: ' + res.message);
                    }
                },
                error: function() {
                    alert('Có lỗi xảy ra trong quá trình kiểm tra.');
                },
                complete: function() {
                    btn.html(originalHtml).prop('disabled', false);
                }
            });
        }
    });
});
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
