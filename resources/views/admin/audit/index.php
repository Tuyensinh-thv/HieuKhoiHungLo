<?php $title = 'Nhật ký Hoạt động - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto">
    <header class="mb-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
        <div>
            <h2 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                <i class="fas fa-clipboard-list text-blue-700"></i> Nhật ký Hoạt động
            </h2>
            <p class="text-sm text-gray-500 mt-0.5">Theo dõi mọi thao tác của cán bộ quản trị</p>
        </div>
        <div class="flex space-x-2">
            <button onclick="purgeLogs(20)" class="px-3 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-md transition text-sm">
                <i class="fas fa-history mr-1"></i> Dọn dẹp cũ hơn 20 ngày
            </button>
            <button onclick="purgeLogs(0)" class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md shadow-sm transition text-sm">
                <i class="fas fa-trash-alt mr-1"></i> Xóa tất cả
            </button>
            <button onclick="location.reload()" class="px-3 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-md transition text-sm">
                <i class="fas fa-sync-alt mr-1"></i> Làm mới
            </button>
        </div>
    </header>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5">
            <p class="text-xs font-medium text-gray-500 mb-1">Thao tác hôm nay</p>
            <p class="text-2xl font-medium text-gray-900"><?= $stats['today_actions'] ?? 0 ?></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5">
            <p class="text-xs font-medium text-gray-500 mb-1">Đăng nhập thất bại (24h)</p>
            <p class="text-2xl font-medium text-red-600"><?= $stats['failed_logins_24h'] ?? 0 ?></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5">
            <p class="text-xs font-medium text-gray-500 mb-1">Admin hoạt động hôm nay</p>
            <p class="text-2xl font-medium text-gray-900"><?= $stats['active_admins'] ?? 0 ?></p>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" class="bg-white border border-gray-200 rounded-lg shadow-sm p-5 mb-5">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hành động</label>
                <select name="action" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tất cả</option>
                    <?php foreach ($actions as $a): ?>
                        <option value="<?= $a ?>" <?= ($filters['action'] ?? '') == $a ? 'selected' : '' ?>><?= $a ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Đối tượng</label>
                <select name="entity_type" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tất cả</option>
                    <?php foreach ($entityTypes as $e): ?>
                        <option value="<?= $e ?>" <?= ($filters['entity_type'] ?? '') == $e ? 'selected' : '' ?>><?= $e ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Từ ngày</label>
                <input type="date" name="date_from" value="<?= $filters['date_from'] ?? '' ?>" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Đến ngày</label>
                <input type="date" name="date_to" value="<?= $filters['date_to'] ?? '' ?>" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-md shadow-sm transition text-sm">
                    <i class="fas fa-filter mr-1"></i> Lọc
                </button>
            </div>
        </div>
    </form>

    <!-- Logs Table -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-xs font-medium text-gray-700 uppercase tracking-wider">Thời gian</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-700 uppercase tracking-wider">Người thực hiện</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-700 uppercase tracking-wider">Hành động</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-700 uppercase tracking-wider">Đối tượng</th>
                    <th class="px-6 py-3 text-xs font-medium text-gray-700 uppercase tracking-wider">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-400 text-sm">Chưa có dữ liệu</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-3 text-sm text-gray-500">
                                <?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?>
                            </td>
                            <td class="px-6 py-3">
                                <span class="text-sm font-medium text-gray-900"><?= htmlspecialchars($log['admin_name']) ?></span>
                            </td>
                            <td class="px-6 py-3">
                                <?php 
                                $actionColors = [
                                    'LOGIN' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                    'CREATE' => 'bg-green-50 text-green-700 border border-green-200',
                                    'UPDATE' => 'bg-yellow-50 text-yellow-700 border border-yellow-200',
                                    'DELETE' => 'bg-red-50 text-red-700 border border-red-200',
                                ];
                                $color = $actionColors[$log['action']] ?? 'bg-gray-100 text-gray-700';
                                ?>
                                <span class="px-2 py-0.5 rounded text-xs font-medium <?= $color ?>"><?= $log['action'] ?></span>
                            </td>
                            <td class="px-6 py-3 text-sm">
                                <?php if ($log['entity_type']): ?>
                                    <span class="text-gray-700"><?= $log['entity_type'] ?></span>
                                    <?php if ($log['entity_id']): ?>
                                        <span class="text-gray-400">#<?= $log['entity_id'] ?></span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-gray-400">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-3 text-sm font-mono text-gray-500"><?= $log['ip_address'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="px-6 py-3 border-t border-gray-200 bg-gray-50 flex justify-between items-center">
            <span class="text-sm text-gray-500">Trang <?= $page ?></span>
            <div class="space-x-2">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?>" class="px-3 py-1.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition">« Trước</a>
                <?php endif; ?>
                <?php if (count($logs) >= 50): ?>
                    <a href="?page=<?= $page + 1 ?>" class="px-3 py-1.5 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition">Sau »</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function purgeLogs(days) {
    const msg = days === 0 
        ? 'BẠN CÓ CHẮC CHẮN MUỐN XÓA TẤT CẢ NHẬT KÝ? Thao tác này sẽ xóa sạch mọi dữ liệu lịch sử và không thể khôi phục!' 
        : 'Bạn có chắc chắn muốn xóa tất cả nhật ký cũ hơn ' + days + ' ngày không?';
    
    if (!confirm(msg)) {
        return;
    }

    const btn = event.currentTarget;
    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Đang dọn dẹp...';

    const formData = new FormData();
    formData.append('days', days);
    formData.append('_csrf_token', '<?= csrf_token() ?>');

    fetch('<?= url("/admin/audit/purge") ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Đã dọn dẹp nhật ký thành công!');
            location.reload();
        } else {
            alert('Lỗi: ' + (data.error || 'Không thể thực hiện'));
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra khi kết nối máy chủ.');
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    });
}
</script>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
