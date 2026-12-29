<?php
$title = 'Cổng Tuyển sinh Đại học Hùng Vương 2027 - ĐH Chính quy | Liên thông | Thạc sĩ';
$mainClass = 'flex-grow w-full';
include __DIR__ . '/layouts/header.php';
$homeSettings = $homeSettings ?? [];
?>

<!-- Scrolling Announcement Bar -->
<?php if (!empty($homeSettings['announcement'])): ?>
    <div class="w-full text-white py-0 overflow-hidden relative z-40 border-b border-white/5" style="background-color: #8b0000;">
        <div class="flex items-center px-0 max-w-full mx-auto h-12">
            <div id="live-clock-container" class="relative px-8 h-full flex items-center justify-center shadow-lg z-20" style="background-color: #9d1926; clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%);">
                <div class="flex flex-col items-center pt-1" style="border-top: 1px solid rgba(255,255,255,0.3);">
                    <span id="live-clock" class="text-xs md:text-sm font-black uppercase tracking-widest whitespace-nowrap min-w-[160px] text-center leading-none tabular-nums font-mono" style="color: #ffd700;">
                        <?= date('d/m/Y H:i:s') ?>
                    </span>
                </div>
                <div class="absolute top-0 bottom-0 right-0 w-8 transform translate-x-1/2 -skew-x-[25deg]" style="background-color: #9d1926;"></div>
            </div>
            <div class="marquee-container flex-1 overflow-hidden ml-2 pr-6 relative">
                <div class="marquee-content whitespace-nowrap inline-block py-1 text-sm md:text-base font-bold tracking-tight drop-shadow-sm" style="color: #ffffff;">
                    <span class="inline-block"><?= htmlspecialchars($homeSettings['announcement']) ?></span>
                    <span class="mx-32" style="color: #ffd700;">★</span>
                    <span class="inline-block"><?= htmlspecialchars($homeSettings['announcement']) ?></span>
                </div>
            </div>
        </div>
    </div>
    <script>
        function updateClock() {
            const now = new Date();
            const d = String(now.getDate()).padStart(2, '0');
            const m = String(now.getMonth() + 1).padStart(2, '0');
            const y = now.getFullYear();
            const h = String(now.getHours()).padStart(2, '0');
            const min = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            const clockEl = document.getElementById('live-clock');
            if (clockEl) clockEl.textContent = `${d}/${m}/${y} ${h}:${min}:${s}`;
        }
        setInterval(updateClock, 1000);
    </script>
    <style>
        .marquee-content { display: inline-block; animation: marquee 120s linear infinite; padding-left: 100%; }
        .marquee-container:hover .marquee-content { animation-play-state: paused; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }
        @media (max-width: 768px) {
            .marquee-content { animation-duration: 80s; }
            #live-clock-container { min-width: 140px; padding-left: 1rem; padding-right: 2rem; }
            #live-clock { min-width: 120px; font-size: 10px; }
        }
    </style>
<?php endif; ?>

<!-- Helper logic -->
<?php
$isDone = function ($step) use ($stepStatus) {
    return isset($stepStatus[$step]) && $stepStatus[$step];
};
$totalSteps = $enableTHPT ? 5 : 4;
$nextStep = 1;
if (isset($stepStatus)) {
    $allDone = true;
    for ($i = 1; $i <= $totalSteps; $i++) {
        if (!$isDone($i)) {
            $nextStep = $i;
            $allDone = false;
            break;
        }
    }
    if ($allDone) $nextStep = $totalSteps + 1;
}
?>

<!-- ============================================================ -->
<!-- HERO SECTION - Dynamic Multi-Tier Admission (Guest Only)     -->
<!-- ============================================================ -->
<?php if (!isset($_SESSION['user_id'])): ?>
<?php
$tiersCfg = $admissionTiers ?? [];
$yearNow = !empty($activeSession['nam_tuyen_sinh']) ? max((int)$activeSession['nam_tuyen_sinh'], 2027) : max((int)date('Y'), 2027);
$tierCatalog = [
    'dai_hoc' => [
        'tab' => 'dh',
        'tab_label' => 'ĐẠI HỌC CHÍNH QUY',
        'tab_icon' => 'fa-university',
        'tab_active_class' => 'bg-white text-red-800 shadow-xl shadow-black/20 md:scale-105',
        'badge_bg' => 'bg-hvu-gold/20 border-hvu-gold/40',
        'badge_dot' => 'bg-hvu-gold',
        'badge_text_cls' => 'text-hvu-gold',
        'badge_text' => "Tuyển sinh Đại học Chính quy {$yearNow}",
        'title_top' => 'KHÁT VỌNG',
        'title_highlight' => 'VƯƠN XA',
        'title_grad' => 'from-yellow-300 to-yellow-500',
        'hero_desc' => 'Đăng ký xét tuyển Đại học chính quy tại Trường Đại học Hùng Vương. Xét tuyển bằng Học bạ THPT, Điểm thi THPT, Chứng chỉ quốc tế.',
        'cta_label' => 'ĐĂNG KÝ XÉT TUYỂN',
        'cta_cls' => 'bg-hvu-gold text-red-900 shadow-yellow-500/30 hover:bg-white',
        'reg_url' => url('/register?he_dao_tao=dai_hoc'),
        'card_title' => 'Đại học Chính quy',
        'card_border_hover' => 'hover:border-red-300',
        'card_bar' => 'from-red-600 to-red-800',
        'card_icon_wrap' => 'bg-red-50 text-hvu-red',
        'card_desc' => 'Dành cho học sinh tốt nghiệp THPT. Xét tuyển bằng Học bạ, Điểm thi THPT, hoặc Chứng chỉ quốc tế (IELTS, TOEFL iBT, TOEIC, HSK...).',
        'card_bullets' => [
            ($homeSettings['stats_majors'] ?? '27') . ' ngành đào tạo',
            'Nhiều phương thức xét tuyển',
            'Hỗ trợ học bổng lên đến 100%',
        ],
        'card_btn_cls' => 'bg-hvu-red text-white hover:bg-red-700 shadow-red-100',
        'show' => $tiersCfg['dai_hoc']['show'] ?? true,
        'allow_register' => $tiersCfg['dai_hoc']['allow_register'] ?? true,
    ],
    'lien_thong' => [
        'tab' => 'lt',
        'tab_label' => 'LIÊN THÔNG VLVH',
        'tab_icon' => 'fa-exchange-alt',
        'tab_active_class' => 'bg-white text-emerald-700 shadow-xl shadow-black/20 md:scale-105',
        'badge_bg' => 'bg-emerald-400/20 border-emerald-300/40',
        'badge_dot' => 'bg-emerald-400',
        'badge_text_cls' => 'text-emerald-300',
        'badge_text' => "Đại học Liên thông VLVH {$yearNow}",
        'title_top' => 'NÂNG TẦM',
        'title_highlight' => 'TRI THỨC',
        'title_grad' => 'from-emerald-300 to-teal-400',
        'hero_desc' => 'Chương trình liên thông từ Cao đẳng lên Đại học, vừa làm vừa học. Xét tuyển dựa trên bằng tốt nghiệp Cao đẳng và kết quả học tập.',
        'cta_label' => 'ĐĂNG KÝ LIÊN THÔNG',
        'cta_cls' => 'bg-emerald-500 text-white shadow-emerald-500/30 hover:bg-emerald-400',
        'reg_url' => url('/register?he_dao_tao=lien_thong'),
        'card_title' => 'Liên thông VLVH',
        'card_border_hover' => 'hover:border-emerald-300',
        'card_bar' => 'from-emerald-500 to-teal-600',
        'card_icon_wrap' => 'bg-emerald-50 text-emerald-600',
        'card_desc' => 'Dành cho người có bằng Cao đẳng/Trung cấp. Chương trình vừa làm vừa học, linh hoạt thời gian.',
        'card_bullets' => [
            'Xét tuyển hồ sơ, không thi',
            'Học ngoài giờ hành chính',
            'Bằng ĐH chính quy nhà nước',
        ],
        'card_btn_cls' => 'bg-emerald-600 text-white hover:bg-emerald-700 shadow-emerald-100',
        'show' => $tiersCfg['lien_thong']['show'] ?? true,
        'allow_register' => $tiersCfg['lien_thong']['allow_register'] ?? true,
    ],
    'thac_si' => [
        'tab' => 'ts',
        'tab_label' => "THẠC SĨ {$yearNow}",
        'tab_icon' => 'fa-user-graduate',
        'tab_active_class' => 'bg-white text-blue-700 shadow-xl shadow-black/20 md:scale-105',
        'badge_bg' => 'bg-blue-400/20 border-blue-300/40',
        'badge_dot' => 'bg-blue-400',
        'badge_text_cls' => 'text-blue-300',
        'badge_text' => "Tuyển sinh Thạc sĩ {$yearNow}",
        'title_top' => 'CHINH PHỤC',
        'title_highlight' => 'ĐỈNH CAO',
        'title_grad' => 'from-blue-300 to-cyan-400',
        'hero_desc' => 'Chương trình đào tạo Thạc sĩ chất lượng cao. Xét tuyển hồ sơ dựa trên điểm tốt nghiệp ĐH và chứng chỉ ngoại ngữ.',
        'cta_label' => 'ĐĂNG KÝ THẠC SĨ',
        'cta_cls' => 'bg-blue-500 text-white shadow-blue-500/30 hover:bg-blue-400',
        'reg_url' => url('/register?he_dao_tao=thac_si'),
        'card_title' => 'Thạc sĩ (Sau đại học)',
        'card_border_hover' => 'hover:border-blue-300',
        'card_bar' => 'from-blue-500 to-blue-700',
        'card_icon_wrap' => 'bg-blue-50 text-blue-600',
        'card_desc' => 'Chương trình đào tạo Thạc sĩ dành cho người có bằng Đại học. Xét tuyển dựa trên hồ sơ năng lực.',
        'card_bullets' => [
            'Xét tuyển hồ sơ + ngoại ngữ',
            'Nhiều chuyên ngành hot',
            'Giảng viên trình độ cao',
        ],
        'card_btn_cls' => 'bg-blue-600 text-white hover:bg-blue-700 shadow-blue-100',
        'show' => $tiersCfg['thac_si']['show'] ?? true,
        'allow_register' => $tiersCfg['thac_si']['allow_register'] ?? true,
    ],
];
$visibleTiers = array_values(array_filter($tierCatalog, fn($t) => !empty($t['show'])));
$openRegisterTiers = array_values(array_filter($visibleTiers, fn($t) => !empty($t['allow_register'])));
$firstVisibleTab = !empty($visibleTiers) ? $visibleTiers[0]['tab'] : 'none';
$visibleCount = count($visibleTiers);
$cardsGridClass = match ($visibleCount) {
    1 => 'grid-cols-1 max-w-md mx-auto',
    2 => 'grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto',
    default => 'grid-cols-1 md:grid-cols-3',
};
$firstOpenRegUrl = !empty($openRegisterTiers) ? $openRegisterTiers[0]['reg_url'] : null;
?>
<div x-data="{ activeTab: '<?= htmlspecialchars($firstVisibleTab) ?>' }" class="relative">
    <!-- Hero Background -->
    <div class="relative bg-gradient-to-br from-red-900 via-hvu-red to-red-800 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-hvu-gold rounded-full blur-3xl opacity-15 animate-pulse"></div>
        <div class="absolute -bottom-32 -left-32 w-80 h-80 bg-red-950 rounded-full blur-3xl opacity-30"></div>

        <!-- Tier Tabs Navigation (Dynamic) -->
        <?php if (!empty($visibleTiers)): ?>
        <div class="container mx-auto px-4 pt-5 md:pt-8 relative z-20">
            <div class="flex flex-wrap gap-2 md:gap-3">
                <?php foreach ($visibleTiers as $tier): ?>
                <button @click="activeTab = '<?= $tier['tab'] ?>'"
                    :class="activeTab === '<?= $tier['tab'] ?>' ? '<?= $tier['tab_active_class'] ?>' : 'bg-white/10 text-white border border-white/20 hover:bg-white/20'"
                    class="flex items-center gap-1.5 md:gap-3 px-3 sm:px-4 md:px-6 py-2 md:py-3 rounded-xl font-bold text-[11px] sm:text-xs md:text-sm transition-all duration-300 transform">
                    <i class="fas <?= $tier['tab_icon'] ?> text-xs md:text-base"></i>
                    <span><?= htmlspecialchars($tier['tab_label']) ?></span>
                    <?php if (!$tier['allow_register']): ?>
                        <span class="px-1.5 py-0.5 text-[9px] rounded bg-black/20 font-semibold uppercase">Chưa mở</span>
                    <?php endif; ?>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Hero Content Area -->
        <div class="container mx-auto px-4 py-8 md:py-12 relative z-10 flex flex-col md:flex-row items-center gap-8 md:gap-12">
            <!-- Left: Dynamic Text Content -->
            <div class="md:w-1/2 space-y-5 text-center md:text-left">

                <?php if (empty($visibleTiers)): ?>
                    <div>
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-hvu-gold/20 border border-hvu-gold/40 rounded-full mb-4">
                            <span class="w-2 h-2 bg-hvu-gold rounded-full animate-pulse"></span>
                            <span class="text-hvu-gold text-xs font-bold uppercase tracking-wider">Cổng Thông tin Tuyển sinh <?= $yearNow ?></span>
                        </div>
                        <h1 class="text-3xl md:text-6xl font-black font-heading leading-tight">
                            KHÁT VỌNG <br />
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-yellow-500">VƯƠN XA</span>
                        </h1>
                        <p class="text-base md:text-lg text-red-100 font-medium max-w-lg mx-auto md:mx-0 leading-relaxed">
                            Chào mừng đến với Cổng Thông tin Tuyển sinh Trường Đại học Hùng Vương. Hiện các đợt đăng ký mới đang được chuẩn bị.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-3 justify-center md:justify-start pt-4">
                            <a href="<?= url('/login') ?>" class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/30 text-white font-bold rounded-xl hover:bg-white/20 transition text-center">
                                ĐĂNG NHẬP HỒ SƠ
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($visibleTiers as $tier): ?>
                    <template x-if="activeTab === '<?= $tier['tab'] ?>'">
                        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="inline-flex items-center gap-2 px-4 py-1.5 <?= $tier['badge_bg'] ?> border rounded-full mb-4">
                                <span class="w-2 h-2 <?= $tier['badge_dot'] ?> rounded-full animate-pulse"></span>
                                <span class="<?= $tier['badge_text_cls'] ?> text-xs font-bold uppercase tracking-wider"><?= htmlspecialchars($tier['badge_text']) ?></span>
                            </div>
                            <h1 class="text-3xl md:text-6xl font-black font-heading leading-tight">
                                <?= htmlspecialchars($tier['title_top']) ?> <br />
                                <span class="text-transparent bg-clip-text bg-gradient-to-r <?= $tier['title_grad'] ?>"><?= htmlspecialchars($tier['title_highlight']) ?></span>
                            </h1>
                            <p class="text-base md:text-lg text-red-100 font-medium max-w-lg mx-auto md:mx-0 leading-relaxed">
                                <?= htmlspecialchars($tier['hero_desc']) ?>
                            </p>
                            <div class="flex flex-col sm:flex-row gap-3 justify-center md:justify-start pt-4">
                                <?php if ($tier['allow_register']): ?>
                                    <a href="<?= $tier['reg_url'] ?>" class="px-8 py-4 <?= $tier['cta_cls'] ?> font-black rounded-xl shadow-lg hover:scale-105 transition transform text-center">
                                        <?= htmlspecialchars($tier['cta_label']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="px-8 py-4 bg-white/15 border border-white/25 text-white/80 font-bold rounded-xl cursor-not-allowed text-center select-none">
                                        <i class="fas fa-lock mr-2"></i> CHƯA MỞ ĐĂNG KÝ
                                    </span>
                                <?php endif; ?>
                                <a href="<?= url('/login') ?>" class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/30 text-white font-bold rounded-xl hover:bg-white/20 transition text-center">
                                    ĐĂNG NHẬP
                                </a>
                            </div>
                        </div>
                    </template>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Quick Stats (Always visible) -->
                <div class="grid grid-cols-3 gap-2 sm:gap-6 pt-6 sm:pt-8 border-t border-white/10 mt-6 sm:mt-8">
                    <div class="text-center sm:text-left">
                        <p class="text-xl sm:text-2xl font-black text-hvu-gold"><?= $homeSettings['stats_majors'] ?? '0' ?></p>
                        <p class="text-[10px] sm:text-xs uppercase tracking-wider opacity-80">Ngành đào tạo</p>
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-xl sm:text-2xl font-black text-hvu-gold"><?= $homeSettings['stats_quota'] ?? '0' ?></p>
                        <p class="text-[10px] sm:text-xs uppercase tracking-wider opacity-80">Chỉ tiêu</p>
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-xl sm:text-2xl font-black text-hvu-gold"><?= $homeSettings['stats_employ'] ?? '0' ?></p>
                        <p class="text-[10px] sm:text-xs uppercase tracking-wider opacity-80">Sinh viên có việc</p>
                    </div>
                </div>
            </div>

            <!-- Right: Video Card (Desktop) -->
            <div class="hidden md:block md:w-1/2 relative mt-8 md:-mt-[85px]">
                <div class="relative z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-2 rounded-[2rem] shadow-2xl transform rotate-3 hover:rotate-0 transition duration-500 group">
                    <div class="relative w-full rounded-[1.5rem] overflow-hidden" style="aspect-ratio: 16/9;">
                        <iframe
                            class="absolute top-0 left-0 w-full h-full"
                            src="https://www.youtube.com/embed/<?= $homeSettings['video_url'] ?>?autoplay=1&mute=1&loop=1&playlist=<?= $homeSettings['video_url'] ?>&controls=0&modestbranding=1&rel=0&playsinline=1"
                            title="HVU Campus Tour"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                        </iframe>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                    </div>
                    <!-- Floating Badge -->
                    <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-2xl shadow-xl flex items-center gap-4 animate-bounce" style="animation-duration: 3s;">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background-color: #BE1E2D; color: #ffd700; font-size: 1.25rem;">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div>
                            <p class="font-black" style="color: #BE1E2D;"><?= !empty($openRegisterTiers) ? 'ĐANG MỞ ĐĂNG KÝ' : 'CỔNG TUYỂN SINH' ?></p>
                            <p class="text-[10px] text-gray-400 font-bold uppercase">
                                <?= $activeSession ? 'ĐỢT ' . htmlspecialchars($activeSession['ten_dot']) : 'Tuyển sinh ' . $yearNow ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom fade -->
        <div class="absolute bottom-0 left-0 w-full h-24 bg-gradient-to-t from-gray-50 to-transparent"></div>
    </div>

    <!-- Mobile Video Section -->
    <div class="md:hidden relative bg-gradient-to-b from-red-800 to-gray-50 px-4 pt-2 pb-12 overflow-hidden">
        <div class="relative z-10">
            <div class="relative bg-white/10 backdrop-blur-xl border border-white/20 p-2 rounded-[1.5rem] shadow-2xl transform sm:rotate-2 active:rotate-0 transition duration-500">
                <div class="relative w-full rounded-[1.5rem] overflow-hidden" style="aspect-ratio: 16/9;">
                    <iframe
                        class="absolute top-0 left-0 w-full h-full"
                        src="https://www.youtube.com/embed/<?= $homeSettings['video_url'] ?>?rel=0&playsinline=1&modestbranding=1"
                        title="HVU Campus Tour"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
            <div class="absolute -bottom-5 left-2 right-2 sm:right-auto bg-white p-3 rounded-xl shadow-xl flex items-center gap-3 animate-bounce" style="animation-duration: 3s;">
                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0" style="background-color: #BE1E2D; color: #ffd700; font-size: 1rem;">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div>
                    <p class="font-black text-sm" style="color: #BE1E2D;"><?= !empty($openRegisterTiers) ? 'ĐANG MỞ ĐĂNG KÝ' : 'CỔNG TUYỂN SINH' ?></p>
                    <p class="text-[9px] text-gray-400 font-bold uppercase">
                        <?= $activeSession ? 'ĐỢT ' . htmlspecialchars($activeSession['ten_dot']) : 'Tuyển sinh ' . $yearNow ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- PROGRAM CARDS (Dynamic by Admin Settings, Guest Only)        -->
<!-- ============================================================ -->
<?php if (!empty($visibleTiers)): ?>
<div class="bg-gray-50 py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase tracking-tight">Chọn bậc đào tạo phù hợp với bạn</h2>
            <p class="text-gray-500 mt-2 max-w-2xl mx-auto">
                Hãy chọn chương trình phù hợp để bắt đầu đăng ký.
            </p>
        </div>

        <div class="grid <?= $cardsGridClass ?> gap-6 md:gap-8">
            <?php foreach ($visibleTiers as $tier): ?>
            <div class="group relative bg-white rounded-2xl border border-gray-200 <?= $tier['card_border_hover'] ?> shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="h-2 bg-gradient-to-r <?= $tier['card_bar'] ?>"></div>
                    <div class="p-6 md:p-8 pb-4">
                        <div class="w-14 h-14 rounded-2xl <?= $tier['card_icon_wrap'] ?> flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <i class="fas <?= $tier['tab_icon'] ?> text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-2"><?= htmlspecialchars($tier['card_title']) ?></h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-5">
                            <?= htmlspecialchars($tier['card_desc']) ?>
                        </p>
                        <ul class="space-y-2 text-sm text-gray-600 mb-4">
                            <?php foreach ($tier['card_bullets'] as $bullet): ?>
                            <li class="flex items-center gap-2"><i class="fas fa-check-circle text-green-500 text-xs"></i> <?= htmlspecialchars($bullet) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="px-6 md:px-8 pb-6 md:pb-8 pt-2">
                    <?php if ($tier['allow_register']): ?>
                        <a href="<?= $tier['reg_url'] ?>" class="w-full flex items-center justify-center gap-2 px-6 py-3 <?= $tier['card_btn_cls'] ?> font-bold rounded-xl transition shadow-lg">
                            <i class="fas fa-pen-alt"></i> Đăng ký ngay
                        </a>
                    <?php else: ?>
                        <button type="button" disabled class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 text-gray-400 font-bold rounded-xl border border-gray-200 cursor-not-allowed">
                            <i class="fas fa-lock"></i> Chưa mở đăng ký
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>

<!-- ============================================================ -->
<!-- COUNTDOWN TIMER (Full Width)                                 -->
<!-- ============================================================ -->
<?php if (!empty($homeSettings['countdown_enabled']) && $homeSettings['countdown_enabled'] == '1' && !empty($homeSettings['countdown_deadline'])): ?>
    <div id="countdown-block" class="w-full relative overflow-hidden py-4 md:py-6 shadow-[inset_0_2px_10px_rgba(255,255,255,0.3),inset_0_-2px_10px_rgba(0,0,0,0.4)]"
         style="background: linear-gradient(180deg, #0066FF 0%, #0044CC 100%); border-top: 2px solid rgba(255,255,255,0.4); border-bottom: 2px solid rgba(0,0,0,0.5);">
        <div class="absolute -top-40 -right-40 w-[500px] h-[500px] bg-white/10 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] bg-black/20 rounded-full blur-[120px]"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="flex items-center justify-center gap-4 mb-3">
                <i class="fas fa-bell text-yellow-400 text-xl md:text-2xl animate-pulse"></i>
                <h3 class="text-yellow-400 text-xl md:text-4xl font-black tracking-widest uppercase font-heading" style="color: #FFD700; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                    <?= htmlspecialchars($homeSettings['countdown_title'] ?: 'Thời hạn quan trọng') ?>
                </h3>
            </div>
            <div id="countdown-timer" class="flex items-center justify-center gap-3 md:gap-8" data-deadline="<?= htmlspecialchars($homeSettings['countdown_deadline']) ?>">
                <div class="countdown-unit"><div class="countdown-number" id="cd-days">00</div><div class="countdown-label">Ngày</div></div>
                <div class="countdown-sep">:</div>
                <div class="countdown-unit"><div class="countdown-number" id="cd-hours">00</div><div class="countdown-label">Giờ</div></div>
                <div class="countdown-sep">:</div>
                <div class="countdown-unit"><div class="countdown-number" id="cd-mins">00</div><div class="countdown-label">Phút</div></div>
                <div class="countdown-sep">:</div>
                <div class="countdown-unit"><div class="countdown-number cd-seconds" id="cd-secs">00</div><div class="countdown-label">Giây</div></div>
            </div>
            <div id="countdown-expired" class="hidden mt-4">
                <div class="inline-flex items-center gap-4 bg-white/5 border border-white/10 backdrop-blur-md px-8 py-4 rounded-2xl">
                    <i class="fas fa-calendar-times text-red-400 text-2xl"></i>
                    <span class="text-white font-black text-xl md:text-2xl uppercase tracking-wider">Đã hết thời hạn</span>
                </div>
            </div>
        </div>
    </div>
    <style>
        .countdown-unit { display: flex; flex-direction: column; align-items: center; }
        .countdown-number { background: rgba(255,255,255,0.9); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.1); border-radius: 0.75rem; width: 55px; height: 45px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 900; color: #b91c1c; font-family: 'Inter', sans-serif; box-shadow: 0 10px 30px -5px rgba(0,0,0,0.3); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .countdown-number.cd-seconds { background: rgba(255,255,255,0.9); border-color: rgba(255,255,255,0.3); }
        .countdown-label { margin-top: 0.3rem; font-size: 0.55rem; font-weight: 800; color: #ffffff; text-transform: uppercase; letter-spacing: 0.15em; text-shadow: 0 1px 2px rgba(0,0,0,0.3); }
        .countdown-sep { font-size: 1.25rem; font-weight: 900; color: rgba(255,255,255,0.2); margin-bottom: 0.8rem; }
        @keyframes cdPulse { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.05); opacity: 0.8; } }
        .cd-seconds { animation: cdPulse 1s ease-in-out infinite; }
        @media (min-width: 768px) {
            .countdown-number { width: 90px; height: 60px; font-size: 2rem; border-radius: 1rem; }
            .countdown-sep { font-size: 2rem; }
            .countdown-label { font-size: 0.65rem; }
        }
    </style>
    <script>
        (function() {
            const timer = document.getElementById('countdown-timer');
            const expired = document.getElementById('countdown-expired');
            if (!timer) return;
            const deadline = new Date(timer.dataset.deadline).getTime();
            const daysEl = document.getElementById('cd-days'), hoursEl = document.getElementById('cd-hours'), minsEl = document.getElementById('cd-mins'), secsEl = document.getElementById('cd-secs');
            function pad(n) { return String(n).padStart(2, '0'); }
            function update() {
                const diff = deadline - Date.now();
                if (diff <= 0) { timer.classList.add('hidden'); expired.classList.remove('hidden'); return; }
                daysEl.textContent = pad(Math.floor(diff / 86400000));
                hoursEl.textContent = pad(Math.floor((diff % 86400000) / 3600000));
                minsEl.textContent = pad(Math.floor((diff % 3600000) / 60000));
                secsEl.textContent = pad(Math.floor((diff % 60000) / 1000));
            }
            update();
            setInterval(update, 1000);
        })();
    </script>
<?php endif; ?>

<!-- ============================================================ -->
<!-- MAIN CONTENT                                                  -->
<!-- ============================================================ -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-20">

    <!-- DASHBOARD VIEW (LOGGED IN) -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-8 md:p-12">

                <!-- ADMISSION RESULTS -->
                <?php
                $admitted = false;
                $admissionAspiration = null;
                $hasResults = false;
                if (!empty($choices) && is_array($choices)) {
                    foreach ($choices as $choice) {
                        $st = trim($choice['trang_thai'] ?? '');
                        if ($st === 'Trung tuyen') { $admitted = true; $admissionAspiration = $choice; }
                        if (!empty($st) && $st !== 'Cho xet') { $hasResults = true; }
                    }
                }
                ?>

                <?php if ($admitted && $admissionAspiration): ?>
                    <div class="mb-10 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-3xl p-8 text-center shadow-lg relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-green-200 rounded-full blur-3xl opacity-20 -mr-10 -mt-10"></div>
                        <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 text-green-600 rounded-full mb-6 shadow-md text-4xl animate-bounce">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-black text-green-800 uppercase mb-4 tracking-tight">CHÚC MỪNG BẠN ĐÃ TRÚNG TUYỂN!</h2>
                        <div class="bg-white/60 backdrop-blur-sm rounded-xl p-6 inline-block max-w-2xl mx-auto border border-green-100 shadow-sm">
                            <p class="text-lg text-gray-600 mb-2">Bạn đã chính thức trúng tuyển vào ngành:</p>
                            <h3 class="text-2xl font-bold text-hvu-red mb-2">
                                <?php
                                $majorName = $admissionAspiration['ma_nganh'];
                                foreach ($majors as $m) {
                                    if ($m['ma_nganh'] == $admissionAspiration['ma_nganh']) { $majorName = $m['ten_nganh']; break; }
                                }
                                echo htmlspecialchars($majorName);
                                ?>
                            </h3>
                            <p class="font-mono text-gray-500 font-bold">Mã ngành: <?= htmlspecialchars($admissionAspiration['ma_nganh']) ?></p>
                            <div class="mt-4 pt-4 border-t border-dashed border-green-200">
                                <div class="text-sm font-bold text-gray-500 uppercase tracking-widest">Tổng điểm xét tuyển</div>
                                <div class="text-3xl font-black text-green-600"><?= number_format($admissionAspiration['diem_xet_tuyen'], 2) ?></div>
                            </div>
                        </div>
                        <p class="mt-6 text-sm text-green-700 font-medium bg-green-100/50 inline-block px-4 py-2 rounded-full">
                            <i class="fas fa-envelope-open-text mr-2"></i> Giấy báo trúng tuyển đã được gửi về email của bạn.
                        </p>
                    </div>
                <?php elseif ($hasResults): ?>
                    <div class="mb-10 bg-gray-50 border border-gray-200 rounded-3xl p-8 text-center">
                        <div class="text-gray-400 text-5xl mb-4"><i class="fas fa-clipboard-list"></i></div>
                        <h2 class="text-2xl font-bold text-gray-700 uppercase">KẾT QUẢ XÉT TUYỂN</h2>
                        <p class="text-gray-600 mt-2">Rất tiếc, bạn chưa trúng tuyển vào các nguyện vọng đã đăng ký trong đợt này.</p>
                    </div>
                <?php endif; ?>

                <!-- Aspirations Result Table -->
                <?php if ($hasResults): ?>
                    <div class="mb-12 overflow-hidden rounded-2xl border border-gray-200 shadow-sm">
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 font-bold text-gray-800 flex items-center">
                            <i class="fas fa-list-ol mr-3 text-hvu-red"></i> Chi tiết Kết quả Xét tuyển
                        </div>
                        <table class="w-full text-sm text-left">
                            <thead class="bg-white uppercase text-gray-500 font-bold text-xs tracking-wider border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-center">TT</th>
                                    <th class="px-6 py-4">Ngành / Chuyên ngành</th>
                                    <th class="px-6 py-4 text-center">Điểm xét tuyển</th>
                                    <th class="px-6 py-4 text-center">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach ($choices as $choice): ?>
                                    <?php
                                    $status = trim($choice['trang_thai'] ?? '');
                                    $isPass = $status === 'Trung tuyen';
                                    $rowClass = $isPass ? 'bg-green-50/50' : 'bg-white';
                                    $statusClass = $isPass ? 'bg-green-100 text-green-700 border-green-200' : ((strpos($status, 'Truot') !== false) ? 'bg-gray-100 text-gray-500 border-gray-200' : 'bg-yellow-100 text-yellow-700 border-yellow-200');
                                    ?>
                                    <tr class="<?= $rowClass ?> hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-center font-bold text-gray-400"><?= $choice['thu_tu_nguyen_vong'] ?></td>
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-gray-800 text-base"><?= htmlspecialchars($choice['ma_nganh']) ?></div>
                                            <?php foreach ($majors as $m) {
                                                if ($m['ma_nganh'] == $choice['ma_nganh']) {
                                                    echo '<div class="text-xs text-gray-500 mt-0.5">' . htmlspecialchars($m['ten_nganh']) . '</div>';
                                                    break;
                                                }
                                            } ?>
                                        </td>
                                        <td class="px-6 py-4 text-center font-mono font-bold text-gray-700">
                                            <?= ($choice['diem_xet_tuyen'] > 0) ? number_format($choice['diem_xet_tuyen'], 2) : '--' ?>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold border <?= $statusClass ?>">
                                                <?= htmlspecialchars($status ?: 'Chờ xét') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-3xl font-black font-heading text-gray-900 uppercase">Hồ sơ của bạn</h2>
                        <p class="text-gray-500 mt-2">Hoàn thành các bước bên dưới để nộp hồ sơ xét tuyển.</p>
                    </div>
                    <div class="hidden md:block">
                        <div class="w-24 h-24 rounded-full bg-red-50 flex items-center justify-center text-hvu-red text-3xl font-black border-4 border-white shadow-lg">
                            <?= floor((($nextStep - 1) / $totalSteps) * 100) ?>%
                        </div>
                    </div>
                </div>

                <!-- Process Steps -->
                <div class="relative">
                    <div class="absolute top-1/2 left-0 w-full h-1 bg-gray-100 -translate-y-1/2 hidden md:block z-0"></div>
                    <div class="grid grid-cols-1 md:grid-cols-<?= $totalSteps ?> gap-6 relative z-10">
                        <?php
                        $stepLabels = [1 => 'Thông tin cá nhân', 2 => 'Học bạ THPT', 3 => 'Chứng chỉ ngoại ngữ quốc tế', 4 => 'Điểm thi 2027', 5 => 'Nguyện vọng'];
                        $stepLabels[$totalSteps] = 'Nguyện vọng';
                        for ($s = 1; $s <= $totalSteps; $s++):
                            if ($s == 4 && !$enableTHPT) continue;
                            $sDone = $isDone($s);
                            $sActive = ($nextStep == $s);
                        ?>
                        <div class="group relative bg-white p-4 rounded-2xl border-2 <?= $sActive ? 'border-hvu-red shadow-lg shadow-red-100' : (($sDone && $s < $nextStep) ? 'border-green-500' : 'border-gray-100') ?> transition hover:-translate-y-1 text-center md:text-left">
                            <div class="w-10 h-10 mx-auto md:mx-0 rounded-full flex items-center justify-center font-bold text-sm mb-3 <?= ($sDone && $s < $nextStep) ? 'bg-green-500 text-white' : ($sActive ? 'bg-hvu-red text-white' : 'bg-gray-100 text-gray-400') ?>">
                                <?= ($sDone && $s < $nextStep) ? '<i class="fas fa-check"></i>' : $s ?>
                            </div>
                            <h3 class="font-bold text-gray-900"><?= $stepLabels[$s] ?? "Bước $s" ?></h3>
                            <a href="<?= url('/profile/step' . $s) ?>" class="text-[10px] uppercase font-black tracking-widest mt-2 inline-block <?= $sActive ? 'text-hvu-red' : 'text-gray-400' ?>">
                                <?= ($sDone && $s < $nextStep) ? 'Cập nhật' : ($sActive ? 'Thực hiện ngay' : 'Đang khóa') ?>
                            </a>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-gray-100 text-center">
                    <?php if ($nextStep > $totalSteps): ?>
                        <div class="inline-flex flex-col items-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-500 text-3xl"></i>
                            </div>
                            <p class="text-green-700 font-bold text-lg">Bạn đã hoàn thành tất cả các bước!</p>
                            <p class="text-gray-500 text-sm">Hồ sơ của bạn đã sẵn sàng để xét tuyển.</p>
                            <a href="<?= url('/profile/step1') ?>" class="inline-flex items-center px-8 py-4 bg-[#0066FF] text-white font-black rounded-xl shadow-xl hover:bg-blue-700 transition transform hover:-translate-y-1">
                                <i class="fas fa-eye mr-3"></i> XEM LẠI HỒ SƠ
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="<?= url('/profile/step' . $nextStep) ?>" class="inline-flex items-center px-8 py-4 bg-hvu-red text-white font-black rounded-xl shadow-xl hover:bg-red-700 transition transform hover:-translate-y-1">
                            TIẾP TỤC ĐẾN BƯỚC <?= $nextStep ?> <i class="fas fa-arrow-right ml-3"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <!-- LANDING VIEW (GUEST) -->
    <?php else: ?>

        <!-- HOW IT WORKS - Registration Guide -->
        <div class="mb-16">
            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase tracking-tight">Hướng dẫn đăng ký</h2>
                <p class="text-gray-500 mt-2">Chỉ 4 bước đơn giản để hoàn tất hồ sơ xét tuyển trực tuyến</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <?php
                $guideSteps = [
                    ['icon' => 'fa-user-plus', 'title' => 'Đăng ký tài khoản', 'desc' => 'Nhập CCCD, số điện thoại và tạo mật khẩu để bắt đầu.', 'color' => 'text-hvu-red bg-red-50'],
                    ['icon' => 'fa-id-card', 'title' => 'Khai báo thông tin', 'desc' => 'Điền thông tin cá nhân, học bạ, chứng chỉ ngoại ngữ.', 'color' => 'text-orange-600 bg-orange-50'],
                    ['icon' => 'fa-list-check', 'title' => 'Chọn nguyện vọng', 'desc' => 'Chọn ngành, phương thức xét tuyển và sắp xếp ưu tiên.', 'color' => 'text-blue-600 bg-blue-50'],
                    ['icon' => 'fa-paper-plane', 'title' => 'Nộp hồ sơ', 'desc' => 'Kiểm tra lại và nộp hồ sơ. Theo dõi kết quả trực tuyến.', 'color' => 'text-green-600 bg-green-50'],
                ];
                foreach ($guideSteps as $idx => $gs):
                ?>
                <div class="relative text-center group">
                    <!-- Connector line -->
                    <?php if ($idx < 3): ?>
                        <div class="hidden md:block absolute top-8 left-[60%] w-[80%] border-t-2 border-dashed border-gray-200 z-0"></div>
                    <?php endif; ?>
                    <div class="relative z-10">
                        <div class="w-16 h-16 mx-auto rounded-2xl <?= $gs['color'] ?> flex items-center justify-center mb-4 shadow-sm group-hover:scale-110 transition-transform">
                            <i class="fas <?= $gs['icon'] ?> text-2xl"></i>
                        </div>
                        <div class="absolute -top-2 -right-2 md:left-1/2 md:-top-2 md:right-auto md:ml-6 w-7 h-7 rounded-full bg-gray-900 text-white text-xs font-black flex items-center justify-center shadow">
                            <?= $idx + 1 ?>
                        </div>
                    </div>
                    <h3 class="font-bold text-gray-900 text-sm mb-1"><?= $gs['title'] ?></h3>
                    <p class="text-gray-500 text-xs leading-relaxed"><?= $gs['desc'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Majors Table Section -->
        <div class="bg-white rounded-[2rem] shadow-none border border-gray-200 overflow-hidden mb-16 relative">
            <div class="absolute top-0 left-0 h-1 w-full bg-gradient-to-r from-red-700 via-hvu-red to-orange-500"></div>
            <div class="p-4 md:p-8 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-4 relative z-10 border-b border-gray-200">
                <div class="flex flex-col md:flex-row items-center text-center md:text-left">
                    <img loading="lazy" src="<?= url('/assets/img/Logo.png') ?>" alt="HVU Logo" class="hidden md:block w-14 h-14 object-contain md:mr-4 drop-shadow-sm filter hover:brightness-110 transition">
                    <div>
                        <h2 class="text-lg md:text-xl font-bold font-sans text-gray-900 uppercase leading-tight tracking-tight">THÔNG TIN TUYỂN SINH NĂM 2027 <span class="normal-case font-semibold text-gray-500 text-base md:text-lg">(dự kiến)</span></h2>
                        <p class="text-sm text-gray-500 font-medium mt-1 uppercase tracking-wider">Mã trường: <span class="text-hvu-red font-bold">THV</span></p>
                    </div>
                </div>
                <?php if ($tiersCfg['dai_hoc']['allow_register'] ?? true): ?>
                <a href="<?= url('/register?he_dao_tao=dai_hoc') ?>" class="hidden md:flex px-5 py-2.5 bg-hvu-red text-white font-bold font-sans rounded-lg text-sm uppercase tracking-widest hover:bg-red-800 transition shadow-lg shadow-red-100 items-center">
                    Đăng ký xét tuyển <i class="fas fa-arrow-right ml-2"></i>
                </a>
                <?php endif; ?>
            </div>

            <?php
            $formatComboList = static function (string $raw, array $map): array {
                $parts = array_values(array_filter(array_map('trim', explode(',', $raw))));
                $items = [];
                foreach ($parts as $part) {
                    $code = strtoupper($part);
                    $items[] = $map[$code] ?? ['code' => $code, 'label' => $code, 'title' => $code];
                }
                return $items;
            };
            ?>
            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left border-collapse font-sans text-sm">
                    <thead>
                        <tr class="bg-white text-gray-800 font-bold uppercase tracking-wider border-b-2 border-gray-100">
                            <th class="px-5 py-3 align-middle">Ngành đào tạo</th>
                            <th class="px-4 py-3 text-center align-middle">Mã ngành</th>
                            <th class="px-4 py-3 text-center align-middle">Chỉ tiêu</th>
                            <th class="px-4 py-3 text-center align-middle">Tổ hợp môn</th>
                            <th class="px-5 py-3 text-center text-hvu-red align-middle">Điểm chuẩn 2026</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 bg-white">
                        <?php if (!empty($majors)): ?>
                            <?php foreach ($majors as $index => $major): ?>
                                <tr class="group hover:bg-red-50 transition-colors border-b border-gray-100 last:border-0">
                                    <td class="px-5 py-2.5 text-gray-900 font-medium align-middle"><?= htmlspecialchars($major['ten_nganh']) ?></td>
                                    <td class="px-4 py-2.5 text-center text-gray-600 font-medium align-middle"><?= str_replace(['.1', '.2'], '', $major['ma_nganh']) ?></td>
                                    <td class="px-4 py-2.5 text-center text-gray-600 font-medium align-middle"><?= $major['chi_tieu'] ?: '--' ?></td>
                                    <td class="px-4 py-2.5 text-center text-gray-600 font-medium align-middle uppercase">
                                        <?php $comboItems = $formatComboList((string)($major['combination_list'] ?: ($major['khoi_xet_tuyen'] ?? '')), $comboMap ?? []); ?>
                                        <?php if (!empty($comboItems)): ?>
                                            <?php foreach ($comboItems as $ciIdx => $ci): ?><?= $ciIdx > 0 ? ', ' : '' ?><span class="hv-combo-tip cursor-help hover:text-hvu-red transition-colors" data-tooltip="<?= htmlspecialchars($ci['title']) ?>" title="<?= htmlspecialchars($ci['title']) ?>"><?= htmlspecialchars($ci['code']) ?></span><?php endforeach; ?>
                                        <?php else: ?>
                                            --
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-2.5 text-center align-middle">
                                        <?php if ($major['diem_nam_truoc'] > 0): ?>
                                            <span class="text-hvu-red font-bold group-hover:scale-105 inline-block transition-transform"><?= number_format($major['diem_nam_truoc'], 3) ?></span>
                                        <?php else: ?>
                                            <span class="text-gray-300 italic">--</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="px-6 py-6 text-center text-gray-400 italic">Dữ liệu đang được cập nhật.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Accordion -->
            <div class="md:hidden">
                <div class="divide-y divide-gray-100">
                    <?php if (!empty($majors)): ?>
                        <?php foreach ($majors as $index => $major): ?>
                            <div class="mobile-major-item">
                                <button onclick="toggleMajor('major-<?= $index ?>')" class="w-full text-left px-4 py-2.5 flex items-center justify-between bg-white active:bg-gray-50 transition">
                                    <div class="flex-1 min-w-0 pr-3">
                                        <p class="text-[13px] leading-tight">
                                            <span class="font-bold text-gray-900"><?= htmlspecialchars($major['ten_nganh']) ?></span>
                                            <span class="text-gray-400 font-mono text-[10px]">(<?= str_replace(['.1', '.2'], '', $major['ma_nganh']) ?>)</span>
                                            <span class="text-gray-400"> - </span>
                                            <span class="font-black text-hvu-red"><?= $major['chi_tieu'] ?: '--' ?></span>
                                        </p>
                                    </div>
                                    <span id="icon-major-<?= $index ?>" class="text-gray-300 text-xs transition-transform duration-300 flex-shrink-0">
                                        <i class="fas fa-chevron-down"></i>
                                    </span>
                                </button>
                                <div id="major-<?= $index ?>" class="hidden">
                                    <div class="px-5 py-2.5 bg-gray-50/80 border-t border-gray-100 space-y-1">
                                        <p class="text-[12px] text-gray-600">
                                            <span class="text-gray-400 font-semibold">Tổ hợp xét:</span>
                                            <?php $mobileCombos = $formatComboList((string)($major['combination_list'] ?: ($major['khoi_xet_tuyen'] ?? '')), $comboMap ?? []); ?>
                                            <span class="font-bold text-gray-800 uppercase">
                                                <?php if (!empty($mobileCombos)): ?>
                                                    <?php foreach ($mobileCombos as $mcIdx => $mc): ?><?= $mcIdx > 0 ? ', ' : '' ?><span title="<?= htmlspecialchars($mc['title']) ?>"><?= htmlspecialchars($mc['code']) ?></span><?php endforeach; ?>
                                                <?php else: ?>
                                                    --
                                                <?php endif; ?>
                                            </span>
                                        </p>
                                        <p class="text-[12px] text-gray-600">
                                            <span class="text-gray-400 font-semibold">Điểm chuẩn 2026:</span>
                                            <span class="font-black <?= $major['diem_nam_truoc'] > 0 ? 'text-hvu-red' : 'text-gray-300' ?>"><?= $major['diem_nam_truoc'] > 0 ? number_format($major['diem_nam_truoc'], 3) : '--' ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="p-6 text-center text-gray-400 italic text-sm">Dữ liệu đang được cập nhật.</div>
                    <?php endif; ?>
                </div>
                <script>
                    function toggleMajor(id) {
                        const content = document.getElementById(id);
                        const icon = document.getElementById('icon-' + id);
                        document.querySelectorAll('.mobile-major-item [id^="major-"]').forEach(el => {
                            if (el.id !== id && !el.classList.contains('hidden')) {
                                el.classList.add('hidden');
                                const otherIcon = document.getElementById('icon-' + el.id);
                                if (otherIcon) { otherIcon.style.transform = 'rotate(0deg)'; otherIcon.classList.remove('text-hvu-red'); }
                            }
                        });
                        if (content.classList.contains('hidden')) {
                            content.classList.remove('hidden'); icon.style.transform = 'rotate(180deg)'; icon.classList.add('text-hvu-red');
                        } else {
                            content.classList.add('hidden'); icon.style.transform = 'rotate(0deg)'; icon.classList.remove('text-hvu-red');
                        }
                    }
                </script>
            </div>

            <?php if ($tiersCfg['dai_hoc']['allow_register'] ?? true): ?>
            <div class="md:hidden p-4 border-t border-gray-100">
                <a href="<?= url('/register?he_dao_tao=dai_hoc') ?>" class="w-full py-3 bg-hvu-red text-white font-bold font-sans rounded-xl text-sm uppercase tracking-widest hover:bg-red-800 transition shadow-lg flex items-center justify-center">
                    Đăng ký xét tuyển <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- WHY HVU Section -->
        <div class="mb-16">
            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase tracking-tight">Tại sao chọn Đại học Hùng Vương?</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <?php
                $whyItems = [
                    ['icon' => 'fa-award', 'value' => '60+', 'label' => 'Năm truyền thống', 'color' => 'text-hvu-red bg-red-50'],
                    ['icon' => 'fa-chalkboard-teacher', 'value' => '300+', 'label' => 'Giảng viên', 'color' => 'text-blue-600 bg-blue-50'],
                    ['icon' => 'fa-building', 'value' => '20 ha', 'label' => 'Khuôn viên hiện đại', 'color' => 'text-emerald-600 bg-emerald-50'],
                    ['icon' => 'fa-briefcase', 'value' => '98%', 'label' => 'SV có việc sau TN', 'color' => 'text-amber-600 bg-amber-50'],
                ];
                foreach ($whyItems as $wi):
                ?>
                <div class="bg-white rounded-2xl border border-gray-100 p-5 text-center hover:shadow-lg transition group">
                    <div class="w-12 h-12 mx-auto rounded-xl <?= $wi['color'] ?> flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas <?= $wi['icon'] ?> text-xl"></i>
                    </div>
                    <div class="text-2xl md:text-3xl font-black text-gray-900"><?= $wi['value'] ?></div>
                    <div class="text-xs text-gray-500 font-medium mt-1"><?= $wi['label'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Latest News -->
        <div class="mb-16">
            <div class="flex justify-between items-center mb-6 border-b border-gray-100 pb-4">
                <span class="text-hvu-red font-bold uppercase tracking-widest text-sm">Tin tức & Sự kiện</span>
                <a href="<?= url('/news') ?>" class="text-gray-400 hover:text-hvu-red font-bold flex items-center transition text-xs">Xem tất cả <i class="fas fa-arrow-right ml-2 text-[10px]"></i></a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php foreach ($categories as $catIdx => $cat): ?>
                    <?php $catPosts = $newsByCategory[$cat['name']] ?? []; ?>
                    <div class="flex flex-col h-full news-column">
                        <div class="bg-hvu-red text-white px-4 py-2 rounded-t-xl font-bold uppercase text-[11px] tracking-widest shadow-sm self-start mb-0">
                            <?= htmlspecialchars($cat['name']) ?>
                        </div>
                        <div class="relative bg-white border border-gray-100 rounded-b-2xl rounded-tr-2xl shadow-lg overflow-hidden flex-grow news-slideshow-container group" data-slideshow-id="<?= $catIdx ?>">
                            <?php if (empty($catPosts)): ?>
                                <div class="flex items-center justify-center h-64 text-gray-400 italic text-sm">Chưa có bài viết.</div>
                            <?php else: ?>
                                <div class="slides-wrapper relative h-full pb-10">
                                    <?php foreach ($catPosts as $i => $post): ?>
                                        <div class="news-slide absolute inset-0 transition-opacity duration-700 <?= $i === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' ?>" data-slide-index="<?= $i ?>">
                                            <a href="<?= url('/news/detail?slug=' . $post['slug']) ?>" class="block h-full flex flex-col">
                                                <div class="relative overflow-hidden aspect-[4/3] bg-gray-100">
                                                    <img loading="lazy" src="<?= $post['thumbnail'] ? (filter_var($post['thumbnail'], FILTER_VALIDATE_URL) ? $post['thumbnail'] : url('/' . $post['thumbnail'])) : url('/assets/img/Logo.png') ?>"
                                                         class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                                                </div>
                                                <div class="p-4 flex-grow flex flex-col pb-6">
                                                    <p class="text-[10px] text-gray-400 font-bold mb-2 uppercase tracking-wide">
                                                        <i class="far fa-calendar-alt mr-1 text-hvu-red"></i> <?= date('d/m/Y', strtotime($post['created_at'])) ?>
                                                    </p>
                                                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-hvu-red transition leading-tight line-clamp-3">
                                                        <?php
                                                            $displayTitle = $post['title'];
                                                            if (mb_strlen($displayTitle) > 5 && mb_strtoupper($displayTitle, 'UTF-8') === $displayTitle) {
                                                                $displayTitle = mb_convert_case($displayTitle, MB_CASE_LOWER, 'UTF-8');
                                                                $displayTitle = mb_strtoupper(mb_substr($displayTitle, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($displayTitle, 1, null, 'UTF-8');
                                                            }
                                                            echo htmlspecialchars($displayTitle);
                                                        ?>
                                                    </h3>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (count($catPosts) > 1): ?>
                                    <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-1.5 z-20">
                                        <?php foreach ($catPosts as $i => $post): ?>
                                            <button class="w-1.5 h-1.5 rounded-full transition-all slide-dot <?= $i === 0 ? 'bg-hvu-red scale-125 shadow-sm' : 'bg-gray-300 opacity-70' ?>"
                                                    data-go-to="<?= $i ?>" title="Xem bài <?= $i + 1 ?>"></button>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <style>
                .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; height: 3.75em; line-height: 1.25em; }
                .news-slideshow-container { min-height: 340px; }
            </style>
            <script>
                document.querySelectorAll('.news-slideshow-container').forEach(container => {
                    const slides = container.querySelectorAll('.news-slide');
                    const dots = container.querySelectorAll('.slide-dot');
                    if (slides.length <= 1) return;
                    let currentIndex = 0, interval;
                    function showSlide(index) {
                        slides.forEach((s, i) => { s.classList.toggle('opacity-0', i !== index); s.classList.toggle('z-0', i !== index); s.classList.toggle('opacity-100', i === index); s.classList.toggle('z-10', i === index); });
                        dots.forEach((d, i) => { d.classList.toggle('bg-hvu-red', i === index); d.classList.toggle('scale-125', i === index); d.classList.toggle('shadow-sm', i === index); d.classList.toggle('bg-gray-300', i !== index); d.classList.toggle('opacity-70', i !== index); });
                        currentIndex = index;
                    }
                    function startAutoPlay() { interval = setInterval(() => showSlide((currentIndex + 1) % slides.length), 6000); }
                    function stopAutoPlay() { clearInterval(interval); }
                    dots.forEach((dot, i) => { dot.addEventListener('click', (e) => { e.preventDefault(); showSlide(i); stopAutoPlay(); startAutoPlay(); }); });
                    container.addEventListener('mouseenter', stopAutoPlay);
                    container.addEventListener('mouseleave', startAutoPlay);
                    startAutoPlay();
                });
            </script>
        </div>

        <!-- CTA Banner -->
        <div class="mb-16 bg-gradient-to-r from-red-900 via-hvu-red to-red-800 rounded-3xl p-8 md:p-12 text-white text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
            <div class="relative z-10">
                <h2 class="text-2xl md:text-4xl font-black mb-3 uppercase">Sẵn sàng bắt đầu?</h2>
                <p class="text-red-100 text-base md:text-lg max-w-xl mx-auto mb-6">Đăng ký xét tuyển ngay hôm nay để giữ chỗ. Hệ thống hỗ trợ 24/7.</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <?php if ($firstOpenRegUrl): ?>
                    <a href="<?= $firstOpenRegUrl ?>" class="px-10 py-4 bg-hvu-gold text-red-900 font-black rounded-xl shadow-lg shadow-yellow-500/30 hover:bg-white hover:scale-105 transition transform">
                        ĐĂNG KÝ NGAY
                    </a>
                    <?php endif; ?>
                    <a href="tel:0866993468" class="px-10 py-4 bg-white/10 backdrop-blur-md border border-white/30 text-white font-bold rounded-xl hover:bg-white/20 transition flex items-center justify-center gap-2">
                        <i class="fas fa-phone-alt"></i> 0866 993 468
                    </a>
                </div>
            </div>
        </div>

    <?php endif; ?>

</div>

<div id="hv-combo-tooltip" class="fixed z-[9999] hidden pointer-events-none px-3 py-1.5 rounded-md bg-gray-900 text-white text-xs font-medium shadow-lg whitespace-nowrap" role="tooltip"></div>
<script>
(function () {
    const tip = document.getElementById('hv-combo-tooltip');
    if (!tip) return;
    document.querySelectorAll('.hv-combo-tip').forEach(function (el) {
        const text = el.getAttribute('data-tooltip');
        if (!text) return;
        el.addEventListener('mouseenter', function () {
            el.removeAttribute('title');
            tip.textContent = text;
            tip.classList.remove('hidden');
            const rect = el.getBoundingClientRect();
            const tipW = tip.offsetWidth;
            const tipH = tip.offsetHeight;
            let left = rect.left + (rect.width - tipW) / 2;
            left = Math.max(8, Math.min(left, window.innerWidth - tipW - 8));
            let top = rect.top - tipH - 8;
            if (top < 8) top = rect.bottom + 8;
            tip.style.left = left + 'px';
            tip.style.top = top + 'px';
        });
        el.addEventListener('mouseleave', function () {
            tip.classList.add('hidden');
        });
    });
})();
</script>

<?php include __DIR__ . '/layouts/footer.php'; ?>
