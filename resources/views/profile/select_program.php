<?php
$title = "Chọn bậc đào tạo tuyển sinh - Trường Đại học Hùng Vương";
$mainClass = 'flex-1 w-full bg-slate-50';
include __DIR__ . '/../layouts/header.php';
?>

<div class="w-full py-3 sm:py-8">
    <div class="max-w-3xl mx-auto px-2.5 sm:px-6 lg:px-8 space-y-3 sm:space-y-4">

        <!-- Compact Section Header (HVU HUB style) -->
        <div class="bg-white rounded-xl border border-slate-200 px-3.5 py-2.5 sm:px-5 sm:py-3.5 shadow-sm flex items-center justify-between gap-2">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="w-1 h-4 bg-hvu-red rounded-full inline-block shrink-0"></span>
                    <h1 class="text-sm sm:text-lg font-black text-slate-900 tracking-tight uppercase truncate">
                        Chọn bậc đào tạo đăng ký
                    </h1>
                </div>
                <p class="text-[11px] sm:text-xs text-slate-500 leading-snug pl-3 mt-0.5 truncate">
                    Chọn tab bậc đào tạo phù hợp để vào hoặc tạo hồ sơ.
                </p>
            </div>
            <a href="<?= url('/application/index') ?>"
               class="inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors shrink-0">
                <i class="fas fa-th-large text-[11px]"></i>
                <span class="hidden sm:inline">Bảng điều khiển</span>
                <span class="sm:hidden">Hồ sơ</span>
            </a>
        </div>

        <!-- Tabbed Dynamic Selector for Visible Admission Tiers -->
        <?php include __DIR__ . '/partials/tier_cards.php'; ?>

        <!-- Compact Support Note -->
        <div class="bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-[11px] sm:text-xs text-slate-600 flex items-center gap-2.5">
            <i class="fas fa-info-circle text-hvu-red text-sm shrink-0"></i>
            <span>Bạn có thể quay lại trang này bất kỳ lúc nào để chuyển đổi hoặc bổ sung hồ sơ ở bậc đào tạo khác.</span>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
