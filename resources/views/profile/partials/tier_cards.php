<?php
/**
 * Shared Dynamic Admission Tier Tabbed Switcher Partial
 * Expects $admissionTiers (from Controller::view()) and optional $tierSummary.
 */
$tiersCfg = $admissionTiers ?? [];
$summary = $tierSummary ?? [];

$hasDhStarted = !empty($summary['has_dai_hoc']);
$hasLtStarted = !empty($summary['has_lien_thong']);
$hasTsStarted = !empty($summary['has_thac_si']);

$cards = [
    [
        'key' => 'dai_hoc',
        'tab_short' => 'ĐH Chính quy',
        'tag' => 'Hệ Chính quy',
        'title' => 'Đại học chính quy',
        'desc' => 'Dành cho thí sinh tốt nghiệp THPT. Xét tuyển theo Học bạ, Điểm thi tốt nghiệp THPT hoặc Chứng chỉ quốc tế.',
        'icon' => 'fa-graduation-cap',
        'active_bg' => '#BE1E2D',
        'header_bg' => 'linear-gradient(135deg, #BE1E2D 0%, #991B1B 100%)',
        'badge_cls' => 'text-hvu-red bg-red-50',
        'icon_cls' => 'bg-red-50 text-hvu-red border-red-100',
        'btn_bg' => '#BE1E2D',
        'has_started' => $hasDhStarted,
        'pill_text' => $hasDhStarted ? 'Đã có hồ sơ' : 'Đang mở ĐK',
        'btn_text' => $hasDhStarted ? 'Vào hồ sơ ĐH Chính quy' : 'Đăng ký ĐH Chính quy',
        'url' => $hasDhStarted ? url('/application/index?tier=dai_hoc') : url('/profile/step1'),
        'secondary_url' => $hasDhStarted ? url('/application/results?tier=dai_hoc') : '',
        'secondary_text' => 'Xem kết quả',
        'bullets' => [
            ['label' => 'Hình thức xét', 'value' => 'Xét tuyển theo tổ hợp môn linh hoạt'],
            ['label' => 'Tính điểm', 'value' => 'Tự động chọn tổ hợp điểm tối ưu nhất'],
            ['label' => 'Nguyện vọng', 'value' => 'Đăng ký nhiều nguyện vọng trong một đợt'],
        ],
        'show' => $tiersCfg['dai_hoc']['show'] ?? true,
        'allow_register' => $tiersCfg['dai_hoc']['allow_register'] ?? true,
    ],
    [
        'key' => 'lien_thong',
        'tab_short' => 'Liên thông',
        'tag' => 'Hệ VLVH',
        'title' => 'Đại học Liên thông',
        'desc' => 'Dành cho thí sinh đã tốt nghiệp Trung cấp, Cao đẳng. Xét tuyển theo điểm TBCHT toàn khóa kết hợp ưu tiên.',
        'icon' => 'fa-layer-group',
        'active_bg' => '#047857',
        'header_bg' => 'linear-gradient(135deg, #047857 0%, #065F46 100%)',
        'badge_cls' => 'text-emerald-700 bg-emerald-50',
        'icon_cls' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'btn_bg' => '#047857',
        'has_started' => $hasLtStarted,
        'pill_text' => $hasLtStarted ? 'Đã có hồ sơ' : 'Đang mở đợt',
        'btn_text' => $hasLtStarted ? 'Vào hồ sơ Liên thông' : 'Đăng ký Liên thông',
        'url' => $hasLtStarted ? url('/application/index?tier=lien_thong') : url('/profile/lien-thong/step1'),
        'secondary_url' => $hasLtStarted ? url('/application/lien-thong/results') : '',
        'secondary_text' => 'Xem kết quả',
        'bullets' => [
            ['label' => 'Hình thức xét', 'value' => 'Xét tuyển hồ sơ (không thi tuyển)'],
            ['label' => 'Thời gian học', 'value' => 'Lịch học linh hoạt vào cuối tuần'],
            ['label' => 'Văn bằng', 'value' => 'Bằng Cử nhân chuẩn quốc gia'],
        ],
        'show' => $tiersCfg['lien_thong']['show'] ?? true,
        'allow_register' => $tiersCfg['lien_thong']['allow_register'] ?? true,
    ],
    [
        'key' => 'thac_si',
        'tab_short' => 'Thạc sĩ',
        'tag' => 'Sau đại học',
        'title' => 'Tuyển sinh Thạc sĩ',
        'desc' => 'Dành cho thí sinh đã có bằng tốt nghiệp Đại học. Xét kết quả tốt nghiệp ĐH kết hợp chuẩn ngoại ngữ B1/VSTEP.',
        'icon' => 'fa-user-graduate',
        'active_bg' => '#1D4ED8',
        'header_bg' => 'linear-gradient(135deg, #1D4ED8 0%, #1E3A8A 100%)',
        'badge_cls' => 'text-blue-700 bg-blue-50',
        'icon_cls' => 'bg-blue-50 text-blue-700 border-blue-100',
        'btn_bg' => '#1D4ED8',
        'has_started' => $hasTsStarted,
        'pill_text' => $hasTsStarted ? 'Đã có hồ sơ' : 'Xét hồ sơ & Ngoại ngữ',
        'btn_text' => $hasTsStarted ? 'Vào hồ sơ Thạc sĩ' : 'Đăng ký Thạc sĩ',
        'url' => $hasTsStarted ? url('/application/index?tier=thac_si') : url('/profile/thac-si/step1'),
        'secondary_url' => $hasTsStarted ? url('/application/thac-si/results') : '',
        'secondary_text' => 'Xem kết quả',
        'bullets' => [
            ['label' => 'Hình thức xét', 'value' => 'Xét tuyển hồ sơ (không thi tuyển)'],
            ['label' => 'Ngành gần', 'value' => 'Hỗ trợ đăng ký bổ sung kiến thức'],
            ['label' => 'Biểu mẫu', 'value' => 'Xuất Sơ yếu lý lịch & Đơn chuẩn HVU'],
        ],
        'show' => $tiersCfg['thac_si']['show'] ?? true,
        'allow_register' => $tiersCfg['thac_si']['allow_register'] ?? true,
    ],
];

$visibleCards = array_values(array_filter($cards, fn($c) => !empty($c['show'])));

// Default tab priority:
// 1. Explicit ?tab= if visible
// 2. Current session tier ONLY if candidate already started it and visible
// 3. First visible tier where candidate already has a registered profile
// 4. Default to 'dai_hoc' if visible (when candidate has not registered any tier yet), else first visible tab
$defaultKey = $visibleCards[0]['key'] ?? '';
if (!empty($visibleCards)) {
    $visibleByKey = [];
    foreach ($visibleCards as $vc) {
        $visibleByKey[$vc['key']] = $vc;
    }

    $requestedTab = $_GET['tab'] ?? '';
    $sessionTier = $_SESSION['selected_tier'] ?? '';

    if ($requestedTab !== '' && isset($visibleByKey[$requestedTab])) {
        $defaultKey = $requestedTab;
    } elseif ($sessionTier !== '' && isset($visibleByKey[$sessionTier]) && !empty($visibleByKey[$sessionTier]['has_started'])) {
        $defaultKey = $sessionTier;
    } else {
        $foundStarted = '';
        foreach ($visibleCards as $vc) {
            if (!empty($vc['has_started'])) {
                $foundStarted = $vc['key'];
                break;
            }
        }
        if ($foundStarted !== '') {
            $defaultKey = $foundStarted;
        } elseif (isset($visibleByKey['dai_hoc'])) {
            $defaultKey = 'dai_hoc';
        }
    }
}
?>

<?php if (empty($visibleCards)): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center shadow-sm">
        <i class="fas fa-calendar-times text-3xl text-slate-400 mb-3"></i>
        <h3 class="text-base font-bold text-slate-900 mb-1">Hiện chưa có bậc đào tạo nào đang hiển thị</h3>
        <p class="text-xs sm:text-sm text-slate-500">Vui lòng quay lại sau hoặc liên hệ Phòng Tuyển sinh để được hỗ trợ.</p>
    </div>
<?php else: ?>
    <div id="hvu-program-tabs-root" class="space-y-3 sm:space-y-4">
        <!-- Segmented Pill Tab Bar (HVU HUB style) -->
        <div class="bg-white rounded-xl border border-slate-200 p-1 shadow-sm" role="tablist" aria-label="Chọn bậc đào tạo">
            <div class="grid gap-1" style="grid-template-columns: repeat(<?= count($visibleCards) ?>, minmax(0, 1fr));">
                <?php foreach ($visibleCards as $idx => $card):
                    $isActive = ($card['key'] === $defaultKey);
                ?>
                    <button type="button"
                            role="tab"
                            aria-selected="<?= $isActive ? 'true' : 'false' ?>"
                            data-tab-btn="<?= htmlspecialchars($card['key']) ?>"
                            data-active-bg="<?= htmlspecialchars($card['active_bg']) ?>"
                            onclick="hvuSwitchProgramTab('<?= htmlspecialchars($card['key'], ENT_QUOTES) ?>')"
                            style="<?= $isActive ? 'background-color:' . $card['active_bg'] . ';color:#ffffff;' : 'background-color:transparent;color:#334155;' ?>"
                            class="hvu-prog-tab-btn min-h-[40px] px-2 sm:px-3 py-1.5 rounded-lg text-xs sm:text-sm font-bold flex items-center justify-center gap-1.5 transition-colors duration-150 truncate">
                        <span class="hvu-tab-num w-5 h-5 rounded-md text-[11px] font-black inline-flex items-center justify-center shrink-0"
                              style="<?= $isActive ? 'background-color:rgba(255,255,255,0.22);color:#ffffff;' : 'background-color:#f1f5f9;color:#475569;' ?>">
                            <?= $idx + 1 ?>
                        </span>
                        <span class="truncate"><?= htmlspecialchars($card['tab_short']) ?></span>
                        <?php if (!empty($card['has_started'])): ?>
                            <span class="hvu-tab-dot w-2 h-2 rounded-full shrink-0 <?= $isActive ? 'bg-emerald-300' : 'bg-emerald-500' ?>" title="Đã có hồ sơ"></span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Tab Panels -->
        <?php foreach ($visibleCards as $idx => $card):
            $isActive = ($card['key'] === $defaultKey);
        ?>
            <section role="tabpanel"
                     data-tab-panel="<?= htmlspecialchars($card['key']) ?>"
                     class="<?= $isActive ? '' : 'hidden ' ?>bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <!-- Compact Solid Header Bar (HVU HUB IOC Style) -->
                <div style="background: <?= $card['header_bg'] ?>; color: #ffffff;" class="px-4 py-3 sm:px-5 sm:py-3.5 flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div style="background-color:rgba(255,255,255,0.16);border-color:rgba(255,255,255,0.28);" class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 text-base text-white">
                            <i class="fas <?= $card['icon'] ?>"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-white/80 leading-none mb-0.5">
                                <?= ($idx + 1) ?>. <?= htmlspecialchars($card['tag']) ?>
                            </div>
                            <h2 class="text-sm sm:text-base font-black text-white uppercase tracking-tight truncate">
                                <?= htmlspecialchars($card['title']) ?>
                            </h2>
                        </div>
                    </div>

                    <?php if (!$card['allow_register']): ?>
                        <span style="background-color:rgba(15,23,42,0.45);color:#ffffff;" class="px-2.5 py-1 rounded-lg text-[11px] font-bold shrink-0">
                            <i class="fas fa-lock mr-1 text-[10px]"></i>Chưa mở ĐK
                        </span>
                    <?php elseif (!empty($card['has_started'])): ?>
                        <span style="background-color:#ecfdf5;color:#047857;" class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold shrink-0">
                            <i class="fas fa-check-circle mr-1 text-[10px]"></i>Đã có hồ sơ
                        </span>
                    <?php else: ?>
                        <span style="background-color:rgba(255,255,255,0.2);color:#ffffff;" class="px-2.5 py-1 rounded-lg text-[11px] font-bold shrink-0">
                            <?= htmlspecialchars($card['pill_text']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Structured Rows Body -->
                <div class="divide-y divide-slate-100 text-xs sm:text-sm">
                    <div class="px-3.5 py-2.5 sm:px-5 sm:py-3 bg-slate-50/50 text-slate-700 leading-relaxed">
                        <?= htmlspecialchars($card['desc']) ?>
                    </div>

                    <?php foreach ($card['bullets'] as $bIdx => $b): ?>
                        <div class="px-3.5 py-2 sm:px-5 sm:py-2.5 flex items-start justify-between gap-3">
                            <span class="text-slate-600 font-medium shrink-0">
                                <?= ($bIdx + 1) ?>. <?= htmlspecialchars($b['label']) ?>
                            </span>
                            <span class="text-slate-900 font-semibold text-right">
                                <?= htmlspecialchars($b['value']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Action Footer -->
                <div class="p-3.5 sm:p-4 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row gap-2">
                    <?php if ($card['allow_register']): ?>
                        <a href="<?= $card['url'] ?>"
                           style="background-color: <?= $card['btn_bg'] ?>; color: #ffffff;"
                           class="flex-1 inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold uppercase tracking-wide shadow-sm hover:opacity-95 transition-opacity">
                            <span><?= htmlspecialchars($card['btn_text']) ?></span>
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                        <?php if (!empty($card['secondary_url'])): ?>
                            <a href="<?= $card['secondary_url'] ?>"
                               class="inline-flex items-center justify-center gap-1.5 min-h-[42px] px-4 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-colors shrink-0">
                                <i class="fas fa-chart-bar text-[11px]"></i>
                                <span><?= htmlspecialchars($card['secondary_text']) ?></span>
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button type="button" disabled
                                class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-slate-100 text-slate-400 border border-slate-200 rounded-xl text-xs sm:text-sm font-bold uppercase tracking-wide cursor-not-allowed">
                            <i class="fas fa-lock text-xs"></i>
                            <span>Hệ đào tạo hiện chưa mở nhận hồ sơ</span>
                        </button>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>

    <script>
    function hvuSwitchProgramTab(key) {
        var root = document.getElementById('hvu-program-tabs-root');
        if (!root) return;

        var buttons = root.querySelectorAll('[data-tab-btn]');
        buttons.forEach(function(btn) {
            var isMatch = btn.getAttribute('data-tab-btn') === key;
            var activeBg = btn.getAttribute('data-active-bg') || '#BE1E2D';
            var numEl = btn.querySelector('.hvu-tab-num');
            var dotEl = btn.querySelector('.hvu-tab-dot');
            btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');

            if (isMatch) {
                btn.style.backgroundColor = activeBg;
                btn.style.color = '#ffffff';
                if (numEl) {
                    numEl.style.backgroundColor = 'rgba(255,255,255,0.22)';
                    numEl.style.color = '#ffffff';
                }
                if (dotEl) {
                    dotEl.classList.remove('bg-emerald-500');
                    dotEl.classList.add('bg-emerald-300');
                }
            } else {
                btn.style.backgroundColor = 'transparent';
                btn.style.color = '#334155';
                if (numEl) {
                    numEl.style.backgroundColor = '#f1f5f9';
                    numEl.style.color = '#475569';
                }
                if (dotEl) {
                    dotEl.classList.remove('bg-emerald-300');
                    dotEl.classList.add('bg-emerald-500');
                }
            }
        });

        var panels = root.querySelectorAll('[data-tab-panel]');
        panels.forEach(function(panel) {
            if (panel.getAttribute('data-tab-panel') === key) {
                panel.classList.remove('hidden');
            } else {
                panel.classList.add('hidden');
            }
        });
    }
    </script>
<?php endif; ?>
