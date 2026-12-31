<?php
$ltRecord = $hoSoLienThong ?? [];
$allowLtEdit = $admissionTiers['lien_thong']['allow_register'] ?? true;

$ltDone1 = !empty($user['ho_va_ten']) && !empty($user['dien_thoai']) && !empty($user['dia_chi_thuong_tru']);
$ltDone2 = !empty($ltRecord['truong_tot_nghiep']) && floatval($ltRecord['diem_tbcht'] ?? 0) > 0;
$ltDone3 = !empty($ltRecord['file_bang_tot_nghiep']) || !empty($ltRecord['file_bang_diem']) || !empty($ltRecord['file_cccd']);
$ltDone4 = !empty($ltRecord['ma_nganh_dang_ky']);

$ltSteps = [
    ['num' => 1, 'title' => 'Thông tin cá nhân', 'desc' => 'Họ tên, liên hệ & địa chỉ thường trú.', 'icon' => 'fa-id-card', 'done' => $ltDone1, 'url' => url('/profile/lien-thong/step1')],
    ['num' => 2, 'title' => 'Văn bằng & TBCHT', 'desc' => 'Bằng Trung cấp / Cao đẳng & điểm TBCHT toàn khóa.', 'icon' => 'fa-book', 'done' => $ltDone2, 'url' => url('/profile/lien-thong/step2')],
    ['num' => 3, 'title' => 'Đính kèm minh chứng', 'desc' => 'Bằng tốt nghiệp, bảng điểm & CCCD.', 'icon' => 'fa-folder-open', 'done' => $ltDone3, 'url' => url('/profile/lien-thong/step3')],
    ['num' => 4, 'title' => 'Ngành ĐK & Nộp HS', 'desc' => 'Chọn ngành Liên thông & in Phiếu ĐK A4.', 'icon' => 'fa-check-circle', 'done' => $ltDone4, 'url' => url('/profile/lien-thong/step4')],
];

$nextLtStep = 5;
foreach ($ltSteps as $st) {
    if (!$st['done']) {
        $nextLtStep = $st['num'];
        break;
    }
}
?>

<div class="bg-white rounded-[2.5rem] shadow-2xl shadow-emerald-900/5 p-6 sm:p-8 md:p-12 border border-emerald-100 relative overflow-hidden">
    <div class="flex items-center mb-8 relative z-10">
        <div class="w-12 h-12 bg-emerald-700 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-emerald-200 mr-4">
            <i class="fas fa-layer-group"></i>
        </div>
        <div>
            <h2 class="text-xl sm:text-2xl font-black text-gray-900 uppercase tracking-tight">Lộ trình hồ sơ Đại học Liên thông (VLVH)</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Quy trình xét tuyển hồ sơ Liên thông VLVH (4 bước).</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 relative z-10">
        <?php foreach ($ltSteps as $st):
            $isDoneStep = $st['done'];
            $isActiveStep = ($nextLtStep === $st['num']);
        ?>
        <div class="group relative p-5 sm:p-6 rounded-3xl border-2 transition-all duration-300 flex flex-col justify-between <?= $isDoneStep ? 'bg-emerald-50/30 border-emerald-100' : ($isActiveStep ? 'bg-white border-emerald-700 shadow-xl shadow-emerald-100' : 'bg-gray-50 border-gray-100 opacity-75') ?>">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl <?= $isDoneStep ? 'bg-emerald-500 text-white' : ($isActiveStep ? 'bg-emerald-700 text-white' : 'bg-gray-200 text-gray-400') ?>">
                        <i class="fas <?= $st['icon'] ?>"></i>
                    </div>
                    <?php if ($isDoneStep): ?>
                        <span class="text-[10px] font-black text-emerald-700 uppercase tracking-widest bg-emerald-100 px-2 py-1 rounded-lg">Đã xong</span>
                    <?php elseif ($isActiveStep): ?>
                        <span class="text-[10px] font-black text-emerald-700 uppercase tracking-widest bg-emerald-100 px-2 py-1 rounded-lg">Đang thực hiện</span>
                    <?php endif; ?>
                </div>
                <h3 class="font-black text-gray-800 mb-2"><?= htmlspecialchars($st['title']) ?></h3>
                <p class="text-xs text-gray-500 mb-5 leading-relaxed"><?= htmlspecialchars($st['desc']) ?></p>
            </div>
            <div class="mt-auto">
                <?php if (!$allowLtEdit): ?>
                    <span class="text-gray-400 font-bold text-[10px] uppercase tracking-widest"><i class="fas fa-lock mr-1"></i> Đang khóa</span>
                <?php elseif ($isDoneStep): ?>
                    <a href="<?= $st['url'] ?>" class="text-emerald-700 font-black text-[10px] flex items-center hover:translate-x-1 transition-transform uppercase tracking-widest">CHỈNH SỬA</a>
                <?php elseif ($isActiveStep): ?>
                    <a href="<?= $st['url'] ?>" class="inline-block w-full text-center py-3 bg-emerald-700 text-white font-black text-[10px] rounded-xl shadow-lg shadow-emerald-200 hover:bg-emerald-800 transition-colors uppercase tracking-widest">Nhập liệu ngay</a>
                <?php else: ?>
                    <a href="<?= $st['url'] ?>" class="text-gray-500 hover:text-emerald-700 font-bold text-[10px] uppercase tracking-widest">Chờ hoàn thành &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
