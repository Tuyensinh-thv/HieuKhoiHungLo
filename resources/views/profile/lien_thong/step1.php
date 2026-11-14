<?php
$title = "Hồ sơ Đại học Liên thông - Bước 1: Thông tin cá nhân";
include __DIR__ . '/../../layouts/header.php';
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center text-xs text-gray-500 mb-6 space-x-2">
            <a href="<?= url('/profile/select-program') ?>" class="hover:text-emerald-700">Tuyển sinh</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Đại học Liên thông</span>
            <span>/</span>
            <span class="text-emerald-700 font-semibold">Bước 1: Thông tin cá nhân</span>
        </nav>

        <!-- Progress Steps Bar -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6 shadow-sm">
            <div class="grid grid-cols-4 gap-2 text-center text-xs">
                <div class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
                    1. Thông tin cá nhân
                </div>
                <div class="border-b-2 border-gray-200 pb-2 text-gray-400">
                    2. Văn bằng & Điểm TBCHT
                </div>
                <div class="border-b-2 border-gray-200 pb-2 text-gray-400">
                    3. Đính kèm minh chứng
                </div>
                <div class="border-b-2 border-gray-200 pb-2 text-gray-400">
                    4. Ngành ĐK & Hoàn tất
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex justify-between items-center">
                <h2 class="text-base font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-id-card text-emerald-600 mr-2"></i> Thông tin cá nhân thí sinh
                </h2>
                <span class="text-xs text-gray-500">Số CCCD: <strong class="text-gray-900 font-mono"><?= htmlspecialchars($user['so_cccd']) ?></strong></span>
            </div>

            <form method="POST" action="<?= url('/profile/lien-thong/step1') ?>" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Họ và tên thí sinh <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="fullname" required
                               value="<?= htmlspecialchars($user['ho_va_ten'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Ngày sinh <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="dob" required
                               value="<?= htmlspecialchars($user['ngay_sinh'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Giới tính <span class="text-red-500">*</span>
                        </label>
                        <select name="gender" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                            <option value="Nam" <?= ($user['gioi_tinh'] ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
                            <option value="Nữ" <?= ($user['gioi_tinh'] ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Dân tộc <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="dan_toc" required
                               value="<?= htmlspecialchars($user['dan_toc'] ?? 'Kinh') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Số điện thoại di động <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone" required
                               value="<?= htmlspecialchars($user['dien_thoai'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Địa chỉ Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" required
                               value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <h3 class="text-xs font-semibold text-gray-900 mb-3 uppercase tracking-wider">Hộ khẩu thường trú & Địa chỉ liên hệ</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Tỉnh / Thành phố thường trú
                            </label>
                            <select name="ma_tinh_thuong_tru" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="">-- Chọn Tỉnh / Thành phố --</option>
                                <?php foreach ($provinces as $p): ?>
                                    <option value="<?= $p['id'] ?>" <?= ($user['ma_tinh_thuong_tru'] ?? '') == $p['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($p['ten_tinh']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Địa chỉ chi tiết (Số nhà, đường/thôn, xã/phường) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="address" required
                                   value="<?= htmlspecialchars($user['dia_chi_thuong_tru'] ?? '') ?>"
                                   placeholder="Ví dụ: Phường Nông Trang, TP Việt Trì, Phú Thọ"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/select-program') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Chọn bậc khác
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md text-sm font-medium hover:bg-emerald-700 shadow-sm transition">
                        Lưu và sang Bước 2 <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
