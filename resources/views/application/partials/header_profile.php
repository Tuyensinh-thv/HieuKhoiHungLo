<?php
$tiersCfg = $admissionTiers ?? [];
$hasAnyVisibleTier = !empty(array_filter($tiersCfg, fn($t) => !empty($t['show'])));
$allowDaiHocReg = $tiersCfg['dai_hoc']['allow_register'] ?? true;
$currentTier = $activeTier ?? '';

$tierStatusText = static function (?string $raw): string {
    return match ($raw ?? '') {
        'ChoDuyet', 'pending' => 'Chờ duyệt',
        'DaDuyet', 'approved' => 'Đã duyệt',
        'TrungTuyen' => 'Trúng tuyển',
        'TuChoi', 'rejected' => 'Từ chối',
        'require_edit' => 'Yêu cầu chỉnh sửa',
        default => $raw ?: 'Chờ duyệt',
    };
};

$topBarBg = match ($currentTier) {
    'thac_si' => '#1D4ED8',
    'lien_thong' => '#047857',
    default => '#BE1E2D',
};
$nameColorCls = match ($currentTier) {
    'thac_si' => 'text-blue-700',
    'lien_thong' => 'text-emerald-700',
    default => 'text-hvu-red',
};
?>
<section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div style="background-color: <?= $topBarBg ?>;" class="h-1 w-full"></div>
    <div class="p-3.5 sm:p-5 space-y-3">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                    <?php if ($currentTier === 'thac_si'): ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">
                            <i class="fas fa-user-graduate mr-1"></i> Bậc Thạc sĩ (Sau ĐH)
                        </span>
                    <?php elseif ($currentTier === 'lien_thong'): ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">
                            <i class="fas fa-layer-group mr-1"></i> Đại học Liên thông (VLVH)
                        </span>
                    <?php elseif ($currentTier === 'dai_hoc'): ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-red-50 text-hvu-red border border-red-100">
                            <i class="fas fa-graduation-cap mr-1"></i> Đại học Chính quy
                        </span>
                    <?php endif; ?>

                    <?php if ($currentTier === 'thac_si' && !empty($hoSoThacSi)): ?>
                        <?php $tsStatus = $tierStatusText($hoSoThacSi['trang_thai'] ?? null); ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                            HS: <?= htmlspecialchars($tsStatus) ?>
                        </span>
                    <?php elseif ($currentTier === 'lien_thong' && !empty($hoSoLienThong)): ?>
                        <?php $ltStatus = $tierStatusText($hoSoLienThong['trang_thai'] ?? null); ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            HS: <?= htmlspecialchars($ltStatus) ?>
                        </span>
                    <?php elseif ($currentTier === 'dai_hoc' && $currentApp): ?>
                        <?php
                        $displayStatus = $tierStatusText($currentApp->trang_thai ?? '');
                        $statusBadgeCls = 'bg-amber-50 text-amber-700 border-amber-200';
                        if ($displayStatus === 'Đã duyệt') $statusBadgeCls = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                        if ($displayStatus === 'Yêu cầu chỉnh sửa' || $displayStatus === 'Yêu cầu sửa') $statusBadgeCls = 'bg-red-50 text-red-700 border-red-200';
                        ?>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border <?= $statusBadgeCls ?>">
                            HS: <?= htmlspecialchars($displayStatus) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="text-base sm:text-2xl font-black text-slate-900 tracking-tight uppercase leading-snug">
                    CHÀO MỪNG, <span class="<?= $nameColorCls ?>"><?= htmlspecialchars($user['ho_va_ten'] ?? 'Thí sinh') ?></span>
                </h1>

                <?php if ($activeSession && $currentTier !== ''): ?>
                    <p class="text-slate-500 mt-0.5 text-xs sm:text-sm font-medium">
                        Đợt tuyển sinh: <span class="<?= $nameColorCls ?> font-bold"><?= htmlspecialchars($activeSession['ten_dot']) ?></span><?= strpos((string)$activeSession['ten_dot'], (string)($activeSession['nam_tuyen_sinh'] ?? '')) === false && !empty($activeSession['nam_tuyen_sinh']) ? ' (' . htmlspecialchars((string)$activeSession['nam_tuyen_sinh']) . ')' : '' ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <?php if ($currentTier === 'thac_si'): ?>
                    <a href="<?= url('/application/thac-si/results') ?>" style="background-color:#1D4ED8;color:#ffffff;" class="flex-1 sm:flex-initial inline-flex items-center justify-center px-3.5 py-2 text-white font-bold text-xs rounded-xl shadow-sm transition hover:opacity-95 whitespace-nowrap">
                        <i class="fas fa-chart-bar mr-1.5"></i> Kết quả Thạc sĩ
                    </a>
                    <?php if (!empty($hoSoThacSi)): ?>
                        <a href="<?= url('/profile/thac-si/print-don') ?>" target="_blank" class="inline-flex items-center justify-center px-3 py-2 bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-xs rounded-xl transition whitespace-nowrap">
                            <i class="fas fa-print mr-1.5"></i> Đơn ĐK
                        </a>
                        <a href="<?= url('/profile/thac-si/print-ly-lich') ?>" target="_blank" class="inline-flex items-center justify-center px-3 py-2 bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-xs rounded-xl transition whitespace-nowrap">
                            <i class="fas fa-file-alt mr-1.5"></i> Lý lịch
                        </a>
                    <?php endif; ?>
                <?php elseif ($currentTier === 'lien_thong'): ?>
                    <a href="<?= url('/application/lien-thong/results') ?>" style="background-color:#047857;color:#ffffff;" class="flex-1 sm:flex-initial inline-flex items-center justify-center px-3.5 py-2 text-white font-bold text-xs rounded-xl shadow-sm transition hover:opacity-95 whitespace-nowrap">
                        <i class="fas fa-chart-bar mr-1.5"></i> Kết quả Liên thông
                    </a>
                    <?php if (!empty($hoSoLienThong)): ?>
                        <a href="<?= url('/profile/lien-thong/print-phieu') ?>" target="_blank" class="inline-flex items-center justify-center px-3 py-2 bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-xs rounded-xl transition whitespace-nowrap">
                            <i class="fas fa-print mr-1.5"></i> Phiếu ĐK A4
                        </a>
                    <?php endif; ?>
                <?php elseif ($currentTier === 'dai_hoc'): ?>
                    <?php if (!$currentApp && $activeSession && $allowDaiHocReg): ?>
                        <a href="<?= url('/application/register?id=' . $activeSession['id']) ?>" style="background-color:#047857;color:#ffffff;" class="flex-1 sm:flex-initial inline-flex items-center justify-center px-3.5 py-2 text-white font-bold text-xs rounded-xl shadow-sm transition hover:opacity-95 whitespace-nowrap">
                            <i class="fas fa-plus-circle mr-1.5"></i> Đăng ký đợt này
                        </a>
                    <?php elseif (isset($isDone) && $isDone($totalSteps)): ?>
                        <a href="<?= url('/application/results?tier=dai_hoc') ?>" class="flex-1 sm:flex-initial inline-flex items-center justify-center px-3.5 py-2 bg-hvu-red hover:bg-red-800 text-white font-bold text-xs rounded-xl shadow-sm transition whitespace-nowrap">
                            <i class="fas fa-chart-bar mr-1.5"></i> Tra cứu kết quả
                        </a>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($hasAnyVisibleTier || empty($tiersCfg)): ?>
                    <a href="<?= url('/profile/select-program') ?>" class="flex-1 sm:flex-initial inline-flex items-center justify-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-200 font-bold text-xs rounded-xl transition whitespace-nowrap">
                        <i class="fas fa-exchange-alt mr-1.5"></i> <?= $currentTier !== '' ? 'Chuyển bậc ĐK' : 'Chọn bậc ĐK' ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($currentTier === 'dai_hoc' && $currentApp && !empty($isLocked)): ?>
            <div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <span class="text-xs text-slate-500">Hồ sơ đã khóa sau khi duyệt. Nếu cần điều chỉnh, bạn có thể gửi yêu cầu:</span>
                <?php if (!empty($editRequestPending)): ?>
                    <span class="px-3 py-1 bg-amber-100 text-amber-800 rounded-lg text-xs font-bold inline-flex items-center whitespace-nowrap" title="Đã gửi yêu cầu lúc <?= $currentApp->updated_at ?>">
                        <i class="fas fa-clock mr-1.5"></i> Chờ duyệt sửa
                    </span>
                <?php else: ?>
                    <form action="<?= url('/application/requestEdit') ?>" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn gửi yêu cầu chỉnh sửa? Hồ sơ sẽ cần chờ Quản trị viên duyệt lại trạng thái.');">
                        <input type="hidden" name="id" value="<?= $currentApp->id ?>">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                        <button type="submit" class="px-3 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 rounded-lg text-xs font-bold transition-colors whitespace-nowrap inline-flex items-center">
                            <i class="fas fa-edit mr-1.5"></i> Đề xuất chỉnh sửa
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
