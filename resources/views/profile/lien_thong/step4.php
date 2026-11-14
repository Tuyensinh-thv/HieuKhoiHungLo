<?php
$title = "Hồ sơ Đại học Liên thông - Bước 4: Đăng ký ngành xét tuyển & Hoàn tất";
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
            <span class="text-emerald-700 font-semibold">Bước 4: Đăng ký ngành & Hoàn tất</span>
        </nav>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2 text-base text-emerald-600"></i>
                    <span><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800"><i class="fas fa-times"></i></button>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <!-- Progress Steps Bar -->
        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-6 shadow-sm">
            <div class="grid grid-cols-4 gap-2 text-center text-xs">
                <a href="<?= url('/profile/lien-thong/step1') ?>" class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 1. Thông tin cá nhân
                </a>
                <a href="<?= url('/profile/lien-thong/step2') ?>" class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 2. Văn bằng & Điểm TBCHT
                </a>
                <a href="<?= url('/profile/lien-thong/step3') ?>" class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
                    <i class="fas fa-check-circle mr-1"></i> 3. Đính kèm minh chứng
                </a>
                <div class="border-b-2 border-emerald-600 pb-2 text-emerald-700 font-medium">
                    4. Ngành ĐK & Hoàn tất
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex justify-between items-center">
                <h2 class="text-base font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-clipboard-check text-emerald-600 mr-2"></i> Lựa chọn ngành đào tạo & Xác nhận nộp hồ sơ
                </h2>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-100 text-emerald-800">
                    Trạng thái: <?= htmlspecialchars($hoSo['trang_thai'] ?? 'Chờ duyệt') ?>
                </span>
            </div>

            <form method="POST" action="<?= url('/profile/lien-thong/step4') ?>" class="p-6 space-y-6">
                <?= csrf_field() ?>

                <!-- Selection for Major -->
                <div>
                    <label class="block text-xs font-semibold text-gray-900 mb-1">
                        Ngành Đại học đăng ký liên thông <span class="text-red-500">*</span>
                    </label>
                    <select name="ma_nganh_dang_ky" required class="w-full px-3 py-2.5 bg-white border border-gray-300 rounded-md text-sm text-gray-900 focus:outline-none focus:ring-1 focus:ring-emerald-600 focus:border-emerald-600">
                        <option value="">-- Chọn ngành đăng ký học liên thông --</option>
                        <?php foreach ($majors as $m): ?>
                            <option value="<?= htmlspecialchars($m['ma_nganh']) ?>" <?= ($hoSo['ma_nganh_dang_ky'] ?? '') === $m['ma_nganh'] ? 'selected' : '' ?>>
                                [<?= htmlspecialchars($m['ma_nganh']) ?>] <?= htmlspecialchars($m['ten_nganh']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Summary Review Box -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-5">
                    <h3 class="text-xs font-semibold text-gray-900 mb-3 uppercase tracking-wider">Tóm tắt thông tin hồ sơ xét tuyển</h3>
                    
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
                            <span class="text-gray-500">Bằng đã tốt nghiệp:</span>
                            <span class="font-medium text-gray-900 ml-1"><?= htmlspecialchars($hoSo['bac_tot_nghiep'] ?? 'N/A') ?> - <?= htmlspecialchars($hoSo['nganh_tot_nghiep'] ?? '') ?></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Trường tốt nghiệp:</span>
                            <span class="font-medium text-gray-900 ml-1"><?= htmlspecialchars($hoSo['truong_tot_nghiep'] ?? 'N/A') ?></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Điểm TB toàn khóa:</span>
                            <span class="font-semibold text-emerald-700 ml-1"><?= number_format($hoSo['diem_tbcht'] ?? 0, 2) ?></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Điểm ưu tiên đối tượng:</span>
                            <span class="font-semibold text-emerald-700 ml-1">+<?= number_format($hoSo['diem_uu_tien'] ?? 0, 2) ?></span>
                        </div>
                        <div class="sm:col-span-2 pt-2 border-t border-gray-200 flex justify-between items-center text-sm">
                            <span class="font-medium text-gray-900">Tổng điểm xét tuyển dự kiến:</span>
                            <span class="font-bold text-emerald-700 text-base"><?= number_format($hoSo['diem_xet_tuyen'] ?? 0, 2) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Commitment -->
                <div class="flex items-start">
                    <input type="checkbox" id="commit" required checked class="mt-0.5 w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                    <label for="commit" class="ml-2 text-xs text-gray-600 leading-relaxed cursor-pointer">
                        Tôi xin cam đoan các thông tin kê khai và tài liệu minh chứng đính kèm là hoàn toàn chính xác. Nếu có sai sót hoặc gian lận, tôi xin chịu hoàn toàn trách nhiệm trước Hội đồng tuyển sinh và pháp luật.
                    </label>
                </div>

                <!-- Action Print Forms (If already registered) -->
                <?php if (!empty($hoSo['ma_nganh_dang_ky'])): ?>
                    <div class="bg-emerald-50/70 border border-emerald-200 rounded-lg p-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <div>
                            <div class="text-xs font-semibold text-emerald-900">In Phiếu đăng ký xét tuyển Đại học Liên thông</div>
                            <div class="text-[11px] text-emerald-700">Tải về hoặc in trực tiếp mẫu Phiếu đăng ký tự điền sẵn toàn bộ dữ liệu.</div>
                        </div>
                        <div>
                            <a href="<?= url('/profile/lien-thong/print-phieu') ?>" target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-emerald-700 text-white rounded-md text-xs font-medium hover:bg-emerald-800 transition shadow-sm">
                                <i class="fas fa-print mr-1.5"></i> In Phiếu đăng ký A4
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <a href="<?= url('/profile/lien-thong/step3') ?>" class="text-xs text-gray-600 hover:text-gray-900 flex items-center">
                        <i class="fas fa-arrow-left mr-1.5"></i> Quay lại Bước 3
                    </a>
                    <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-emerald-600 text-white rounded-md text-sm font-medium hover:bg-emerald-700 shadow-sm transition">
                        <i class="fas fa-paper-plane mr-2 text-xs"></i> Cập nhật & Nộp hồ sơ
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
