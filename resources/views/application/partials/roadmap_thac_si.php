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
$doneCountTs = 0;
foreach ($tsSteps as $st) {
    if (!empty($st['done'])) {
        $doneCountTs++;
    } elseif ($nextTsStep === 6) {
        $nextTsStep = $st['num'];
    }
}
?>

<section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Header Bar -->
    <div class="px-3.5 py-3 sm:px-5 sm:py-4 border-b border-slate-100 flex items-center justify-between gap-2 bg-blue-50/50">
        <div class="flex items-center gap-2.5 min-w-0">
            <div style="background-color:#1D4ED8;color:#ffffff;" class="w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shrink-0">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="min-w-0">
                <h2 class="text-sm sm:text-lg font-black text-slate-900 uppercase tracking-tight truncate">Lộ trình hồ sơ Thạc sĩ</h2>
                <p class="text-[11px] sm:text-xs text-slate-500 hidden sm:block">Quy trình xét tuyển hồ sơ Sau đại học (tách biệt với hệ Đại học Chính quy).</p>
            </div>
        </div>
        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-extrabold shrink-0">
            <?= $doneCountTs ?>/<?= count($tsSteps) ?> bước
        </span>
    </div>

    <!-- Mobile Compact List View (< md) -->
    <div class="md:hidden divide-y divide-slate-100">
        <?php foreach ($tsSteps as $st):
            $isDoneStep = $st['done'];
            $isActiveStep = ($nextTsStep === $st['num']);
        ?>
            <div class="px-3.5 py-3 flex items-center gap-3 <?= $isActiveStep ? 'bg-blue-50/40' : '' ?>">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-sm <?= $isDoneStep ? 'bg-emerald-500 text-white' : ($isActiveStep ? 'bg-blue-700 text-white' : 'bg-slate-100 text-slate-400') ?>">
                    <i class="fas <?= $isDoneStep ? 'fa-check' : $st['icon'] ?>"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs font-extrabold text-slate-900 truncate"><?= $st['num'] ?>. <?= htmlspecialchars($st['title']) ?></span>
                        <?php if ($isDoneStep): ?>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-emerald-100 text-emerald-700 shrink-0">Xong</span>
                        <?php elseif ($isActiveStep): ?>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-blue-100 text-blue-700 shrink-0">Đang làm</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-snug line-clamp-2 mt-0.5"><?= htmlspecialchars($st['desc']) ?></p>
                </div>
                <div class="shrink-0">
                    <?php if (!$allowTsEdit): ?>
                        <span class="text-[10px] font-bold text-slate-400"><i class="fas fa-lock"></i></span>
                    <?php elseif ($isDoneStep): ?>
                        <a href="<?= $st['url'] ?>" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-emerald-700 font-bold text-[11px]">Sửa</a>
                    <?php elseif ($isActiveStep): ?>
                        <a href="<?= $st['url'] ?>" style="background-color:#1D4ED8;color:#ffffff;" class="inline-flex items-center px-3 py-1.5 rounded-lg font-bold text-[11px] shadow-sm">Nhập</a>
                    <?php else: ?>
                        <a href="<?= $st['url'] ?>" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-600 font-bold text-[11px]">Mở</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Desktop Grid View (>= md) -->
    <div class="hidden md:block p-5">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3.5">
        <?php foreach ($tsSteps as $st):
            $isDoneStep = $st['done'];
            $isActiveStep = ($nextTsStep === $st['num']);
        ?>
        <div class="p-4 rounded-xl border flex flex-col justify-between transition-all <?= $isDoneStep ? 'bg-emerald-50/30 border-emerald-200' : ($isActiveStep ? 'bg-white border-blue-700 shadow-md' : 'bg-slate-50 border-slate-200 opacity-75') ?>">
            <div>
                <div class="flex justify-between items-start mb-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-base <?= $isDoneStep ? 'bg-emerald-500 text-white' : ($isActiveStep ? 'bg-blue-700 text-white' : 'bg-slate-200 text-slate-400') ?>">
                        <i class="fas <?= $st['icon'] ?>"></i>
                    </div>
                    <?php if ($isDoneStep): ?>
                        <span class="text-[10px] font-extrabold text-emerald-700 uppercase bg-emerald-100 px-2 py-0.5 rounded-md">Đã xong</span>
                    <?php elseif ($isActiveStep): ?>
                        <span class="text-[10px] font-extrabold text-blue-700 uppercase bg-blue-100 px-2 py-0.5 rounded-md">Hiện tại</span>
                    <?php endif; ?>
                </div>
                <h3 class="font-extrabold text-sm text-slate-900 mb-1"><?= $st['num'] ?>. <?= htmlspecialchars($st['title']) ?></h3>
                <p class="text-xs text-slate-500 mb-4 leading-relaxed"><?= htmlspecialchars($st['desc']) ?></p>
            </div>
            <div class="mt-auto">
                <?php if (!$allowTsEdit): ?>
                    <span class="text-slate-400 font-bold text-[11px] uppercase"><i class="fas fa-lock mr-1"></i> Đang khóa</span>
                <?php elseif ($isDoneStep): ?>
                    <a href="<?= $st['url'] ?>" class="text-emerald-700 hover:underline font-extrabold text-[11px] uppercase inline-flex items-center gap-1">Chỉnh sửa <i class="fas fa-arrow-right text-[9px]"></i></a>
                <?php elseif ($isActiveStep): ?>
                    <a href="<?= $st['url'] ?>" style="background-color:#1D4ED8;color:#ffffff;" class="inline-block w-full text-center py-2 font-bold text-xs rounded-lg transition-colors">Nhập liệu ngay</a>
                <?php else: ?>
                    <a href="<?= $st['url'] ?>" class="text-slate-500 hover:text-blue-700 font-bold text-[11px] uppercase">Mở bước &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($tsRecord)): ?>
    <div class="bg-blue-50/60 border-t border-blue-100 p-3.5 sm:p-5 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pb-3 border-b border-blue-100">
            <div>
                <span class="text-[10px] font-black text-blue-800 uppercase tracking-wider">Hồ sơ Thạc sĩ đã ghi nhận</span>
                <p class="text-sm font-bold text-slate-900 mt-0.5">
                    <?= htmlspecialchars($tsRecord['ten_dot'] ?? 'Thạc sĩ năm 2027 - Đợt 1') ?>
                </p>
            </div>
            <a href="<?= url('/application/thac-si/results') ?>" style="background-color:#1D4ED8;color:#ffffff;" class="inline-flex items-center justify-center px-3.5 py-2 text-white font-bold text-xs rounded-xl shadow-sm transition">
                <i class="fas fa-search mr-1.5"></i> Xem kết quả Thạc sĩ
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
            <div>
                <span class="text-slate-500 block">Chuyên ngành đăng ký</span>
                <span class="font-bold text-slate-900 text-sm">
                    <?php if (!empty($tsRecord['ten_chuyen_nganh'])): ?>
                        <?= htmlspecialchars($tsRecord['ten_chuyen_nganh']) ?> (<?= htmlspecialchars($tsRecord['chuyen_nganh_dang_ky'] ?? '') ?>)
                    <?php else: ?>
                        <?= htmlspecialchars($tsRecord['chuyen_nganh_dang_ky'] ?: 'Chưa chọn chuyên ngành') ?>
                    <?php endif; ?>
                </span>
            </div>
            <div>
                <span class="text-slate-500 block">Trường tốt nghiệp ĐH</span>
                <span class="font-bold text-slate-900 text-sm"><?= htmlspecialchars($tsRecord['truong_tot_nghiep'] ?: 'Chưa cập nhật') ?></span>
            </div>
            <div>
                <span class="text-slate-500 block">Điểm xét tuyển hồ sơ</span>
                <span class="font-black text-blue-700 text-base"><?= number_format((float)($tsRecord['diem_xet_tuyen'] ?? 0), 2) ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>
