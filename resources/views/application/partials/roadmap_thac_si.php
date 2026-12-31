<?php
$tsRecord = $hoSoThacSi ?? [];
$allowTsEdit = $admissionTiers['thac_si']['allow_register'] ?? true;

$tsDone1 = !empty($tsRecord) && !empty($user['ma_tinh_ho_khau']) && !empty($user['ma_tinh_thuong_tru']);
$tsDone2 = !empty($tsRecord['truong_tot_nghiep']) && !empty($tsRecord['nganh_tot_nghiep']) && floatval($tsRecord['diem_tb_toan_khoa'] ?? 0) > 0;
$tsDone3 = !empty($tsRecord) && (
    !empty($tsRecord['dien_mien_ngoai_ngu'])
    || !empty($tsRecord['loai_chung_chi_nn'])
    || !empty($tsRecord['dang_ky_thi_b1'])
    || !empty($tsRecord['chuyen_nganh_dang_ky'])
);
$tsDone4 = !empty($tsRecord['file_bang_dai_hoc']) || !empty($tsRecord['file_so_yeu_ly_lich']) || !empty($tsRecord['file_bang_diem_dh']) || !empty($tsRecord['file_cccd']);
$tsDone5 = !empty($tsRecord['chuyen_nganh_dang_ky']);

$tsSteps = [
    [
        'num' => 1,
        'title' => 'Cá nhân & Công tác',
        'desc' => 'Sơ yếu lý lịch, hộ khẩu thường trú, thông tin liên lạc & đơn vị công tác.',
        'icon' => 'fa-id-badge',
        'done' => $tsDone1,
        'url' => url('/profile/thac-si/step1'),
    ],
    [
        'num' => 2,
        'title' => 'Văn bằng Đại học',
        'desc' => 'Trường ĐH tốt nghiệp, ngành đúng/ngành gần, xếp loại & điểm TBC toàn khóa.',
        'icon' => 'fa-graduation-cap',
        'done' => $tsDone2,
        'url' => url('/profile/thac-si/step2'),
    ],
    [
        'num' => 3,
        'title' => 'Ngoại ngữ & Ưu tiên',
        'desc' => 'Chứng chỉ B1/VSTEP/IELTS, diện miễn ngoại ngữ hoặc đăng ký thi B1.',
        'icon' => 'fa-language',
        'done' => $tsDone3,
        'url' => url('/profile/thac-si/step3'),
    ],
    [
        'num' => 4,
        'title' => 'Đính kèm hồ sơ',
        'desc' => 'Bản chụp/scan Sơ yếu lý lịch HVU, Bằng ĐH, Bảng điểm, CCCD & ảnh 3x4.',
        'icon' => 'fa-folder-open',
        'done' => $tsDone4,
        'url' => url('/profile/thac-si/step4'),
    ],
    [
        'num' => 5,
        'title' => 'Chuyên ngành & Nộp HS',
        'desc' => 'Chọn đợt tuyển sinh, chuyên ngành Thạc sĩ & in Đơn ĐK chuẩn HVU.',
        'icon' => 'fa-check-double',
        'done' => $tsDone5,
        'url' => url('/profile/thac-si/step5'),
    ],
];

$nextTsStep = 6;
foreach ($tsSteps as $st) {
    if (!$st['done']) {
        $nextTsStep = $st['num'];
        break;
    }
}
?>

<div class="bg-white rounded-[2.5rem] shadow-2xl shadow-blue-900/5 p-6 sm:p-8 md:p-12 border border-blue-100 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50/70 rounded-full blur-3xl -mr-32 -mt-32"></div>

    <div class="flex items-center mb-8 sm:mb-10 relative z-10">
        <div class="w-12 h-12 bg-blue-700 rounded-2xl flex items-center justify-center text-white font-black text-xl shadow-lg shadow-blue-200 mr-4">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div>
            <h2 class="text-xl sm:text-2xl font-black text-gray-900 uppercase tracking-tight">Lộ trình hồ sơ Tuyển sinh Thạc sĩ</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">Quy trình xét tuyển hồ sơ Sau đại học (tách biệt hoàn toàn với hệ Đại học Chính quy).</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 relative z-10">
        <?php foreach ($tsSteps as $st):
            $isDoneStep = $st['done'];
            $isActiveStep = ($nextTsStep === $st['num']);
        ?>
        <div class="group relative p-5 sm:p-6 rounded-3xl border-2 transition-all duration-300 flex flex-col justify-between <?= $isDoneStep ? 'bg-emerald-50/30 border-emerald-100' : ($isActiveStep ? 'bg-white border-blue-700 shadow-xl shadow-blue-100' : 'bg-gray-50 border-gray-100 opacity-75') ?>">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl <?= $isDoneStep ? 'bg-emerald-500 text-white' : ($isActiveStep ? 'bg-blue-700 text-white' : 'bg-gray-200 text-gray-400') ?>">
                        <i class="fas <?= $st['icon'] ?>"></i>
                    </div>
                    <?php if ($isDoneStep): ?>
                        <span class="text-[10px] font-black text-emerald-700 uppercase tracking-widest bg-emerald-100 px-2 py-1 rounded-lg">Đã xong</span>
                    <?php elseif ($isActiveStep): ?>
                        <span class="text-[10px] font-black text-blue-700 uppercase tracking-widest bg-blue-100 px-2 py-1 rounded-lg">Đang thực hiện</span>
                    <?php else: ?>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Bước <?= $st['num'] ?></span>
                    <?php endif; ?>
                </div>
                <h3 class="font-black text-gray-800 mb-2"><?= htmlspecialchars($st['title']) ?></h3>
                <p class="text-xs text-gray-500 mb-5 leading-relaxed"><?= htmlspecialchars($st['desc']) ?></p>
            </div>
            <div class="mt-auto">
                <?php if (!$allowTsEdit): ?>
                    <span class="text-gray-400 font-bold text-[10px] uppercase tracking-widest"><i class="fas fa-lock mr-1"></i> Đang khóa</span>
                <?php elseif ($isDoneStep): ?>
                    <a href="<?= $st['url'] ?>" class="text-emerald-700 font-black text-[10px] flex items-center hover:translate-x-1 transition-transform uppercase tracking-widest">CHỈNH SỬA</a>
                <?php elseif ($isActiveStep): ?>
                    <a href="<?= $st['url'] ?>" class="inline-block w-full text-center py-3 bg-blue-700 text-white font-black text-[10px] rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-800 transition-colors uppercase tracking-widest">Nhập liệu ngay</a>
                <?php else: ?>
                    <a href="<?= $st['url'] ?>" class="text-gray-500 hover:text-blue-700 font-bold text-[10px] uppercase tracking-widest transition-colors">Chờ hoàn thành &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($tsRecord)): ?>
    <div class="mt-8 bg-blue-50/70 border border-blue-100 rounded-2xl p-4 sm:p-6 relative z-10">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-blue-100">
            <div>
                <h4 class="text-xs font-black text-blue-800 uppercase tracking-wider">Thông tin hồ sơ Thạc sĩ đã ghi nhận</h4>
                <p class="text-sm font-bold text-gray-900 mt-1">
                    <?= htmlspecialchars($tsRecord['ten_dot'] ?? 'Thạc sĩ năm 2027 - Đợt 1') ?>
                </p>
            </div>
            <a href="<?= url('/application/thac-si/results') ?>" class="inline-flex items-center justify-center px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-sm transition">
                <i class="fas fa-search mr-1.5"></i> Xem kết quả xét tuyển Thạc sĩ
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 text-xs">
            <div>
                <span class="text-gray-500 block">Chuyên ngành đăng ký</span>
                <span class="font-bold text-gray-900 text-sm">
                    <?php if (!empty($tsRecord['ten_chuyen_nganh'])): ?>
                        <?= htmlspecialchars($tsRecord['ten_chuyen_nganh']) ?> (<?= htmlspecialchars($tsRecord['chuyen_nganh_dang_ky'] ?? '') ?>)
                    <?php else: ?>
                        <?= htmlspecialchars($tsRecord['chuyen_nganh_dang_ky'] ?: 'Chưa chọn chuyên ngành') ?>
                    <?php endif; ?>
                </span>
            </div>
            <div>
                <span class="text-gray-500 block">Trường tốt nghiệp ĐH</span>
                <span class="font-bold text-gray-900 text-sm"><?= htmlspecialchars($tsRecord['truong_tot_nghiep'] ?: 'Chưa cập nhật') ?></span>
            </div>
            <div>
                <span class="text-gray-500 block">Điểm xét tuyển hồ sơ</span>
                <span class="font-black text-blue-700 text-base"><?= number_format((float)($tsRecord['diem_xet_tuyen'] ?? 0), 2) ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
