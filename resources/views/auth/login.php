<?php
$title = 'Đăng nhập - Tuyển sinh HVU';
$mainClass = 'flex-1 w-full flex flex-col';
include __DIR__ . '/../layouts/header.php';
?>

<div class="hvu-auth-shell">
    <div class="glass-card hvu-auth-card shadow-xl sm:shadow-2xl border border-gray-200/80 sm:border-white/20">
        <div class="flex justify-center">
            <img loading="lazy" src="<?= url('/assets/img/Logo.png') ?>" alt="Logo HVU" class="hvu-auth-logo h-14 sm:h-16 mb-3 sm:mb-5 object-contain">
        </div>
        <h2 class="hvu-auth-title text-xl sm:text-2xl font-bold text-center text-hvu-red mb-4 sm:mb-6">Đăng nhập Hệ thống</h2>

        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm mb-3 sm:mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['registered'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm mb-3 sm:mb-4">
                Đăng ký thành công! Vui lòng đăng nhập.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['reset'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm mb-3 sm:mb-4">
                Đổi mật khẩu thành công! Vui lòng đăng nhập với mật khẩu mới.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['timeout'])): ?>
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm mb-3 sm:mb-4 flex items-center">
                <i class="fas fa-clock mr-2"></i> Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= url('/login') ?>">
            <?= csrf_field() ?>
            <?php if (!empty($_REQUEST['redirect'])): ?>
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($_REQUEST['redirect']) ?>">
            <?php endif; ?>
            <?php if (!empty($_REQUEST['he_dao_tao'])): ?>
                <input type="hidden" name="he_dao_tao" value="<?= htmlspecialchars($_REQUEST['he_dao_tao']) ?>">
            <?php endif; ?>

            <div class="hvu-auth-field mb-4 sm:mb-5">
                <label class="block text-gray-700 text-sm font-bold mb-1.5 sm:mb-2 flex items-center">
                    <i class="fas fa-id-card text-hvu-red mr-2"></i> Số CCCD/CMND
                </label>
                <input type="text" name="cccd" inputmode="numeric" autocomplete="username" value="<?= htmlspecialchars($old['cccd'] ?? ($_SESSION['prefill_cccd'] ?? ($_GET['cccd'] ?? ''))) ?>" required class="hvu-input" placeholder="Nhập số CCCD của bạn">
                <?php unset($_SESSION['prefill_cccd']); ?>
            </div>

            <div class="hvu-auth-field mb-3 sm:mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-1.5 sm:mb-2 flex items-center">
                    <i class="fas fa-lock text-hvu-red mr-2"></i> Mật khẩu
                </label>
                <input type="password" name="password" autocomplete="current-password" required class="hvu-input" placeholder="Nhập mật khẩu">
            </div>

            <div class="flex items-center justify-between gap-2 py-0.5">
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-hvu-red bg-white border-gray-300 rounded focus:ring-hvu-red/50 focus:ring-2">
                    <label for="remember" class="ml-2 text-xs sm:text-sm text-gray-700 cursor-pointer">
                        Ghi nhớ đăng nhập
                    </label>
                </div>
                <a href="<?= url('/forgot-password') ?>" class="text-xs sm:text-sm text-gray-500 hover:text-hvu-red transition sm:hidden">Quên mật khẩu?</a>
            </div>

            <div class="hvu-auth-actions mt-4 sm:mt-6 mb-3 sm:mb-4">
                <button type="submit" class="w-full hvu-btn-primary py-3">
                    <i class="fas fa-sign-in-alt mr-2"></i> Đăng nhập ngay
                </button>
            </div>
        </form>

        <div class="hvu-auth-links text-center text-sm text-gray-600 space-y-1.5">
            <p>Chưa có tài khoản? <a href="<?= url('/register') ?>" class="text-hvu-red font-black hover:underline">Đăng ký mới</a></p>
            <p class="hidden sm:block"><a href="<?= url('/forgot-password') ?>" class="text-gray-500 hover:text-gray-700">Quên mật khẩu?</a></p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
