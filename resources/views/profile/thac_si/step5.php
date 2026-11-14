<?php
$title = "Hồ sơ Thạc sĩ - Bước 5: Chuyên ngành & Hoàn tất";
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
            <span class="text-indigo-700 font-semibold">Bước 5: Chuyên ngành & Hoàn tất</span>
        </nav>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="mb-6 p-4 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-900 text-sm flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2 text-base text-indigo-600"></i>
                    <span><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-indigo-600 hover:text-indigo-800"><i class="fas fa-times"></i></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <!-- Progress Steps Bar -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6 shadow-sm">
            <div class="grid grid-cols-5 gap-2 text-center text-xs">
                <a href="<?= url('/profile/thac-si/step1') ?>" class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 1. Cá nhân & Công tác
                </a>
                <a href="<?= url('/profile/thac-si/step2') ?>" class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 2. Văn bằng ĐH
                </a>
                <a href="<?= url('/profile/thac-si/step3') ?>" class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 3. Ngoại ngữ & Ưu tiên
                </a>
                <a href="<?= url('/profile/thac-si/step4') ?>" class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 4. Đính kèm hồ sơ
                </a>
                <div class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    5. Chuyên ngành & Hoàn tất
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex justify-between items-center">
                <h2 class="text-base font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-file-signature text-indigo-600 mr-2"></i> Lựa chọn chuyên ngành đào tạo Thạc sĩ & Xác nhận
                </h2>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-indigo-100 text-indigo-800">
                    Trạng thái: <?= htmlspecialchars($hoSo['trang_thai'] ?? 'Chờ duyệt') ?>
                </span>
            </div>

            <form method="POST" action="<?= url('/profile/thac-si/step5') ?>" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            Chuyên ngành đăng ký tuyển sinh trình độ Thạc sĩ <span class="text-red-500">*</span>
                        </label>
                        <select name="chuyen_nganh_dang_ky" required class="w-full px-3 py-2.5 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                            <option value="">-- Chọn chuyên ngành Thạc sĩ --</option>
                            <?php foreach ($chuyenNganhs as $cn): ?>
                                <option value="<?= htmlspecialchars($cn['ma_chuyen_nganh']) ?>" <?= ($hoSo['chuyen_nganh_dang_ky'] ?? '') === $cn['ma_chuyen_nganh'] ? 'selected' : '' ?>>
                                    [<?= htmlspecialchars($cn['ma_chuyen_nganh']) ?>] <?= htmlspecialchars($cn['ten_chuyen_nganh']) ?> (Khoa: <?= htmlspecialchars($cn['khoa_quan_ly'] ?? 'Đào tạo Sau đại học') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Chương trình đào tạo <span class="text-red-500">*</span>
                        </label>
                        <select name="chuong_trinh_dao_tao" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                            <option value="ung_dung" <?= ($hoSo['chuong_trinh_dao_tao'] ?? '') === 'ung_dung' ? 'selected' : '' ?>>Định hướng ứng dụng</option>
                            <option value="nghien_cuu" <?= ($hoSo['chuong_trinh_dao_tao'] ?? '') === 'nghien_cuu' ? 'selected' : '' ?>>Định hướng nghiên cứu</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Hình thức học tập <span class="text-red-500">*</span>
                        </label>
                        <select name="he_dao_tao_dang_ky" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                            <option value="chinh_quy" <?= ($hoSo['he_dao_tao_dang_ky'] ?? '') === 'chinh_quy' ? 'selected' : '' ?>>Chính quy</option>
                            <option value="vlvh" <?= ($hoSo['he_dao_tao_dang_ky'] ?? '') === 'vlvh' ? 'selected' : '' ?>>Vừa làm vừa học (Học buổi tối/cuối tuần)</option>
                        </select>
                    </div>
                </div>

                <!-- Bổ sung kiến thức -->
                <div class="p-4 bg-amber-50/60 border border-amber-200 rounded-lg">
                    <label class="flex items-center text-xs font-semibold text-amber-900 cursor-pointer">
                        <input type="checkbox" name="can_hoc_bo_sung" value="1" id="can_hoc_bo_sung"
                               <?= !empty($hoSo['can_hoc_bo_sung']) ? 'checked' : '' ?>
                               class="w-4 h-4 text-amber-600 border-gray-300 rounded focus:ring-amber-500">
                        <span class="ml-2">Đăng ký học bổ sung kiến thức (Dành cho thí sinh tốt nghiệp ngành gần hoặc ngành khác với chuyên ngành đăng ký)</span>
                    </label>
                    <div id="box_mon_bs" class="mt-3 <?= empty($hoSo['can_hoc_bo_sung']) ? 'hidden' : '' ?>">
                        <label class="block text-xs font-medium text-gray-700 mb-1">Danh mục học phần cần bổ sung kiến thức (nếu đã có thông báo hướng dẫn từ Khoa):</label>
                        <textarea name="mon_hoc_bo_sung" rows="2" placeholder="Ví dụ: Triết học Mác-Lênin nâng cao, Phương pháp nghiên cứu khoa học..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md text-xs text-gray-900 focus:ring-amber-500 focus:border-amber-500"><?= htmlspecialchars($hoSo['mon_hoc_bo_sung'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Summary Review Box -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-5">
                    <h3 class="text-xs font-semibold text-gray-900 mb-3 uppercase tracking-wider">Tóm tắt kết quả xét tuyển hồ sơ Thạc sĩ</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-gray-500">Họ và tên:</span>
                            <span class="font-medium text-gray-900 ml-1"><?= htmlspecialchars($user['ho_va_ten']) ?></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Số CCCD:</span>
                            <span class="font-mono text-gray-900 ml-1"><?= htmlspecialchars($user['so_cccd']) ?></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Bằng ĐH tốt nghiệp:</span>
                            <span class="font-medium text-gray-900 ml-1"><?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? 'N/A') ?> (<?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?>)</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Điểm ĐH toàn khóa (x0.6):</span>
                            <span class="font-semibold text-indigo-700 ml-1"><?= number_format($hoSo['diem_tb_toan_khoa'] ?? 0, 2) ?></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Điểm Ngoại ngữ quy đổi (x0.3):</span>
                            <span class="font-semibold text-indigo-700 ml-1"><?= number_format($hoSo['diem_nn_quy_doi'] ?? 0, 2) ?></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Điểm Ưu tiên (x0.1):</span>
                            <span class="font-semibold text-indigo-700 ml-1">+<?= number_format($hoSo['diem_uu_tien'] ?? 0, 2) ?></span>
                        </div>
                        <div class="sm:col-span-2 pt-2 border-t border-gray-200 flex justify-between items-center text-sm">
                            <span class="font-medium text-gray-900">Tổng điểm xét tuyển Thạc sĩ dự kiến:</span>
                            <span class="font-bold text-indigo-700 text-base"><?= number_format($hoSo['diem_xet_tuyen'] ?? 0, 2) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Commitment -->
                <div class="flex items-start">
                    <input type="checkbox" id="commit" required checked class="mt-0.5 w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <label for="commit" class="ml-2 text-xs text-gray-600 leading-relaxed cursor-pointer">
                        Tôi xin cam đoan thực hiện đầy đủ quy định của Hội đồng tuyển sinh Trường Đại học Hùng Vương, chấp hành nghiêm chỉnh quy chế đào tạo trình độ thạc sĩ hiện hành của Bộ GD&ĐT.
                    </label>
                </div>

                <!-- Action Print Forms (If already registered) -->
                <?php if (!empty($hoSo['chuyen_nganh_dang_ky'])): ?>
                    <div class="bg-indigo-50/70 border border-indigo-200 rounded-lg p-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-semibold text-indigo-900">In hồ sơ theo mẫu chuẩn của Trường Đại học Hùng Vương</div>
                            <div class="text-[11px] text-indigo-700">Tải về hoặc in trực tiếp mẫu Đơn đăng ký và Sơ yếu lý lịch tự điền sẵn dữ liệu.</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="<?= url('/profile/thac-si/print-don') ?>" target="_blank"
                               class="inline-flex items-center px-3.5 py-2 bg-indigo-700 text-white rounded-md text-xs font-medium hover:bg-indigo-800 transition shadow-sm">
                                <i class="fas fa-print mr-1.5"></i> In Đơn đăng ký
                            </a>
                            <a href="<?= url('/profile/thac-si/print-ly-lich') ?>" target="_blank"
                               class="inline-flex items-center px-3.5 py-2 bg-white border border-indigo-300 text-indigo-700 rounded-md text-xs font-medium hover:bg-indigo-50 transition shadow-sm">
                                <i class="fas fa-file-alt mr-1.5"></i> In Sơ yếu lý lịch
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/thac-si/step4') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Quay lại Bước 4
                    </a>
                    <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 shadow-sm transition">
                        <i class="fas fa-paper-plane mr-2 text-xs"></i> Cập nhật & Nộp hồ sơ Thạc sĩ
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cbBs = document.getElementById('can_hoc_bo_sung');
    const boxBs = document.getElementById('box_mon_bs');

    cbBs.addEventListener('change', function() {
        if (this.checked) {
            boxBs.classList.remove('hidden');
        } else {
            boxBs.classList.add('hidden');
        }
    });
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
