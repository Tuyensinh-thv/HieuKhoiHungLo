<?php
$title = "Hồ sơ Thạc sĩ - Bước 3: Ngoại ngữ & Đối tượng ưu tiên";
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
            <span class="text-indigo-700 font-semibold">Bước 3: Ngoại ngữ & Ưu tiên</span>
        </nav>

        <!-- Progress Steps Bar -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6 shadow-sm">
            <div class="grid grid-cols-5 gap-2 text-center text-xs">
                <a href="<?= url('/profile/thac-si/step1') ?>" class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 1. Cá nhân & Công tác
                </a>
                <a href="<?= url('/profile/thac-si/step2') ?>" class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 2. Văn bằng ĐH
                </a>
                <div class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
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
                    <i class="fas fa-language text-indigo-600 mr-2"></i> Trình độ ngoại ngữ & Chế độ ưu tiên xét tuyển
                </h2>
                <span class="text-xs text-gray-500">Chuẩn đầu vào tối thiểu: Bậc 3 (B1)</span>
            </div>

            <form method="POST" action="<?= url('/profile/thac-si/step3') ?>" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <!-- Khối Ngoại ngữ -->
                <div class="bg-indigo-50/40 p-5 rounded-lg border border-indigo-100">
                    <h3 class="text-xs font-semibold text-indigo-900 uppercase tracking-wider mb-3 flex items-center">
                        <i class="fas fa-certificate text-indigo-600 mr-2"></i> 1. Năng lực Ngoại ngữ (Chiếm 30% tổng điểm xét tuyển)
                    </h3>

                    <div class="mb-4">
                        <label class="flex items-center text-xs text-gray-800 font-medium cursor-pointer">
                            <input type="checkbox" name="dien_mien_ngoai_ngu" value="1" id="dien_mien_ngoai_ngu"
                                   <?= !empty($hoSo['dien_mien_ngoai_ngu']) ? 'checked' : '' ?>
                                   class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="ml-2 font-semibold">Thuộc diện miễn ngoại ngữ (Tốt nghiệp ĐH ngành ngôn ngữ nước ngoài hoặc tốt nghiệp ĐH tại nước ngoài)</span>
                        </label>
                    </div>

                    <div id="chung_chi_box" class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-indigo-100 <?= !empty($hoSo['dien_mien_ngoai_ngu']) ? 'opacity-50 pointer-events-none' : '' ?>">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Loại văn bằng / Chứng chỉ</label>
                            <select name="loai_chung_chi_nn" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                                <option value="">-- Chọn loại chứng chỉ --</option>
                                <option value="VSTEP" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'VSTEP' ? 'selected' : '' ?>>VSTEP (Khung năng lực ngoại ngữ VN 6 bậc)</option>
                                <option value="IELTS" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'IELTS' ? 'selected' : '' ?>>IELTS Academic</option>
                                <option value="TOEFL_IBT" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'TOEFL_IBT' ? 'selected' : '' ?>>TOEFL iBT</option>
                                <option value="TOEIC" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'TOEIC' ? 'selected' : '' ?>>TOEIC 4 kỹ năng</option>
                                <option value="KHAC" <?= ($hoSo['loai_chung_chi_nn'] ?? '') === 'KHAC' ? 'selected' : '' ?>>Chứng chỉ quốc tế khác (Cambridge, v.v.)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Bậc đạt được / Điểm thi</label>
                            <input type="text" name="diem_chung_chi_nn" placeholder="Ví dụ: B1 / 5.5 / 550"
                                   value="<?= htmlspecialchars($hoSo['diem_chung_chi_nn'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Ngày cấp chứng chỉ</label>
                            <input type="date" name="ngay_cap_chung_chi"
                                   value="<?= htmlspecialchars($hoSo['ngay_cap_chung_chi'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-indigo-600 focus:border-indigo-600">
                        </div>
                    </div>
                </div>

                <!-- Khối Đối tượng ưu tiên -->
                <div class="border-t border-gray-200 pt-5">
                    <h3 class="text-xs font-semibold text-gray-900 uppercase tracking-wider mb-2">2. Chế độ ưu tiên xét tuyển (Cộng 0.5 điểm)</h3>
                    <p class="text-xs text-gray-500 mb-4">Thí sinh tích chọn diện ưu tiên nếu thỏa mãn (Cần đính kèm minh chứng xác nhận ở Bước 4):</p>

                    <div class="space-y-3">
                        <label class="flex items-start cursor-pointer text-xs text-gray-700">
                            <input type="checkbox" name="uu_tien_kv1_2nam" value="1" <?= !empty($hoSo['uu_tien_kv1_2nam']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-indigo-600 border-gray-300 rounded">
                            <span class="ml-2">Có thời gian công tác liên tục từ 2 năm trở lên tại các xã thuộc vùng có ĐK kinh tế - xã hội đặc biệt khó khăn (KV1).</span>
                        </label>

                        <label class="flex items-start cursor-pointer text-xs text-gray-700">
                            <input type="checkbox" name="uu_tien_thuong_binh" value="1" <?= !empty($hoSo['uu_tien_thuong_binh']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-indigo-600 border-gray-300 rounded">
                            <span class="ml-2">Thương binh, người hưởng chính sách như thương binh.</span>
                        </label>

                        <label class="flex items-start cursor-pointer text-xs text-gray-700">
                            <input type="checkbox" name="uu_tien_con_liet_si" value="1" <?= !empty($hoSo['uu_tien_con_liet_si']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-indigo-600 border-gray-300 rounded">
                            <span class="ml-2">Con liệt sĩ, con đẻ người hoạt động kháng chiến bị nhiễm chất độc hóa học.</span>
                        </label>

                        <label class="flex items-start cursor-pointer text-xs text-gray-700">
                            <input type="checkbox" name="uu_tien_anh_hung" value="1" <?= !empty($hoSo['uu_tien_anh_hung']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-indigo-600 border-gray-300 rounded">
                            <span class="ml-2">Anh hùng lực lượng vũ trang nhân dân, Anh hùng lao động.</span>
                        </label>

                        <label class="flex items-start cursor-pointer text-xs text-gray-700">
                            <input type="checkbox" name="uu_tien_dan_toc_kv1" value="1" <?= !empty($hoSo['uu_tien_dan_toc_kv1']) ? 'checked' : '' ?> class="mt-0.5 w-4 h-4 text-indigo-600 border-gray-300 rounded">
                            <span class="ml-2">Người dân tộc thiểu số có nơi thường trú từ 2 năm trở lên ở vùng có điều kiện kinh tế - xã hội đặc biệt khó khăn.</span>
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/thac-si/step2') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Quay lại Bước 2
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 shadow-sm transition">
                        Lưu và sang Bước 4 <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cbMien = document.getElementById('dien_mien_ngoai_ngu');
    const boxCc = document.getElementById('chung_chi_box');

    cbMien.addEventListener('change', function() {
        if (this.checked) {
            boxCc.classList.add('opacity-50', 'pointer-events-none');
        } else {
            boxCc.classList.remove('opacity-50', 'pointer-events-none');
        }
    });
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
