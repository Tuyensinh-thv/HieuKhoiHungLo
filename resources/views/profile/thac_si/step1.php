<?php
$title = "Hồ sơ Thạc sĩ - Bước 1: Thông tin cá nhân & Công tác";
include __DIR__ . '/../../layouts/header.php';
?>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center text-xs text-gray-500 mb-6 space-x-2">
            <a href="<?= url('/profile/select-program') ?>" class="hover:text-indigo-700">Tuyển sinh</a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Sau đại học (Thạc sĩ)</span>
            <span>/</span>
            <span class="text-indigo-700 font-semibold">Bước 1: Thông tin & Công tác</span>
        </nav>

        <!-- Progress Steps Bar -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6 shadow-sm">
            <div class="grid grid-cols-5 gap-2 text-center text-xs">
                <div class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    1. Cá nhân & Công tác
                </div>
                <div class="border-b-2 border-gray-200 pb-2 text-gray-400">
                    2. Văn bằng ĐH
                </div>
                <div class="border-b-2 border-gray-200 pb-2 text-gray-400">
                    3. Ngoại ngữ & Ưu tiên
                </div>
                <div class="border-b-2 border-gray-200 pb-2 text-gray-400">
                    4. Đính kèm hồ sơ
                </div>
                <div class="border-b-2 border-gray-200 pb-2 text-gray-400">
                    5. Chuyên ngành & Hoàn tất
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex justify-between items-center">
                <h2 class="text-base font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-user-tie text-indigo-600 mr-2"></i> Thông tin nhân thân & Quá trình công tác
                </h2>
                <span class="text-xs text-gray-500">Mẫu Sơ yếu lý lịch chuẩn HVU</span>
            </div>

            <form method="POST" action="<?= url('/profile/thac-si/step1') ?>" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <!-- Section 1: Cá nhân -->
                <div>
                    <h3 class="text-xs font-semibold text-gray-900 uppercase tracking-wider mb-3">1. Thông tin cá nhân cơ bản</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Họ và tên <span class="text-red-500">*</span></label>
                            <input type="text" name="fullname" required value="<?= htmlspecialchars($user['ho_va_ten'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Ngày sinh <span class="text-red-500">*</span></label>
                            <input type="date" name="dob" required value="<?= htmlspecialchars($user['ngay_sinh'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Giới tính <span class="text-red-500">*</span></label>
                            <select name="gender" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                                <option value="Nam" <?= ($user['gioi_tinh'] ?? '') === 'Nam' ? 'selected' : '' ?>>Nam</option>
                                <option value="Nữ" <?= ($user['gioi_tinh'] ?? '') === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Dân tộc <span class="text-red-500">*</span></label>
                            <input type="text" name="dan_toc" required value="<?= htmlspecialchars($user['dan_toc'] ?? 'Kinh') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Tôn giáo</label>
                            <input type="text" name="ton_giao" value="<?= htmlspecialchars($hoSo['ton_giao'] ?? 'Không') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Tình trạng sức khỏe</label>
                            <input type="text" name="tinh_trang_suc_khoe" value="<?= htmlspecialchars($hoSo['tinh_trang_suc_khoe'] ?? 'Tốt') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Ngày kết nạp Đảng CSVN (nếu có)</label>
                            <input type="date" name="ngay_vao_dang" value="<?= htmlspecialchars($hoSo['ngay_vao_dang'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Điện thoại di động <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" required value="<?= htmlspecialchars($user['dien_thoai'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email liên hệ <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Chỗ ở hiện nay / Hộ khẩu thường trú <span class="text-red-500">*</span></label>
                            <input type="text" name="address" required value="<?= htmlspecialchars($user['dia_chi_thuong_tru'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Công tác -->
                <div class="border-t border-gray-200 pt-5">
                    <h3 class="text-xs font-semibold text-gray-900 uppercase tracking-wider mb-3">2. Đối tượng dự tuyển & Đơn vị công tác</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Đối tượng dự tuyển <span class="text-red-500">*</span></label>
                            <select name="doi_tuong_du_thi" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                                <option value="tu_do" <?= ($hoSo['doi_tuong_du_thi'] ?? '') === 'tu_do' ? 'selected' : '' ?>>Thí sinh tự do</option>
                                <option value="cu_di_hoc" <?= ($hoSo['doi_tuong_du_thi'] ?? '') === 'cu_di_hoc' ? 'selected' : '' ?>>Cán bộ, CC, VC cử đi học</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Thuộc diện cán bộ</label>
                            <select name="dien_can_bo" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                                <option value="">-- Chọn diện cán bộ --</option>
                                <option value="bien_che" <?= ($hoSo['dien_can_bo'] ?? '') === 'bien_che' ? 'selected' : '' ?>>Biên chế</option>
                                <option value="hop_dong" <?= ($hoSo['dien_can_bo'] ?? '') === 'hop_dong' ? 'selected' : '' ?>>Hợp đồng lao động</option>
                                <option value="tu_do" <?= ($hoSo['dien_can_bo'] ?? '') === 'tu_do' ? 'selected' : '' ?>>Tự do</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Thâm niên công tác sau ĐH (năm)</label>
                            <input type="number" min="0" max="50" name="tham_nien_nam" value="<?= htmlspecialchars($hoSo['tham_nien_nam'] ?? 0) ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Cơ quan / Đơn vị công tác</label>
                            <input type="text" name="co_quan_cong_tac" placeholder="Ví dụ: Trường THPT Hùng Vương" value="<?= htmlspecialchars($hoSo['co_quan_cong_tac'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Chức vụ hiện tại</label>
                            <input type="text" name="chuc_vu" placeholder="Ví dụ: Giáo viên / Chuyên viên" value="<?= htmlspecialchars($hoSo['chuc_vu'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Điện thoại cơ quan</label>
                            <input type="tel" name="dien_thoai_co_quan" value="<?= htmlspecialchars($hoSo['dien_thoai_co_quan'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Gia đình (theo mẫu phôi Sơ yếu lý lịch) -->
                <div class="border-t border-gray-200 pt-5">
                    <h3 class="text-xs font-semibold text-gray-900 uppercase tracking-wider mb-3">3. Hoàn cảnh gia đình (Phục vụ xuất mẫu Sơ yếu lý lịch)</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-3">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Họ tên Bố</label>
                            <input type="text" name="ho_ten_bo" value="<?= htmlspecialchars($hoSo['ho_ten_bo'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Năm sinh</label>
                            <input type="number" name="nam_sinh_bo" value="<?= htmlspecialchars($hoSo['nam_sinh_bo'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Nghề nghiệp</label>
                            <input type="text" name="nghe_nghiep_bo" value="<?= htmlspecialchars($hoSo['nghe_nghiep_bo'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-3">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Họ tên Mẹ</label>
                            <input type="text" name="ho_ten_me" value="<?= htmlspecialchars($hoSo['ho_ten_me'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Năm sinh</label>
                            <input type="number" name="nam_sinh_me" value="<?= htmlspecialchars($hoSo['nam_sinh_me'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Nghề nghiệp</label>
                            <input type="text" name="nghe_nghiep_me" value="<?= htmlspecialchars($hoSo['nghe_nghiep_me'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Họ tên Vợ / Chồng (nếu có)</label>
                            <input type="text" name="ho_ten_vo_chong" value="<?= htmlspecialchars($hoSo['ho_ten_vo_chong'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Năm sinh</label>
                            <input type="number" name="nam_sinh_vo_chong" value="<?= htmlspecialchars($hoSo['nam_sinh_vo_chong'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                        <div>
                            <label class="block text-[11px] font-medium text-gray-600 mb-1">Nghề nghiệp</label>
                            <input type="text" name="nghe_nghiep_vo_chong" value="<?= htmlspecialchars($hoSo['nghe_nghiep_vo_chong'] ?? '') ?>" class="w-full px-2.5 py-1.5 border border-gray-300 rounded text-xs text-gray-900">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/select-program') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Chọn bậc khác
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 shadow-sm transition">
                        Lưu và sang Bước 2 <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
