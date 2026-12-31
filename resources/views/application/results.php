<?php
$title = 'Kết quả xét tuyển';
$mainClass = 'flex-1 w-full';
include __DIR__ . '/../layouts/header.php';

$tiersCfg = $admissionTiers ?? [];
$visibleTiersCount = count(array_filter($tiersCfg, fn($t) => !empty($t['show'])));

$fullName = trim((string)($user['ho_va_ten'] ?? $_SESSION['ho_va_ten'] ?? 'Thí sinh'));
$cccdValue = (string)($user['so_cccd'] ?? $_SESSION['cccd'] ?? '');
$phoneValue = (string)($user['dien_thoai'] ?? $user['dien_thoai_lien_he'] ?? $user['dien_thoai_thuong_tru'] ?? $_SESSION['dien_thoai'] ?? '');
$emailValue = (string)($user['email'] ?? $_SESSION['email'] ?? '');

$fallbackAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($fullName ?: 'TS') . '&background=fef2f2&color=b91c1c&size=150&bold=true';
$avatarPath = $user['anh_dai_dien'] ?? $user['avatar'] ?? null;
$avatarUrl = $avatarPath
    ? ((strpos($avatarPath, 'http') === 0) ? $avatarPath : url('/' . ltrim($avatarPath, '/')))
    : $fallbackAvatar;

$normalizeAppStatus = static function (?string $raw): array {
    return match ($raw ?? '') {
        'Đã duyệt', 'approved', 'DaDuyet' => ['label' => 'Đã duyệt hồ sơ', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'Yêu cầu chỉnh sửa', 'require_edit', 'Yêu cầu sửa' => ['label' => 'Cần chỉnh sửa HS', 'cls' => 'bg-red-50 text-red-700 border-red-200'],
        'TrungTuyen' => ['label' => 'Trúng tuyển', 'cls' => 'bg-emerald-600 text-white border-emerald-600'],
        default => ['label' => 'Chờ duyệt hồ sơ', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'],
    };
};

$hasSubmitted = !empty($candidateSessions);
$anyApproved = false;
$anyPublished = false;
foreach ($candidateSessions ?? [] as $sCheck) {
    $isPubCheck = ($sCheck['is_published_results'] === true || $sCheck['is_published_results'] === 1 || $sCheck['is_published_results'] === '1' || $sCheck['is_published_results'] === 't');
    if ($isPubCheck) {
        $anyPublished = true;
    }
    if (in_array($sCheck['app_status'] ?? '', ['Đã duyệt', 'approved', 'DaDuyet', 'TrungTuyen'], true)) {
        $anyApproved = true;
    }
}
$latestAppId = !empty($candidateSessions[0]['app_id']) ? (int)$candidateSessions[0]['app_id'] : 0;
?>

<div class="<?= $sessionId ? 'max-w-7xl mx-auto px-2 sm:px-4 lg:px-6 mt-2 sm:mt-4 pb-10 space-y-3' : 'max-w-6xl mx-auto px-2.5 sm:px-6 lg:px-8 mt-3 sm:mt-6 pb-16 sm:pb-24 space-y-4 sm:space-y-6' ?>">

    <?php if (!$sessionId): ?>
        <!-- === MÀN HÌNH 1: CỔNG THEO DÕI HỒ SƠ & KẾT QUẢ === -->

        <!-- Top Candidate Card: Compact Identity + Quick Actions + 4-Step Tracker -->
        <section class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="h-1 bg-hvu-red w-full"></div>
            <div class="p-3.5 sm:p-5 lg:p-6 space-y-3.5 sm:space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3.5 sm:gap-5">
                    <!-- Identity Block -->
                    <div class="flex items-start sm:items-center gap-3 sm:gap-4 min-w-0">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-red-50 border-2 border-red-100 shrink-0 relative overflow-hidden">
                            <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="<?= htmlspecialchars($fullName) ?>" class="w-full h-full object-cover">
                            <span class="absolute bottom-0 right-0 w-4 h-4 bg-emerald-500 rounded-full border-2 border-white flex items-center justify-center" title="Tài khoản đã xác thực">
                                <i class="fas fa-check text-[8px] text-white"></i>
                            </span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-red-50 text-hvu-red border border-red-100">
                                    Đại học Chính quy
                                </span>
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                                    <i class="fas fa-shield-alt text-[10px]"></i> Đã định danh
                                </span>
                            </div>
                            <h1 class="text-base sm:text-xl font-black text-slate-900 tracking-tight uppercase leading-snug break-words">
                                <?= htmlspecialchars($fullName) ?>
                            </h1>
                            <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs sm:text-sm text-slate-600">
                                <span class="inline-flex items-center gap-1.5 font-medium">
                                    <span class="text-slate-400">CCCD:</span>
                                    <strong class="font-mono text-slate-800"><?= htmlspecialchars($cccdValue) ?></strong>
                                    <button type="button"
                                        onclick="hvuCopyCccd(this, '<?= htmlspecialchars($cccdValue, ENT_QUOTES) ?>')"
                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-semibold transition-colors"
                                        title="Sao chép số CCCD">
                                        <i class="far fa-copy text-[10px]"></i>
                                        <span class="copy-label">Chép</span>
                                    </button>
                                </span>
                                <?php if ($phoneValue !== ''): ?>
                                    <span class="inline-flex items-center gap-1 text-slate-600">
                                        <i class="fas fa-phone-alt text-[11px] text-slate-400"></i>
                                        <?= htmlspecialchars($phoneValue) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($emailValue !== ''): ?>
                                    <span class="inline-flex items-center gap-1 text-slate-600 truncate max-w-full">
                                        <i class="fas fa-envelope text-[11px] text-slate-400"></i>
                                        <span class="truncate"><?= htmlspecialchars($emailValue) ?></span>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0 pt-1 md:pt-0">
                        <a href="<?= url('/application/index?tier=dai_hoc') ?>"
                           class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-hvu-red hover:bg-red-800 text-white text-xs font-bold shadow-sm transition-colors whitespace-nowrap">
                            <i class="fas fa-edit text-[11px]"></i>
                            <span>Hồ sơ & Nguyện vọng</span>
                        </a>
                        <?php if ($visibleTiersCount > 1): ?>
                            <a href="<?= url('/profile/select-program') ?>"
                               style="background-color:#f8fafc;color:#1e293b;"
                               class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-800 text-xs font-bold transition-colors whitespace-nowrap">
                                <i class="fas fa-exchange-alt text-[11px]"></i>
                                <span>Chuyển bậc ĐK</span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 4-Step Milestone Stepper -->
                <?php
                $steps = [
                    ['title' => 'Nộp hồ sơ', 'short' => 'Nộp HS', 'done' => $hasSubmitted, 'active' => !$hasSubmitted],
                    ['title' => 'Kiểm duyệt', 'short' => 'Duyệt HS', 'done' => $anyApproved || $anyPublished, 'active' => $hasSubmitted && !$anyApproved && !$anyPublished],
                    ['title' => 'Công bố KQ', 'short' => 'Công bố', 'done' => $anyPublished, 'active' => $anyApproved && !$anyPublished],
                    ['title' => 'Nhập học', 'short' => 'Nhập học', 'done' => false, 'active' => $anyPublished],
                ];
                ?>
                <div class="pt-3 border-t border-slate-100">
                    <div class="grid grid-cols-4 gap-1.5 sm:gap-3">
                        <?php foreach ($steps as $sIdx => $st): ?>
                            <?php
                            $badgeCls = $st['done']
                                ? 'bg-emerald-600 text-white border-emerald-600'
                                : ($st['active']
                                    ? 'bg-hvu-red text-white border-hvu-red'
                                    : 'bg-slate-100 text-slate-400 border-slate-200');
                            $textCls = $st['done']
                                ? 'text-emerald-700 font-bold'
                                : ($st['active']
                                    ? 'text-slate-900 font-extrabold'
                                    : 'text-slate-400 font-medium');
                            ?>
                            <div class="flex flex-col sm:flex-row items-center gap-1 sm:gap-2 px-1.5 py-1.5 rounded-xl <?= $st['active'] ? 'bg-red-50/60 border border-red-100' : 'bg-slate-50/70 border border-slate-100' ?>">
                                <span class="w-5 h-5 rounded-full border text-[10px] font-black flex items-center justify-center shrink-0 <?= $badgeCls ?>">
                                    <?= $st['done'] ? '<i class="fas fa-check text-[9px]"></i>' : ($sIdx + 1) ?>
                                </span>
                                <span class="text-[10px] sm:text-xs text-center sm:text-left leading-tight <?= $textCls ?>">
                                    <span class="sm:hidden"><?= htmlspecialchars($st['short']) ?></span>
                                    <span class="hidden sm:inline"><?= htmlspecialchars($st['title']) ?></span>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Left Column: Admission Rounds -->
            <div class="lg:col-span-2 space-y-3.5 sm:space-y-4">
                <div class="flex items-center justify-between gap-2 px-0.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-red-50 text-hvu-red border border-red-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-clipboard-list text-sm"></i>
                        </div>
                        <h2 class="text-sm sm:text-base font-black text-slate-900 uppercase tracking-wide">
                            Hồ sơ & Kết quả xét tuyển
                        </h2>
                    </div>
                    <?php if (!empty($candidateSessions)): ?>
                        <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">
                            <?= count($candidateSessions) ?> đợt
                        </span>
                    <?php endif; ?>
                </div>

                <?php if (empty($candidateSessions)): ?>
                    <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 text-center shadow-sm">
                        <div class="w-14 h-14 mx-auto bg-slate-50 rounded-full flex items-center justify-center mb-3 text-slate-400">
                            <i class="fas fa-inbox text-2xl"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-1">Chưa có dữ liệu xét tuyển</h3>
                        <p class="text-xs sm:text-sm text-slate-500 mb-4">Bạn chưa đăng ký nguyện vọng trong đợt xét tuyển nào.</p>
                        <a href="<?= url('/application/index?tier=dai_hoc') ?>" class="inline-flex items-center px-4 py-2 rounded-xl bg-hvu-red text-white text-xs font-bold">
                            Về trang hồ sơ <i class="fas fa-arrow-right ml-1.5"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($candidateSessions as $index => $s): ?>
                            <?php
                            $isPublished = ($s['is_published_results'] === true || $s['is_published_results'] === 1 || $s['is_published_results'] === '1' || $s['is_published_results'] === 't');
                            $dotNumber = $index + 1;
                            $choiceCount = (int)($s['choice_count'] ?? 0);
                            $appIdItem = (int)($s['app_id'] ?? 0);
                            $appStatusMeta = $normalizeAppStatus($s['app_status'] ?? '');

                            $cardBorder = $isPublished ? 'border-emerald-200' : 'border-slate-200';
                            $resultBadgeCls = $isPublished ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-700 border-slate-200';
                            $resultBadgeText = $isPublished ? 'Đã công bố kết quả' : 'Chưa công bố KQ';
                            ?>
                            <article class="bg-white rounded-2xl border <?= $cardBorder ?> shadow-sm hover:shadow-md transition-shadow p-4 sm:p-5 space-y-3">
                                <!-- Row 1: Round pill + Status badge -->
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-red-50 text-hvu-red border border-red-100 text-xs font-extrabold">
                                        <i class="fas fa-bookmark text-[10px]"></i> Đợt <?= $dotNumber ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[11px] font-bold <?= $resultBadgeCls ?>">
                                        <i class="fas <?= $isPublished ? 'fa-check-circle' : 'fa-hourglass-half' ?> text-[10px]"></i>
                                        <?= $resultBadgeText ?>
                                    </span>
                                </div>

                                <!-- Row 2: Session title & metadata -->
                                <div>
                                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">
                                        <?= htmlspecialchars($s['ten_dot']) ?>
                                    </h3>
                                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-slate-50 border border-slate-200/80 font-semibold text-slate-700">
                                            <i class="fas fa-list-ol text-[10px] text-hvu-red"></i>
                                            <?= $choiceCount > 0 ? $choiceCount . ' nguyện vọng' : 'Đã đăng ký' ?>
                                        </span>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md border font-semibold <?= $appStatusMeta['cls'] ?>">
                                            <?= htmlspecialchars($appStatusMeta['label']) ?>
                                        </span>
                                        <?php if (!empty($s['submitted_at'])): ?>
                                            <span class="inline-flex items-center gap-1 text-slate-500">
                                                <i class="far fa-clock text-[10px]"></i>
                                                Nộp <?= date('d/m/Y', strtotime($s['submitted_at'])) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Row 3: Clean Action Buttons (Full-width stacked cleanly on mobile, inline on sm+) -->
                                <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <?php if ($appIdItem > 0 && ($s['app_status'] ?? '') !== 'Đã duyệt' && ($s['app_status'] ?? '') !== 'approved' && ($s['app_status'] ?? '') !== 'DaDuyet'): ?>
                                        <a href="<?= url('/profile/step5?id=' . $appIdItem) ?>"
                                           class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold transition-colors">
                                            <i class="fas fa-pen text-[11px]"></i>
                                            <span>Xem / Sửa nguyện vọng</span>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-[11px] text-slate-400 hidden sm:inline">Nhấn nút bên cạnh để xem chi tiết kết quả</span>
                                    <?php endif; ?>

                                    <a href="<?= url('/application/results?session_id=' . $s['id']) ?>"
                                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl <?= $isPublished ? 'bg-hvu-red hover:bg-red-800 text-white' : 'bg-red-50 hover:bg-red-100 text-hvu-red border border-red-200' ?> text-xs font-bold transition-colors">
                                        <span><?= $isPublished ? 'Xem kết quả trúng tuyển' : 'Xem chi tiết & Trạng thái' ?></span>
                                        <i class="fas fa-arrow-right text-[11px]"></i>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Support & Notifications -->
            <aside class="lg:col-span-1 space-y-4">
                <!-- Notifications Section -->
                <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-2 mb-3.5 pb-2.5 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-red-50 text-hvu-red border border-red-100 flex items-center justify-center">
                                <i class="fas fa-bullhorn text-xs"></i>
                            </div>
                            <h3 class="text-xs sm:text-sm font-black text-slate-900 uppercase tracking-wide">Thông báo mới nhất</h3>
                        </div>
                        <a href="<?= url('/news') ?>" class="text-xs font-bold text-hvu-red hover:underline whitespace-nowrap">Tất cả</a>
                    </div>

                    <div class="space-y-3">
                        <?php if (empty($latestPosts)): ?>
                            <p class="text-slate-500 text-xs sm:text-sm">Chưa có thông báo mới.</p>
                        <?php else: ?>
                            <?php foreach ($latestPosts as $post):
                                $thumbnail = !empty($post['thumbnail']) ? (filter_var($post['thumbnail'], FILTER_VALIDATE_URL) ? $post['thumbnail'] : url('/' . $post['thumbnail'])) : url('/assets/img/Logo.png');
                            ?>
                                <a href="<?= url('/news/detail?slug=' . $post['slug']) ?>" class="group block border-b border-slate-100 last:border-0 pb-3 last:pb-0">
                                    <div class="flex gap-3 items-start">
                                        <div class="w-14 h-14 shrink-0 rounded-lg overflow-hidden border border-slate-100 bg-white flex items-center justify-center">
                                            <img src="<?= htmlspecialchars($thumbnail) ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="w-full h-full object-cover" onerror="this.src='<?= url('/assets/img/Logo.png') ?>'">
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-xs font-bold text-slate-900 group-hover:text-hvu-red transition-colors line-clamp-2 leading-snug mb-1" title="<?= htmlspecialchars($post['title']) ?>">
                                                <?= htmlspecialchars($post['title']) ?>
                                            </h4>
                                            <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed">
                                                <?= htmlspecialchars($post['summary'] ?? strip_tags(mb_substr($post['content'] ?? '', 0, 100))) ?>
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Clean Official Support Card -->
                <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm space-y-3">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-red-50 text-hvu-red border border-red-100 flex items-center justify-center shrink-0">
                            <i class="fas fa-headset text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-extrabold text-slate-900">Hỗ trợ Tuyển sinh HVU</h3>
                            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                Bộ phận Tuyển sinh — Phòng Đào tạo.<br>
                                Email: <strong class="text-slate-700">tuyensinh@hvu.edu.vn</strong>
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="tel:0866993468" class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 text-xs font-bold transition-colors">
                            <i class="fas fa-phone-alt text-hvu-red text-[11px]"></i>
                            <span>0866 993 468</span>
                        </a>
                        <a href="https://zalo.me/0866993468" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-hvu-red text-xs font-bold transition-colors">
                            <i class="far fa-comment-dots text-[12px]"></i>
                            <span>Chat Zalo</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>

    <?php else: ?>
        <!-- === MÀN HÌNH 2: CHI TIẾT KẾT QUẢ CỦA 1 ĐỢT === -->
        <div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-xl border border-slate-200 px-3 sm:px-4 py-2.5 shadow-sm">
            <a href="<?= url('/application/results?tier=dai_hoc') ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-hvu-red transition-colors">
                <i class="fas fa-arrow-left text-[11px]"></i>
                <span>Quay lại danh sách đợt</span>
            </a>
            <a href="<?= url('/application/index?tier=dai_hoc') ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition-colors">
                <i class="fas fa-folder-open text-[11px]"></i>
                <span>Hồ sơ & Nguyện vọng</span>
            </a>
        </div>
        

        <?php if ($admissionRecord && (!empty($renderedAdmissionLetter) || !empty($admissionRecord['file_giay_bao']))): ?>
            
            <form id="confirm-form" method="POST" action="<?= url('/application/confirm-enrollment') ?>" style="display:none;">
                <input type="hidden" name="session_id" value="<?= htmlspecialchars($sessionId) ?>">
                <input type="hidden" name="tab" value="2">
                <?= \App\Middleware\SecurityMiddleware::csrfField() ?>
            </form>

            <form id="confirm-bo-form" method="POST" action="<?= url('/application/confirm-enrollment-bo') ?>" style="display:none;">
                <input type="hidden" name="session_id" value="<?= htmlspecialchars($sessionId) ?>">
                <input type="hidden" name="tab" value="2">
                <?= \App\Middleware\SecurityMiddleware::csrfField() ?>
            </form>

            <form id="confirm-kinhphi-form" method="POST" action="<?= url('/application/confirm-kinhphi') ?>" style="display:none;">
                <input type="hidden" name="session_id" value="<?= htmlspecialchars($sessionId) ?>">
                <input type="hidden" name="tab" value="3">
                <?= \App\Middleware\SecurityMiddleware::csrfField() ?>
            </form>

            <!-- Giấy báo trúng tuyển (Letter) -->
            <div class="mt-1 mb-2 w-full flex justify-center items-start">
                <?php if (!empty($renderedAdmissionLetter)): ?>
                    <?= $renderedAdmissionLetter ?>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center h-64 bg-gray-50 rounded-2xl border border-gray-200 w-full max-w-4xl mx-auto opacity-70">
                        <i class="fas fa-file-pdf text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 font-medium">Nội dung văn bản được đính kèm bằng PDF.</p>
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif (!empty($enableResults)): ?>
            <!-- Chưa có kết quả -->
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-8 rounded-2xl shadow-sm">
                <div class="flex items-start gap-4">
                    <i class="fas fa-info-circle text-yellow-500 text-3xl"></i>
                    <div>
                        <h3 class="text-xl font-bold text-yellow-900 mb-2">Chưa có thông tin trúng tuyển</h3>
                        <p class="text-yellow-800">
                            Hệ thống chưa ghi nhận kết quả trúng tuyển của bạn trong đợt này. Vui lòng quay lại sau khi có thông báo chính thức tiếp theo.
                        </p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-gray-50 border border-gray-200 p-8 rounded-2xl shadow-sm text-center">
                <i class="fas fa-lock text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Hệ thống chưa mở Tra cứu</h3>
                <p class="text-gray-500">Kết quả đợt này hiện chưa được công bố.</p>
            </div>
        <?php endif; ?>

        <!-- Điểm thi năng khiếu -->
        <?php if (!empty($talentResults)): ?>
            <div class="mt-10">
                <h3 class="text-lg font-bold text-gray-900 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <i class="fas fa-star text-yellow-500"></i> KẾT QUẢ THI NĂNG KHIẾU
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($talentResults as $talent): ?>
                        <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm flex flex-col md:flex-row justify-between items-center gap-6">
                            <div>
                                <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1"><?= htmlspecialchars($talent['session_name']) ?></div>
                                <h4 class="text-xl font-black text-gray-800 mb-3"><?= htmlspecialchars($talent['subject_name']) ?></h4>
                                <div class="flex gap-6 text-sm">
                                    <div>
                                        <span class="text-gray-500">SBD:</span> <strong class="text-gray-900"><?= htmlspecialchars($talent['exam_number']) ?></strong>
                                    </div>
                                    <div>
                                        <span class="text-gray-500">Phòng:</span> <strong class="text-gray-900"><?= htmlspecialchars($talent['room_name'] ?: 'Chưa phân') ?></strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="w-24 h-24 rounded-full border-4 border-blue-50 flex items-center justify-center shrink-0">
                                <div class="text-center">
                                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">ĐIỂM</div>
                                    <div class="text-3xl font-black text-blue-600 leading-none">
                                        <?= $talent['score'] !== null ? number_format($talent['score'], 1) : '--' ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    <?php endif; ?>

</div>

<script>
function hvuCopyCccd(btn, value) {
    if (!value || !navigator.clipboard) return;
    navigator.clipboard.writeText(value).then(function() {
        var label = btn.querySelector('.copy-label');
        if (!label) return;
        var orig = label.textContent;
        label.textContent = 'Đã chép';
        btn.classList.add('bg-emerald-50', 'text-emerald-700');
        setTimeout(function() {
            label.textContent = orig;
            btn.classList.remove('bg-emerald-50', 'text-emerald-700');
        }, 1800);
    });
}

document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');
    if (tab) {
        setTimeout(function() {
            if (typeof window.hvuSwitchTab === 'function') {
                window.hvuSwitchTab(parseInt(tab, 10));
            }
        }, 100);
    }
});
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
