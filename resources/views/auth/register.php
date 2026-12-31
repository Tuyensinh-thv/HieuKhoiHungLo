<?php
$title = 'Đăng ký - Tuyển sinh HVU';
$mainClass = 'flex-1 w-full flex flex-col';
$heDaoTao = $heDaoTao ?? ($_GET['he_dao_tao'] ?? ($old['he_dao_tao'] ?? 'dai_hoc'));
$hasExplicitTier = $hasExplicitTier ?? (!empty($_REQUEST['he_dao_tao']));
$tiersCfg = $admissionTiers ?? [];
$tierBadgeLabel = $tiersCfg[$heDaoTao]['label'] ?? 'Đại học Chính quy';
include __DIR__ . '/../layouts/header.php';
?>

<div class="hvu-auth-shell">
    <div class="glass-card hvu-auth-card shadow-xl sm:shadow-2xl border border-gray-200/80 sm:border-white/20">
        <div class="text-center mb-4">
            <?php if ($hasExplicitTier): ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-hvu-red border border-red-100">
                <i class="fas fa-graduation-cap mr-1.5"></i> Hệ: <?= htmlspecialchars($tierBadgeLabel) ?>
            </span>
            <?php else: ?>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-100">
                <i class="fas fa-layer-group mr-1.5"></i> Tài khoản Cổng Tuyển sinh dùng chung
            </span>
            <?php endif; ?>
        </div>
        <h2 class="text-2xl font-bold text-center text-hvu-red <?= $hasExplicitTier ? 'mb-6' : 'mb-2' ?>">Đăng ký Tài khoản</h2>
        <?php if (!$hasExplicitTier): ?>
            <p class="text-xs text-center text-gray-500 mb-6">Đăng ký 1 tài khoản duy nhất, chọn bậc đào tạo (Đại học / Thạc sĩ...) ngay sau khi đăng nhập.</p>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= url('/register') ?>">
            <?= csrf_field() ?>
            <?php if ($hasExplicitTier): ?>
            <input type="hidden" name="he_dao_tao" value="<?= htmlspecialchars($heDaoTao) ?>">
            <?php endif; ?>
            
            <div class="mb-5">
                <label for="reg-cccd" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                    <i class="fas fa-id-card text-hvu-red mr-2" aria-hidden="true"></i> Số CCCD/CMND <span class="text-red-500 ml-1" aria-hidden="true">*</span>
                </label>
                <input id="reg-cccd" type="text" name="cccd" inputmode="numeric" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next" value="<?= htmlspecialchars($old['cccd'] ?? '') ?>" required class="hvu-input" placeholder="Nhập số định danh cá nhân">
            </div>

            <div class="mb-5">
                <label for="reg-fullname" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                    <i class="fas fa-user text-hvu-red mr-2" aria-hidden="true"></i> Họ và tên <span class="text-red-500 ml-1" aria-hidden="true">*</span>
                </label>
                <input id="reg-fullname" type="text" name="fullname" autocomplete="name" enterkeyhint="next" value="<?= htmlspecialchars($old['fullname'] ?? '') ?>" required class="hvu-input uppercase" placeholder="Nhập họ và tên đầy đủ" oninput="this.value = this.value.toUpperCase();">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div>
                    <label for="reg-phone" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                        <i class="fas fa-phone text-hvu-red mr-2" aria-hidden="true"></i> SĐT
                    </label>
                    <input id="reg-phone" type="tel" name="phone" autocomplete="tel" enterkeyhint="next" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" class="hvu-input" placeholder="09xxx...">
                </div>
                <div>
                    <label for="reg-email" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                        <i class="fas fa-envelope text-hvu-red mr-2" aria-hidden="true"></i> Email
                    </label>
                    <input id="reg-email" type="email" name="email" autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false" enterkeyhint="next" value="<?= htmlspecialchars($old['email'] ?? '') ?>" class="hvu-input" placeholder="example@...">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                        <i class="fas fa-key text-hvu-red mr-2"></i> Mật khẩu <span class="text-red-500 ml-1">*</span>
                    </label>
                    <input type="password" name="password" autocomplete="new-password" required class="hvu-input" placeholder="Tạo mật khẩu">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                        <i class="fas fa-check-circle text-hvu-red mr-2"></i> Xác nhận
                    </label>
                    <input type="password" name="confirm_password" autocomplete="new-password" required class="hvu-input" placeholder="Nhập lại">
                </div>
            </div>

            <button type="submit" class="w-full hvu-btn-primary py-3">
                <i class="fas fa-user-plus mr-2"></i> Đăng ký ngay
            </button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-600">Đã có tài khoản? <a href="<?= url('/login') ?>" class="text-hvu-red font-black hover:underline">Đăng nhập ngay</a></p>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
