<?php
$title = "Hồ sơ Đại học Liên thông - Bước 2: Văn bằng & Điểm TBCHT";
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
            <span class="text-emerald-700 font-semibold">Bước 2: Văn bằng & Điểm TBCHT</span>
        </nav>

        <!-- Progress Steps Bar -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6 shadow-sm">
            <div class="grid grid-cols-4 gap-2 text-center text-xs">
                <a href="<?= url('/profile/lien-thong/step1') ?>" class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 1. Thông tin cá nhân
                </a>
                <div class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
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
                    <i class="fas fa-graduation-cap text-emerald-600 mr-2"></i> Văn bằng tốt nghiệp & Điểm kết quả học tập
                </h2>
                <span class="text-xs text-gray-500">Bước 2 / 4</span>
            </div>

            <form method="POST" action="<?= url('/profile/lien-thong/step2') ?>" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Bậc đào tạo đã tốt nghiệp <span class="text-red-500">*</span>
                        </label>
                        <select name="bac_tot_nghiep" required class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                            <option value="cao_dang" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'cao_dang' ? 'selected' : '' ?>>Cao đẳng (CĐ lên ĐH)</option>
                            <option value="trung_cap" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'trung_cap' ? 'selected' : '' ?>>Trung cấp (TC lên ĐH)</option>
                            <option value="dai_hoc" <?= ($hoSo['bac_tot_nghiep'] ?? '') === 'dai_hoc' ? 'selected' : '' ?>>Đại học khác (Văn bằng 2)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Trường đã tốt nghiệp <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="truong_tot_nghiep" required
                               placeholder="Ví dụ: Cao đẳng Sư phạm Phú Thọ"
                               value="<?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Ngành đã tốt nghiệp <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nganh_tot_nghiep" required
                               placeholder="Ví dụ: Tiếng Anh / Giáo dục Mầm non"
                               value="<?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Hệ đào tạo trước đây
                        </label>
                        <input type="text" name="he_dao_tao_cu"
                               placeholder="Ví dụ: Chính quy / Vừa làm vừa học"
                               value="<?= htmlspecialchars($hoSo['he_dao_tao_cu'] ?? 'Chính quy') ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Năm tốt nghiệp <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="nam_tot_nghiep" required min="1970" max="<?= date('Y') ?>"
                               value="<?= htmlspecialchars($hoSo['nam_tot_nghiep'] ?? date('Y')) ?>"
                               class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Xếp loại tốt nghiệp <span class="text-red-500">*</span>
                        </label>
                        <select name="loai_tot_nghiep" required class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                            <option value="Xuất sắc" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Xuất sắc' ? 'selected' : '' ?>>Xuất sắc</option>
                            <option value="Giỏi" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Giỏi' ? 'selected' : '' ?>>Giỏi</option>
                            <option value="Khá" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Khá' ? 'selected' : '' ?>>Khá</option>
                            <option value="Trung bình khá" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Trung bình khá' ? 'selected' : '' ?>>Trung bình khá</option>
                            <option value="Trung bình" <?= ($hoSo['loai_tot_nghiep'] ?? '') === 'Trung bình' ? 'selected' : '' ?>>Trung bình</option>
                        </select>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4 bg-emerald-50/40 p-4 rounded-lg border border-emerald-100">
                    <h3 class="text-xs font-semibold text-emerald-900 mb-3 uppercase tracking-wider flex items-center">
                        <i class="fas fa-calculator text-emerald-600 mr-2"></i> Kết quả học tập & Điểm ưu tiên
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Điểm trung bình chung học tập (TBCHT) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" step="0.01" min="0" max="10" name="diem_tbcht" required id="diem_tbcht"
                                   placeholder="Thang điểm 10 (Ví dụ: 7.65)"
                                   value="<?= htmlspecialchars($hoSo['diem_tbcht'] ?? '') ?>"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm font-semibold text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                            <p class="text-[11px] text-gray-500 mt-1">Điểm TB toàn khóa ghi trong Bảng điểm tốt nghiệp.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Đối tượng ưu tiên (nếu có)
                            </label>
                            <select name="doi_tuong_uu_tien" id="doi_tuong_uu_tien" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="">-- Không có ưu tiên (0.00 điểm) --</option>
                                <option value="01" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '01' ? 'selected' : '' ?>>Đối tượng 01: Người dân tộc thiểu số tại KV1, vùng khó khăn (+0.67 điểm)</option>
                                <option value="02" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '02' ? 'selected' : '' ?>>Đối tượng 02: Công nhân trực tiếp sản xuất (+0.67 điểm)</option>
                                <option value="03" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '03' ? 'selected' : '' ?>>Đối tượng 03: Thương binh, người hưởng chính sách (+0.67 điểm)</option>
                                <option value="04" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '04' ? 'selected' : '' ?>>Đối tượng 04: Con liệt sĩ, con thương binh nặng (+0.67 điểm)</option>
                                <option value="07" <?= ($hoSo['doi_tuong_uu_tien'] ?? '') === '07' ? 'selected' : '' ?>>Đối tượng 07: Người có công, quân nhân xuất ngũ (+0.33 điểm)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-emerald-100 flex items-center justify-between text-xs">
                        <span class="text-emerald-800 font-medium">Công thức xét tuyển: <strong>Điểm XT = Điểm TBCHT + Điểm Đối tượng</strong></span>
                        <span class="text-gray-600">Điểm XT hiện tại: <strong class="text-emerald-700 text-sm" id="diem_xt_preview"><?= number_format(($hoSo['diem_xet_tuyen'] ?? 0), 2) ?></strong></span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">
                        Địa điểm liên kết đào tạo (nếu theo học tại cơ sở liên kết vệ tinh)
                    </label>
                    <input type="text" name="dia_diem_lien_ket"
                           placeholder="Ví dụ: Trung tâm GDTX Tỉnh Phú Thọ (Để trống nếu học tại Trường ĐH Hùng Vương)"
                           value="<?= htmlspecialchars($hoSo['dia_diem_lien_ket'] ?? '') ?>"
                           class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/lien-thong/step1') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Quay lại Bước 1
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md text-sm font-medium hover:bg-emerald-700 shadow-sm transition">
                        Lưu và sang Bước 3 <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputTbcht = document.getElementById('diem_tbcht');
    const selectDt = document.getElementById('doi_tuong_uu_tien');
    const preview = document.getElementById('diem_xt_preview');

    function updatePreview() {
        const tbcht = parseFloat(inputTbcht.value) || 0;
        let ut = 0;
        const val = selectDt.value;
        if (['01', '02', '03', '04'].includes(val)) ut = 0.67;
        else if (val === '07') ut = 0.33;

        preview.textContent = (tbcht + ut).toFixed(2);
    }

    inputTbcht.addEventListener('input', updatePreview);
    selectDt.addEventListener('change', updatePreview);
});
</script>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
