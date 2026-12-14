<?php
$title = "Hồ sơ Đại học Liên thông - Bước 4: Đăng ký ngành xét tuyển & Hoàn tất";
include __DIR__ . '/../../layouts/header.php';

$steps = [
    1 => ['title' => 'Thông tin cá nhân', 'url' => url('/profile/lien-thong/step1')],
    2 => ['title' => 'Văn bằng & Điểm TBCHT', 'url' => url('/profile/lien-thong/step2')],
    3 => ['title' => 'Đính kèm minh chứng', 'url' => url('/profile/lien-thong/step3')],
    4 => ['title' => 'Ngành ĐK & Hoàn tất', 'url' => url('/profile/lien-thong/step4')]
];
$currentStep = 4;
?>

<div class="max-w-6xl mx-auto pb-20 px-4 sm:px-6">
    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-red-900/5 border border-gray-100 overflow-hidden">
        
        <!-- Header Gradient chuẩn ĐH chính quy -->
        <div class="bg-gradient-to-r from-hvu-red to-red-700 p-6 text-white text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md text-xs font-semibold mb-2 border border-white/20">
                <i class="fas fa-check-double"></i> BẬC ĐÀO TẠO ĐẠI HỌC LIÊN THÔNG (VLVH)
            </div>
            <h2 class="text-2xl font-bold uppercase tracking-wide">Đăng ký ngành đào tạo & Hoàn tất hồ sơ</h2>
            <p class="text-white/80 text-sm mt-1">Bước 4/4: Chọn ngành Liên thông dự tuyển và xác nhận nộp hồ sơ xét tuyển</p>
        </div>

        <!-- Wizard Navigation chuẩn giao diện ĐH chính quy -->
        <?php include __DIR__ . '/../partials/wizard_step_bar.php'; ?>

        <div class="p-4 sm:p-8">

            <?php if (!empty($_SESSION['flash_success'])): ?>
                <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-900 text-sm flex items-center justify-between">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-3 text-xl text-green-600"></i>
                        <span class="font-bold"><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800"><i class="fas fa-times"></i></button>
                </div>
                <?php unset($_SESSION['flash_success']); ?>
            <?php endif; ?>

            <form method="POST" action="<?= url('/profile/lien-thong/step4') ?>" class="space-y-10">
                <?= csrf_field() ?>

                <!-- Section 1: Chọn Đợt & Ngành -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">1</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Chọn đợt tuyển sinh & Ngành đào tạo liên thông</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Đợt tuyển sinh Liên thông <span class="text-hvu-red">*</span></label>
                            <select name="dot_tuyen_sinh_id" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <?php if (!empty($dotList)): ?>
                                    <?php foreach ($dotList as $dot): ?>
                                        <option value="<?= $dot['id'] ?>" <?= ($hoSo['dot_tuyen_sinh_id'] ?? '') == $dot['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($dot['ten_dot']) ?> (<?= $dot['nam_tuyen_sinh'] ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="">Tuyển sinh Liên thông VLVH năm <?= date('Y') ?></option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Ngành đào tạo dự tuyển <span class="text-hvu-red">*</span></label>
                            <select name="ma_nganh" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium text-gray-900 focus:outline-none focus:ring-2 focus:ring-hvu-red/20 focus:border-hvu-red transition">
                                <option value="">-- Chọn ngành liên thông --</option>
                                <?php foreach ($majors as $m): ?>
                                    <option value="<?= htmlspecialchars($m['ma_nganh']) ?>" <?= ($hoSo['ma_nganh'] ?? '') == $m['ma_nganh'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m['ten_nganh']) ?> (Mã: <?= htmlspecialchars($m['ma_nganh']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 2: Tóm tắt điểm xét tuyển -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">2</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">Tóm tắt kết quả xét tuyển dự kiến</h3>
                    </div>

                    <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-100 rounded-2xl p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                            <div class="bg-white p-4 rounded-xl shadow-sm border border-red-50">
                                <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Điểm TBCHT (Quy đổi thang 10)</span>
                                <span class="text-3xl font-black text-hvu-red mt-1 block">
                                    <?= number_format($hoSo['diem_tbcht_quy_doi'] ?? ($hoSo['diem_tbcht'] ?? 0), 2) ?>
                                </span>
                                <span class="text-[10px] text-gray-400">Từ kết quả tốt nghiệp</span>
                            </div>

                            <div class="bg-white p-4 rounded-xl shadow-sm border border-red-50">
                                <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Điểm ưu tiên</span>
                                <span class="text-3xl font-black text-emerald-600 mt-1 block">
                                    +<?= number_format($hoSo['diem_uu_tien'] ?? 0, 2) ?>
                                </span>
                                <span class="text-[10px] text-gray-400">Khu vực & Đối tượng</span>
                            </div>

                            <div class="bg-white p-4 rounded-xl shadow-sm border-2 border-hvu-red">
                                <span class="text-[11px] font-bold text-hvu-red uppercase tracking-wider block">Tổng điểm xét tuyển</span>
                                <span class="text-3xl font-black text-hvu-red mt-1 block">
                                    <?= number_format($hoSo['tong_diem_xet_tuyen'] ?? 0, 2) ?>
                                </span>
                                <span class="text-[10px] text-gray-500 font-bold">Thang điểm 10</span>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-dashed border-red-200 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-600">
                            <span><i class="fas fa-calculator mr-1 text-hvu-red"></i> <strong>Công thức:</strong> Điểm xét tuyển = Điểm TBCHT (quy đổi thang 10) + Điểm ưu tiên</span>
                            <span class="mt-2 sm:mt-0 font-bold text-gray-800">Trạng thái: <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full font-black"><?= htmlspecialchars($hoSo['trang_thai'] ?? 'Chờ duyệt') ?></span></span>
                        </div>
                    </div>
                </section>

                <hr class="border-gray-100">

                <!-- Section 3: In phiếu đăng ký Liên thông A4 chuẩn HVU -->
                <section>
                    <div class="flex items-center mb-6">
                        <div class="bg-hvu-red text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3 shadow-lg">3</div>
                        <h3 class="text-xl font-bold text-gray-800 uppercase tracking-tight">In phiếu đăng ký xét tuyển (Chuẩn HVU)</h3>
                    </div>

                    <a href="<?= url('/profile/lien-thong/print-phieu') ?>" target="_blank"
                       class="flex items-center justify-between p-5 bg-gray-50 hover:bg-red-50 border-2 border-gray-200 hover:border-hvu-red rounded-2xl transition group max-w-lg">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-xl bg-red-100 text-hvu-red flex items-center justify-center text-xl mr-4 group-hover:scale-110 transition">
                                <i class="fas fa-print"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm group-hover:text-hvu-red">Phiếu đăng ký dự tuyển Liên thông VLVH</h4>
                                <p class="text-xs text-gray-500 mt-0.5">Biểu mẫu khổ A4 in nộp kèm hồ sơ</p>
                            </div>
                        </div>
                        <i class="fas fa-external-link-alt text-gray-400 group-hover:text-hvu-red text-base"></i>
                    </a>
                </section>

                <!-- Cam kết & Hoàn tất -->
                <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200">
                    <label class="flex items-start text-xs text-gray-700 leading-relaxed cursor-pointer">
                        <input type="checkbox" required class="w-5 h-5 text-hvu-red border-gray-300 rounded focus:ring-hvu-red mr-3 mt-0.5">
                        <span>
                            Tôi cam đoan những lời khai trong hồ sơ tuyển sinh là đúng sự thật. Nếu có sai sót, tôi xin hoàn toàn chịu trách nhiệm trước Hội đồng tuyển sinh và quy định của pháp luật.
                        </span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="pt-8 border-t border-gray-100 flex flex-col-reverse sm:flex-row justify-between items-center gap-3 sm:gap-4">
                    <a href="<?= url('/profile/lien-thong/step3') ?>" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm rounded-xl transition">
                        <i class="fas fa-arrow-left mr-2"></i> Quay lại Bước 3
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-10 py-4 bg-hvu-red hover:bg-red-700 text-white font-black text-sm uppercase tracking-wider rounded-xl shadow-xl shadow-red-200 transition transform hover:-translate-y-0.5">
                        <i class="fas fa-paper-plane mr-2"></i> Xác nhận & Nộp hồ sơ Liên thông
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>
