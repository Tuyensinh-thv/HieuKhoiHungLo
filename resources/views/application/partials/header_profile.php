<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-l-4 sm:border-l-8 border-hvu-red pl-4 sm:pl-6 py-2">
    <div>
        <h1 class="text-2xl sm:text-4xl font-black text-gray-900 tracking-tight">CHÀO MỪNG, <span class="text-hvu-red"><?= htmlspecialchars($user['ho_va_ten'] ?? 'Thí sinh') ?></span>!</h1>
        <?php if ($activeSession): ?>
            <p class="text-gray-500 mt-1.5 sm:mt-2 text-xs sm:text-sm font-medium">Hệ thống đang mở nhận hồ sơ xét tuyển <span class="text-hvu-red font-bold text-sm sm:text-base"><?= htmlspecialchars($activeSession['ten_dot']) ?></span><?= strpos((string)$activeSession['ten_dot'], (string)$activeSession['nam_tuyen_sinh']) === false ? ' năm ' . htmlspecialchars((string)$activeSession['nam_tuyen_sinh']) : '' ?>.</p>
        <?php endif; ?>
        
        <?php
        $tiersCfg = $admissionTiers ?? [];
        $hasAnyVisibleTier = !empty(array_filter($tiersCfg, fn($t) => !empty($t['show'])));
        $allowDaiHocReg = $tiersCfg['dai_hoc']['allow_register'] ?? true;
        $showDaiHocRoadmap = !empty($hasDaiHocProfile);
        ?>
        <div class="mt-4 sm:mt-6 flex flex-wrap gap-2.5 sm:gap-3 items-center">
            <?php if ($hasAnyVisibleTier || empty($tiersCfg)): ?>
            <a href="<?= url('/profile/select-program') ?>" class="inline-flex items-center px-3.5 sm:px-4 py-2 sm:py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold text-xs rounded-xl shadow-sm transition">
                <i class="fas fa-layer-group mr-2"></i> <?= $showDaiHocRoadmap || !empty($hoSoThacSi) || !empty($hoSoLienThong) ? 'Chuyển đổi bậc tuyển sinh' : 'Chọn bậc đào tạo đăng ký' ?>
            </a>
            <?php endif; ?>
            <?php if ($showDaiHocRoadmap && !$currentApp && $activeSession && $allowDaiHocReg): ?>
                 <a href="<?= url('/application/register?id=' . $activeSession['id']) ?>" class="inline-flex items-center px-3.5 sm:px-4 py-2 sm:py-2.5 bg-green-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                    <i class="fas fa-plus-circle mr-1.5"></i> Đăng ký hồ sơ đợt này
                 </a>
            <?php elseif ($showDaiHocRoadmap && isset($isDone) && $isDone($totalSteps)): ?>
                 <a href="<?= url('/application/results') ?>" class="inline-flex items-center px-3.5 sm:px-4 py-2 sm:py-2.5 bg-hvu-red text-white font-bold text-xs rounded-xl shadow-sm transition">
                    <i class="fas fa-chart-bar mr-1.5"></i> Tra cứu kết quả
                 </a>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($currentApp): ?>
        <div class="bg-white p-4 sm:px-6 sm:py-3 rounded-2xl shadow-sm border-2 border-dashed border-red-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center justify-between sm:justify-start">
                <div class="mr-4">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest block">Trạng thái hồ sơ</span>
                    <span class="text-lg font-black text-gray-800">
                        <?php 
                        $rawStatus = $currentApp->trang_thai ?? '';
                        $displayStatus = $rawStatus;
                        
                        // Mapping for legacy or English values
                        $statusMap = [
                            'approved' => 'Đã duyệt',
                            'DaDuyet' => 'Đã duyệt',
                            'pending' => 'Chờ duyệt',
                            'ChoDuyet' => 'Chờ duyệt',
                            'rejected' => 'Từ chối',
                            'require_edit' => 'Yêu cầu chỉnh sửa'
                        ];
                        
                        if (isset($statusMap[$rawStatus])) {
                            $displayStatus = $statusMap[$rawStatus];
                        }

                        $statusClass = 'text-blue-600';
                        if ($displayStatus == 'Đã duyệt') $statusClass = 'text-green-600';
                        if ($displayStatus == 'Yêu cầu chỉnh sửa' || $displayStatus == 'Yêu cầu sửa') $statusClass = 'text-red-600';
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
