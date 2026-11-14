<?php
$title = "Hồ sơ Thạc sĩ - Bước 2: Văn bằng Đại học";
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
            <span class="text-indigo-700 font-semibold">Bước 2: Văn bằng ĐH</span>
        </nav>

        <!-- Progress Steps Bar -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6 shadow-sm">
            <div class="grid grid-cols-5 gap-2 text-center text-xs">
                <a href="<?= url('/profile/thac-si/step1') ?>" class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 1. Cá nhân & Công tác
                </a>
                <div class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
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
                    <i class="fas fa-graduation-cap text-indigo-600 mr-2"></i> Văn bằng & Kết quả tốt nghiệp đại học
                </h2>
                <span class="text-xs text-gray-500">Bước 2 / 5</span>
            </div>

            <form method="POST" action="<?= url('/profile/thac-si/step2') ?>" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Trường Đại học tốt nghiệp <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="truong_tot_nghiep" required
                               placeholder="Ví dụ: Trường Đại học Hùng Vương"
                               value="<?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Ngành tốt nghiệp đại học <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nganh_tot_nghiep" required
                               placeholder="Ví dụ: Sư phạm Toán học / Quản trị kinh doanh"
                               value="<?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Hệ đào tạo đại học <span class="text-red-500">*</span>
                        </label>
                        <select name="he_dao_tao_dh" required class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                            <option value="Chính quy" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Chính quy' ? 'selected' : '' ?>>Chính quy</option>
                            <option value="Vừa làm vừa học" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Vừa làm vừa học' ? 'selected' : '' ?>>Vừa làm vừa học / Tại chức</option>
                            <option value="Liên thông" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Liên thông' ? 'selected' : '' ?>>Liên thông đại học</option>
                            <option value="Văn bằng 2" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Văn bằng 2' ? 'selected' : '' ?>>Văn bằng 2</option>
                            <option value="Từ xa" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Từ xa' ? 'selected' : '' ?>>Đào tạo từ xa</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Năm tốt nghiệp đại học <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="1980" max="<?= date('Y') ?>" name="nam_tot_nghiep" required
                               value="<?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? date('Y')) ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Loại tốt nghiệp đại học <span class="text-red-500">*</span>
                        </label>
                        <select name="loai_tot_nghiep" required class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                            <option value="Xuất sắc" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Xuất sắc' ? 'selected' : '' ?>>Xuất sắc</option>
                            <option value="Giỏi" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Giỏi' ? 'selected' : '' ?>>Giỏi</option>
                            <option value="Khá" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Khá' ? 'selected' : '' ?>>Khá</option>
                            <option value="Trung bình khá" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Trung bình khá' ? 'selected' : '' ?>>Trung bình khá</option>
                            <option value="Trung bình" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Trung bình' ? 'selected' : '' ?>>Trung bình</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Điểm trung bình toàn khóa (thang 10) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" step="0.01" min="0" max="10" name="diem_tb_toan_khoa" required
                               placeholder="Ví dụ: 7.85 (Điểm quy đổi thang 10)"
                               value="<?= htmlspecialchars($hoSo['diem_tb_toan_khoa'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm font-semibold text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        <p class="text-[11px] text-gray-500 mt-1">Căn cứ theo Bảng điểm tốt nghiệp đại học toàn khóa (chiếm tỷ trọng 60% tổng điểm xét).</p>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/thac-si/step1') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Quay lại Bước 1
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 shadow-sm transition">
                        Lưu và sang Bước 3 <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
