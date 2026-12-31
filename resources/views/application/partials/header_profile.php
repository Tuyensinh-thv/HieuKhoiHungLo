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

$borderColorCls = match ($currentTier) {
    'thac_si' => 'border-blue-700',
    'lien_thong' => 'border-emerald-700',
    default => 'border-hvu-red',
};
$nameColorCls = match ($currentTier) {
    'thac_si' => 'text-blue-700',
    'lien_thong' => 'text-emerald-700',
    default => 'text-hvu-red',
};
?>
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-l-4 sm:border-l-8 <?= $borderColorCls ?> pl-4 sm:pl-6 py-2">
    <div>
        <?php if ($currentTier === 'thac_si'): ?>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100 mb-2">
                <i class="fas fa-user-graduate mr-1.5"></i> Bậc đào tạo Thạc sĩ (Sau đại học)
            </span>
        <?php elseif ($currentTier === 'lien_thong'): ?>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100 mb-2">
                <i class="fas fa-layer-group mr-1.5"></i> Bậc đào tạo Đại học Liên thông (VLVH)
            </span>
        <?php elseif ($currentTier === 'dai_hoc'): ?>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-red-50 text-hvu-red border border-red-100 mb-2">
                <i class="fas fa-graduation-cap mr-1.5"></i> Đại học Chính quy
            </span>
        <?php endif; ?>

        <h1 class="text-2xl sm:text-4xl font-black text-gray-900 tracking-tight">CHÀO MỪNG, <span class="<?= $nameColorCls ?>"><?= htmlspecialchars($user['ho_va_ten'] ?? 'Thí sinh') ?></span>!</h1>

        <?php if ($activeSession && $currentTier !== ''): ?>
            <p class="text-gray-500 mt-1.5 sm:mt-2 text-xs sm:text-sm font-medium">
                Đợt tuyển sinh hiện tại: <span class="<?= $nameColorCls ?> font-bold text-sm sm:text-base"><?= htmlspecialchars($activeSession['ten_dot']) ?></span><?= strpos((string)$activeSession['ten_dot'], (string)($activeSession['nam_tuyen_sinh'] ?? '')) === false && !empty($activeSession['nam_tuyen_sinh']) ? ' năm ' . htmlspecialchars((string)$activeSession['nam_tuyen_sinh']) : '' ?>.
            </p>
        <?php endif; ?>

        <div class="mt-4 sm:mt-6 flex flex-wrap gap-2.5 sm:gap-3 items-center">
            <?php if ($hasAnyVisibleTier || empty($tiersCfg)): ?>
            <a href="<?= url('/profile/select-program') ?>" style="background-color:#1e293b;color:#ffffff;" class="inline-flex items-center px-3.5 sm:px-4 py-2 sm:py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-semibold text-xs rounded-xl shadow-sm transition">
                <i class="fas fa-exchange-alt mr-2"></i> <?= $currentTier !== '' ? 'Chuyển đổi bậc tuyển sinh' : 'Chọn bậc đào tạo đăng ký' ?>
            </a>
            <?php endif; ?>

            <?php if ($currentTier === 'thac_si'): ?>
                <a href="<?= url('/application/thac-si/results') ?>" class="inline-flex items-center px-3.5 sm:px-4 py-2 sm:py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    <i class="fas fa-chart-bar mr-1.5"></i> Tra cứu kết quả Thạc sĩ
                </a>
                <?php if (!empty($hoSoThacSi)): ?>
                <a href="<?= url('/profile/thac-si/print-don') ?>" target="_blank" class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold text-xs rounded-xl transition">
                    <i class="fas fa-print mr-1.5"></i> In Đơn ĐK
                </a>
                <a href="<?= url('/profile/thac-si/print-ly-lich') ?>" target="_blank" class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold text-xs rounded-xl transition">
                    <i class="fas fa-file-alt mr-1.5"></i> In Lý lịch
                </a>
                <?php endif; ?>
            <?php elseif ($currentTier === 'lien_thong'): ?>
                <a href="<?= url('/application/lien-thong/results') ?>" class="inline-flex items-center px-3.5 sm:px-4 py-2 sm:py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    <i class="fas fa-chart-bar mr-1.5"></i> Tra cứu kết quả Liên thông
                </a>
                <?php if (!empty($hoSoLienThong)): ?>
                <a href="<?= url('/profile/lien-thong/print-phieu') ?>" target="_blank" class="inline-flex items-center px-3.5 py-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-semibold text-xs rounded-xl transition">
                    <i class="fas fa-print mr-1.5"></i> In Phiếu ĐK A4
                </a>
                <?php endif; ?>
            <?php elseif ($currentTier === 'dai_hoc'): ?>
                <?php if (!$currentApp && $activeSession && $allowDaiHocReg): ?>
                    <a href="<?= url('/application/register?id=' . $activeSession['id']) ?>" class="inline-flex items-center px-3.5 sm:px-4 py-2 sm:py-2.5 bg-green-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                        <i class="fas fa-plus-circle mr-1.5"></i> Đăng ký hồ sơ đợt này
                    </a>
                <?php elseif (isset($isDone) && $isDone($totalSteps)): ?>
                    <a href="<?= url('/application/results?tier=dai_hoc') ?>" class="inline-flex items-center px-3.5 sm:px-4 py-2 sm:py-2.5 bg-hvu-red text-white font-bold text-xs rounded-xl shadow-sm transition">
                        <i class="fas fa-chart-bar mr-1.5"></i> Tra cứu kết quả
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($currentTier === 'thac_si' && !empty($hoSoThacSi)): ?>
        <?php $tsStatus = $tierStatusText($hoSoThacSi['trang_thai'] ?? null); ?>
        <div class="bg-white p-4 sm:px-6 sm:py-3 rounded-2xl shadow-sm border-2 border-dashed border-blue-200 flex items-center justify-between gap-4">
            <div>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block">Trạng thái hồ sơ Thạc sĩ</span>
                <span class="text-lg font-black <?= ($hoSoThacSi['trang_thai'] ?? '') === 'TrungTuyen' ? 'text-emerald-600' : 'text-blue-700' ?>">
                    <?= htmlspecialchars($tsStatus) ?>
                </span>
            </div>
            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-700">
                <i class="fas fa-user-graduate text-xl"></i>
            </div>
        </div>
    <?php elseif ($currentTier === 'lien_thong' && !empty($hoSoLienThong)): ?>
        <?php $ltStatus = $tierStatusText($hoSoLienThong['trang_thai'] ?? null); ?>
        <div class="bg-white p-4 sm:px-6 sm:py-3 rounded-2xl shadow-sm border-2 border-dashed border-emerald-200 flex items-center justify-between gap-4">
            <div>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block">Trạng thái hồ sơ Liên thông</span>
                <span class="text-lg font-black text-emerald-700">
                    <?= htmlspecialchars($ltStatus) ?>
                </span>
            </div>
            <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-700">
                <i class="fas fa-layer-group text-xl"></i>
            </div>
        </div>
    <?php elseif ($currentTier === 'dai_hoc' && $currentApp): ?>
        <div class="bg-white p-4 sm:px-6 sm:py-3 rounded-2xl shadow-sm border-2 border-dashed border-red-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center justify-between sm:justify-start">
                <div class="mr-4">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block">Trạng thái hồ sơ ĐH</span>
                    <span class="text-lg font-black text-gray-800">
                        <?php
                        $displayStatus = $tierStatusText($currentApp->trang_thai ?? '');
                        $statusClass = 'text-blue-600';
                        if ($displayStatus === 'Đã duyệt') $statusClass = 'text-green-600';
                        if ($displayStatus === 'Yêu cầu chỉnh sửa' || $displayStatus === 'Yêu cầu sửa') $statusClass = 'text-red-600';
                        ?>
                        <span class="<?= $statusClass ?>"><?= htmlspecialchars($displayStatus) ?></span>
                    </span>
                </div>
                <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-hvu-red">
                    <i class="fas fa-file-signature text-xl"></i>
                </div>
            </div>

            <?php if (!empty($isLocked)): ?>
                <div class="pt-3 border-t border-gray-100 sm:pt-0 sm:border-t-0 sm:ml-4 sm:border-l sm:pl-4">
                    <?php if (!empty($editRequestPending)): ?>
                        <div class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-lg text-xs font-bold flex items-center whitespace-nowrap" title="Đã gửi yêu cầu lúc <?= $currentApp->updated_at ?>">
                            <i class="fas fa-clock mr-2"></i> Chờ duyệt sửa
                        </div>
                    <?php else: ?>
                        <form action="<?= url('/application/requestEdit') ?>" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn gửi yêu cầu chỉnh sửa? Hồ sơ sẽ cần chờ Quản trị viên duyệt lại trạng thái.');">
                            <input type="hidden" name="id" value="<?= $currentApp->id ?>">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?? '' ?>">
                            <button type="submit" class="px-3 py-2 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg text-xs font-bold transition-colors whitespace-nowrap flex items-center">
                                <i class="fas fa-edit mr-1"></i> Đề xuất chỉnh sửa
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
