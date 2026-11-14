<?php
$title = "Hồ sơ Đại học Liên thông - Bước 3: Đính kèm minh chứng";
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
            <span class="text-emerald-700 font-semibold">Bước 3: Đính kèm minh chứng</span>
        </nav>

        <!-- Progress Steps Bar -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6 shadow-sm">
            <div class="grid grid-cols-4 gap-2 text-center text-xs">
                <a href="<?= url('/profile/lien-thong/step1') ?>" class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 1. Thông tin cá nhân
                </a>
                <a href="<?= url('/profile/lien-thong/step2') ?>" class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 2. Văn bằng & Điểm TBCHT
                </a>
                <div class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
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
                    <i class="fas fa-file-upload text-emerald-600 mr-2"></i> Tải lên bản chụp/scan minh chứng hồ sơ
                </h2>
                <span class="text-xs text-gray-500">Định dạng JPG, PNG, PDF (tối đa 15MB)</span>
            </div>

            <form method="POST" action="<?= url('/profile/lien-thong/step3') ?>" enctype="multipart/form-data" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    <!-- File 1: Bằng tốt nghiệp -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            1. Bằng tốt nghiệp Trung cấp / Cao đẳng / ĐH <span class="text-red-500">*</span>
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Chụp rõ nét mặt trước có đầy đủ số hiệu bằng.</p>
                        <input type="file" name="file_bang_tot_nghiep" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <?php if (!empty($hoSo['file_bang_tot_nghiep'])): ?>
                            <div class="mt-2 text-xs text-emerald-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã có tệp đính kèm: 
                                <a href="<?= url($hoSo['file_bang_tot_nghiep']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 2: Bảng điểm -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            2. Bảng điểm toàn khóa <span class="text-red-500">*</span>
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Bảng điểm có ghi rõ Điểm trung bình chung học tập (TBCHT).</p>
                        <input type="file" name="file_bang_diem" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <?php if (!empty($hoSo['file_bang_diem'])): ?>
                            <div class="mt-2 text-xs text-emerald-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã có tệp đính kèm: 
                                <a href="<?= url($hoSo['file_bang_diem']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 3: Căn cước công dân -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            3. Căn cước công dân (CCCD / CMND) <span class="text-red-500">*</span>
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Bản chụp 2 mặt rõ số định danh cá nhân.</p>
                        <input type="file" name="file_cccd" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <?php if (!empty($hoSo['file_cccd'])): ?>
                            <div class="mt-2 text-xs text-emerald-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã có tệp đính kèm: 
                                <a href="<?= url($hoSo['file_cccd']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 4: Giấy ưu tiên -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            4. Giấy tờ chứng nhận đối tượng ưu tiên (nếu có)
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Giấy xác nhận vùng khó khăn, quyết định trợ cấp, thẻ thương binh...</p>
                        <input type="file" name="file_giay_uu_tien" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        <?php if (!empty($hoSo['file_giay_uu_tien'])): ?>
                            <div class="mt-2 text-xs text-emerald-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã có tệp đính kèm: 
                                <a href="<?= url($hoSo['file_giay_uu_tien']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/lien-thong/step2') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Quay lại Bước 2
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-md text-sm font-medium hover:bg-emerald-700 shadow-sm transition">
                        Lưu và sang Bước 4 <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
