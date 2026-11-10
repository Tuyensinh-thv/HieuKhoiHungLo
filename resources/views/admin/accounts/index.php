<?php $title = 'Quản lý Tài khoản - Admin'; ?>
<?php ob_start(); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Tài khoản Admin</span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">Quản lý Tài khoản Quản trị</h1>
                <p class="text-sm text-gray-500 mt-0.5">Danh sách cán bộ quản trị, phân quyền xử lý và trạng thái hoạt động trên hệ thống.</p>
            </div>
            <a href="<?= url('/admin/accounts/create') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-plus text-xs"></i>
                <span>Thêm tài khoản mới</span>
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
            <span class="text-xs font-medium text-gray-700 uppercase tracking-wider">Danh sách tài khoản cán bộ (<?= count($accounts ?? []) ?>)</span>
            <span class="text-xs text-gray-500">Bảo mật đa lớp & phân quyền RBAC</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm text-gray-900">
                <thead>
                    <tr class="bg-gray-50/75 border-b border-gray-200 text-xs font-medium text-gray-700">
                        <th class="py-3 px-4 w-12 text-center">STT</th>
                        <th class="py-3 px-4 w-48">Tên đăng nhập</th>
                        <th class="py-3 px-4">Họ và tên cán bộ</th>
                        <th class="py-3 px-4">Vai trò / Phân quyền</th>
                        <th class="py-3 px-4 text-center w-36">Trạng thái</th>
                        <th class="py-3 px-4 text-center w-28">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($accounts)): ?>
                        <tr>
                            <td colspan="6" class="py-12 px-4 text-center text-gray-500">
                                <i class="fas fa-user-shield text-3xl text-gray-300 mb-2 block"></i>
                                <span>Chưa có tài khoản nào được khai báo.</span>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($accounts as $idx => $acc): ?>
                            <tr class="hover:bg-gray-50/80 transition">
                                <td class="py-3 px-4 text-center text-gray-500 text-xs font-normal">
                                    <?= $idx + 1 ?>
                                </td>
                                <td class="py-3 px-4 font-mono text-xs font-medium text-blue-800">
                                    @<?= htmlspecialchars($acc['ten_dang_nhap']) ?>
                                </td>
                                <td class="py-3 px-4 font-normal text-gray-900">
                                    <div class="font-medium text-gray-900"><?= htmlspecialchars($acc['ho_ten']) ?></div>
                                    <?php if (!empty($acc['email'])): ?>
                                        <div class="text-xs text-gray-500"><?= htmlspecialchars($acc['email']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 text-xs">
                                    <?php 
                                        $perms = json_decode($acc['permissions'] ?? '[]', true);
                                        if (in_array('all', $perms)) {
                                            echo '<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-purple-50 text-purple-700 border border-purple-200">Toàn quyền (Super Admin)</span>';
                                        } else {
                                            if (empty($perms)) {
                                                echo '<span class="text-gray-400 italic">Chưa gán quyền</span>';
                                            } else {
                                                echo '<span class="text-gray-700 font-normal">' . htmlspecialchars(implode(', ', $perms)) . '</span>';
                                            }
                                        }
                                    ?>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <?php if ($acc['is_active']): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-normal bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            Hoạt động
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-normal bg-gray-100 text-gray-600 border border-gray-200">
                                            Khóa
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="<?= url('/admin/accounts/edit?id=' . $acc['id']) ?>" 
                                           class="px-2 py-1 text-xs font-medium text-blue-700 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 rounded border border-blue-200 transition" title="Chỉnh sửa">
                                            Sửa
                                        </a>
                                        <?php if ($acc['id'] != $_SESSION['admin_id'] && $acc['id'] != 1): ?>
                                            <a href="<?= url('/admin/accounts/delete?id=' . $acc['id']) ?>" 
                                               onclick="return confirm('XÁC NHẬN: Bạn có chắc chắn muốn xóa tài khoản này?')" 
                                               class="px-2 py-1 text-xs font-medium text-rose-700 hover:text-rose-900 bg-rose-50 hover:bg-rose-100 rounded border border-rose-200 transition" title="Xóa">
                                                Xóa
                                            </a>
                                        <?php endif; ?>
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

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
