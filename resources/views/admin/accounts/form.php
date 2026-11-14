<?php 
$title = (isset($account['id']) ? 'Cập nhật tài khoản' : 'Thêm tài khoản mới') . ' - Admin';
ob_start(); 
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-6">
    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <nav class="flex items-center text-xs text-gray-500 mb-2 space-x-2">
            <a href="<?= url('/admin/dashboard') ?>" class="hover:text-blue-700 transition">Hệ thống</a>
            <span>/</span>
            <a href="<?= url('/admin/accounts') ?>" class="hover:text-blue-700 transition">Tài khoản Admin</a>
            <span>/</span>
            <span class="text-gray-900 font-medium"><?= isset($account['id']) ? 'Cập nhật' : 'Thêm mới' ?></span>
        </nav>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-medium text-gray-900">
                    <?= isset($account['id']) ? 'Cập nhật tài khoản quản trị' : 'Thêm tài khoản quản trị mới' ?>
                </h1>
                <p class="text-sm text-gray-500 mt-0.5">Khai báo thông tin đăng nhập, vai trò nhiệm vụ và phân bổ quyền hạn trực tiếp.</p>
            </div>
            <a href="<?= url('/admin/accounts') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-md shadow-sm transition">
                <i class="fas fa-arrow-left text-xs"></i>
                <span>Quay lại danh sách</span>
            </a>
        </div>
    </div>

    <form action="<?= url($account['id'] ?? null ? '/admin/accounts/update' : '/admin/accounts/store') ?>" method="POST">
        <input type="hidden" name="csrf_token" value="<?= (string) $this->csrfToken() ?>">
        <?php if (isset($account['id'])): ?>
            <input type="hidden" name="id" value="<?= $account['id'] ?>">
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 rounded-md text-rose-800 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle text-rose-600"></i>
                <span><?= htmlspecialchars((string) ($error ?? "")) ?></span>
            </div>
        <?php endif; ?>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden divide-y divide-gray-200">
            <!-- 1. Thông tin đăng nhập -->
            <div class="p-6 space-y-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-6 h-6 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-xs">
                        <i class="fas fa-user-lock"></i>
                    </span>
                    <h2 class="text-base font-medium text-gray-900">1. Thông tin tài khoản</h2>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Tên đăng nhập <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="username" value="<?= htmlspecialchars($account['ten_dang_nhap'] ?? '') ?>" 
                               <?= isset($account['id']) ? 'disabled class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-md text-sm font-mono text-gray-500 cursor-not-allowed"' : 'required placeholder="VD: canbo_xettuyen" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition"' ?>>
                        <?php if(isset($account['id'])): ?><input type="hidden" name="username" value="<?= $account['ten_dang_nhap'] ?>"><?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Họ và tên cán bộ <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="fullname" value="<?= htmlspecialchars($account['ho_ten'] ?? '') ?>" required 
                               placeholder="VD: Nguyễn Văn A"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Mật khẩu truy cập <?= isset($account['id']) ? '<span class="text-gray-400 font-normal">(Để trống nếu không đổi)</span>' : '<span class="text-rose-500">*</span>' ?>
                        </label>
                        <input type="password" name="password" autocomplete="new-password" <?= isset($account['id']) ? '' : 'required' ?> 
                               placeholder="••••••••"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Vai trò mặc định (Role)
                        </label>
                        <select name="role_id" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600 transition">
                            <option value="">-- Không chọn vai trò (Chỉ dùng quyền tích bên dưới) --</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>" <?= (isset($account['role_id']) && $account['role_id'] == $role['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($role['display_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 2. Phân quyền chức năng -->
            <div class="p-6 space-y-3">
                <div class="flex items-center gap-2 mb-1">
                    <span class="w-6 h-6 rounded bg-blue-100 text-blue-700 flex items-center justify-center text-xs">
                        <i class="fas fa-tasks"></i>
                    </span>
                    <h2 class="text-base font-medium text-gray-900">2. Phân quyền trực tiếp theo chức năng</h2>
                </div>
                <p class="text-xs text-gray-500 mb-2">Tài khoản sẽ được cấp các quyền tương ứng bên dưới ngoài quyền của Vai trò:</p>

                <?php 
                    $currentPerms = json_decode($account['permissions'] ?? '[]', true);
                    $modules = [
                        'all' => ['label' => 'Toàn quyền quản trị hệ thống (Super Admin)', 'desc' => 'Cho phép truy cập toàn bộ các chức năng và cấu hình'],
                        'dashboard' => ['label' => 'Xem Trang tổng quan (Dashboard)', 'desc' => 'Xem thống kê hồ sơ, biểu đồ tỷ lệ nhập học'],
                        'review' => ['label' => 'Xét duyệt hồ sơ thí sinh', 'desc' => 'Duyệt học bạ, minh chứng, điểm thi và xác thực hồ sơ'],
                        'master_data' => ['label' => 'Quản lý danh mục dữ liệu', 'desc' => 'Cấu hình ngành, tổ hợp, trường THPT, môn học'],
                        'posts' => ['label' => 'Quản lý tin tức & thông báo', 'desc' => 'Đăng tải và chỉnh sửa bài viết trên cổng tuyển sinh'],
                        'stats' => ['label' => 'Báo cáo thống kê & Xuất dữ liệu', 'desc' => 'Xuất file kết quả theo mẫu Bộ GD&ĐT'],
                        'accounts' => ['label' => 'Quản lý tài khoản quản trị viên', 'desc' => 'Tạo mới, phân quyền và khóa tài khoản']
                    ];
                ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <?php foreach($modules as $key => $m): ?>
                        <label class="flex items-start gap-3 p-3 rounded-md border border-gray-200 bg-gray-50/50 hover:bg-gray-100/60 cursor-pointer transition">
                            <input type="checkbox" name="permissions[]" value="<?= $key ?>" 
                                   <?= in_array($key, $currentPerms) || (isset($account['id']) && $account['id'] == 1 && $key == 'all') ? 'checked' : '' ?>
                                   class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                            <div>
                                <span class="text-xs font-medium text-gray-900 block leading-tight"><?= $m['label'] ?></span>
                                <span class="text-[11px] text-gray-500 block mt-0.5"><?= $m['desc'] ?></span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 3. Trạng thái hoạt động -->
            <div class="p-6">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" id="is_active" value="1" 
                           <?= (!isset($account) || ($account['is_active'] ?? 1)) ? 'checked' : '' ?>
                           <?= (isset($account['id']) && ($account['id'] == 1 || $account['id'] == $_SESSION['admin_id'])) ? 'disabled' : '' ?>
                           class="mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-4 h-4">
                    <div>
                        <span class="text-sm font-medium text-gray-900 block leading-tight">Kích hoạt tài khoản này</span>
                        <span class="text-xs text-gray-500 block mt-0.5">Tài khoản chỉ có thể đăng nhập vào hệ thống khi ở trạng thái kích hoạt.</span>
                    </div>
                </label>
            </div>

            <!-- Footer nút lưu -->
            <div class="px-6 py-4 bg-gray-50 flex items-center justify-end gap-3">
                <a href="<?= url('/admin/accounts') ?>" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium text-sm rounded-md transition shadow-sm">
                    Hủy bỏ
                </a>
                <button type="submit" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-sm rounded-md shadow-sm transition">
                    <?= isset($account['id']) ? 'Lưu thay đổi' : 'Tạo tài khoản' ?>
                </button>
            </div>
        </div>
    </form>
</div>

<?php 
$content = ob_get_clean();
require_once __DIR__ . '/../../layouts/admin.php'; 
?>
