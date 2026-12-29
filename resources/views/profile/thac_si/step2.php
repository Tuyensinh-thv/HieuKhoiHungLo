<?php
$title = "Hồ sơ Thạc sĩ - Bước 2: Văn bằng Đại học";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'Cá nhân & Công tác', 'url' => url('/profile/thac-si/step1')],
    2 => ['title' => 'Văn bằng ĐH', 'url' => url('/profile/thac-si/step2')],
    3 => ['title' => 'Ngoại ngữ & Ưu tiên', 'url' => url('/profile/thac-si/step3')],
    4 => ['title' => 'Đính kèm hồ sơ', 'url' => url('/profile/thac-si/step4')],
    5 => ['title' => 'Chuyên ngành & Hoàn tất', 'url' => url('/profile/thac-si/step5')]
];
$currentStep = 2;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuẩn ĐH chính quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-graduation-cap"></i> BẬC ĐÀO TẠO THẠC SĨ (SAU ĐẠI HỌC)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">Văn bằng & Kết quả tốt nghiệp đại học</h2>
            <p class="text-white/80 text-sm mt-1">Bước 2/5: Khai báo bằng cử nhân/kỹ sư và điểm tốt nghiệp (chiếm 70% điểm xét tuyển)</p>
        </div>

        <!-- Wizard Navigation chuẩn giao diện ĐH chính quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/thac-si/step2') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: Thông tin văn bằng -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Thông tin văn bằng tốt nghiệp đại học</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="truong_tot_nghiep" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Trường tốt nghiệp đại học <span class="text-hvu-red" aria-hidden="true">*</span></label>
                            <input id="truong_tot_nghiep" type="text" name="truong_tot_nghiep" autocomplete="organization" enterkeyhint="next" required value="<?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?>"
                                   placeholder="Nhập tên trường Đại học tốt nghiệp (VD: Trường Đại học Hùng Vương...)"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label for="nganh_tot_nghiep" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Ngành tốt nghiệp đại học <span class="text-hvu-red" aria-hidden="true">*</span></label>
                            <input id="nganh_tot_nghiep" type="text" name="nganh_tot_nghiep" enterkeyhint="next" required value="<?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?>"
                                   placeholder="VD: Công nghệ thông tin, Sư phạm Toán, Quản trị kinh doanh..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Năm tốt nghiệp ĐH <span class="text-hvu-red">*</span></label>
                            <input type="number" name="nam_tot_nghiep" min="1970" max="<?= max((int)date('Y'), 2027) ?>" required value="<?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? (date('Y') - 1)) ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Hệ đào tạo ĐH <span class="text-hvu-red">*</span></label>
                            <select name="he_dao_tao_dh" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="Chính quy" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Chính quy' ? 'selected' : '' ?>>Chính quy</option>
                                <option value="Vừa làm vừa học" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Vừa làm vừa học' ? 'selected' : '' ?>>Vừa làm vừa học</option>
                                <option value="Liên thông" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Liên thông' ? 'selected' : '' ?>>Liên thông</option>
                                <option value="Văn bằng 2" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Văn bằng 2' ? 'selected' : '' ?>>Văn bằng 2</option>
                                <option value="Từ xa" <?= ($hoSo['he_dao_tao_dh'] ?? '') === 'Từ xa' ? 'selected' : '' ?>>Từ xa / Trực tuyến</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Xếp loại tốt nghiệp ĐH <span class="text-hvu-red">*</span></label>
                            <select name="loai_tot_nghiep" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="Xuất sắc" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Xuất sắc' ? 'selected' : '' ?>>Xuất sắc</option>
                                <option value="Giỏi" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Giỏi' ? 'selected' : '' ?>>Giỏi</option>
                                <option value="Khá" <?= ($hoSo['loai_tot_nghiep'] ?? 'Khá') === 'Khá' ? 'selected' : '' ?>>Khá</option>
                                <option value="Trung bình khá" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Trung bình khá' ? 'selected' : '' ?>>Trung bình khá</option>
                                <option value="Trung bình" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Trung bình' ? 'selected' : '' ?>>Trung bình</option>
                            </select>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Điểm tốt nghiệp (Thang 10 & Thang 4) -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Điểm tốt nghiệp toàn khóa</h3>
                    </div>

                    <div class="bg-red-50/50 p-6 rounded-2xl border border-red-100 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="diem_tb_toan_khoa" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Điểm TBC toàn khóa (Thang 10) <span class="text-hvu-red">*</span></label>
                                <input type="number" step="0.01" min="0" max="10" name="diem_tb_toan_khoa" id="diem_tb_toan_khoa" required value="<?= htmlspecialchars($hoSo['diem_tb_toan_khoa'] ?? '') ?>"
                                       placeholder="VD: 7.85"
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                            <div>
                                <label for="diem_tb_thang_4" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Điểm TBC toàn khóa (Thang 4 - nếu có)</label>
                                <input type="number" step="0.01" min="0" max="4" name="diem_tb_thang_4" id="diem_tb_thang_4" value="<?= htmlspecialchars($hoSo['diem_tb_thang_4'] ?? '') ?>"
                                       oninput="autoConvertGpa4To10(this.value)"
                                       placeholder="VD: 3.25"
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-3 flex items-center">
                            <i class="fas fa-info-circle text-hvu-red mr-1.5"></i> Nếu nhập Thang 4 khi Thang 10 đang trống, hệ thống tự ước lượng quy đổi tham chiếu (Thang 4 × 2.5). Bạn có thể điều chỉnh lại đúng theo bảng điểm.
                        </p>
                    </div>

                    <!-- Phân loại ngành dự tuyển so với ĐH -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Mối quan hệ giữa ngành tốt nghiệp ĐH và chuyên ngành Thạc sĩ dự tuyển</label>
                        <select name="loai_nganh_tot_nghiep" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            <option value="nganh_dung" <?= ($hoSo['loai_nganh_tot_nghiep'] ?? 'nganh_dung') === 'nganh_dung' ? 'selected' : '' ?>>Đúng ngành / Ngành phù hợp (Không cần học bổ sung kiến thức)</option>
                            <option value="nganh_gan" <?= ($hoSo['loai_nganh_tot_nghiep'] ?? '') === 'nganh_gan' ? 'selected' : '' ?>>Ngành gần (Cần học bổ sung kiến thức theo quy định)</option>
                            <option value="nganh_khac" <?= ($hoSo['loai_nganh_tot_nghiep'] ?? '') === 'nganh_khac' ? 'selected' : '' ?>>Ngành khác (Cần học bổ sung kiến thức trước khi dự tuyển)</option>
                        </select>
                    </div>
                </section>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/thac-si/step1') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Quay lại Bước 1
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        Lưu và tiếp tục Bước 3 <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function autoConvertGpa4To10(val) {
    const gpa4 = parseFloat(val);
    const input10 = document.getElementById('diem_tb_toan_khoa');
    if (!input10 || isNaN(gpa4) || gpa4 <= 0 || gpa4 > 4) return;
    if (!input10.dataset.userEdited || input10.value === '') {
        input10.value = Math.min(10, gpa4 * 2.5).toFixed(2);
    }
}
document.getElementById('diem_tb_toan_khoa')?.addEventListener('input', function () {
    this.dataset.userEdited = this.value !== '' ? '1' : '';
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
