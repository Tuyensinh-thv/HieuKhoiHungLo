<?php 
$title = 'Bảng điều khiển';
include __DIR__ . '/../layouts/header.php'; 

// Helper to check step status
$isDone = function($step) use ($stepStatus) {
    return isset($stepStatus[$step]) && $stepStatus[$step];
};

$totalSteps = $enableTHPT ? 5 : 4;

$nextStep = 1;
for($i=1; $i<=$totalSteps; $i++) {
    if (!$isDone($i)) {
        $nextStep = $i;
        break;
    }
}
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-8 sm:space-y-10 pb-20">
    
    <!-- Header Greeting -->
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

    <!-- Multi-tier Programs Widget (Thạc sĩ & Đại học Liên thông) -->
    <?php if (!empty($hoSoThacSi) || !empty($hoSoLienThong)): ?>
    <?php
    $tierStatusLabel = static function (?string $raw): string {
        return match ($raw ?? '') {
            'ChoDuyet' => 'Chờ duyệt',
            'DaDuyet' => 'Đã duyệt',
            'TrungTuyen' => 'Trúng tuyển',
            'TuChoi' => 'Từ chối / Cần sửa',
            default => $raw ?: 'Chờ duyệt',
        };
    };
    ?>
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-gray-800 uppercase flex items-center">
            <i class="fas fa-layer-group text-blue-700 mr-2"></i> Hồ sơ xét tuyển các bậc đào tạo của bạn
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Thạc sĩ Card -->
            <?php if (!empty($hoSoThacSi)): ?>
            <div class="bg-white rounded-xl border-2 border-blue-200 p-4 sm:p-5 shadow-sm hover:shadow transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2 py-0.5 rounded">Sau đại học</span>
                            <h3 class="text-sm font-bold text-gray-900 mt-0.5 truncate"><?= htmlspecialchars($hoSoThacSi['ten_dot'] ?? ('Tuyển sinh Thạc sĩ năm ' . max((int)date('Y'), 2027))) ?></h3>
                        </div>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold <?= ($hoSoThacSi['trang_thai'] ?? '') === 'TrungTuyen' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' ?>">
                            <?= htmlspecialchars($tierStatusLabel($hoSoThacSi['trang_thai'] ?? null)) ?>
                        </span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 grid grid-cols-2 gap-2 text-xs text-gray-600">
                    <div>
                        <span class="text-gray-400">Chuyên ngành:</span>
                        <div class="font-semibold text-gray-900 truncate">
                            <?php if (!empty($hoSoThacSi['ten_chuyen_nganh'])): ?>
                                <?= htmlspecialchars($hoSoThacSi['ten_chuyen_nganh']) ?> (<?= htmlspecialchars($hoSoThacSi['chuyen_nganh_dang_ky'] ?? '') ?>)
                            <?php else: ?>
                                <?= htmlspecialchars($hoSoThacSi['chuyen_nganh_dang_ky'] ?? 'Chưa đăng ký') ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <span class="text-gray-400">Điểm xét tuyển:</span>
                        <div class="font-bold text-blue-700 text-sm"><?= number_format($hoSoThacSi['diem_xet_tuyen'] ?? 0, 2) ?></div>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2 pt-2 border-t border-gray-100">
                    <?php if ($admissionTiers['thac_si']['allow_register'] ?? true): ?>
                    <a href="<?= url('/profile/thac-si/step5') ?>" class="inline-flex items-center px-3 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium text-xs rounded-lg transition">
                        <i class="fas fa-edit mr-1"></i> Quản lý hồ sơ Thạc sĩ
                    </a>
                    <?php else: ?>
                    <span class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-500 font-medium text-xs rounded-lg">
                        <i class="fas fa-lock mr-1"></i> Đang đóng chỉnh sửa
                    </span>
                    <?php endif; ?>
                    <a href="<?= url('/profile/thac-si/print-don') ?>" target="_blank" class="inline-flex items-center px-2.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium text-xs rounded-lg transition">
                        <i class="fas fa-print mr-1"></i> In Đơn ĐK
                    </a>
                    <a href="<?= url('/profile/thac-si/print-ly-lich') ?>" target="_blank" class="inline-flex items-center px-2.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium text-xs rounded-lg transition">
                        <i class="fas fa-file-alt mr-1"></i> In Lý lịch
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Liên thông Card -->
            <?php if (!empty($hoSoLienThong)): ?>
            <div class="bg-white rounded-xl border-2 border-emerald-200 p-4 sm:p-5 shadow-sm hover:shadow transition">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-lg flex-shrink-0">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Vừa làm vừa học</span>
                            <h3 class="text-sm font-bold text-gray-900 mt-0.5 truncate">Đại học Liên thông năm <?= max((int)date('Y'), 2027) ?></h3>
                        </div>
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold <?= ($hoSoLienThong['trang_thai'] ?? '') === 'TrungTuyen' ? 'bg-emerald-100 text-emerald-800' : 'bg-emerald-100 text-emerald-800' ?>">
                            <?= htmlspecialchars($tierStatusLabel($hoSoLienThong['trang_thai'] ?? null)) ?>
                        </span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 grid grid-cols-2 gap-2 text-xs text-gray-600">
                    <div>
                        <span class="text-gray-400">Ngành xét tuyển:</span>
                        <div class="font-semibold text-gray-900 truncate"><?= htmlspecialchars($hoSoLienThong['ma_nganh_dang_ky'] ?? 'Chưa đăng ký') ?></div>
                    </div>
                    <div>
                        <span class="text-gray-400">Điểm xét tuyển:</span>
                        <div class="font-bold text-emerald-700 text-sm"><?= number_format($hoSoLienThong['diem_xet_tuyen'] ?? 0, 2) ?></div>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2 pt-2 border-t border-gray-100">
                    <?php if ($admissionTiers['lien_thong']['allow_register'] ?? true): ?>
                    <a href="<?= url('/profile/lien-thong/step4') ?>" class="inline-flex items-center px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-medium text-xs rounded-lg transition">
                        <i class="fas fa-edit mr-1"></i> Quản lý hồ sơ Liên thông
                    </a>
                    <?php else: ?>
                    <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-500 font-medium text-xs rounded-lg">
                        <i class="fas fa-lock mr-1"></i> Đang đóng chỉnh sửa
                    </span>
                    <?php endif; ?>
                    <a href="<?= url('/profile/lien-thong/print-phieu') ?>" target="_blank" class="inline-flex items-center px-2.5 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium text-xs rounded-lg transition">
                        <i class="fas fa-print mr-1"></i> In Phiếu ĐK A4
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tier Selection OR ĐH Chính quy Roadmap Section -->
    <?php if (!empty($hasDaiHocProfile)): ?>
        <?php include __DIR__ . '/partials/roadmap.php'; ?>
    <?php elseif (empty($hoSoThacSi) && empty($hoSoLienThong)): ?>
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 p-5 sm:p-8">
            <div class="text-center mb-6">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-hvu-red mb-2">
                    <i class="fas fa-compass mr-1.5"></i> BƯỚC ĐẦU TIÊN
                </span>
                <h2 class="text-xl sm:text-2xl font-black text-gray-900 uppercase tracking-tight">Chọn bậc đào tạo bạn muốn đăng ký</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1.5 max-w-xl mx-auto">
                    Mỗi bậc đào tạo có biểu mẫu và hồ sơ minh chứng riêng. Hãy chọn đúng hệ để bắt đầu nhập thông tin.
                </p>
            </div>
            <?php include __DIR__ . '/../profile/partials/tier_cards.php'; ?>
        </div>
    <?php else: ?>
        <?php
        $tiersCfgDash = $admissionTiers ?? [];
        $openOtherTiers = [];
        if (($tiersCfgDash['dai_hoc']['show'] ?? true) && ($tiersCfgDash['dai_hoc']['allow_register'] ?? true)) {
            $openOtherTiers[] = ['label' => 'Đăng ký thêm Đại học Chính quy', 'url' => url('/profile/step1'), 'cls' => 'bg-hvu-red hover:bg-red-700 text-white', 'icon' => 'fa-graduation-cap'];
        }
        if (empty($hoSoThacSi) && ($tiersCfgDash['thac_si']['show'] ?? true) && ($tiersCfgDash['thac_si']['allow_register'] ?? true)) {
            $openOtherTiers[] = ['label' => 'Đăng ký thêm Thạc sĩ', 'url' => url('/profile/thac-si/step1'), 'cls' => 'bg-blue-700 hover:bg-blue-800 text-white', 'icon' => 'fa-user-graduate'];
        }
        if (empty($hoSoLienThong) && ($tiersCfgDash['lien_thong']['show'] ?? true) && ($tiersCfgDash['lien_thong']['allow_register'] ?? true)) {
            $openOtherTiers[] = ['label' => 'Đăng ký thêm Liên thông VLVH', 'url' => url('/profile/lien-thong/step1'), 'cls' => 'bg-emerald-700 hover:bg-emerald-800 text-white', 'icon' => 'fa-layer-group'];
        }
        ?>
        <?php if (!empty($openOtherTiers)): ?>
        <div class="bg-gray-50 rounded-2xl border border-gray-200 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Bạn muốn nộp thêm hồ sơ bậc đào tạo khác?</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Tài khoản này dùng chung cho tất cả các hệ đào tạo đang mở của Trường Đại học Hùng Vương.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 flex-shrink-0">
                <?php foreach ($openOtherTiers as $ot): ?>
                <a href="<?= $ot['url'] ?>" class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold shadow-sm transition <?= $ot['cls'] ?>">
                    <i class="fas <?= $ot['icon'] ?> mr-1.5"></i> <?= htmlspecialchars($ot['label']) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Applications History Section -->
    <?php if (!empty($applications)): ?>
    <div class="mt-10">
        <h2 class="text-xl font-black text-gray-800 mb-4 uppercase flex items-center">
            <i class="fas fa-history text-hvu-red mr-2"></i> Lịch sử hồ sơ xét tuyển
        </h2>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-700 uppercase leading-normal text-xs font-bold border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-6 text-center w-16">STT</th>
                            <th class="py-4 px-6">Đợt xét tuyển</th>
                            <th class="py-4 px-6 text-center">Trạng thái</th>
                            <th class="py-4 px-6 text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm">
                        <?php foreach ($applications as $index => $app): ?>
                            <tr class="border-b border-gray-50 hover:bg-red-50/30 transition-colors">
                                <td class="py-4 px-6 text-center font-bold text-gray-400"><?= $index + 1 ?></td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-gray-800"><?= htmlspecialchars($app->ten_dot ?? '') ?></div>
                                    <div class="text-xs text-gray-500 mt-1">Năm tuyển sinh: <span class="font-bold text-gray-600"><?= htmlspecialchars($app->nam_tuyen_sinh ?? '') ?></span></div>
                                    <?php if (isset($app->so_luong_nv) && $app->so_luong_nv == 0 && ($app->trang_thai == 'Chờ duyệt' || $app->trang_thai == 'pending' || $app->trang_thai == 'ChoDuyet')): ?>
                                        <div class="text-xs text-gray-400 mt-0.5 italic">Chưa hoàn tất nộp</div>
                                    <?php else: ?>
                                        <div class="text-xs text-gray-400 mt-0.5">Ngày nộp: <?= date('d/m/Y H:i', strtotime($app->created_at)) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <?php 
                                        $statusClass = 'bg-blue-50 text-blue-600 border-blue-200';
                                        if ($app->trang_thai == 'Đã duyệt' || $app->trang_thai == 'approved' || $app->trang_thai == 'DaDuyet') {
                                            $statusClass = 'bg-green-50 text-green-600 border-green-200';
                                        } elseif ($app->trang_thai == 'Yêu cầu chỉnh sửa' || $app->trang_thai == 'require_edit' || $app->trang_thai == 'Yêu cầu sửa') {
                                            $statusClass = 'bg-red-50 text-red-600 border-red-200';
                                        }
                                        
                                        $displayStatus = $app->trang_thai ?? 'Chờ duyệt';
                                        if ($displayStatus == 'approved' || $displayStatus == 'DaDuyet') $displayStatus = 'Đã duyệt';
                                        if ($displayStatus == 'pending' || $displayStatus == 'ChoDuyet') $displayStatus = 'Chờ duyệt';
                                        if ($displayStatus == 'require_edit') $displayStatus = 'Yêu cầu chỉnh sửa';

                                        // Override display if no choices were made for this application
                                        if (isset($app->so_luong_nv) && $app->so_luong_nv == 0 && $displayStatus == 'Chờ duyệt') {
                                            $displayStatus = 'Chưa đăng ký NV';
                                            $statusClass = 'bg-slate-50 text-slate-500 border-slate-200';
                                        }
                                    ?>
                                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold border <?= $statusClass ?>">
                                        <?= htmlspecialchars($displayStatus) ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <a href="<?= url('/profile/step5?id=' . $app->id) ?>" class="inline-flex items-center px-4 py-2 bg-white text-hvu-red border border-red-100 font-bold text-xs rounded-lg hover:bg-hvu-red hover:text-white transition-all shadow-sm group">
                                        <i class="fas fa-eye mr-1.5 group-hover:scale-110 transition-transform"></i> Chi tiết
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
