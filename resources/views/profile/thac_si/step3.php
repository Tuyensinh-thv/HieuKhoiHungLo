<?php
$title = "Hồ sơ Thạc sĩ - Bước 3: Ngoại ngữ & Đối tượng ưu tiên";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'Cá nhân & Công tác', 'url' => url('/profile/thac-si/step1')],
    2 => ['title' => 'Văn bằng ĐH', 'url' => url('/profile/thac-si/step2')],
    3 => ['title' => 'Ngoại ngữ & Ưu tiên', 'url' => url('/profile/thac-si/step3')],
    4 => ['title' => 'Đính kèm hồ sơ', 'url' => url('/profile/thac-si/step4')],
    5 => ['title' => 'Chuyên ngành & Hoàn tất', 'url' => url('/profile/thac-si/step5')]
];
$currentStep = 3;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuẩn ĐH chính quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-language"></i> BẬC ĐÀO TẠO THẠC SĨ (SAU ĐẠI HỌC)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">Trình độ ngoại ngữ & Chế độ ưu tiên xét tuyển</h2>
            <p class="text-white/80 text-sm mt-1">Bước 3/5: Chuẩn ngoại ngữ đầu vào B1/VSTEP (chiếm 30% điểm xét tuyển) & Đối tượng ưu tiên</p>
        </div>

        <!-- Wizard Navigation chuẩn giao diện ĐH chính quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/thac-si/step3') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: Năng lực Ngoại ngữ -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Năng lực Ngoại ngữ (Chiếm 30% tổng điểm xét tuyển)</h3>
                    </div>

                    <div class="bg-red-50/50 p-6 rounded-2xl border border-red-100 mb-6 space-y-4">
                        <label class="flex items-center text-sm text-gray-800 font-bold cursor-pointer">
                            <input type="checkbox" name="dien_mien_ngoai_ngu" value="1" id="dien_mien_ngoai_ngu"
                                   <?= !empty($hoSo['dien_mien_ngoai_ngu']) ? 'checked' : '' ?>
                                   onchange="toggleForeignLanguageSection()"
                                   class="w-5 h-5 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span>Tôi thuộc diện MIỄN thi / MIỄN xét ngoại ngữ (Có bằng ĐH chuyên ngành ngoại ngữ, bằng ĐH ở nước ngoài...)</span>
                        </label>
                        <div id="exempt_reason_box" class="<?= !empty($hoSo['dien_mien_ngoai_ngu']) ? '' : 'hidden' ?>">
                            <input type="text" name="ly_do_mien_ngoai_ngu" value="<?= htmlspecialchars($hoSo['ly_do_mien_ngoai_ngu'] ?? '') ?>"
                                   placeholder="Ghi rõ lý do miễn (VD: Tốt nghiệp ĐH ngành Ngôn ngữ Anh, Bằng ĐH học tại nước ngoài...)"
                                   class="w-full px-4 py-2.5 bg-white border border-red-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                        </div>
                    </div>

                    <div id="foreign_lang_details" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Loại chứng chỉ / Văn bằng ngoại ngữ</label>
                                <select name="loai_chung_chi_nn" id="loai_chung_chi_nn" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                    <option value="">-- Chưa có chứng chỉ --</option>
                                    <option value="VSTEP" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'VSTEP' ? 'selected' : '' ?>>VSTEP (Khung 6 bậc VN)</option>
                                    <option value="IELTS" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'IELTS' ? 'selected' : '' ?>>IELTS Academic</option>
                                    <option value="TOEFL iBT" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'TOEFL iBT' ? 'selected' : '' ?>>TOEFL iBT</option>
                                    <option value="TOEIC" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'TOEIC' ? 'selected' : '' ?>>TOEIC (4 kỹ năng / 2 kỹ năng)</option>
                                    <option value="B1 Khung Châu Âu" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'B1 Khung Châu Âu' ? 'selected' : '' ?>>B1 Khung Châu Âu (CEFR)</option>
                                    <option value="Bằng ĐH Ngoại ngữ" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'Bằng ĐH Ngoại ngữ' ? 'selected' : '' ?>>Bằng cử nhân ngành Ngoại ngữ</option>
                                    <option value="Khác" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'Khác' ? 'selected' : '' ?>>Khác</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Điểm / Bậc đạt được</label>
                                <input type="text" name="diem_chung_chi_nn" value="<?= htmlspecialchars($hoSo['diem_chung_chi_nn'] ?? '') ?>"
                                       placeholder="VD: 6.0, Bậc 3 (B1), 550..."
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Ngày cấp chứng chỉ</label>
                                <input type="date" name="ngay_cap_chung_chi" value="<?= htmlspecialchars($hoSo['ngay_cap_chung_chi'] ?? '') ?>"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200">
                            <label class="flex items-center text-sm text-blue-900 font-semibold cursor-pointer">
                                <input type="checkbox" name="dang_ky_thi_b1" value="1"
                                       <?= !empty($hoSo['dang_ky_thi_b1']) ? 'checked' : '' ?>
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mr-3">
                                <span>Chưa có chứng chỉ — Đăng ký dự thi Đánh giá năng lực Tiếng Anh bậc B1 tại Trường Đại học Hùng Vương</span>
                            </label>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Chế độ Ưu tiên -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Đối tượng ưu tiên xét tuyển sau đại học</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_kv1_2nam" value="1" <?= !empty($hoSo['uu_tien_kv1_2nam']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Có thời gian công tác liên tục từ 2 năm trở lên tại KV1</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_thuong_binh" value="1" <?= !empty($hoSo['uu_tien_thuong_binh']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Thương binh, người hưởng chính sách như thương binh</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_con_liet_si" value="1" <?= !empty($hoSo['uu_tien_con_liet_si']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Con liệt sĩ</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_anh_hung" value="1" <?= !empty($hoSo['uu_tien_anh_hung']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Anh hùng lực lượng vũ trang, Anh hùng lao động</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_dan_toc_kv1" value="1" <?= !empty($hoSo['uu_tien_dan_toc_kv1']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Người dân tộc thiểu số có HKTT từ 2 năm trở lên tại KV1</span>
                        </label>
                        <label class="flex items-start p-3.5 rounded-xl border border-gray-200 hover:border-hvu-red bg-gray-50/50 cursor-pointer transition">
                            <input type="checkbox" name="uu_tien_chat_doc_da_cam" value="1" <?= !empty($hoSo['uu_tien_chat_doc_da_cam']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3">
                            <span class="text-sm text-gray-800">Con đẻ của người bị nhiễm chất độc màu da cam</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-3">
                        * Lưu ý: Thí sinh thuộc đối tượng ưu tiên cần chuẩn bị giấy tờ minh chứng để đính kèm ở Bước 4.
                    </p>
                </section>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/thac-si/step2') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Quay lại Bước 2
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        Lưu và tiếp tục Bước 4 <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleForeignLanguageSection() {
    const isExempt = document.getElementById('dien_mien_ngoai_ngu').checked;
    const details = document.getElementById('foreign_lang_details');
    const reasonBox = document.getElementById('exempt_reason_box');
    if (reasonBox) reasonBox.classList.toggle('hidden', !isExempt);
    if (isExempt) {
        details.classList.add('opacity-40', 'pointer-events-none');
    } else {
        details.classList.remove('opacity-40', 'pointer-events-none');
    }
}
document.addEventListener('DOMContentLoaded', toggleForeignLanguageSection);
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
