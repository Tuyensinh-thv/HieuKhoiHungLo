<?php ob_start(); ?>

<div class="p-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-5">
        <div>
            <h2 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                <i class="fas fa-network-wired text-blue-700"></i> Quản lý Tích hợp & Khóa API
            </h2>
            <p class="text-sm text-gray-500 mt-0.5">Cấp phát khóa kết nối và phân quyền chia sẻ dữ liệu với các hệ thống phần mềm khác (QLĐT, Kế toán, Portal).</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= url('/admin/settings/api-logs') ?>" class="px-3 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-md text-sm transition">
                <i class="fas fa-history mr-1.5"></i> Nhật ký API
            </a>
            <button onclick="openModal()" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition text-sm flex items-center">
                <i class="fas fa-plus mr-1.5"></i> Tạo Khóa API mới
            </button>
        </div>
    </div>

    <!-- Alerts -->
    <?php if (isset($_GET['success'])): ?>
        <div class="mb-5 p-3 bg-green-50 border border-green-200 text-green-800 rounded-md flex items-center text-sm">
            <i class="fas fa-check-circle mr-2 text-green-600"></i> <?= htmlspecialchars($_GET['success']) ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="mb-5 p-3 bg-red-50 border border-red-200 text-red-800 rounded-md flex items-center text-sm">
            <i class="fas fa-exclamation-circle mr-2 text-red-600"></i> <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 mb-1">Tổng hệ thống kết nối</p>
            <p class="text-2xl font-medium text-gray-900"><?= $stats['total_clients'] ?? 0 ?></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 mb-1">Đang hoạt động</p>
            <p class="text-2xl font-medium text-green-600"><?= $stats['active_clients'] ?? 0 ?></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 mb-1">Lượt gọi API hôm nay</p>
            <p class="text-2xl font-medium text-blue-700"><?= number_format($stats['today_requests'] ?? 0) ?></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 mb-1">Lỗi kết nối hôm nay</p>
            <p class="text-2xl font-medium <?= ($stats['today_errors'] ?? 0) > 0 ? 'text-red-600' : 'text-gray-900' ?>">
                <?= number_format($stats['today_errors'] ?? 0) ?>
            </p>
        </div>
    </div>

    <!-- Table of API Clients -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden mb-6">
        <div class="px-5 py-3.5 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <h3 class="text-sm font-medium text-gray-900">Danh sách Hệ thống / Đối tác tích hợp</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider" style="width: 50px;">STT</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Hệ thống / Mục đích</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Client Key / Secret Token</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Quyền hạn (Scopes)</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Giới hạn</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Lần cuối gọi</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Trạng thái</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider" style="width: 140px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($clients)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-gray-400">
                                Chưa có hệ thống đối tác nào được cấp khóa API.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($clients as $index => $c): ?>
                            <?php 
                                $perms = is_string($c['permissions']) ? json_decode($c['permissions'], true) : ($c['permissions'] ?? []);
                                $perms = is_array($perms) ? $perms : [];
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-center text-gray-500"><?= $index + 1 ?></td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900"><?= htmlspecialchars($c['name']) ?></div>
                                    <?php if (!empty($c['description'])): ?>
                                        <div class="text-xs text-gray-500 mt-0.5"><?= htmlspecialchars($c['description']) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($c['ip_whitelist'])): ?>
                                        <div class="text-[11px] text-gray-400 mt-0.5 font-mono">
                                            <i class="fas fa-shield-alt text-blue-600 mr-1"></i> IP: <?= htmlspecialchars($c['ip_whitelist']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <span class="text-xs font-mono bg-gray-100 text-gray-700 px-1.5 py-0.5 rounded border border-gray-200"><?= htmlspecialchars($c['client_key']) ?></span>
                                        <button onclick="navigator.clipboard.writeText('<?= htmlspecialchars($c['client_key'], ENT_QUOTES) ?>'); alert('Đã sao chép Client Key!')" class="text-gray-400 hover:text-gray-600 text-xs" title="Sao chép Client Key">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-mono text-gray-500" id="token-preview-<?= $c['id'] ?>">••••••••••••••••••••</span>
                                        <input type="hidden" id="token-val-<?= $c['id'] ?>" value="<?= htmlspecialchars($c['secret_token']) ?>">
                                        <button onclick="toggleToken(<?= $c['id'] ?>)" class="text-gray-400 hover:text-blue-700 text-xs" title="Hiện / Ẩn Token">
                                            <i class="fas fa-eye" id="eye-icon-<?= $c['id'] ?>"></i>
                                        </button>
                                        <button onclick="navigator.clipboard.writeText('<?= htmlspecialchars($c['secret_token'], ENT_QUOTES) ?>'); alert('Đã sao chép Secret Token!')" class="text-gray-400 hover:text-gray-600 text-xs" title="Sao chép Token">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        <?php foreach ($perms as $p): ?>
                                            <span class="px-1.5 py-0.5 text-[11px] font-medium rounded bg-blue-50 text-blue-700 border border-blue-200">
                                                <?= htmlspecialchars($p) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-gray-600">
                                    <?= $c['rate_limit_per_minute'] ?> req/phút
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-gray-500">
                                    <?= !empty($c['last_used_at']) ? date('d/m/Y H:i', strtotime($c['last_used_at'])) : 'Chưa sử dụng' ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <?php if ($c['is_active']): ?>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-green-50 text-green-700 border border-green-200">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-500">Vô hiệu</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex justify-center items-center gap-1">
                                        <button onclick='editClient(<?= json_encode($c) ?>)' class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-blue-700 hover:bg-blue-50 rounded-md transition" title="Sửa cấu hình">
                                            <i class="fas fa-edit text-xs"></i>
                                        </button>
                                        <form action="<?= url('/admin/settings/api-clients/regenerate') ?>" method="POST" onsubmit="return confirm('Tái tạo lại Token mới? Khóa cũ sẽ lập tức mất hiệu lực!')" class="inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-amber-600 hover:bg-amber-50 rounded-md transition" title="Tái tạo Secret Token">
                                                <i class="fas fa-sync-alt text-xs"></i>
                                            </button>
                                        </form>
                                        <form action="<?= url('/admin/settings/api-clients/delete') ?>" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa đối tác API này?')" class="inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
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

    <!-- Quick API Endpoints Guide -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5">
        <h3 class="text-sm font-medium text-gray-900 mb-3 flex items-center gap-2">
            <i class="fas fa-book-open text-blue-700"></i> Danh sách Endpoints sẵn sàng tích hợp
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
            <div class="p-3 bg-gray-50 border border-gray-200 rounded-md">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">GET</span>
                    <code class="font-mono text-gray-800">/api/v1/admitted-students</code>
                </div>
                <p class="text-gray-500">Lấy danh sách thí sinh trúng tuyển / nhập học (phân trang, lọc theo đợt, năm, ngành, trạng thái).</p>
            </div>
            <div class="p-3 bg-gray-50 border border-gray-200 rounded-md">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-1.5 py-0.5 rounded bg-green-100 text-green-800 font-bold">POST</span>
                    <code class="font-mono text-gray-800">/api/v1/students/sync-status</code>
                </div>
                <p class="text-gray-500">Phần mềm QLĐT đồng bộ ngược lại Mã sinh viên (MSSV), lớp sinh hoạt và trạng thái hồ sơ gốc.</p>
            </div>
            <div class="p-3 bg-gray-50 border border-gray-200 rounded-md">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-1.5 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">GET</span>
                    <code class="font-mono text-gray-800">/api/v1/fee-inquiry?cccd={so_cccd}</code>
                </div>
                <p class="text-gray-500">Tra cứu kinh phí nhập học và trạng thái nộp tiền của thí sinh cho hệ thống Kế toán / Ngân hàng.</p>
            </div>
            <div class="p-3 bg-gray-50 border border-gray-200 rounded-md">
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-1.5 py-0.5 rounded bg-green-100 text-green-800 font-bold">POST</span>
                    <code class="font-mono text-gray-800">/api/v1/payment-callback</code>
                </div>
                <p class="text-gray-500">Webhook tiếp nhận thông báo xác nhận thanh toán học phí thành công từ Ngân hàng / Cổng thanh toán.</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div id="clientModal" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
            <h3 id="modalTitle" class="text-base font-medium text-gray-900">Cấp phát Khóa API mới</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        
        <form action="<?= url('/admin/settings/api-clients/save') ?>" method="POST" class="p-6 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="field-id" value="">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tên hệ thống / Đối tác (*)</label>
                <input type="text" name="name" id="field-name" required placeholder="VD: Phần mềm Quản lý Đào tạo (SIS)"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Mô tả mục đích sử dụng</label>
                <textarea name="description" id="field-description" rows="2" placeholder="Ghi chú mục đích kết nối dữ liệu..."
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">IP Whitelist (Để trống nếu cho phép mọi IP)</label>
                <input type="text" name="ip_whitelist" id="field-ip_whitelist" placeholder="VD: 118.70.12.34, 14.162.88.90 hoặc *"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500 font-mono">
                <p class="text-xs text-gray-500 mt-1">Nhiều địa chỉ IP cách nhau bởi dấu phẩy. Nếu để trống hoặc dấu *, hệ thống không giới hạn IP.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Giới hạn tần suất gọi (requests / phút)</label>
                <input type="number" name="rate_limit" id="field-rate_limit" value="120" min="10" max="1000"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phân quyền thao tác (Scopes)</label>
                <div class="space-y-2 border border-gray-200 rounded-md p-3 bg-gray-50">
                    <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-700">
                        <input type="checkbox" name="permissions[]" value="read:admitted" class="rounded text-blue-700 border-gray-300 focus:ring-blue-500 perm-box">
                        <span><strong>read:admitted</strong> - Xem danh sách thí sinh trúng tuyển & nhập học</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-700">
                        <input type="checkbox" name="permissions[]" value="write:student_code" class="rounded text-blue-700 border-gray-300 focus:ring-blue-500 perm-box">
                        <span><strong>write:student_code</strong> - Cập nhật Mã sinh viên (MSSV) & lớp học từ QLĐT</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-700">
                        <input type="checkbox" name="permissions[]" value="read:fee" class="rounded text-blue-700 border-gray-300 focus:ring-blue-500 perm-box">
                        <span><strong>read:fee</strong> - Tra cứu kinh phí nhập học theo CCCD (Kế toán)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-700">
                        <input type="checkbox" name="permissions[]" value="write:fee" class="rounded text-blue-700 border-gray-300 focus:ring-blue-500 perm-box">
                        <span><strong>write:fee</strong> - Ghi nhận thanh toán học phí qua Webhook</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-sm text-gray-700">
                        <input type="checkbox" name="permissions[]" value="read:catalog" class="rounded text-blue-700 border-gray-300 focus:ring-blue-500 perm-box">
                        <span><strong>read:catalog</strong> - Đọc danh mục ngành, tổ hợp, thống kê (Website/Portal)</span>
                    </label>
                </div>
            </div>

            <div class="pt-1">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" id="field-is_active" value="1" checked class="sr-only peer">
                    <div class="w-9 h-5 bg-gray-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-700"></div>
                    <span class="ml-2 text-sm text-gray-700">Kích hoạt khóa API này</span>
                </label>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeModal()" class="flex-1 px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-md transition text-sm">Hủy</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition text-sm">Lưu thông tin</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modalTitle').innerText = 'Cấp phát Khóa API mới';
    document.getElementById('field-id').value = '';
    document.getElementById('field-name').value = '';
    document.getElementById('field-description').value = '';
    document.getElementById('field-ip_whitelist').value = '';
    document.getElementById('field-rate_limit').value = '120';
    document.getElementById('field-is_active').checked = true;

    document.querySelectorAll('.perm-box').forEach(cb => {
        cb.checked = (cb.value === 'read:admitted' || cb.value === 'read:catalog');
    });

    document.getElementById('clientModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('clientModal').classList.add('hidden');
}

function editClient(data) {
    document.getElementById('modalTitle').innerText = 'Chỉnh sửa Cấu hình API';
    document.getElementById('field-id').value = data.id;
    document.getElementById('field-name').value = data.name;
    document.getElementById('field-description').value = data.description || '';
    document.getElementById('field-ip_whitelist').value = data.ip_whitelist || '';
    document.getElementById('field-rate_limit').value = data.rate_limit_per_minute || 120;
    document.getElementById('field-is_active').checked = data.is_active == 1 || data.is_active === true || data.is_active === 't';

    let perms = [];
    try {
        perms = typeof data.permissions === 'string' ? JSON.parse(data.permissions) : (data.permissions || []);
    } catch(e) {}

    document.querySelectorAll('.perm-box').forEach(cb => {
        cb.checked = perms.includes(cb.value);
    });

    document.getElementById('clientModal').classList.remove('hidden');
}

function toggleToken(id) {
    const preview = document.getElementById('token-preview-' + id);
    const val = document.getElementById('token-val-' + id).value;
    const icon = document.getElementById('eye-icon-' + id);

    if (preview.innerText.includes('•')) {
        preview.innerText = val;
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        preview.innerText = '••••••••••••••••••••';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('clientModal');
    if (event.target === modal) closeModal();
}
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
