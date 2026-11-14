<?php
$title = "Hồ sơ Thạc sĩ - Bước 4: Đính kèm hồ sơ minh chứng";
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
            <span class="text-indigo-700 font-semibold">Bước 4: Đính kèm hồ sơ</span>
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
                <a href="<?= url('/profile/thac-si/step3') ?>" class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 3. Ngoại ngữ & Ưu tiên
                </a>
                <div class="border-b-2 border-indigo-600 pb-2 text-indigo-700 font-medium">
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
                    <i class="fas fa-folder-open text-indigo-600 mr-2"></i> Tải lên hồ sơ dự tuyển Thạc sĩ
                </h2>
                <span class="text-xs text-gray-500">Định dạng JPG, PNG, PDF</span>
            </div>

            <form method="POST" action="<?= url('/profile/thac-si/step4') ?>" enctype="multipart/form-data" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    <!-- File 1: Sơ yếu lý lịch -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            1. Sơ yếu lý lịch (theo mẫu HVU có xác nhận) <span class="text-red-500">*</span>
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Đã ký và có đóng dấu xác nhận của cơ quan hoặc UBND xã/phường.</p>
                        <input type="file" name="file_so_yeu_ly_lich" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <?php if (!empty($hoSo['file_so_yeu_ly_lich'])): ?>
                            <div class="mt-2 text-xs text-indigo-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url($hoSo['file_so_yeu_ly_lich']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 2: Bằng Đại học -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            2. Bằng tốt nghiệp Đại học <span class="text-red-500">*</span>
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Bản sao công chứng hoặc bản chụp rõ số hiệu bằng.</p>
                        <input type="file" name="file_bang_dai_hoc" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <?php if (!empty($hoSo['file_bang_dai_hoc'])): ?>
                            <div class="mt-2 text-xs text-indigo-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url($hoSo['file_bang_dai_hoc']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 3: Bảng điểm ĐH -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            3. Bảng điểm tốt nghiệp Đại học toàn khóa <span class="text-red-500">*</span>
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Bảng điểm có ghi rõ điểm trung bình chung toàn khóa.</p>
                        <input type="file" name="file_bang_diem_dh" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <?php if (!empty($hoSo['file_bang_diem_dh'])): ?>
                            <div class="mt-2 text-xs text-indigo-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url($hoSo['file_bang_diem_dh']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 4: Chứng chỉ Ngoại ngữ -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            4. Chứng chỉ Ngoại ngữ (VSTEP, IELTS...) hoặc Bằng ĐH ngoại ngữ
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Minh chứng đạt chuẩn ngoại ngữ đầu vào B1 hoặc diện miễn thi.</p>
                        <input type="file" name="file_chung_chi_nn" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <?php if (!empty($hoSo['file_chung_chi_nn'])): ?>
                            <div class="mt-2 text-xs text-indigo-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url($hoSo['file_chung_chi_nn']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 5: Giấy ưu tiên -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            5. Giấy xác nhận ưu tiên (theo mẫu phôi HVU nếu có)
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Xác nhận công tác 2 năm KV1, giấy chứng nhận người có công...</p>
                        <input type="file" name="file_giay_uu_tien" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <?php if (!empty($hoSo['file_giay_uu_tien'])): ?>
                            <div class="mt-2 text-xs text-indigo-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url($hoSo['file_giay_uu_tien']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- File 6: Quyết định cử đi học -->
                    <div class="border border-gray-200 rounded-lg p-4 bg-gray-50/30">
                        <label class="block text-xs font-semibold text-gray-900 mb-1">
                            6. Quyết định / Công văn cử đi học (nếu có)
                        </label>
                        <p class="text-[11px] text-gray-500 mb-3">Dành cho cán bộ, công chức, viên chức được cơ quan cử dự thi.</p>
                        <input type="file" name="file_quyet_dinh_cu_di_hoc" accept="image/*,application/pdf"
                               class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        <?php if (!empty($hoSo['file_quyet_dinh_cu_di_hoc'])): ?>
                            <div class="mt-2 text-xs text-indigo-700 flex items-center">
                                <i class="fas fa-check-circle mr-1.5"></i> Đã tải lên: 
                                <a href="<?= url($hoSo['file_quyet_dinh_cu_di_hoc']) ?>" target="_blank" class="underline ml-1 font-medium">Xem tệp</a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/thac-si/step3') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Quay lại Bước 3
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 shadow-sm transition">
                        Lưu và sang Bước 5 <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
