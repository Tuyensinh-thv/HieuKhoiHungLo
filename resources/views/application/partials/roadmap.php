<?php
$choiceStepNum = $enableTHPT ? 5 : 4;
$dhSteps = [
    [
        'num' => 1,
        'title' => 'Thông tin cá nhân',
        'desc' => 'Cập nhật CCCD, địa chỉ và minh chứng diện ưu tiên.',
        'icon' => 'fa-user-circle',
        'done' => $isDone(1),
        'active' => ($nextStep == 1),
        'url' => url('/profile/step1'),
        'lockedText' => 'Đang chờ',
    ],
    [
        'num' => 2,
        'title' => 'Học bạ điện tử',
        'desc' => 'Nhập điểm TB các môn Lớp 10, 11, 12 để tính điểm tổ hợp.',
        'icon' => 'fa-book-open',
        'done' => $isDone(2),
        'active' => ($nextStep == 2),
        'url' => url('/profile/step2'),
        'lockedText' => 'Đang khóa',
    ],
    [
        'num' => 3,
        'title' => 'Chứng chỉ quốc tế',
        'desc' => 'Khai báo IELTS, TOEFL iBT, TOEIC, HSK... (nếu có).',
        'icon' => 'fa-certificate',
        'done' => $isDone(3),
        'active' => ($nextStep == 3),
        'url' => url('/profile/step3'),
        'lockedText' => 'Đang chờ',
    ],
];
if ($enableTHPT) {
    $dhSteps[] = [
        'num' => 4,
        'title' => 'Điểm thi 2027',
        'desc' => 'Cập nhật điểm thi tốt nghiệp THPT 2027 khi có kết quả.',
        'icon' => 'fa-file-invoice',
        'done' => $isDone(4),
        'active' => ($nextStep == 4),
        'url' => url('/profile/step4'),
        'lockedText' => 'Đang chờ',
    ];
}
$dhSteps[] = [
    'num' => $choiceStepNum,
    'title' => 'Nguyện vọng',
    'desc' => 'Chọn ngành học và phương thức xét tuyển mong muốn.',
    'icon' => 'fa-map-marked-alt',
    'done' => $isDone($choiceStepNum),
    'active' => ($nextStep == $choiceStepNum),
    'url' => url('/profile/step5'),
    'lockedText' => 'Chưa khả dụng',
];

$doneCountDh = count(array_filter($dhSteps, fn($s) => !empty($s['done'])));
?>

<section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <!-- Header Bar -->
    <div class="px-3.5 py-3 sm:px-5 sm:py-4 border-b border-slate-100 flex items-center justify-between gap-2 bg-slate-50/70">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-hvu-red text-white flex items-center justify-center font-black text-xs sm:text-sm shrink-0">
                1
            </span>
            <h2 class="text-sm sm:text-lg font-black text-slate-900 uppercase tracking-tight truncate">
                Lộ trình xét tuyển
            </h2>
        </div>
        <span class="px-2.5 py-0.5 rounded-full bg-red-50 text-hvu-red border border-red-100 text-[11px] font-extrabold shrink-0">
            <?= $doneCountDh ?>/<?= count($dhSteps) ?> bước
        </span>
    </div>

    <!-- Mobile Compact List View (< md) -->
    <div class="md:hidden divide-y divide-slate-100">
        <?php foreach ($dhSteps as $st):
            $isD = !empty($st['done']);
            $isA = !empty($st['active']);
        ?>
            <div class="px-3.5 py-3 flex items-center gap-3 <?= $isA ? 'bg-red-50/40' : '' ?>">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-sm <?= $isD ? 'bg-emerald-500 text-white' : ($isA ? 'bg-hvu-red text-white' : 'bg-slate-100 text-slate-400') ?>">
                    <i class="fas <?= $isD ? 'fa-check' : $st['icon'] ?>"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs font-extrabold text-slate-900 truncate">
                            <?= $st['num'] ?>. <?= htmlspecialchars($st['title']) ?>
                        </span>
                        <?php if ($isD): ?>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-emerald-100 text-emerald-700 shrink-0">Xong</span>
                        <?php elseif ($isA): ?>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase bg-red-100 text-hvu-red shrink-0">Đang làm</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-snug line-clamp-2 mt-0.5">
                        <?= htmlspecialchars($st['desc']) ?>
                    </p>
                </div>
                <div class="shrink-0">
                    <?php if ($isD): ?>
                        <a href="<?= $st['url'] ?>" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-emerald-700 font-bold text-[11px] transition-colors">
                            Sửa
                        </a>
                    <?php elseif ($isA): ?>
                        <a href="<?= $st['url'] ?>" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-hvu-red text-white font-bold text-[11px] shadow-sm">
                            Nhập
                        </a>
                    <?php else: ?>
                        <span class="text-[10px] font-bold text-slate-400"><?= htmlspecialchars($st['lockedText']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Desktop Grid View (>= md) -->
    <div class="hidden md:block p-5">
        <div class="grid grid-cols-1 md:grid-cols-2 <?= $totalSteps == 5 ? 'lg:grid-cols-5' : 'lg:grid-cols-4' ?> gap-3.5">
        <?php foreach ($dhSteps as $st):
            $isD = !empty($st['done']);
            $isA = !empty($st['active']);
        ?>
            <div class="p-4 rounded-xl border flex flex-col justify-between transition-all <?= $isD ? 'bg-emerald-50/30 border-emerald-200' : ($isA ? 'bg-white border-hvu-red shadow-md' : 'bg-slate-50 border-slate-200 opacity-70') ?>">
                <div>
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-base <?= $isD ? 'bg-emerald-500 text-white' : ($isA ? 'bg-hvu-red text-white' : 'bg-slate-200 text-slate-400') ?>">
                            <i class="fas <?= $st['icon'] ?>"></i>
                        </div>
                        <?php if ($isD): ?>
                            <span class="text-[10px] font-extrabold text-emerald-700 uppercase bg-emerald-100 px-2 py-0.5 rounded-md">Đã xong</span>
                        <?php elseif ($isA): ?>
                            <span class="text-[10px] font-extrabold text-hvu-red uppercase bg-red-100 px-2 py-0.5 rounded-md">Hiện tại</span>
                        <?php endif; ?>
                    </div>
                    <h3 class="font-extrabold text-sm text-slate-900 mb-1"><?= $st['num'] ?>. <?= htmlspecialchars($st['title']) ?></h3>
                    <p class="text-xs text-slate-500 mb-4 leading-relaxed"><?= htmlspecialchars($st['desc']) ?></p>
                </div>
                <div class="mt-auto">
                    <?php if ($isD): ?>
                        <a href="<?= $st['url'] ?>" class="text-emerald-700 hover:underline font-extrabold text-[11px] uppercase tracking-wide inline-flex items-center gap-1">
                            Chỉnh sửa <i class="fas fa-arrow-right text-[9px]"></i>
                        </a>
                    <?php elseif ($isA): ?>
                        <a href="<?= $st['url'] ?>" class="inline-block w-full text-center py-2 bg-hvu-red text-white font-bold text-xs rounded-lg hover:bg-red-800 transition-colors">
                            Nhập liệu ngay
                        </a>
                    <?php else: ?>
                        <span class="text-slate-400 font-bold text-[11px] uppercase"><?= htmlspecialchars($st['lockedText']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>

    <!-- Compact Caution Strip -->
    <div class="px-3.5 py-3 sm:px-5 bg-amber-50/70 border-t border-amber-100 flex items-start gap-2.5">
        <i class="fas fa-exclamation-triangle text-amber-600 text-sm mt-0.5 shrink-0"></i>
        <p class="text-[11px] sm:text-xs text-amber-900 leading-relaxed">
            <strong>Lưu ý:</strong> Hoàn thành điểm Học bạ trước khi chọn Nguyện vọng để hệ thống tự động gợi ý tổ hợp môn tối ưu nhất.
        </p>
    </div>
</section>
