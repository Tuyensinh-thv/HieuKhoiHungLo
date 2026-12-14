<?php
$title = "Hồ sơ Đại học Liên thông - Bước 3: Đính kèm minh chứng";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'Thông tin cá nhân', 'url' => url('/profile/lien-thong/step1')],
    2 => ['title' => 'Văn bằng & Điểm TBCHT', 'url' => url('/profile/lien-thong/step2')],
    3 => ['title' => 'Đính kèm minh chứng', 'url' => url('/profile/lien-thong/step3')],
    4 => ['title' => 'Ngành ĐK & Hoàn tất', 'url' => url('/profile/lien-thong/step4')]
];
$currentStep = 3;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuẩn ĐH chính quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-file-upload"></i> BẬC ĐÀO TẠO ĐẠI HỌC LIÊN THÔNG (VLVH)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">Tải lên hồ sơ minh chứng</h2>
            <p class="text-white/80 text-sm mt-1">Bước 3/4: Đính kèm bản chụp/scan bằng tốt nghiệp, bảng điểm và minh chứng ưu tiên</p>
        </div>

        <!-- Wizard Navigation chuẩn giao diện ĐH chính quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">
            <form method="POST" action="<?= url('/profile/lien-thong/step3') ?>" enctype="multipart/form-data" class="space-y-10">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <!-- File 1: Bằng tốt nghiệp -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center font-bold text-base">1</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">Bằng tốt nghiệp TC / CĐ <span class="text-hvu-red">*</span></h4>
                                <p class="text-xs text-gray-500">Chụp rõ nét mặt trước có số hiệu bằng</p>
                            </div>
                        </div>
                        <input type="file" name="file_bang_tot_nghiep" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                        <?php if (!empty($hoSo['file_bang_tot_nghiep'])): ?>
                            <div class="mt-3 text-xs text-emerald-700 font-medium flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url('/' . $hoSo['file_bang_tot_nghiep']) ?>" target="_blank" class="ml-1 underline text-hvu-red">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 2: Bảng điểm tốt nghiệp -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center font-bold text-base">2</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">Bảng điểm toàn khóa (TBCHT) <span class="text-hvu-red">*</span></h4>
                                <p class="text-xs text-gray-500">Bảng điểm thể hiện điểm TBCHT hoặc GPA</p>
                            </div>
                        </div>
                        <input type="file" name="file_bang_diem" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                        <?php if (!empty($hoSo['file_bang_diem'])): ?>
                            <div class="mt-3 text-xs text-emerald-700 font-medium flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url('/' . $hoSo['file_bang_diem']) ?>" target="_blank" class="ml-1 underline text-hvu-red">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 3: Minh chứng ưu tiên -->
                    <div class="border-2 border-dashed border-gray-200 hover:border-hvu-red rounded-2xl p-6 bg-gray-50/50 transition">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center font-bold text-base">3</div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">Minh chứng ưu tiên (nếu có)</h4>
                                <p class="text-xs text-gray-500">Giấy xác nhận đối tượng, hộ khẩu vùng khó khăn</p>
                            </div>
                        </div>
                        <input type="file" name="file_minh_chung_uu_tien" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-hvu-red hover:file:bg-red-100 transition">
                        <?php if (!empty($hoSo['file_minh_chung_uu_tien'])): ?>
                            <div class="mt-3 text-xs text-emerald-700 font-medium flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url('/' . $hoSo['file_minh_chung_uu_tien']) ?>" target="_blank" class="ml-1 underline text-hvu-red">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/lien-thong/step2') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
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

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
