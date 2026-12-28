<?php
$title = 'Thông báo - Cổng Tuyển sinh HVU';
include __DIR__ . '/../layouts/header.php';
?>

<div class="min-h-[60vh] flex items-center justify-center px-4 py-12">
    <div class="max-w-lg w-full bg-white rounded-2xl border border-gray-200 shadow-sm p-6 sm:p-8 text-center">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 border border-red-100 text-hvu-red flex items-center justify-center text-2xl mb-4">
            <i class="fas fa-ban"></i>
        </div>
        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-2">Không thể truy cập chức năng</h2>
        <p class="text-sm text-gray-600 leading-relaxed mb-6">
            <?= htmlspecialchars($error ?? 'Chức năng hiện đang tạm đóng hoặc chưa mở đăng ký.') ?>
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="<?= url('/profile/select-program') ?>" class="inline-flex items-center justify-center px-5 py-2.5 bg-hvu-red hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition">
                <i class="fas fa-layer-group mr-2"></i> Chọn bậc đào tạo khác
            </a>
            <a href="<?= url('/') ?>" class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition">
                <i class="fas fa-home mr-2"></i> Về trang chủ
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
