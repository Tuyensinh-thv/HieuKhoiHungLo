<?php
$title = "Chọn bậc đào tạo tuyển sinh - Trường Đại học Hùng Vương";
include __DIR__ . '/../layouts/header.php';

$tiersCfg = $admissionTiers ?? [];
$cards = [
    [
        'key' => 'dai_hoc',
        'tag' => 'Hệ Chính quy',
        'title' => 'Đại học chính quy',
        'desc' => 'Dành cho học sinh tốt nghiệp THPT. Xét tuyển theo Học bạ, Điểm thi tốt nghiệp THPT hoặc Chứng chỉ quốc tế.',
        'icon' => 'fa-graduation-cap',
        'badge_cls' => 'text-hvu-red bg-red-50',
        'icon_cls' => 'bg-red-50 text-hvu-red border-red-100',
        'border_cls' => 'border border-gray-200 hover:border-hvu-red',
        'pill_text' => '',
        'pill_cls' => '',
        'btn_cls' => 'bg-hvu-red hover:bg-red-700 shadow-red-200',
        'btn_text' => 'Tiếp tục hồ sơ ĐH',
        'url' => url('/profile/step1'),
        'bullets' => [
            'Xét tuyển theo tổ hợp môn',
            'Tự động tính điểm tối ưu nhất',
            'Đăng ký nhiều nguyện vọng',
        ],
        'show' => $tiersCfg['dai_hoc']['show'] ?? true,
        'allow_register' => $tiersCfg['dai_hoc']['allow_register'] ?? true,
    ],
    [
        'key' => 'lien_thong',
        'tag' => 'Hệ VLVH',
        'title' => 'Đại học Liên thông',
        'desc' => 'Từ Trung cấp, Cao đẳng lên Đại học. Xét tuyển theo điểm TBCHT toàn khóa kết hợp ưu tiên.',
        'icon' => 'fa-layer-group',
        'badge_cls' => 'text-emerald-700 bg-emerald-50',
        'icon_cls' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'border_cls' => 'border-2 border-emerald-500 hover:border-emerald-600',
        'pill_text' => 'Đang mở đợt',
        'pill_cls' => 'bg-emerald-600 text-white',
        'btn_cls' => 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-200',
        'btn_text' => 'Đăng ký Liên thông',
        'url' => url('/profile/lien-thong/step1'),
        'bullets' => [
            'Xét tuyển hồ sơ (không thi)',
            'Lịch học linh hoạt cuối tuần',
            'Bằng ĐH chuẩn quốc gia',
        ],
        'show' => $tiersCfg['lien_thong']['show'] ?? true,
        'allow_register' => $tiersCfg['lien_thong']['allow_register'] ?? true,
    ],
    [
        'key' => 'thac_si',
        'tag' => 'Sau đại học',
        'title' => 'Tuyển sinh Thạc sĩ',
        'desc' => 'Dành cho người có bằng Đại học. Xét kết quả tốt nghiệp ĐH kết hợp chuẩn ngoại ngữ B1/VSTEP.',
        'icon' => 'fa-user-graduate',
        'badge_cls' => 'text-blue-700 bg-blue-50',
        'icon_cls' => 'bg-blue-50 text-blue-700 border-blue-100',
        'border_cls' => 'border-2 border-blue-600 hover:border-blue-700',
        'pill_text' => 'Xét hồ sơ & Ngoại ngữ',
        'pill_cls' => 'bg-blue-600 text-white',
        'btn_cls' => 'bg-blue-600 hover:bg-blue-700 shadow-blue-200',
        'btn_text' => 'Đăng ký Thạc sĩ',
        'url' => url('/profile/thac-si/step1'),
        'bullets' => [
            'Xét tuyển hồ sơ (không thi tuyển)',
            'ĐK Bổ sung kiến thức nếu ngành gần',
            'Xuất mẫu Sơ yếu lý lịch chuẩn HVU',
        ],
        'show' => $tiersCfg['thac_si']['show'] ?? true,
        'allow_register' => $tiersCfg['thac_si']['allow_register'] ?? true,
    ],
];
$visibleCards = array_values(array_filter($cards, fn($c) => !empty($c['show'])));
$gridCls = match (count($visibleCards)) {
    1 => 'grid-cols-1 max-w-md mx-auto',
    2 => 'grid-cols-1 md:grid-cols-2 max-w-3xl mx-auto',
    default => 'grid-cols-1 md:grid-cols-3',
};
?>

<div class="min-h-screen bg-gray-50 py-6 sm:py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header banner -->
        <div class="text-center mb-6 sm:mb-10">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-hvu-red mb-2 sm:mb-3">
                <i class="fas fa-university mr-1.5"></i> CỔNG TUYỂN SINH TRỰC TUYẾN QUỐC GIA
            </span>
            <h1 class="text-xl sm:text-3xl font-black text-gray-900 tracking-tight uppercase">
                Lựa chọn bậc đào tạo đăng ký
            </h1>
            <p class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-gray-600 max-w-xl mx-auto">
                Chọn chương trình đào tạo phù hợp để tiếp tục hoàn thiện hồ sơ xét tuyển trực tuyến.
            </p>
        </div>

        <?php if (empty($visibleCards)): ?>
            <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center shadow-sm">
                <i class="fas fa-calendar-times text-3xl text-gray-400 mb-3"></i>
                <h3 class="text-base font-bold text-gray-900 mb-1">Hiện chưa có bậc đào tạo nào đang hiển thị</h3>
                <p class="text-xs sm:text-sm text-gray-500 mb-5">Vui lòng quay lại sau hoặc liên hệ Phòng Tuyển sinh để được hỗ trợ.</p>
                <a href="<?= url('/application/index') ?>" class="inline-flex items-center px-5 py-2.5 bg-hvu-red text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-red-700 transition">
                    Về Bảng điều khiển
                </a>
            </div>
        <?php else: ?>
            <!-- Dynamic Cards for Visible Admission Tiers -->
            <div class="grid <?= $gridCls ?> gap-4 sm:gap-6">
                <?php foreach ($visibleCards as $card): ?>
                <div class="bg-white rounded-2xl <?= $card['border_cls'] ?> transition-all shadow-sm p-5 sm:p-6 flex flex-col justify-between relative">
                    <?php if (!empty($card['pill_text']) && $card['allow_register']): ?>
                        <span class="absolute -top-2.5 right-4 px-2.5 py-0.5 rounded-full text-[10px] font-bold <?= $card['pill_cls'] ?> shadow-sm">
                            <?= htmlspecialchars($card['pill_text']) ?>
                        </span>
                    <?php elseif (!$card['allow_register']): ?>
                        <span class="absolute -top-2.5 right-4 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-600 text-white shadow-sm">
                            Chưa mở đăng ký
                        </span>
                    <?php endif; ?>
                    <div>
                        <div class="flex items-center gap-3 mb-3 sm:mb-4">
                            <div class="w-11 h-11 rounded-xl <?= $card['icon_cls'] ?> flex items-center justify-center text-xl border flex-shrink-0">
                                <i class="fas <?= $card['icon'] ?>"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider <?= $card['badge_cls'] ?> px-2 py-0.5 rounded"><?= htmlspecialchars($card['tag']) ?></span>
                                <h3 class="text-base sm:text-lg font-black text-gray-900 leading-tight"><?= htmlspecialchars($card['title']) ?></h3>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mb-3 sm:mb-4 leading-relaxed">
                            <?= htmlspecialchars($card['desc']) ?>
                        </p>
                        <ul class="text-xs text-gray-600 space-y-1.5 mb-5 sm:mb-6">
                            <?php foreach ($card['bullets'] as $b): ?>
                            <li class="flex items-center"><i class="fas fa-check text-green-600 mr-2 text-[10px]"></i> <?= htmlspecialchars($b) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php if ($card['allow_register']): ?>
                        <a href="<?= $card['url'] ?>"
                           class="inline-flex items-center justify-center w-full px-4 py-3 <?= $card['btn_cls'] ?> text-white rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider shadow-md transition">
                            <?= htmlspecialchars($card['btn_text']) ?> <i class="fas fa-arrow-right ml-2 text-xs"></i>
                        </a>
                    <?php else: ?>
                        <button type="button" disabled
                                class="inline-flex items-center justify-center w-full px-4 py-3 bg-gray-100 text-gray-400 border border-gray-200 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wider cursor-not-allowed">
                            <i class="fas fa-lock mr-2 text-xs"></i> Chưa mở đăng ký
                        </button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Support footer note -->
        <div class="mt-6 sm:mt-8 bg-white border border-gray-200 rounded-xl p-3 sm:p-4 text-xs text-gray-600 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
            <div class="flex items-center space-x-2">
                <i class="fas fa-info-circle text-hvu-red text-sm flex-shrink-0"></i>
                <span>Bạn có thể quay lại trang này bất kỳ lúc nào để chuyển đổi hoặc bổ sung hồ sơ các hệ đào tạo khác.</span>
            </div>
            <a href="<?= url('/application/index') ?>" class="text-hvu-red font-bold hover:underline shrink-0">Về bảng điều khiển</a>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
