<?php ob_start(); ?>

<div class="p-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-5">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="<?= url('/admin/settings/api-clients') ?>" class="text-sm text-gray-500 hover:text-gray-700 transition">
                    <i class="fas fa-arrow-left mr-1"></i> Quản lý Khóa API
                </a>
            </div>
            <h2 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                <i class="fas fa-history text-blue-700"></i> Nhật ký kết nối API từ Hệ thống khác
            </h2>
            <p class="text-sm text-gray-500 mt-0.5">Theo dõi thời gian thực các yêu cầu gọi API, mã phản hồi HTTP và độ trễ xử lý.</p>
        </div>
        <button onclick="location.reload()" class="px-3 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-md text-sm transition">
            <i class="fas fa-sync-alt mr-1"></i> Làm mới
        </button>
    </div>

    <!-- Table of Logs -->
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider" style="width: 150px;">Thời gian</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Hệ thống gọi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Phương thức & Endpoint</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">HTTP Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-700 uppercase tracking-wider">Thời gian xử lý</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">IP Client</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                Chưa có nhật ký kết nối API nào.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <?php
                                $statusClass = 'bg-gray-100 text-gray-700';
                                if ($log['response_code'] >= 200 && $log['response_code'] < 300) {
                                    $statusClass = 'bg-green-50 text-green-700 border border-green-200';
                                } elseif ($log['response_code'] >= 400 && $log['response_code'] < 500) {
                                    $statusClass = 'bg-yellow-50 text-yellow-700 border border-yellow-200';
                                } elseif ($log['response_code'] >= 500) {
                                    $statusClass = 'bg-red-50 text-red-700 border border-red-200';
                                }
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                                    <?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="font-medium text-gray-900"><?= htmlspecialchars($log['client_name'] ?? 'Không xác định') ?></span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-1.5 py-0.5 text-xs font-mono font-bold rounded <?= $log['method'] === 'POST' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' ?>">
                                        <?= htmlspecialchars($log['method']) ?>
                                    </span>
                                    <code class="text-xs font-mono text-gray-800 ml-1.5"><?= htmlspecialchars($log['endpoint']) ?></code>
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span class="px-2 py-0.5 text-xs font-mono font-medium rounded-full <?= $statusClass ?>">
                                        <?= $log['response_code'] ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-gray-500 whitespace-nowrap">
                                    <?= $log['duration_ms'] !== null ? $log['duration_ms'] . ' ms' : '-' ?>
                                </td>
                                <td class="px-4 py-3 text-xs font-mono text-gray-500 whitespace-nowrap">
                                    <?= htmlspecialchars($log['ip_address']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
