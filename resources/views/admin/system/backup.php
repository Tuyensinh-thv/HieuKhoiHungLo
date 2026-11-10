<?php ob_start(); ?>
<?php
$isEnabled = ($settings['backup_enabled'] ?? '0') === '1';
$lastRun = $settings['backup_last_run'] ?? '';
$lastStatus = $settings['backup_last_status'] ?? '';
$lastFile = $settings['backup_last_file'] ?? '';
$backupHour = $settings['backup_hour'] ?? '1';
$backupMinute = $settings['backup_minute'] ?? '0';
$totalLocal = count($localBackups ?? []);
$totalSize = 0;
foreach (($localBackups ?? []) as $b) { $totalSize += ($b['size_bytes'] ?? 0); }
$totalSizeMb = round($totalSize / 1048576, 1);

// Checking Google Drive sync state
$googleClientSecret = $_ENV['GOOGLE_CLIENT_SECRET'] ?? 'client_secret.json';
$googleTokenFile = $_ENV['GOOGLE_TOKEN_FILE'] ?? 'token.json';
$secretPath = dirname(dirname(dirname(dirname(__DIR__)))) . DIRECTORY_SEPARATOR . $googleClientSecret;
$tokenPath = dirname(dirname(dirname(dirname(__DIR__)))) . DIRECTORY_SEPARATOR . $googleTokenFile;
$isDriveActive = file_exists($secretPath) && file_exists($tokenPath);
?>

<style>
.tab-btn { position: relative; transition: all 0.2s; }
.tab-btn.active { color: #1d4ed8; border-bottom: 2px solid #1d4ed8; }
.tab-panel { display: none; }
.tab-panel.active { display: block; }

/* Review-management style Backup Table */
.backup-table {
    border-collapse: separate !important;
    border-spacing: 0;
    width: 100%;
    table-layout: fixed;
    background-color: #ffffff;
}
.backup-table th, .backup-table td {
    padding: 0.625rem 0.75rem !important;
    border: none !important;
    border-bottom: 1px solid #e5e7eb !important;
    border-right: 1px solid #e5e7eb !important;
    vertical-align: middle;
    font-size: 13px !important;
    color: #111827 !important;
    font-weight: 400 !important;
    text-transform: none !important;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.backup-table th {
    background-color: #f9fafb !important;
    color: #374151 !important;
    font-weight: 500 !important;
}
.backup-table th:first-child, .backup-table td:first-child {
    border-left: 1px solid #e5e7eb !important;
}
.backup-table thead tr:first-child th {
    border-top: 1px solid #e5e7eb !important;
}
.backup-table tbody tr:hover td {
    background-color: #f9fafb !important;
}

.shimmer-glare {
    background: linear-gradient(
        to right,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.4) 50%,
        rgba(255, 255, 255, 0) 100%
    );
    animation: loading-shimmer 2s infinite linear;
}
@keyframes loading-shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}
@keyframes pulsing-slow {
    0%, 100% { opacity: 0.5; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.05); }
}
.animate-pulsing-slow {
    animation: pulsing-slow 3s infinite ease-in-out;
}
@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.animate-spin-slow {
    animation: spin-slow 6s infinite linear;
}
[x-cloak] { display: none !important; }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5" x-data="backupApp()">

    <!-- Loading Modal -->
    <div x-cloak x-show="isLoading" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm z-[100] flex items-center justify-center p-4">
        
        <div class="bg-white rounded-lg shadow-xl border border-gray-200 w-full max-w-md p-6 text-center relative overflow-hidden">
            <div class="relative w-20 h-20 mx-auto mb-4">
                <div class="absolute inset-0 bg-blue-100 rounded-full animate-pulsing-slow"></div>
                <div class="absolute inset-0.5 border-2 border-blue-200 border-dashed rounded-full animate-spin-slow"></div>
                <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-100 overflow-hidden">
                    <img src="<?= url('/assets/img/Logo.png') ?>" 
                         alt="Logo" 
                         class="w-full h-full object-contain p-2 relative z-10">
                </div>
            </div>

            <h3 class="text-base font-medium text-gray-900 mb-1" x-text="loadingTitle || 'Hệ thống đang xử lý'"></h3>
            <p class="text-gray-500 text-xs mb-4 px-2" x-text="currentLoadingMessage"></p>
            
            <div class="relative h-2 bg-gray-100 rounded-full overflow-hidden mb-2">
                <div class="absolute top-0 left-0 h-full bg-blue-700 rounded-full transition-all duration-500" 
                     :style="`width: ${progress}%`"
                     id="loadingProgress">
                </div>
                <div class="shimmer-glare absolute inset-0"></div>
            </div>
            <div class="flex justify-between text-xs text-gray-500 px-1">
                <span x-text="progress + '%'"></span>
                <span x-text="progress < 100 ? 'Vui lòng không đóng trang' : 'Hoàn thành!'"></span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <div class="mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-medium text-gray-900 flex items-center gap-2">
                <i class="fas fa-database text-blue-700"></i> Quản lý Sao lưu dữ liệu
            </h2>
            <p class="text-sm text-gray-500 mt-0.5">Sao lưu dự phòng, khôi phục và thiết lập đồng bộ hóa cơ sở dữ liệu hệ thống.</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-md bg-blue-50 text-blue-700 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-server text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Cục bộ</p>
                    <p class="text-xl font-medium text-gray-900"><?= $totalLocal ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-md <?= $isDriveActive ? 'bg-sky-50 text-sky-600' : 'bg-gray-100 text-gray-400' ?> flex items-center justify-center flex-shrink-0">
                    <i class="fab fa-google-drive text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Đồng bộ Cloud</p>
                    <p class="text-xs font-medium mt-0.5 <?= $isDriveActive ? 'text-emerald-600' : 'text-gray-400' ?>">
                        <?= $isDriveActive ? '🟢 ĐANG BẬT' : '⚪ CHƯA BẬT' ?>
                    </p>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-hdd text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Dung lượng</p>
                    <p class="text-xl font-medium text-gray-900"><?= $totalSizeMb ?> MB</p>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-md <?= $isEnabled ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-400' ?> flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-clock text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Tự động</p>
                    <p class="text-xl font-medium <?= $isEnabled ? 'text-green-700' : 'text-gray-400' ?>">
                        <?= $isEnabled ? sprintf('%02d:%02d', $backupHour, $backupMinute) : 'Tắt' ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <?php if (isset($_GET['success'])): ?>
        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded-md flex items-center text-sm shadow-sm">
            <i class="fas fa-check-circle mr-2 text-green-600"></i>
            <span><?= htmlspecialchars($_GET['success']) ?></span>
        </div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-800 rounded-md flex items-center text-sm shadow-sm">
            <i class="fas fa-exclamation-circle mr-2 text-red-600"></i>
            <span><?= htmlspecialchars($_GET['error']) ?></span>
        </div>
    <?php endif; ?>

    <!-- Tabs Container -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="border-b border-gray-200 px-6 flex gap-2 bg-gray-50">
            <button @click="tab='backup'" :class="tab==='backup' && 'active'" class="tab-btn px-4 py-3 text-sm font-medium text-gray-500 hover:text-blue-700 flex items-center gap-1.5 border-b-2 border-transparent">
                <i class="fas fa-cloud-upload-alt text-xs"></i> Sao lưu
            </button>
            <button @click="tab='restore'" :class="tab==='restore' && 'active'" class="tab-btn px-4 py-3 text-sm font-medium text-gray-500 hover:text-blue-700 flex items-center gap-1.5 border-b-2 border-transparent">
                <i class="fas fa-undo-alt text-xs"></i> Khôi phục
            </button>
            <button @click="tab='settings'" :class="tab==='settings' && 'active'" class="tab-btn px-4 py-3 text-sm font-medium text-gray-500 hover:text-blue-700 flex items-center gap-1.5 border-b-2 border-transparent">
                <i class="fas fa-cog text-xs"></i> Thiết lập
            </button>
        </div>

        <!-- TAB 1: SAO LƯU -->
        <div x-show="tab==='backup'" x-cloak class="tab-panel" :class="tab==='backup' && 'active'">
            <div class="p-5">
                <!-- Action buttons -->
                <div class="flex flex-wrap items-center gap-3 mb-5">
                    <button @click="startBackup()"
                       class="inline-flex items-center px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                        <i class="fas fa-plus mr-1.5"></i> Tạo bản Sao lưu mới
                    </button>
                    <?php if (!empty($lastRun)): ?>
                    <div class="ml-auto flex items-center gap-3 text-xs text-gray-500">
                        <span><i class="fas fa-history mr-1"></i> Lần cuối: <?= htmlspecialchars($lastRun) ?></span>
                        <div class="flex items-center gap-1">
                            <?php if (str_starts_with($lastStatus, 'success')): ?>
                                <span class="text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full flex items-center gap-1 font-medium"><i class="fas fa-check-circle text-[10px]"></i> Thành công</span>
                            <?php elseif (!empty($lastStatus)): ?>
                                <span class="text-red-700 bg-red-50 border border-red-200 px-2 py-0.5 rounded-full flex items-center gap-1 font-medium"><i class="fas fa-times-circle text-[10px]"></i> Lỗi</span>
                            <?php endif; ?>
                            
                            <?php if (!empty($settings['backup_last_log'])): ?>
                                <button onclick="document.getElementById('backupLogModal').classList.remove('hidden')" class="w-6 h-6 flex items-center justify-center rounded-md bg-gray-100 hover:bg-gray-200 text-gray-600 transition" title="Xem chi tiết nhật ký">
                                    <i class="fas fa-list-alt text-xs"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Bulk Delete Toolbar -->
                <?php if (!empty($localBackups)): ?>
                <div x-show="selectedFiles.length > 0" x-cloak x-transition
                     class="mb-4 p-3 bg-red-50 border border-red-200 rounded-md flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-sm text-red-800">
                        <i class="fas fa-check-square"></i>
                        <span>Đã chọn <span class="bg-red-600 text-white px-2 py-0.5 rounded-full text-xs font-medium" x-text="selectedFiles.length"></span> bản sao lưu</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button @click="selectedFiles = []; selectAll = false"
                            class="px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition">
                            <i class="fas fa-times mr-1"></i> Bỏ chọn
                        </button>
                        <button @click="bulkDeleteSelected()"
                            class="px-3 py-1.5 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-md transition shadow-sm">
                            <i class="fas fa-trash-alt mr-1"></i> Xóa các bản đã chọn
                        </button>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Local backups table -->
                <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm">
                    <table class="backup-table min-w-[900px]">
                        <thead>
                            <tr>
                                <?php if (!empty($localBackups)): ?>
                                <th style="width: 45px; text-align: center;">
                                    <input type="checkbox" class="w-4 h-4 rounded cursor-pointer accent-blue-700"
                                           @change="toggleSelectAll($event)"
                                           :checked="selectAll"
                                           title="Chọn / Bỏ chọn tất cả">
                                </th>
                                <?php endif; ?>
                                <th style="width: 50px; text-align: center;">STT</th>
                                <th style="width: 320px;">Tên bản sao lưu</th>
                                <th style="width: 135px;">Định dạng</th>
                                <th style="width: 110px;">Dung lượng</th>
                                <th style="width: 180px;">Ngày sao lưu</th>
                                <th style="width: 120px; text-align: center;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($localBackups)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-gray-400">
                                        <i class="fas fa-folder-open text-3xl mb-2 block text-gray-300"></i>
                                        <span class="text-sm">Không có bản sao lưu cục bộ nào</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($localBackups as $index => $b): ?>
                                <tr :class="selectedFiles.includes('<?= htmlspecialchars($b['name']) ?>') && 'bg-blue-50/40'">
                                    <td style="text-align: center;">
                                        <input type="checkbox" class="w-4 h-4 rounded cursor-pointer accent-blue-700"
                                               value="<?= htmlspecialchars($b['name']) ?>"
                                               @change="toggleFile('<?= htmlspecialchars($b['name']) ?>', $event)"
                                               :checked="selectedFiles.includes('<?= htmlspecialchars($b['name']) ?>')">
                                    </td>
                                    <td style="text-align: center; color: #6b7280;">
                                        <?= $index + 1 ?>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-file-archive text-gray-400 text-xs"></i>
                                            <span class="truncate" title="<?= htmlspecialchars($b['name']) ?>">
                                                <?= htmlspecialchars($b['name']) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td style="color: #6b7280;">
                                        <?= $b['format'] === 'custom' ? 'tệp tin (.backup)' : 'tệp tin (.sql)' ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($b['size']) ?>
                                    </td>
                                    <td style="color: #6b7280;">
                                        <?= htmlspecialchars($b['date']) ?>
                                    </td>
                                    <td>
                                        <div class="flex items-center justify-center gap-1.5">
                                            <!-- Download -->
                                            <a href="<?= url('/admin/system/backup/download?name=' . urlencode($b['name'])) ?>" 
                                               class="w-7 h-7 rounded-md bg-gray-50 border border-gray-200 text-gray-600 hover:text-blue-700 hover:border-blue-300 flex items-center justify-center transition" 
                                               title="Tải xuống">
                                                <i class="fas fa-download text-xs"></i>
                                            </a>
                                            <!-- Delete -->
                                            <a href="<?= url('/admin/system/backup/delete?type=local&name=' . urlencode($b['name'])) ?>" 
                                               onclick="return confirm('Xóa bản sao lưu này? Thao tác này không thể hoàn tác.')"
                                               class="w-7 h-7 rounded-md bg-gray-50 border border-gray-200 text-gray-600 hover:text-red-600 hover:border-red-300 flex items-center justify-center transition" 
                                               title="Xóa bản sao lưu">
                                                <i class="fas fa-trash-alt text-xs"></i>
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

        <!-- TAB 2: KHÔI PHỤC -->
        <div x-show="tab==='restore'" x-cloak class="tab-panel" :class="tab==='restore' && 'active'">
            <div class="p-5">
                <!-- Upload & Restore Card -->
                <div class="mb-5 p-5 bg-blue-50/50 border border-blue-200 rounded-lg flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 bg-blue-700 rounded-md flex items-center justify-center text-white text-base shadow-sm flex-shrink-0">
                            <i class="fas fa-file-upload"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-900 mb-0.5">Khôi phục từ tệp tin cục bộ (.backup, .sql, .gz)</h3>
                            <p class="text-xs text-gray-600 leading-relaxed max-w-[580px]">
                                Tải lên bản sao lưu từ máy tính của bạn để tiến hành khôi phục lại hệ thống. Toàn bộ dữ liệu hiện tại sẽ được thay thế bởi tệp tin khôi phục này.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex-shrink-0 w-full md:w-auto">
                        <input type="file" id="restore_upload_input" class="hidden" accept=".backup,.sql,.gz" @change="uploadAndRestore($event)">
                        
                        <button @click="triggerUpload()"
                           class="w-full md:w-auto px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-md transition shadow-sm flex items-center justify-center gap-1.5 text-xs">
                            <i class="fas fa-cloud-upload-alt text-sm"></i> Tải lên & Khôi phục
                        </button>
                    </div>
                </div>

                <!-- Local backups table for restoration -->
                <div class="overflow-x-auto border border-gray-200 rounded-lg shadow-sm">
                    <table class="backup-table min-w-[900px]">
                        <thead>
                            <tr>
                                <th style="width: 60px; text-align: center;">STT</th>
                                <th style="width: 320px;">Tên bản sao lưu</th>
                                <th style="width: 135px;">Định dạng</th>
                                <th style="width: 110px;">Dung lượng</th>
                                <th style="width: 180px;">Ngày sao lưu</th>
                                <th style="width: 120px; text-align: center;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($localBackups)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-12 text-gray-400">
                                        <i class="fas fa-folder-open text-3xl mb-2 block text-gray-300"></i>
                                        <span class="text-sm">Không có bản sao lưu nào để khôi phục</span>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($localBackups as $index => $b): ?>
                                <tr>
                                    <td style="text-align: center; color: #6b7280;">
                                        <?= $index + 1 ?>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-file-archive text-gray-400 text-xs"></i>
                                            <span class="truncate" title="<?= htmlspecialchars($b['name']) ?>">
                                                <?= htmlspecialchars($b['name']) ?>
                                            </span>
                                            <?php if ($index === 0): ?>
                                                <span class="text-[10px] px-1.5 py-0.5 bg-green-50 text-green-700 border border-green-200 rounded font-medium">MỚI NHẤT</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td style="color: #6b7280;">
                                        <?= $b['format'] === 'custom' ? 'tệp tin (.backup)' : 'tệp tin (.sql)' ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($b['size']) ?>
                                    </td>
                                    <td style="color: #6b7280;">
                                        <?= htmlspecialchars($b['date']) ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <button @click="startRestore('<?= htmlspecialchars($b['name'], ENT_QUOTES) ?>')"
                                           class="px-3 py-1 bg-white border border-gray-300 hover:border-blue-400 hover:text-blue-700 text-gray-700 font-medium rounded-md transition text-xs inline-flex items-center gap-1">
                                            <i class="fas fa-undo-alt text-[10px]"></i> Khôi phục
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 3: THIẾT LẬP -->
        <div x-show="tab==='settings'" x-cloak class="tab-panel" :class="tab==='settings' && 'active'">
            <div class="p-6 space-y-6">
                <!-- Schedule -->
                <div class="rounded-lg border border-gray-200 overflow-hidden">
                    <div class="px-5 py-3.5 bg-gray-50 border-b border-gray-200">
                        <h4 class="text-sm font-medium text-gray-900 flex items-center gap-2">
                            <i class="fas fa-clock text-blue-700"></i> Lịch sao lưu tự động
                        </h4>
                    </div>
                    <form action="<?= url('/admin/system/backup/settings') ?>" method="POST" class="p-5">
                        <input type="hidden" name="csrf_token" value="<?= $this->csrfToken() ?>">
                        <div class="flex flex-wrap items-end gap-5">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1.5">Trạng thái</label>
                                <select name="backup_enabled" class="px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none w-36 shadow-sm">
                                    <option value="0" <?= !$isEnabled ? 'selected' : '' ?>>⚪ Tắt</option>
                                    <option value="1" <?= $isEnabled ? 'selected' : '' ?>>🟢 Bật</option>
                                </select>
                            </div>
                            <div class="flex items-center gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Giờ sao lưu</label>
                                    <select name="backup_hour" class="px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none w-24 shadow-sm">
                                        <?php for ($h = 0; $h < 24; $h++): ?>
                                            <option value="<?= $h ?>" <?= $backupHour == $h ? 'selected' : '' ?>><?= sprintf('%02d', $h) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <span class="text-gray-400 font-bold self-end mb-2">:</span>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Phút</label>
                                    <select name="backup_minute" class="px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:ring-blue-500 focus:border-blue-500 outline-none w-24 shadow-sm">
                                        <?php for ($m = 0; $m < 60; $m += 5): ?>
                                            <option value="<?= $m ?>" <?= $backupMinute == $m ? 'selected' : '' ?>><?= sprintf('%02d', $m) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-md transition text-sm shadow-sm">
                                <i class="fas fa-save mr-1.5"></i> Lưu cấu hình
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Webhook URL -->
                <div class="rounded-lg border border-gray-200 overflow-hidden">
                    <div class="px-5 py-3.5 bg-gray-50 border-b border-gray-200">
                        <h4 class="text-sm font-medium text-gray-900 flex items-center gap-2">
                            <i class="fas fa-link text-blue-700"></i> Webhook URL (Cho Cron / Scheduler)
                        </h4>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 p-2.5 bg-gray-50 border border-gray-300 rounded-md font-mono text-xs text-gray-700 break-all select-all"><?= htmlspecialchars($cronUrl) ?></div>
                            <button onclick="navigator.clipboard.writeText('<?= htmlspecialchars($cronUrl, ENT_QUOTES) ?>');this.innerHTML='<i class=\'fas fa-check text-green-600\'></i>';setTimeout(()=>this.innerHTML='<i class=\'fas fa-copy\'></i>',2000)"
                                    class="w-9 h-9 flex-shrink-0 flex items-center justify-center rounded-md bg-white border border-gray-300 text-gray-600 hover:bg-gray-50 transition shadow-sm" title="Sao chép">
                                <i class="fas fa-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Backup Log Modal -->
<div id="backupLogModal" class="fixed inset-0 z-50 hidden" style="z-index: 999999;">
    <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="absolute inset-0 flex items-center justify-center p-4 pointer-events-none">
        <div class="bg-white rounded-lg shadow-xl border border-gray-200 w-full max-w-2xl max-h-[85vh] flex flex-col pointer-events-auto overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 flex items-center justify-between bg-gray-50">
                <h3 class="text-sm font-medium text-gray-900 flex items-center gap-2">
                    <i class="fas fa-terminal text-gray-500"></i> Nhật ký quá trình sao lưu
                </h3>
                <button onclick="document.getElementById('backupLogModal').classList.add('hidden')" class="w-7 h-7 flex items-center justify-center rounded-md hover:bg-gray-200 text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-4 flex-1 overflow-y-auto bg-gray-900 text-gray-200 font-mono text-xs leading-relaxed custom-scrollbar">
                <?php if (!empty($settings['backup_last_log'])): ?>
                    <?php foreach ($settings['backup_last_log'] as $logLine): ?>
                        <div class="mb-1 <?= str_contains($logLine, '[SUCCESS]') ? 'text-green-400' : (str_contains($logLine, '[WARNING]') || str_contains($logLine, '[ERROR]') ? 'text-red-400' : (str_contains($logLine, '[INFO]') ? 'text-blue-400' : '')) ?>">
                            <?= htmlspecialchars($logLine) ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-gray-500 italic">Không có nhật ký nào được lưu.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function backupApp() {
    const allBackupFiles = <?= json_encode(array_map(fn($b) => $b['name'], $localBackups ?? [])) ?>;
    return {
        tab: 'backup',
        isLoading: false,
        progress: 0,
        currentLoadingMessage: '',
        loadingTitle: '',
        selectedFiles: [],
        selectAll: false,

        toggleFile(name, event) {
            if (event.target.checked) {
                if (!this.selectedFiles.includes(name)) this.selectedFiles.push(name);
            } else {
                this.selectedFiles = this.selectedFiles.filter(f => f !== name);
            }
            this.selectAll = this.selectedFiles.length === allBackupFiles.length && allBackupFiles.length > 0;
        },

        toggleSelectAll(event) {
            if (event.target.checked) {
                this.selectedFiles = [...allBackupFiles];
                this.selectAll = true;
            } else {
                this.selectedFiles = [];
                this.selectAll = false;
            }
        },

        async bulkDeleteSelected() {
            if (this.selectedFiles.length === 0) return;

            const count = this.selectedFiles.length;
            const isAll = count === allBackupFiles.length;
            const title = isAll ? '⚠️ XÓA TẤT CẢ BẢN SAO LƯU' : `⚠️ XÓA ${count} BẢN SAO LƯU`;
            const text = isAll 
                ? 'Bạn có chắc chắn muốn xóa TẤT CẢ bản sao lưu cục bộ trên máy chủ? Thao tác này không thể hoàn tác!'
                : `Bạn có chắc chắn muốn xóa ${count} bản sao lưu đã chọn trên máy chủ? Thao tác này không thể hoàn tác!`;

            const { isConfirmed } = await Swal.fire({
                title: title,
                html: `<div class="text-sm text-left text-gray-700 leading-relaxed">
                    <p class="mb-3">${text}</p>
                    <p class="p-3 bg-red-50 border border-red-200 rounded-md text-red-700 text-xs">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <span>Lưu ý: Chỉ xóa các bản sao lưu cục bộ trên Host. Các bản sao lưu trên Google Drive vẫn được giữ nguyên.</span>
                    </p>
                </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: `XÁC NHẬN XÓA (${count})`,
                cancelButtonText: 'HỦY BỎ'
            });

            if (!isConfirmed) return;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= url('/admin/system/backup/bulk-delete') ?>';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?= $this->csrfToken() ?>';
            form.appendChild(csrfInput);

            this.selectedFiles.forEach(name => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'files[]';
                input.value = name;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        },

        async startBackup() {
            const { isConfirmed } = await Swal.fire({
                title: 'TẠO BẢN SAO LƯU',
                text: 'Bạn có chắc chắn muốn tạo một bản sao lưu mới? Quá trình này có thể mất một vài phút.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1d4ed8',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'ĐỒNG Ý, TẠO NGAY',
                cancelButtonText: 'HỦY BỎ'
            });
            if (!isConfirmed) return;
            
            this.loadingTitle = 'Hệ thống đang sao lưu';
            this.isLoading = true;
            this.progress = 0;
            this.currentLoadingMessage = 'Đang chuẩn bị kết nối cơ sở dữ liệu...';
            
            let progressInterval = setInterval(() => {
                if (this.progress < 98) {
                    let increment = 0;
                    if (this.progress < 30) {
                        increment = Math.random() * 2 + 1;
                    } else if (this.progress < 60) {
                        increment = Math.random() * 1 + 0.5;
                    } else if (this.progress < 85) {
                        increment = Math.random() * 0.5 + 0.2;
                    } else if (this.progress < 95) {
                        increment = Math.random() * 0.2 + 0.05;
                    } else {
                        increment = 0.02;
                    }
                    
                    this.progress = Math.min(98, parseFloat((this.progress + increment).toFixed(2)));
                    
                    if (this.progress < 20) {
                        this.currentLoadingMessage = 'Đang khởi tạo kết nối cơ sở dữ liệu...';
                    } else if (this.progress < 50) {
                        this.currentLoadingMessage = 'Đang kết xuất sơ đồ cấu trúc bảng (schema)...';
                    } else if (this.progress < 75) {
                        this.currentLoadingMessage = 'Đang trích xuất dữ liệu bản ghi và nén file...';
                    } else if (this.progress < 90) {
                        this.currentLoadingMessage = 'Đang lưu tệp tin sao lưu cục bộ vào storage...';
                    } else {
                        this.currentLoadingMessage = 'Đang truyền tải và đồng bộ hóa tệp lên Cloud Google Drive...';
                    }
                }
            }, 600);
            
            try {
                const response = await fetch('<?= url("/admin/system/backup/create?ajax=1") ?>', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                clearInterval(progressInterval);
                
                const result = await response.json();
                if (result.status) {
                    this.progress = 100;
                    this.currentLoadingMessage = 'Hoàn thành!';
                    setTimeout(() => {
                        this.isLoading = false;
                        window.location.href = '<?= url("/admin/system/backup?success=") ?>' + encodeURIComponent(result.message + ' (' + result.file + ')');
                    }, 500);
                } else {
                    this.isLoading = false;
                    Swal.fire({
                        title: 'Thất bại',
                        text: 'Lỗi: ' + result.message,
                        icon: 'error',
                        confirmButtonColor: '#1d4ed8'
                    });
                }
            } catch (err) {
                clearInterval(progressInterval);
                this.isLoading = false;
                Swal.fire({
                    title: 'Lỗi kết nối',
                    text: err.message,
                    icon: 'error',
                    confirmButtonColor: '#1d4ed8'
                });
            }
        },

        async startRestore(filename) {
            const { isConfirmed: confirmRestore } = await Swal.fire({
                title: '⚠️ CẢNH BÁO NGUY HIỂM',
                html: `<div class="text-sm text-left text-gray-700 leading-relaxed">
                    <p class="mb-3">Bạn có chắc chắn muốn khôi phục bản sao lưu <strong class="text-blue-700">"${filename}"</strong>?</p>
                    <p class="p-3 bg-red-50 border border-red-200 rounded-md text-red-700 text-xs">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <span>CẢNH BÁO: Toàn bộ dữ liệu hiện tại trên hệ thống SẼ BỊ GHI ĐÈ và KHÔNG THỂ HOÀN TÁC! Hãy cân nhắc kỹ trước khi thực hiện.</span>
                    </p>
                </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'XÁC NHẬN KHÔI PHỤC',
                cancelButtonText: 'HỦY BỎ'
            });

            if (!confirmRestore) return;

            const { value: password } = await Swal.fire({
                title: 'XÁC NHẬN MẬT KHẨU ADMIN',
                html: '<p class="text-xs text-gray-500 mb-3">Vui lòng nhập mật khẩu tài khoản quản trị của bạn để xác nhận khôi phục cơ sở dữ liệu:</p>',
                input: 'password',
                inputAttributes: {
                    autocapitalize: 'off',
                    autocorrect: 'off'
                },
                inputPlaceholder: 'Mật khẩu của bạn...',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'BẮT ĐẦU KHÔI PHỤC',
                cancelButtonText: 'HỦY BỎ',
                preConfirm: (pass) => {
                    if (!pass) return Swal.showValidationMessage('Vui lòng nhập mật khẩu');
                    return pass;
                }
            });

            if (!password) return;

            this.loadingTitle = 'Hệ thống đang khôi phục';
            this.isLoading = true;
            this.progress = 0;
            this.currentLoadingMessage = 'Đang khởi tạo tiến trình khôi phục...';

            let progressInterval = setInterval(() => {
                if (this.progress < 98) {
                    let increment = 0;
                    if (this.progress < 30) {
                        increment = Math.random() * 2 + 1;
                    } else if (this.progress < 60) {
                        increment = Math.random() * 1 + 0.5;
                    } else if (this.progress < 85) {
                        increment = Math.random() * 0.5 + 0.2;
                    } else {
                        increment = 0.05;
                    }
                    
                    this.progress = Math.min(98, parseFloat((this.progress + increment).toFixed(2)));
                    
                    if (this.progress < 25) {
                        this.currentLoadingMessage = 'Đang kiểm tra tính toàn vẹn của tệp tin...';
                    } else if (this.progress < 50) {
                        this.currentLoadingMessage = 'Đang tiến hành dọn dẹp cấu trúc bảng cũ (Clean database)...';
                    } else if (this.progress < 75) {
                        this.currentLoadingMessage = 'Đang tiến hành khôi phục cấu trúc bảng (schema)...';
                    } else {
                        this.currentLoadingMessage = 'Đang nạp lại toàn bộ cơ sở dữ liệu (Data restoration)...';
                    }
                }
            }, 600);

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= url('/admin/system/backup/restore') ?>';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?= $this->csrfToken() ?>';
            form.appendChild(csrfInput);

            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.name = 'name';
            nameInput.value = filename;
            form.appendChild(nameInput);

            const passInput = document.createElement('input');
            passInput.type = 'hidden';
            passInput.name = 'password';
            passInput.value = password;
            form.appendChild(passInput);

            document.body.appendChild(form);
            form.submit();
        },

        triggerUpload() {
            document.getElementById('restore_upload_input').click();
        },

        async uploadAndRestore(event) {
            const file = event.target.files[0];
            if (!file) return;
            
            const filename = file.name;
            
            const { isConfirmed: confirmRestore } = await Swal.fire({
                title: '⚠️ CẢNH BÁO NGUY HIỂM',
                html: `<div class="text-sm text-left text-gray-700 leading-relaxed">
                    <p class="mb-3">Bạn có chắc chắn muốn khôi phục từ tệp tin vừa tải lên <strong class="text-blue-700">"${filename}"</strong>?</p>
                    <p class="p-3 bg-red-50 border border-red-200 rounded-md text-red-700 text-xs">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <span>CẢNH BÁO: Toàn bộ dữ liệu hiện tại trên hệ thống SẼ BỊ GHI ĐÈ và KHÔNG THỂ HOÀN TÁC! Hãy cân nhắc kỹ trước khi thực hiện.</span>
                    </p>
                </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'XÁC NHẬN KHÔI PHỤC',
                cancelButtonText: 'HỦY BỎ'
            });

            if (!confirmRestore) {
                event.target.value = '';
                return;
            }

            const { value: password } = await Swal.fire({
                title: 'XÁC NHẬN MẬT KHẨU ADMIN',
                html: '<p class="text-xs text-gray-500 mb-3">Vui lòng nhập mật khẩu tài khoản quản trị của bạn để xác nhận khôi phục cơ sở dữ liệu:</p>',
                input: 'password',
                inputAttributes: {
                    autocapitalize: 'off',
                    autocorrect: 'off'
                },
                inputPlaceholder: 'Mật khẩu của bạn...',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'BẮT ĐẦU KHÔI PHỤC',
                cancelButtonText: 'HỦY BỎ',
                preConfirm: (pass) => {
                    if (!pass) return Swal.showValidationMessage('Vui lòng nhập mật khẩu');
                    return pass;
                }
            });

            if (!password) {
                event.target.value = '';
                return;
            }

            this.loadingTitle = 'Hệ thống đang khôi phục';
            this.isLoading = true;
            this.progress = 0;
            this.currentLoadingMessage = 'Đang tải tệp tin khôi phục lên máy chủ...';

            let progressInterval = setInterval(() => {
                if (this.progress < 98) {
                    let increment = 0;
                    if (this.progress < 15) {
                        increment = Math.random() * 1.5 + 0.5;
                    } else if (this.progress < 45) {
                        increment = Math.random() * 1 + 0.3;
                    } else if (this.progress < 75) {
                        increment = Math.random() * 0.5 + 0.1;
                    } else {
                        increment = 0.05;
                    }
                    
                    this.progress = Math.min(98, parseFloat((this.progress + increment).toFixed(2)));
                    
                    if (this.progress < 35) {
                        this.currentLoadingMessage = 'Đang tải tệp tin khôi phục lên máy chủ...';
                    } else if (this.progress < 60) {
                        this.currentLoadingMessage = 'Tải lên hoàn tất! Đang tiến hành dọn dẹp cấu trúc bảng cũ (Clean database)...';
                    } else if (this.progress < 85) {
                        this.currentLoadingMessage = 'Đang tiến hành khôi phục cấu trúc bảng (schema)...';
                    } else {
                        this.currentLoadingMessage = 'Đang nạp lại toàn bộ cơ sở dữ liệu (Data restoration)...';
                    }
                }
            }, 600);

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '<?= url('/admin/system/backup/restore') ?>';
            form.enctype = 'multipart/form-data';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = 'csrf_token';
            csrfInput.value = '<?= $this->csrfToken() ?>';
            form.appendChild(csrfInput);

            const passInput = document.createElement('input');
            passInput.type = 'hidden';
            passInput.name = 'password';
            passInput.value = password;
            form.appendChild(passInput);

            const fileInput = document.getElementById('restore_upload_input');
            fileInput.name = 'backup_file';
            form.appendChild(fileInput);

            document.body.appendChild(form);
            form.submit();
        }
    };
}
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../../layouts/admin.php';
?>
