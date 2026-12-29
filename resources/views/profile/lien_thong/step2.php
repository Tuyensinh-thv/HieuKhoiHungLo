<?php
$title = "Hồ sơ Đại học Liên thông - Bước 2: Văn bằng & Điểm TBCHT";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'Thông tin cá nhân', 'url' => url('/profile/lien-thong/step1')],
    2 => ['title' => 'Văn bằng & Điểm TBCHT', 'url' => url('/profile/lien-thong/step2')],
    3 => ['title' => 'Đính kèm minh chứng', 'url' => url('/profile/lien-thong/step3')],
    4 => ['title' => 'Ngành ĐK & Hoàn tất', 'url' => url('/profile/lien-thong/step4')]
];
$currentStep = 2;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuẩn ĐH chính quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-graduation-cap"></i> BẬC ĐÀO TẠO ĐẠI HỌC LIÊN THÔNG (VLVH)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">Văn bằng tốt nghiệp & Điểm kết quả học tập</h2>
            <p class="text-white/80 text-sm mt-1">Bước 2/4: Khai báo bằng tốt nghiệp TC/CĐ và điểm trung bình chung toàn khóa (TBCHT)</p>
        </div>

        <!-- Wizard Navigation chuẩn giao diện ĐH chính quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/lien-thong/step2') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: Thông tin văn bằng -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Thông tin văn bằng tốt nghiệp đã có</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Bậc đào tạo đã tốt nghiệp <span class="text-hvu-red">*</span></label>
                            <select name="bac_tot_nghiep" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="cao_dang" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'cao_dang' ? 'selected' : '' ?>>Cao đẳng (CĐ lên ĐH)</option>
                                <option value="trung_cap" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'trung_cap' ? 'selected' : '' ?>>Trung cấp (TC lên ĐH)</option>
                                <option value="dai_hoc" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'dai_hoc' ? 'selected' : '' ?>>Đại học khác (Văn bằng 2)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Trường đã tốt nghiệp <span class="text-hvu-red">*</span></label>
                            <input type="text" name="truong_tot_nghiep" required value="<?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?>"
                                   placeholder="VD: Trường CĐ Y tế Phú Thọ, CĐ Kinh tế..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Ngành đã tốt nghiệp <span class="text-hvu-red">*</span></label>
                            <input type="text" name="nganh_tot_nghiep" required value="<?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?>"
                                   placeholder="VD: Điều dưỡng, Kế toán, Tin học..."
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Năm tốt nghiệp <span class="text-hvu-red">*</span></label>
                            <input type="number" name="nam_tot_nghiep" min="1980" max="<?= max((int)date('Y'), 2027) ?>" required value="<?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? (date('Y') - 1)) ?>"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Hệ đào tạo</label>
                            <select name="he_dao_tao" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="Chính quy" <?= ($hoSo['he_dao_tao'] ?? '') === 'Chính quy' ? 'selected' : '' ?>>Chính quy</option>
                                <option value="Vừa làm vừa học" <?= ($hoSo['he_dao_tao'] ?? '') === 'Vừa làm vừa học' ? 'selected' : '' ?>>Vừa làm vừa học</option>
                                <option value="Liên thông" <?= ($hoSo['he_dao_tao'] ?? '') === 'Liên thông' ? 'selected' : '' ?>>Liên thông</option>
                                <option value="Từ xa" <?= ($hoSo['he_dao_tao'] ?? '') === 'Từ xa' ? 'selected' : '' ?>>Từ xa</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Xếp loại tốt nghiệp</label>
                            <select name="xep_loai_tot_nghiep" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="Xuất sắc" <?= ($hoSo['xep_loai_tot_nghiep'] ?? '') === 'Xuất sắc' ? 'selected' : '' ?>>Xuất sắc</option>
                                <option value="Giỏi" <?= ($hoSo['xep_loai_tot_nghiep'] ?? '') === 'Giỏi' ? 'selected' : '' ?>>Giỏi</option>
                                <option value="Khá" <?= ($hoSo['xep_loai_tot_nghiep'] ?? 'Khá') === 'Khá' ? 'selected' : '' ?>>Khá</option>
                                <option value="Trung bình khá" <?= ($hoSo['xep_loai_tot_nghiep'] ?? '') === 'Trung bình khá' ? 'selected' : '' ?>>Trung bình khá</option>
                                <option value="Trung bình" <?= ($hoSo['xep_loai_tot_nghiep'] ?? '') === 'Trung bình' ? 'selected' : '' ?>>Trung bình</option>
                            </select>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Điểm TBCHT & Ưu tiên -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Điểm trung bình chung toàn khóa (TBCHT) & Ưu tiên</h3>
                    </div>

                    <div class="bg-red-50/50 p-6 rounded-2xl border border-red-100 mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Thang điểm bảng điểm <span class="text-hvu-red">*</span></label>
                                <select name="thang_diem" id="thang_diem_lt" onchange="updateLtScoreHelper()" required class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                    <option value="10" <?= ($hoSo['thang_diem'] ?? '10') == '10' ? 'selected' : '' ?>>Thang điểm 10 (0.0 - 10.0)</option>
                                    <option value="4" <?= ($hoSo['thang_diem'] ?? '') == '4' ? 'selected' : '' ?>>Thang điểm 4 (GPA 0.0 - 4.0)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Điểm TBCHT ghi trên bảng điểm <span class="text-hvu-red">*</span></label>
                                <input type="number" step="0.01" min="0" name="diem_tbcht" id="diem_tbcht" required value="<?= htmlspecialchars($hoSo['diem_tbcht'] ?? '') ?>"
                                       placeholder="VD: 7.65 (Thang 10) hoặc 3.12 (Thang 4)"
                                       class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Khu vực ưu tiên</label>
                            <select name="khu_vuc" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="KV1" <?= ($hoSo['khu_vuc'] ?? 'KV1') === 'KV1' ? 'selected' : '' ?>>KV1 (+0.75 điểm)</option>
                                <option value="KV2_NT" <?= ($hoSo['khu_vuc'] ?? '') === 'KV2_NT' ? 'selected' : '' ?>>KV2 Nông thôn (+0.5 điểm)</option>
                                <option value="KV2" <?= ($hoSo['khu_vuc'] ?? '') === 'KV2' ? 'selected' : '' ?>>KV2 (+0.25 điểm)</option>
                                <option value="KV3" <?= ($hoSo['khu_vuc'] ?? '') === 'KV3' ? 'selected' : '' ?>>KV3 (0 điểm)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Đối tượng ưu tiên</label>
                            <select name="doi_tuong_uu_tien" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="0" <?= ($hoSo['doi_tuong_uu_tien'] ?? '0') === '0' ? 'selected' : '' ?>>Không thuộc đối tượng ưu tiên (0đ)</option>
                                <option value="01" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '01' ? 'selected' : '' ?>>Đối tượng 01 (+2.0 điểm)</option>
                                <option value="02" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '02' ? 'selected' : '' ?>>Đối tượng 02 (+2.0 điểm)</option>
                                <option value="03" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '03' ? 'selected' : '' ?>>Đối tượng 03 (+2.0 điểm)</option>
                                <option value="04" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '04' ? 'selected' : '' ?>>Đối tượng 04 (+2.0 điểm)</option>
                                <option value="05" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '05' ? 'selected' : '' ?>>Đối tượng 05 (+1.0 điểm)</option>
                                <option value="06" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '06' ? 'selected' : '' ?>>Đối tượng 06 (+1.0 điểm)</option>
                            </select>
                        </div>
                    </div>
                </section>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/lien-thong/step1') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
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
function updateLtScoreHelper() {
    const scale = document.getElementById('thang_diem_lt').value;
    const input = document.getElementById('diem_tbcht');
    if (scale === '4') {
        input.max = 4.0;
        input.placeholder = "VD: 3.15";
    } else {
        input.max = 10.0;
        input.placeholder = "VD: 7.65";
    }
}
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
