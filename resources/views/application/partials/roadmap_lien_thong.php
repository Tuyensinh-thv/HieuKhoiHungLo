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
$doneCountLt = 0;
foreach ($ltSteps as $st) {
    if (!empty($st['done'])) {
        $doneCountLt++;
    } elseif ($nextLtStep === 5) {
        $nextLtStep = $st['num'];
    }
}
?>

<section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Header Bar -->
    <div class="px-3.5 py-3 sm:px-5 sm:py-4 border-b border-slate-100 flex items-center justify-between gap-2 bg-emerald-50/50">
        <div class="flex items-center gap-2.5 min-w-0">
            <div style="background-color:#047857;color:#ffffff;" class="w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shrink-0">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="min-w-0">
                <h2 class="text-sm sm:text-lg font-black text-slate-900 uppercase tracking-tight truncate">Lộ trình hồ sơ Liên thông (VLVH)</h2>
                <p class="text-[11px] sm:text-xs text-slate-500 hidden sm:block">Quy trình xét tuyển hồ sơ Liên thông VLVH (4 bước).</p>
            </div>
        </div>
        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-extrabold shrink-0">
            <?= $doneCountLt ?>/<?= count($ltSteps) ?> bước
        </span>
    </div>

    <!-- Mobile Compact List View (< md) -->
    <div class="md:hidden divide-y divide-slate-100">
        <?php foreach ($ltSteps as $st):
            $isDoneStep = $st['done'];
            $isActiveStep = ($nextLtStep === $st['num']);
        ?>
            <div class="px-3.5 py-3 flex items-center gap-3 <?= $isActiveStep ? 'bg-emerald-50/40' : '' ?>">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-sm <?= $isDoneStep ? 'bg-emerald-500 text-white' : ($isActiveStep ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-400') ?>">
                    <i class="fas <?= $isDoneStep ? 'fa-check' : $st['icon'] ?>"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs font-extrabold text-slate-900 truncate"><?= $st['num'] ?>. <?= htmlspecialchars($st['title']) ?></span>
                        <?php if ($isDoneStep): ?>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-emerald-100 text-emerald-700 shrink-0">Xong</span>
                        <?php elseif ($isActiveStep): ?>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-emerald-100 text-emerald-700 shrink-0">Đang làm</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-snug line-clamp-2 mt-0.5"><?= htmlspecialchars($st['desc']) ?></p>
                </div>
                <div class="shrink-0">
                    <?php if (!$allowLtEdit): ?>
                        <span class="text-[10px] font-bold text-slate-400"><i class="fas fa-lock"></i></span>
                    <?php elseif ($isDoneStep): ?>
                        <a href="<?= $st['url'] ?>" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-emerald-700 font-bold text-[11px]">Sửa</a>
                    <?php elseif ($isActiveStep): ?>
                        <a href="<?= $st['url'] ?>" style="background-color:#047857;color:#ffffff;" class="inline-flex items-center px-3 py-1.5 rounded-lg font-bold text-[11px] shadow-sm">Nhập</a>
                    <?php else: ?>
                        <a href="<?= $st['url'] ?>" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-600 font-bold text-[11px]">Mở</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Desktop Grid View (>= md) -->
    <div class="hidden md:block p-5">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3.5">
        <?php foreach ($ltSteps as $st):
            $isDoneStep = $st['done'];
            $isActiveStep = ($nextLtStep === $st['num']);
        ?>
        <div class="p-4 rounded-xl border flex flex-col justify-between transition-all <?= $isDoneStep ? 'bg-emerald-50/30 border-emerald-200' : ($isActiveStep ? 'bg-white border-emerald-700 shadow-md' : 'bg-slate-50 border-slate-200 opacity-75') ?>">
            <div>
                <div class="flex justify-between items-start mb-3">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center text-base <?= $isDoneStep ? 'bg-emerald-500 text-white' : ($isActiveStep ? 'bg-emerald-700 text-white' : 'bg-slate-200 text-slate-400') ?>">
                        <i class="fas <?= $st['icon'] ?>"></i>
                    </div>
                    <?php if ($isDoneStep): ?>
                        <span class="text-[10px] font-extrabold text-emerald-700 uppercase bg-emerald-100 px-2 py-0.5 rounded-md">Đã xong</span>
                    <?php elseif ($isActiveStep): ?>
                        <span class="text-[10px] font-extrabold text-emerald-700 uppercase bg-emerald-100 px-2 py-0.5 rounded-md">Hiện tại</span>
                    <?php endif; ?>
                </div>
                <h3 class="font-extrabold text-sm text-slate-900 mb-1"><?= $st['num'] ?>. <?= htmlspecialchars($st['title']) ?></h3>
                <p class="text-xs text-slate-500 mb-4 leading-relaxed"><?= htmlspecialchars($st['desc']) ?></p>
            </div>
            <div class="mt-auto">
                <?php if (!$allowLtEdit): ?>
                    <span class="text-slate-400 font-bold text-[11px] uppercase"><i class="fas fa-lock mr-1"></i> Đang khóa</span>
                <?php elseif ($isDoneStep): ?>
                    <a href="<?= $st['url'] ?>" class="text-emerald-700 hover:underline font-extrabold text-[11px] uppercase inline-flex items-center gap-1">Chỉnh sửa <i class="fas fa-arrow-right text-[9px]"></i></a>
                <?php elseif ($isActiveStep): ?>
                    <a href="<?= $st['url'] ?>" style="background-color:#047857;color:#ffffff;" class="inline-block w-full text-center py-2 font-bold text-xs rounded-lg transition-colors">Nhập liệu ngay</a>
                <?php else: ?>
                    <a href="<?= $st['url'] ?>" class="text-slate-500 hover:text-emerald-700 font-bold text-[11px] uppercase">Mở bước &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
</section>
