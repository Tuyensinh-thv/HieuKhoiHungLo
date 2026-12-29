<?php
$title = "Chọn bậc đào tạo tuyển sinh - Trường Đại học Hùng Vương";
include __DIR__ . '/../layouts/header.php';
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
                Mỗi bậc đào tạo có mẫu hồ sơ và yêu cầu minh chứng khác nhau. Vui lòng chọn đúng chương trình bạn muốn nộp hồ sơ.
            </p>
        </div>

        <!-- Dynamic Cards for Visible Admission Tiers -->
        <?php include __DIR__ . '/partials/tier_cards.php'; ?>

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
