<?php
$title = 'Bảng điều khiển hồ sơ tuyển sinh';
$mainClass = 'flex-1 w-full';
include __DIR__ . '/../layouts/header.php';

// Helper to check ĐH Chính quy step status
$isDone = function ($step) use ($stepStatus) {
    return isset($stepStatus[$step]) && $stepStatus[$step];
};

$totalSteps = $enableTHPT ? 5 : 4;

$nextStep = 1;
for ($i = 1; $i <= $totalSteps; $i++) {
    if (!$isDone($i)) {
        $nextStep = $i;
        break;
    }
}

$currentTier = $activeTier ?? '';
?>

<div class="max-w-6xl mx-auto px-2.5 sm:px-6 lg:px-8 py-3 sm:py-6 pb-16 sm:pb-24 space-y-4 sm:space-y-6">

    <!-- Header Greeting (Scoped strictly to Active Tier) -->
    <?php include __DIR__ . '/partials/header_profile.php'; ?>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="p-4 rounded-2xl bg-green-50 border border-green-200 text-green-900 text-sm flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-xl text-green-600 flex-shrink-0"></i>
                <span class="font-bold"><?= htmlspecialchars($_SESSION['flash_success']) ?></span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800 ml-3"><i class="fas fa-times"></i></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_message'])): ?>
        <?php $flashMsg = $_SESSION['flash_message']; unset($_SESSION['flash_message']); ?>
        <div class="p-4 rounded-2xl border text-sm flex items-center justify-between shadow-sm <?= ($flashMsg['type'] ?? '') === 'error' ? 'bg-red-50 border-red-200 text-red-900' : 'bg-blue-50 border-blue-200 text-blue-900' ?>">
            <span class="font-bold"><?= htmlspecialchars($flashMsg['message'] ?? '') ?></span>
            <button type="button" onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100 ml-3"><i class="fas fa-times"></i></button>
        </div>
    <?php endif; ?>

    <?php if ($currentTier === 'thac_si'): ?>
        <!-- ========== THẠC SĨ WORKSPACE ONLY ========== -->
        <?php include __DIR__ . '/partials/roadmap_thac_si.php'; ?>

    <?php elseif ($currentTier === 'lien_thong'): ?>
        <!-- ========== LIÊN THÔNG VLVH WORKSPACE ONLY ========== -->
        <?php include __DIR__ . '/partials/roadmap_lien_thong.php'; ?>

    <?php elseif ($currentTier === 'dai_hoc'): ?>
        <!-- ========== ĐẠI HỌC CHÍNH QUY WORKSPACE ONLY ========== -->
        <?php include __DIR__ . '/partials/roadmap.php'; ?>

        <?php if (!empty($applications)): ?>
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-2 px-0.5">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-red-50 text-hvu-red border border-red-100 flex items-center justify-center shrink-0">
                        <i class="fas fa-history text-sm"></i>
                    </div>
                    <h2 class="text-sm sm:text-base font-black text-slate-900 uppercase tracking-wide">Lịch sử hồ sơ xét tuyển ĐH</h2>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">
                    <?= count($applications) ?> hồ sơ
                </span>
            </div>

            <?php
            $getAppStatusBadge = static function ($app): array {
                $statusClass = 'bg-blue-50 text-blue-700 border-blue-200';
                if ($app->trang_thai == 'Đã duyệt' || $app->trang_thai == 'approved' || $app->trang_thai == 'DaDuyet') {
                    $statusClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                } elseif ($app->trang_thai == 'Yêu cầu chỉnh sửa' || $app->trang_thai == 'require_edit' || $app->trang_thai == 'Yêu cầu sửa') {
                    $statusClass = 'bg-red-50 text-red-700 border-red-200';
                }
                $displayStatus = $app->trang_thai ?? 'Chờ duyệt';
                if ($displayStatus == 'approved' || $displayStatus == 'DaDuyet') $displayStatus = 'Đã duyệt';
                if ($displayStatus == 'pending' || $displayStatus == 'ChoDuyet') $displayStatus = 'Chờ duyệt';
                if ($displayStatus == 'require_edit') $displayStatus = 'Yêu cầu chỉnh sửa';
                if (isset($app->so_luong_nv) && $app->so_luong_nv == 0 && $displayStatus == 'Chờ duyệt') {
                    $displayStatus = 'Chưa đăng ký NV';
                    $statusClass = 'bg-slate-50 text-slate-600 border-slate-200';
                }
                return [$displayStatus, $statusClass];
            };
            ?>

            <!-- Mobile Card List (No horizontal table clipping) -->
            <div class="md:hidden space-y-2.5">
                <?php foreach ($applications as $index => $app):
                    [$displayStatus, $statusClass] = $getAppStatusBadge($app);
                ?>
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-3.5 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold">
                                #<?= $index + 1 ?> &bull; Năm <?= htmlspecialchars($app->nam_tuyen_sinh ?? '') ?>
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border <?= $statusClass ?>">
                                <?= htmlspecialchars($displayStatus) ?>
                            </span>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900 leading-snug"><?= htmlspecialchars($app->ten_dot ?? '') ?></h3>
                            <p class="text-[11px] text-slate-500 mt-1">
                                <?php if (isset($app->so_luong_nv) && $app->so_luong_nv == 0 && ($app->trang_thai == 'Chờ duyệt' || $app->trang_thai == 'pending' || $app->trang_thai == 'ChoDuyet')): ?>
                                    <span class="italic">Chưa hoàn tất nộp nguyện vọng</span>
                                <?php else: ?>
                                    <i class="far fa-clock mr-1"></i> Ngày nộp: <?= date('d/m/Y H:i', strtotime($app->created_at)) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        <a href="<?= url('/profile/step5?id=' . $app->id) ?>"
                           class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-red-50 hover:bg-hvu-red text-hvu-red hover:text-white border border-red-200 text-xs font-bold transition-colors">
                            <i class="fas fa-eye text-[11px]"></i>
                            <span>Chi tiết & Nguyện vọng</span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-700 uppercase leading-normal text-xs font-bold border-b border-slate-200">
                            <tr>
                                <th class="py-3.5 px-5 text-center w-16">STT</th>
                                <th class="py-3.5 px-5">Đợt xét tuyển</th>
                                <th class="py-3.5 px-5 text-center">Trạng thái</th>
                                <th class="py-3.5 px-5 text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="text-slate-600 text-sm">
                            <?php foreach ($applications as $index => $app):
                                [$displayStatus, $statusClass] = $getAppStatusBadge($app);
                            ?>
                                <tr class="border-b border-slate-100 last:border-0 hover:bg-red-50/30 transition-colors">
                                    <td class="py-3.5 px-5 text-center font-bold text-slate-400"><?= $index + 1 ?></td>
                                    <td class="py-3.5 px-5">
                                        <div class="font-bold text-slate-800"><?= htmlspecialchars($app->ten_dot ?? '') ?></div>
                                        <div class="text-xs text-slate-500 mt-0.5">Năm tuyển sinh: <span class="font-bold text-slate-700"><?= htmlspecialchars($app->nam_tuyen_sinh ?? '') ?></span></div>
                                        <?php if (isset($app->so_luong_nv) && $app->so_luong_nv == 0 && ($app->trang_thai == 'Chờ duyệt' || $app->trang_thai == 'pending' || $app->trang_thai == 'ChoDuyet')): ?>
                                            <div class="text-xs text-slate-400 mt-0.5 italic">Chưa hoàn tất nộp</div>
                                        <?php else: ?>
                                            <div class="text-xs text-slate-400 mt-0.5">Ngày nộp: <?= date('d/m/Y H:i', strtotime($app->created_at)) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3.5 px-5 text-center">
                                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold border <?= $statusClass ?>">
                                            <?= htmlspecialchars($displayStatus) ?>
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-center">
                                        <a href="<?= url('/profile/step5?id=' . $app->id) ?>" class="inline-flex items-center px-4 py-2 bg-white text-hvu-red border border-red-200 font-bold text-xs rounded-lg hover:bg-hvu-red hover:text-white transition-all shadow-sm group">
                                            <i class="fas fa-eye mr-1.5 group-hover:scale-110 transition-transform"></i> Chi tiết
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <?php endif; ?>

    <?php else: ?>
        <!-- ========== CHƯA CHỌN HỆ ĐÀO TẠO ========== -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-5 sm:p-8">
            <div class="text-center mb-6">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-hvu-red mb-2">
                    <i class="fas fa-compass mr-1.5"></i> BƯỚC ĐẦU TIÊN
                </span>
                <h2 class="text-xl sm:text-2xl font-black text-gray-900 uppercase tracking-tight">Chọn bậc đào tạo bạn muốn đăng ký</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1.5 max-w-xl mx-auto">
                    Mỗi bậc đào tạo có biểu mẫu và quy trình hồ sơ riêng. Hãy chọn đúng hệ để bắt đầu.
                </p>
            </div>
            <?php include __DIR__ . '/../profile/partials/tier_cards.php'; ?>
        </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
