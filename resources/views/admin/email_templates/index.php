<?php $title = 'Mẫu Email - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-6xl mx-auto">
    <header class="mb-5 flex justify-between items-center">
        <div>
            <a href="<?= url('/admin/settings/email') ?>" class="text-sm text-gray-500 hover:text-gray-700 transition inline-flex items-center mb-1.5">
                <i class="fas fa-arrow-left mr-1.5"></i> Cấu hình Email
            </a>
            <h2 class="text-lg font-medium text-gray-900">Quản lý Mẫu Email</h2>
        </div>
        <a href="<?= url('/admin/settings/email-templates/create') ?>" 
           class="px-4 py-2 text-sm font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md shadow-sm transition flex items-center">
            <i class="fas fa-plus mr-2"></i> Thêm mẫu mới
        </a>
    </header>

    <?php if (!empty($_GET['msg']) && $_GET['msg'] == 'saved'): ?>
        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded-md flex items-center text-sm">
            <i class="fas fa-check-circle mr-2 text-green-600"></i> Đã lưu mẫu email!
        </div>
    <?php endif; ?>
    <?php if (!empty($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded-md flex items-center text-sm">
            <i class="fas fa-trash-alt mr-2 text-green-600"></i> Đã xóa mẫu email thành công!
        </div>
    <?php endif; ?>
    <?php if (!empty($_GET['error'])): ?>
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-800 rounded-md flex items-center text-sm">
            <i class="fas fa-exclamation-circle mr-2 text-red-600"></i>
            <?php
            switch($_GET['error']) {
                case 'not_found': echo 'Không tìm thấy mẫu email!'; break;
                case 'system_protected': echo 'Không thể xóa mẫu email hệ thống!'; break;
                case 'code_exists': echo 'Mã mẫu email đã tồn tại!'; break;
                case 'invalid': echo 'Thông tin không hợp lệ!'; break;
                default: echo 'Có lỗi xảy ra!'; break;
            }
            ?>
        </div>
    <?php endif; ?>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="bg-gray-50 border-b border-gray-200 px-6 py-4">
            <h3 class="text-sm font-medium text-gray-900 flex items-center">
                <i class="fas fa-envelope-open-text mr-2 text-blue-700"></i> Danh sách Mẫu Email
            </h3>
        </div>
        
        <div class="divide-y divide-gray-200">
            <?php foreach ($templates as $tpl): ?>
            <div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-3 mb-1">
                        <span class="px-2 py-0.5 bg-gray-100 text-gray-700 text-xs font-medium rounded"><?= htmlspecialchars($tpl['slug']) ?></span>
                        <h4 class="text-sm font-medium text-gray-900"><?= htmlspecialchars($tpl['name']) ?></h4>
                    </div>
                    <p class="text-sm text-gray-500"><?= htmlspecialchars($tpl['subject']) ?></p>
                    <p class="text-xs text-gray-400 mt-1">
                        <i class="fas fa-code mr-1"></i> Biến: <code class="bg-gray-100 px-1 rounded text-xs"><?= htmlspecialchars($tpl['variables'] ?? '') ?></code>
                    </p>
                </div>
                <div class="flex items-center space-x-2 ml-4 flex-shrink-0">
                    <a href="<?= url('/admin/settings/email-templates/preview?slug=' . $tpl['slug']) ?>" target="_blank" 
                       class="px-3 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 rounded-md transition">
                        <i class="fas fa-eye mr-1"></i> Xem thử
                    </a>
                    <a href="<?= url('/admin/settings/email-templates/edit?id=' . $tpl['id']) ?>" 
                       class="px-3 py-1.5 text-xs font-medium text-white bg-blue-700 hover:bg-blue-800 rounded-md shadow-sm transition">
                        <i class="fas fa-edit mr-1"></i> Chỉnh sửa
                    </a>
                    <?php if (($tpl['type'] ?? 'system') !== 'system'): ?>
                    <a href="<?= url('/admin/settings/email-templates/delete?id=' . $tpl['id']) ?>" 
                       onclick="return confirm('Bạn có chắc chắn muốn xóa mẫu email này không? Hành động này không thể hoàn tác.')"
                       class="px-3 py-1.5 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded-md shadow-sm transition">
                        <i class="fas fa-trash-alt mr-1"></i> Xóa
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($templates)): ?>
            <div class="p-10 text-center text-gray-400">
                <i class="fas fa-inbox text-4xl mb-3"></i>
                <p class="text-sm">Chưa có mẫu email nào. Vui lòng chạy migration.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Help Card -->
    <div class="mt-5 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h4 class="text-sm font-medium text-blue-800 flex items-center mb-2">
            <i class="fas fa-info-circle mr-2"></i> Hướng dẫn
        </h4>
        <ul class="text-sm text-blue-700 space-y-1">
            <li>• Sử dụng <code class="bg-blue-100 px-1 rounded text-xs">{{tên_biến}}</code> để chèn dữ liệu động vào email.</li>
            <li>• Xem danh sách biến có sẵn ở mỗi template.</li>
            <li>• Nhấn "Xem thử" để xem trước email với dữ liệu mẫu.</li>
        </ul>
    </div>
</div>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
